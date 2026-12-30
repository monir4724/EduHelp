<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileSyllabusController extends Controller
{
    public function getProfile(): JsonResponse
    {
        $user = Auth::user();
        $profile = DB::table('student_profiles')->where('user_id', $user->id)->first();

        return response()->json([
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'class_level' => $profile?->class_level,
                'medium' => $profile?->medium ?? 'bangla',
                'stream' => $profile?->stream,
                'fourth_subject_id' => $profile?->fourth_subject_id,
                'school_id' => $profile?->school_id,
                'academic_year' => $profile?->academic_year ?? 2026,
                'email_reminders' => $profile ? (bool) $profile->email_reminders : true,
            ],
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'class_level' => ['required', 'integer', 'between:6,12'],
            'medium' => ['required', 'in:bangla,english'],
            'stream' => ['nullable', 'in:science,humanities,business'],
            'fourth_subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'school_id' => ['nullable', 'integer', 'exists:schools,id'],
            'academic_year' => ['nullable', 'integer', 'between:2024,2030'],
            'email_reminders' => ['nullable', 'boolean'],
        ]);

        if ((int) $validated['class_level'] >= 9 && empty($validated['stream'])) {
            return response()->json([
                'message' => '৯ম–১২শ শ্রেণির জন্য গ্রুপ নির্বাচন বাধ্যতামূলক।',
                'errors' => ['stream' => ['গ্রুপ নির্বাচন করুন।']],
            ], 422);
        }

        $user->update(['name' => $validated['name']]);

        DB::table('student_profiles')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'class_level' => $validated['class_level'],
                'medium' => $validated['medium'],
                'stream' => (int) $validated['class_level'] >= 9 ? ($validated['stream'] ?? null) : null,
                'fourth_subject_id' => (int) $validated['class_level'] >= 9 ? ($validated['fourth_subject_id'] ?? null) : null,
                'school_id' => $validated['school_id'] ?? null,
                'academic_year' => $validated['academic_year'] ?? 2026,
                'email_reminders' => $validated['email_reminders'] ?? true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json(['message' => 'প্রোফাইল সংরক্ষণ হয়েছে।']);
    }

    public function searchSchools(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $query = DB::table('schools')->whereNull('merged_into_id');
        if ($q !== '') {
            $query->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($q).'%']);
        }

        return response()->json(['schools' => $query->orderBy('name')->limit(25)->get()]);
    }

    public function storeSchool(Request $request): JsonResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:180']]);
        $name = trim($validated['name']);

        $existing = DB::table('schools')->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->whereNull('merged_into_id')->first();
        if ($existing) {
            return response()->json(['school' => $existing]);
        }

        $id = DB::table('schools')->insertGetId([
            'name' => $name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['school' => DB::table('schools')->where('id', $id)->first()], 201);
    }

    public function getCurriculum(Request $request): JsonResponse
    {
        $user = Auth::user();
        $profile = DB::table('student_profiles')->where('user_id', $user->id)->first();

        $classLevel = (int) ($request->query('class') ?: ($profile?->class_level ?? 9));
        $medium = (string) ($request->query('medium') ?: ($profile?->medium ?? 'bangla'));
        $stream = $request->query('stream') ?: $profile?->stream;

        $subjectsQuery = DB::table('subjects')
            ->where('is_active', true)
            ->where('class_level', $classLevel)
            ->where('medium', $medium);

        if ($stream) {
            $subjectsQuery->where(function ($q) use ($stream) {
                $q->whereNull('stream')->orWhere('stream', $stream);
            });
        }

        $subjects = $subjectsQuery->orderBy('id')->get();
        $progressMap = DB::table('chapter_progress')
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('chapter_id');

        $resultSubjects = [];
        foreach ($subjects as $sub) {
            $chapters = DB::table('chapters')
                ->where('subject_id', $sub->id)
                ->where('is_active', true)
                ->orderBy('order_no')
                ->get();

            $completed = 0;
            $enrichedChapters = [];
            foreach ($chapters as $ch) {
                $prog = $progressMap->get($ch->id);
                $st = $prog?->status ?? 'not_started';
                if ($st === 'completed') {
                    $completed++;
                }
                $enrichedChapters[] = [
                    'id' => $ch->id,
                    'name' => $ch->name,
                    'order_no' => $ch->order_no,
                    'progress_status' => $st,
                    'is_mastered' => (bool) ($prog?->is_mastered ?? false),
                ];
            }

            $scheme = DB::table('mark_schemes')->where('subject_id', $sub->id)->first();
            $totalCh = count($chapters);

            $resultSubjects[] = [
                'id' => $sub->id,
                'name' => $sub->name,
                'is_fourth_subject' => (bool) $sub->is_fourth_subject,
                'progress_percent' => $totalCh > 0 ? round(($completed / $totalCh) * 100) : 0,
                'mark_scheme' => $scheme,
                'chapters' => $enrichedChapters,
            ];
        }

        return response()->json(['subjects' => $resultSubjects]);
    }

    public function getExams(): JsonResponse
    {
        $user = Auth::user();
        $exams = DB::table('student_exams')->where('user_id', $user->id)->orderBy('order_no')->get();

        $out = [];
        foreach ($exams as $ex) {
            $chapterIds = DB::table('exam_chapters')->where('student_exam_id', $ex->id)->pluck('chapter_id')->all();
            $verified = $ex->exam_system_id
                ? (bool) DB::table('exam_systems')->where('id', $ex->exam_system_id)->value('is_verified')
                : false;

            $out[] = [
                'id' => $ex->id,
                'name' => $ex->name,
                'exam_date' => $ex->exam_date,
                'order_no' => $ex->order_no,
                'chapter_ids' => $chapterIds,
                'school_verified' => $verified,
            ];
        }

        return response()->json(['exams' => $out]);
    }

    public function storeExams(Request $request): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'system_type' => ['nullable', 'in:two_exam,three_exam'],
            'school_id' => ['nullable', 'integer', 'exists:schools,id'],
            'exams' => ['required', 'array', 'min:1'],
            'exams.*.name' => ['required', 'string', 'max:100'],
            'exams.*.exam_date' => ['nullable', 'date'],
        ]);

        $examSystemId = null;
        if (! empty($validated['system_type']) && ! empty($validated['school_id'])) {
            $examSystemId = DB::table('exam_systems')->insertGetId([
                'school_id' => $validated['school_id'],
                'system_type' => $validated['system_type'],
                'academic_year' => 2026,
                'is_verified' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $createdIds = [];
        foreach ($validated['exams'] as $idx => $ex) {
            $createdIds[] = DB::table('student_exams')->insertGetId([
                'user_id' => $user->id,
                'exam_system_id' => $examSystemId,
                'name' => $ex['name'],
                'exam_date' => $ex['exam_date'] ?? null,
                'order_no' => $idx + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['exam_ids' => $createdIds], 201);
    }

    public function updateExam(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $exam = DB::table('student_exams')->where('id', $id)->where('user_id', $user->id)->first();
        if (! $exam) {
            return response()->json(['message' => 'পরীক্ষা পাওয়া যায়নি।'], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'exam_date' => ['nullable', 'date'],
        ]);

        DB::table('student_exams')->where('id', $id)->update([
            'name' => $validated['name'],
            'exam_date' => $validated['exam_date'] ?? null,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'পরীক্ষার তথ্য হালনাগাদ হয়েছে।']);
    }

    public function updateExamChapters(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $exam = DB::table('student_exams')->where('id', $id)->where('user_id', $user->id)->first();
        if (! $exam) {
            return response()->json(['message' => 'পরীক্ষা পাওয়া যায়নি।'], 404);
        }

        $validated = $request->validate([
            'chapter_ids' => ['present', 'array'],
            'chapter_ids.*' => ['integer', 'exists:chapters,id'],
        ]);

        DB::transaction(function () use ($id, $validated) {
            DB::table('exam_chapters')->where('student_exam_id', $id)->delete();
            foreach (array_unique($validated['chapter_ids']) as $chId) {
                DB::table('exam_chapters')->insert([
                    'student_exam_id' => $id,
                    'chapter_id' => $chId,
                ]);
            }
        });

        return response()->json(['message' => 'সিলেবাস সংরক্ষণ হয়েছে।']);
    }

    public function getChapter(int $id): JsonResponse
    {
        $user = Auth::user();
        $chapter = DB::table('chapters')
            ->join('subjects', 'subjects.id', '=', 'chapters.subject_id')
            ->where('chapters.id', $id)
            ->where('chapters.is_active', true)
            ->select('chapters.*', 'subjects.name as subject_name')
            ->first();

        if (! $chapter) {
            return response()->json(['message' => 'অধ্যায় পাওয়া যায়নি।'], 404);
        }

        $prog = DB::table('chapter_progress')->where('user_id', $user->id)->where('chapter_id', $id)->first();
        $attempts = DB::table('attempts')
            ->where('user_id', $user->id)
            ->where('chapter_id', $id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'id' => $chapter->id,
            'name' => $chapter->name,
            'subject_id' => $chapter->subject_id,
            'subject_name' => $chapter->subject_name,
            'progress_status' => $prog?->status ?? 'not_started',
            'is_mastered' => (bool) ($prog?->is_mastered ?? false),
            'attempts' => $attempts,
        ]);
    }

    public function updateChapterProgress(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'status' => ['required', 'in:not_started,in_progress,completed'],
        ]);

        $existing = DB::table('chapter_progress')->where('user_id', $user->id)->where('chapter_id', $id)->first();
        $status = $validated['status'];

        DB::table('chapter_progress')->updateOrInsert(
            ['user_id' => $user->id, 'chapter_id' => $id],
            [
                'status' => $status,
                'status_since' => ($existing && $existing->status === $status) ? $existing->status_since : now(),
                'completed_at' => $status === 'completed' ? ($existing?->completed_at ?? now()) : null,
                'updated_at' => now(),
                'created_at' => $existing?->created_at ?? now(),
            ]
        );

        return response()->json(['message' => 'অবস্থা হালনাগাদ হয়েছে।', 'status' => $status]);
    }
}
