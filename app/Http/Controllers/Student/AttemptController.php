<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Modules\Grading\EvaluationFinalizer;
use App\Support\DhakaTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AttemptController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'chapter_id' => ['required', 'integer', 'exists:chapters,id'],
            'kind' => ['required', 'in:official,retry,mastery,practice'],
            'question_id' => ['nullable', 'integer', 'exists:questions,id'],
            'concept_id' => ['nullable', 'integer', 'exists:concepts,id'],
        ]);

        $chapterId = (int) $validated['chapter_id'];
        $kind = $validated['kind'];

        // Return existing in-progress attempt if present
        $existing = DB::table('attempts')
            ->where('user_id', $user->id)
            ->where('chapter_id', $chapterId)
            ->where('kind', $kind)
            ->where('status', 'in_progress')
            ->first();

        if ($existing) {
            return response()->json(['attempt' => $existing]);
        }

        $chapter = DB::table('chapters')->where('id', $chapterId)->where('is_active', true)->first();
        if (!$chapter) {
            return response()->json(['message' => 'অধ্যায়টি সক্রিয় নয়।'], 422);
        }

        if ($kind === 'official') {
            $prog = DB::table('chapter_progress')->where('user_id', $user->id)->where('chapter_id', $chapterId)->first();
            if (!$prog || $prog->status !== 'completed') {
                return response()->json(['message' => 'পূর্ণ পরীক্ষা দেওয়ার আগে অধ্যায়টি "সম্পন্ন" করুন।'], 422);
            }
        }

        if ($kind === 'retry') {
            $qId = (int) ($validated['question_id'] ?? 0);
            if (!$qId) {
                return response()->json(['message' => 'প্রশ্ন নির্বাচন করা হয়নি।'], 422);
            }
            $closed = DB::table('question_closures')->where('user_id', $user->id)->where('question_id', $qId)->exists();
            if ($closed) {
                return response()->json(['message' => 'মডেল উত্তর দেখার পর এই প্রশ্নে আর retry করা যায় না।'], 422);
            }
            $retryCount = DB::table('attempt_questions')
                ->join('attempts', 'attempts.id', '=', 'attempt_questions.attempt_id')
                ->where('attempts.user_id', $user->id)
                ->where('attempts.kind', 'retry')
                ->where('attempt_questions.question_id', $qId)
                ->count();
            if ($retryCount >= 2) {
                return response()->json(['message' => 'এই প্রশ্নে সর্বোচ্চ ২ বার retry শেষ হয়েছে।'], 422);
            }
        }

        $bp = DB::table('test_blueprints')->where('subject_id', $chapter->subject_id)->first();
        $mcqNeed = $bp?->mcq_count ?? 10;
        $shortNeed = $bp?->short_count ?? 3;
        $creNeed = $bp?->creative_count ?? 1;

        $latestPublished = fn (string $type) => DB::table('questions')
            ->join('question_versions as qv', function ($join) {
                $join->on('qv.question_id', '=', 'questions.id')
                    ->where('qv.status', '=', 'published');
            })
            ->where('questions.chapter_id', $chapterId)
            ->where('questions.is_active', true)
            ->where('questions.type', $type)
            ->select('questions.id as question_id', 'qv.id as version_id', 'qv.marks', 'qv.version_number')
            ->orderByDesc('qv.version_number')
            ->get()
            ->unique('question_id')
            ->values();

        $sectionsToBuild = [];
        if ($kind === 'practice') {
            $mcqs = $latestPublished('mcq')->take($mcqNeed);
            if ($mcqs->isEmpty()) {
                return response()->json(['message' => 'প্রশ্ন এখনো যথেষ্ট নেই'], 422);
            }
            $sectionsToBuild['mcq'] = $mcqs;
        } elseif ($kind === 'retry') {
            $q = DB::table('questions')
                ->join('question_versions as qv', 'qv.question_id', '=', 'questions.id')
                ->where('questions.id', $validated['question_id'])
                ->where('qv.status', 'published')
                ->orderByDesc('qv.version_number')
                ->select('questions.id as question_id', 'questions.type', 'qv.id as version_id', 'qv.marks')
                ->first();
            if (!$q) {
                return response()->json(['message' => 'প্রশ্ন এখনো যথেষ্ট নেই'], 422);
            }
            $sectionsToBuild[$q->type] = collect([$q]);
        } elseif ($kind === 'mastery') {
            $q = DB::table('questions')
                ->join('question_versions as qv', 'qv.question_id', '=', 'questions.id')
                ->where('questions.chapter_id', $chapterId)
                ->where('questions.is_active', true)
                ->where('qv.status', 'published')
                ->when(!empty($validated['concept_id']), fn ($query) => $query->where('qv.concept_id', $validated['concept_id']))
                ->orderByDesc('qv.version_number')
                ->select('questions.id as question_id', 'questions.type', 'qv.id as version_id', 'qv.marks')
                ->first();
            if (!$q) {
                return response()->json(['message' => 'প্রশ্ন এখনো যথেষ্ট নেই'], 422);
            }
            $sectionsToBuild[$q->type] = collect([$q]);
        } else {
            $mcqs = $latestPublished('mcq')->take($mcqNeed);
            $shorts = $latestPublished('short')->take($shortNeed);
            $cres = $latestPublished('creative')->take($creNeed);
            if ($mcqs->count() < $mcqNeed || $shorts->count() < $shortNeed || $cres->count() < $creNeed) {
                return response()->json(['message' => 'প্রশ্ন এখনো যথেষ্ট নেই'], 422);
            }
            $sectionsToBuild = ['mcq' => $mcqs, 'short' => $shorts, 'creative' => $cres];
        }

        $totalMarks = collect($sectionsToBuild)->flatten(1)->sum('marks');

        $attemptId = DB::transaction(function () use ($user, $chapterId, $kind, $totalMarks, $sectionsToBuild) {
            $aId = DB::table('attempts')->insertGetId([
                'user_id' => $user->id,
                'chapter_id' => $chapterId,
                'kind' => $kind,
                'status' => 'in_progress',
                'total_marks' => $totalMarks,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($sectionsToBuild as $type => $qs) {
                $secId = DB::table('attempt_sections')->insertGetId([
                    'attempt_id' => $aId,
                    'type' => $type,
                    'status' => 'not_started',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($qs as $idx => $q) {
                    DB::table('attempt_questions')->insert([
                        'attempt_id' => $aId,
                        'attempt_section_id' => $secId,
                        'question_id' => $q->question_id,
                        'question_version_id' => $q->version_id,
                        'order_no' => $idx + 1,
                    ]);
                }
            }

            return $aId;
        });

        return response()->json(['attempt' => DB::table('attempts')->where('id', $attemptId)->first()], 201);
    }

    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $attempt = DB::table('attempts')
            ->join('chapters', 'chapters.id', '=', 'attempts.chapter_id')
            ->where('attempts.id', $id)
            ->where('attempts.user_id', $user->id)
            ->select('attempts.*', 'chapters.name as chapter_name')
            ->first();

        if (!$attempt) {
            return response()->json(['message' => 'পরীক্ষা পাওয়া যায়নি।'], 404);
        }

        $sections = DB::table('attempt_sections')->where('attempt_id', $id)->orderBy('id')->get();
        $answersMap = DB::table('answers')->where('attempt_id', $id)->get()->keyBy('part_id');

        $outSections = [];
        foreach ($sections as $sec) {
            $secPayload = [
                'id' => $sec->id,
                'type' => $sec->type,
                'status' => $sec->status,
                'started_at' => $sec->started_at ? \Carbon\Carbon::parse($sec->started_at, 'UTC')->toIso8601String() : null,
                'deadline_at' => $sec->deadline_at ? \Carbon\Carbon::parse($sec->deadline_at, 'UTC')->toIso8601String() : null,
                'questions' => [],
            ];

            // Only expose questions if section has started
            if ($sec->status !== 'not_started') {
                $aqs = DB::table('attempt_questions')
                    ->join('question_versions as qv', 'qv.id', '=', 'attempt_questions.question_version_id')
                    ->where('attempt_questions.attempt_section_id', $sec->id)
                    ->orderBy('attempt_questions.order_no')
                    ->select('attempt_questions.question_id', 'qv.id as version_id', 'qv.stimulus', 'qv.stem')
                    ->get();

                foreach ($aqs as $aq) {
                    $parts = DB::table('parts')->where('question_version_id', $aq->version_id)->orderBy('order_no')->get();
                    $outParts = [];
                    foreach ($parts as $p) {
                        $ans = $answersMap->get($p->id);
                        $imgs = $ans
                            ? DB::table('answer_images')->where('answer_id', $ans->id)->get()->map(fn ($im) => [
                                'id' => $im->id,
                                'url' => Storage::disk($im->disk ?: 'local')->url($im->path),
                            ])
                            : [];

                        $opts = $sec->type === 'mcq'
                            ? DB::table('mcq_options')->where('part_id', $p->id)->orderBy('order_no')->select('id', 'text')->get()
                            : [];

                        $outParts[] = [
                            'id' => $p->id,
                            'label' => $p->label,
                            'prompt' => $p->prompt,
                            'marks' => $p->marks,
                            'answer_id' => $ans?->id,
                            'answer_text' => $ans?->answer_text,
                            'selected_option_id' => $ans?->selected_option_id,
                            'options' => $opts,
                            'images' => $imgs,
                        ];
                    }

                    $secPayload['questions'][] = [
                        'id' => $aq->question_id,
                        'stimulus' => $aq->stimulus,
                        'stem' => $aq->stem,
                        'parts' => $outParts,
                    ];
                }
            }

            $outSections[] = $secPayload;
        }

        $limit = (int) (DB::table('settings')->where('key', 'daily_creative_limit')->value('value') ?? 3);
        $used = DB::table('creative_usage')
            ->where('user_id', $user->id)
            ->where('usage_date', DhakaTime::todayDate())
            ->whereIn('status', ['reserved', 'consumed'])
            ->count();

        return response()->json([
            'id' => $attempt->id,
            'chapter_id' => $attempt->chapter_id,
            'chapter_name' => $attempt->chapter_name,
            'kind' => $attempt->kind,
            'status' => $attempt->status,
            'server_now' => now()->toIso8601String(),
            'daily_creative_limit' => ['limit' => $limit, 'used' => $used, 'remaining' => max(0, $limit - $used)],
            'sections' => $outSections,
        ]);
    }

    public function startSection(int $id, int $section): JsonResponse
    {
        $user = Auth::user();
        $attempt = DB::table('attempts')->where('id', $id)->where('user_id', $user->id)->first();
        if (!$attempt) {
            return response()->json(['message' => 'পরীক্ষা পাওয়া যায়নি।'], 404);
        }

        $sec = DB::table('attempt_sections')->where('id', $section)->where('attempt_id', $id)->first();
        if (!$sec) {
            return response()->json(['message' => 'অংশ পাওয়া যায়নি।'], 404);
        }

        if ($sec->status === 'submitted') {
            return response()->json(['message' => 'এই অংশটি আগেই জমা হয়েছে।'], 409);
        }
        if ($sec->status === 'in_progress') {
            return response()->json(['section' => $sec]);
        }

        $qCount = DB::table('attempt_questions')->where('attempt_section_id', $sec->id)->count();
        $minutes = match ($sec->type) {
            'mcq' => 10,
            'short' => 9,
            default => max(20, $qCount * 20),
        };

        $result = DB::transaction(function () use ($user, $sec, $minutes) {
            if ($sec->type === 'creative') {
                DB::table('users')->where('id', $user->id)->lockForUpdate()->first();
                $limit = (int) (DB::table('settings')->where('key', 'daily_creative_limit')->value('value') ?? 3);
                $today = DhakaTime::todayDate();
                $used = DB::table('creative_usage')
                    ->where('user_id', $user->id)
                    ->where('usage_date', $today)
                    ->whereIn('status', ['reserved', 'consumed'])
                    ->count();

                if ($used >= $limit) {
                    return ['error' => true, 'message' => 'আজকের সৃজনশীল প্রশ্নের সীমা শেষ হয়েছে। শুধু MCQ অনুশীলন করতে পারবেন।'];
                }

                DB::table('creative_usage')->insert([
                    'user_id' => $user->id,
                    'attempt_section_id' => $sec->id,
                    'usage_date' => $today,
                    'status' => 'reserved',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $deadline = now()->addMinutes($minutes);
            DB::table('attempt_sections')->where('id', $sec->id)->update([
                'status' => 'in_progress',
                'started_at' => now(),
                'deadline_at' => $deadline,
                'updated_at' => now(),
            ]);

            return ['error' => false];
        });

        if ($result['error']) {
            return response()->json(['message' => $result['message']], 422);
        }

        $updatedSec = DB::table('attempt_sections')->where('id', $sec->id)->first();

        return response()->json([
            'section' => [
                'id' => $updatedSec->id,
                'type' => $updatedSec->type,
                'status' => $updatedSec->status,
                'started_at' => $updatedSec->started_at ? \Carbon\Carbon::parse($updatedSec->started_at, 'UTC')->toIso8601String() : null,
                'deadline_at' => $updatedSec->deadline_at ? \Carbon\Carbon::parse($updatedSec->deadline_at, 'UTC')->toIso8601String() : null,
            ],
            'server_now' => now('UTC')->toIso8601String(),
        ]);
    }

    public function saveAnswer(Request $request, int $id, int $part): JsonResponse
    {
        $user = Auth::user();
        $attempt = DB::table('attempts')->where('id', $id)->where('user_id', $user->id)->first();
        if (!$attempt || $attempt->status !== 'in_progress') {
            return response()->json(['message' => 'পরীক্ষাটি আর চলমান নেই।'], 409);
        }

        $aq = DB::table('attempt_questions')
            ->join('parts', 'parts.question_version_id', '=', 'attempt_questions.question_version_id')
            ->join('attempt_sections', 'attempt_sections.id', '=', 'attempt_questions.attempt_section_id')
            ->where('attempt_questions.attempt_id', $id)
            ->where('parts.id', $part)
            ->select('attempt_sections.status as sec_status', 'attempt_sections.deadline_at', 'attempt_questions.question_version_id')
            ->first();

        if (!$aq || $aq->sec_status !== 'in_progress') {
            return response()->json(['message' => 'এই অংশটি এখন খোলা নেই।'], 409);
        }

        if ($aq->deadline_at && now()->greaterThan(\Carbon\Carbon::parse($aq->deadline_at)->addSeconds(5))) {
            return response()->json(['message' => 'সময় শেষ হয়ে গেছে।'], 409);
        }

        $validated = $request->validate([
            'answer_text' => ['nullable', 'string', 'max:20000'],
            'selected_option_id' => ['nullable', 'integer'],
        ]);

        $existing = DB::table('answers')->where('attempt_id', $id)->where('part_id', $part)->first();
        $data = [
            'question_version_id' => $aq->question_version_id,
            'answer_text' => array_key_exists('answer_text', $validated) ? $validated['answer_text'] : ($existing?->answer_text),
            'selected_option_id' => array_key_exists('selected_option_id', $validated) ? $validated['selected_option_id'] : ($existing?->selected_option_id),
            'is_official' => $attempt->kind === 'official',
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('answers')->where('id', $existing->id)->update($data);
            $ansId = $existing->id;
        } else {
            $ansId = DB::table('answers')->insertGetId(array_merge($data, [
                'attempt_id' => $id,
                'part_id' => $part,
                'status' => 'draft',
                'created_at' => now(),
            ]));
        }

        return response()->json(['answer_id' => $ansId, 'saved_at' => now()->toIso8601String()]);
    }

    public function uploadImage(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $answer = DB::table('answers')
            ->join('attempts', 'attempts.id', '=', 'answers.attempt_id')
            ->where('answers.id', $id)
            ->where('attempts.user_id', $user->id)
            ->select('answers.*')
            ->first();

        if (!$answer || $answer->status !== 'draft') {
            return response()->json(['message' => 'উত্তরটি খসড়া অবস্থায় নেই।'], 409);
        }

        $count = DB::table('answer_images')->where('answer_id', $id)->count();
        if ($count >= 3) {
            return response()->json(['message' => 'সর্বোচ্চ ৩টি ছবি যোগ করা যাবে।'], 422);
        }

        $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $file = $request->file('image');
        $path = $file->store("answer_images/{$id}", 'local');

        $imgId = DB::table('answer_images')->insertGetId([
            'answer_id' => $id,
            'disk' => 'local',
            'path' => $path,
            'mime' => $file->getMimeType() ?: 'image/jpeg',
            'size_bytes' => $file->getSize(),
            'created_at' => now(),
        ]);

        return response()->json([
            'image' => ['id' => $imgId, 'url' => "/storage/{$path}"],
        ], 201);
    }

    public function deleteImage(int $id): JsonResponse
    {
        $user = Auth::user();
        $img = DB::table('answer_images')
            ->join('answers', 'answers.id', '=', 'answer_images.answer_id')
            ->join('attempts', 'attempts.id', '=', 'answers.attempt_id')
            ->where('answer_images.id', $id)
            ->where('attempts.user_id', $user->id)
            ->select('answer_images.*', 'answers.status as answer_status')
            ->first();

        if (!$img || $img->answer_status !== 'draft') {
            return response()->json(['message' => 'ছবিটি মোছা যাবে না।'], 409);
        }

        Storage::disk($img->disk ?: 'local')->delete($img->path);
        DB::table('answer_images')->where('id', $id)->delete();

        return response()->json(['message' => 'ছবি মুছে ফেলা হয়েছে।']);
    }

    public function submitSection(int $id, int $section): JsonResponse
    {
        $user = Auth::user();
        $attempt = DB::table('attempts')->where('id', $id)->where('user_id', $user->id)->first();
        if (!$attempt) {
            return response()->json(['message' => 'পরীক্ষা পাওয়া যায়নি।'], 404);
        }

        $sec = DB::table('attempt_sections')->where('id', $section)->where('attempt_id', $id)->first();
        if (!$sec) {
            return response()->json(['message' => 'অংশ পাওয়া যায়নি।'], 404);
        }

        if ($sec->status === 'submitted') {
            return response()->json(['message' => 'অংশটি আগেই জমা হয়েছে।']);
        }

        $this->finalizeSection($attempt, $sec);
        EvaluationFinalizer::checkAttempt($id);

        return response()->json(['message' => 'অংশটি জমা হয়েছে।']);
    }

    public function submitAttempt(int $id): JsonResponse
    {
        $user = Auth::user();
        $attempt = DB::table('attempts')->where('id', $id)->where('user_id', $user->id)->first();
        if (!$attempt) {
            return response()->json(['message' => 'পরীক্ষা পাওয়া যায়নি।'], 404);
        }

        if ($attempt->status !== 'in_progress') {
            return response()->json(['message' => 'পরীক্ষাটি আগেই জমা হয়েছে।']);
        }

        $sections = DB::table('attempt_sections')->where('attempt_id', $id)->where('status', '!=', 'submitted')->get();
        foreach ($sections as $sec) {
            $this->finalizeSection($attempt, $sec);
        }

        DB::table('attempts')->where('id', $id)->update([
            'status' => 'submitted',
            'submitted_at' => now(),
            'updated_at' => now(),
        ]);

        EvaluationFinalizer::checkAttempt($id);

        return response()->json(['message' => 'পরীক্ষা জমা হয়েছে।']);
    }

    private function finalizeSection(object $attempt, object $sec): void
    {
        DB::transaction(function () use ($attempt, $sec) {
            DB::table('attempt_sections')->where('id', $sec->id)->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'updated_at' => now(),
            ]);

            if ($sec->type === 'creative') {
                DB::table('creative_usage')
                    ->where('attempt_section_id', $sec->id)
                    ->where('status', 'reserved')
                    ->update(['status' => 'consumed', 'updated_at' => now()]);
            }

            $aqs = DB::table('attempt_questions')->where('attempt_section_id', $sec->id)->get();
            foreach ($aqs as $aq) {
                $parts = DB::table('parts')->where('question_version_id', $aq->question_version_id)->get();
                foreach ($parts as $part) {
                    $ans = DB::table('answers')->where('attempt_id', $attempt->id)->where('part_id', $part->id)->first();
                    if (!$ans) {
                        $ansId = DB::table('answers')->insertGetId([
                            'attempt_id' => $attempt->id,
                            'part_id' => $part->id,
                            'question_version_id' => $aq->question_version_id,
                            'status' => 'graded',
                            'score' => 0,
                            'is_official' => $attempt->kind === 'official',
                            'submitted_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $ans = DB::table('answers')->where('id', $ansId)->first();
                    }

                    if ($sec->type === 'mcq') {
                        $isCorrect = $ans->selected_option_id
                            ? (bool) DB::table('mcq_options')->where('id', $ans->selected_option_id)->where('part_id', $part->id)->value('is_correct')
                            : false;
                        $score = $isCorrect ? (float) $part->marks : 0.0;
                        DB::table('answers')->where('id', $ans->id)->update([
                            'status' => 'graded',
                            'score' => $score,
                            'submitted_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $hasText = trim((string) $ans->answer_text) !== '';
                        $hasImgs = DB::table('answer_images')->where('answer_id', $ans->id)->exists();
                        if (!$hasText && !$hasImgs) {
                            DB::table('answers')->where('id', $ans->id)->update([
                                'status' => 'graded',
                                'score' => 0,
                                'submitted_at' => now(),
                                'updated_at' => now(),
                            ]);
                        } else {
                            DB::table('answers')->where('id', $ans->id)->update([
                                'status' => 'queued',
                                'submitted_at' => now(),
                                'updated_at' => now(),
                            ]);
                            DB::table('grading_jobs')->insertOrIgnore([
                                'answer_id' => $ans->id,
                                'status' => 'pending',
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        });
    }
}
