<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = DB::table('questions')
            ->join('question_versions as qv', 'qv.question_id', '=', 'questions.id')
            ->select(
                'questions.id',
                'questions.chapter_id',
                'questions.type',
                'questions.is_active',
                'qv.id as version_id',
                'qv.version_number',
                'qv.status',
                'qv.stimulus',
                'qv.stem',
                'qv.marks',
                'qv.model_answer',
                'qv.concept_id'
            )
            ->orderByDesc('questions.id')
            ->orderByDesc('qv.version_number');

        if ($request->filled('status')) {
            $query->where('qv.status', $request->query('status'));
        }
        if ($request->filled('type')) {
            $query->where('questions.type', $request->query('type'));
        }
        if ($request->filled('q')) {
            $term = '%' . $request->query('q') . '%';
            $query->where(fn ($q) => $q->where('qv.stem', 'like', $term)->orWhere('qv.stimulus', 'like', $term));
        }

        $rows = $query->get()->unique('id')->values();
        return response()->json(['questions' => $rows]);
    }

    public function show(int $id): JsonResponse
    {
        $q = DB::table('questions')->where('id', $id)->first();
        if (!$q) {
            return response()->json(['message' => 'প্রশ্ন পাওয়া যায়নি।'], 404);
        }
        $versions = DB::table('question_versions')->where('question_id', $id)->orderByDesc('version_number')->get();
        return response()->json(['question' => $q, 'versions' => $versions]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:mcq,short,creative,writing'],
            'chapter_id' => ['required', 'integer', 'exists:chapters,id'],
            'concept_id' => ['nullable', 'integer', 'exists:concepts,id'],
            'stem' => ['nullable', 'string'],
            'stimulus' => ['nullable', 'string'],
            'marks' => ['required', 'integer', 'min:1'],
            'model_answer' => ['nullable', 'string'],
            'options' => ['nullable', 'array'],
        ]);

        $admin = Auth::guard('admin')->user();

        $ids = DB::transaction(function () use ($validated) {
            $qId = DB::table('questions')->insertGetId([
                'chapter_id' => $validated['chapter_id'],
                'type' => $validated['type'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $vId = DB::table('question_versions')->insertGetId([
                'question_id' => $qId,
                'version_number' => 1,
                'status' => 'draft',
                'stem' => $validated['stem'] ?? null,
                'stimulus' => $validated['stimulus'] ?? null,
                'marks' => $validated['marks'],
                'model_answer' => $validated['model_answer'] ?? null,
                'concept_id' => $validated['concept_id'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $partId = DB::table('parts')->insertGetId([
                'question_version_id' => $vId,
                'prompt' => $validated['stem'] ?? 'উত্তর লিখুন',
                'marks' => $validated['marks'],
                'order_no' => 1,
            ]);

            if ($validated['type'] === 'mcq' && !empty($validated['options'])) {
                foreach ($validated['options'] as $idx => $opt) {
                    if (trim((string) ($opt['text'] ?? '')) === '') {
                        continue;
                    }
                    DB::table('mcq_options')->insert([
                        'part_id' => $partId,
                        'text' => $opt['text'],
                        'is_correct' => (bool) ($opt['is_correct'] ?? false),
                        'order_no' => $idx + 1,
                    ]);
                }
            } elseif ($validated['type'] !== 'mcq') {
                for ($i = 1; $i <= (int) $validated['marks']; $i++) {
                    DB::table('criteria')->insert([
                        'part_id' => $partId,
                        'description' => "মানদণ্ড {$i}",
                        'max_score' => 1,
                        'concept_id' => $validated['concept_id'] ?? null,
                        'order_no' => $i,
                    ]);
                }
            }

            return ['question_id' => $qId, 'version_id' => $vId];
        });

        AuditLogger::log($admin->id, $admin->name, 'create_question', 'question', $ids['question_id']);
        return response()->json($ids, 201);
    }

    public function updateVersion(Request $request, int $id): JsonResponse
    {
        $version = DB::table('question_versions')->where('id', $id)->first();
        if (!$version || $version->status !== 'draft') {
            return response()->json(['message' => 'শুধু খসড়া (Draft) ভার্সন সম্পাদনা করা যায়।'], 422);
        }

        $validated = $request->validate([
            'concept_id' => ['nullable', 'integer', 'exists:concepts,id'],
            'stem' => ['nullable', 'string'],
            'stimulus' => ['nullable', 'string'],
            'marks' => ['sometimes', 'integer', 'min:1'],
            'model_answer' => ['nullable', 'string'],
            'options' => ['nullable', 'array'],
        ]);

        DB::table('question_versions')->where('id', $id)->update([
            'concept_id' => $validated['concept_id'] ?? $version->concept_id,
            'stem' => $validated['stem'] ?? $version->stem,
            'stimulus' => $validated['stimulus'] ?? $version->stimulus,
            'marks' => $validated['marks'] ?? $version->marks,
            'model_answer' => $validated['model_answer'] ?? $version->model_answer,
            'updated_at' => now(),
        ]);

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'update_question_version', 'question_version', $id);

        return response()->json(['message' => 'খসড়া হালনাগাদ হয়েছে।']);
    }

    public function createVersion(Request $request, int $id): JsonResponse
    {
        $maxVer = (int) DB::table('question_versions')->where('question_id', $id)->max('version_number');
        $vId = DB::table('question_versions')->insertGetId([
            'question_id' => $id,
            'version_number' => $maxVer + 1,
            'status' => 'draft',
            'stem' => $request->input('stem'),
            'stimulus' => $request->input('stimulus'),
            'marks' => $request->input('marks', 1),
            'model_answer' => $request->input('model_answer'),
            'concept_id' => $request->input('concept_id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'create_question_version', 'question_version', $vId);

        return response()->json(['version_id' => $vId], 201);
    }

    public function publishVersion(int $id): JsonResponse
    {
        $version = DB::table('question_versions')->where('id', $id)->first();
        if (!$version) {
            return response()->json(['message' => 'ভার্সন পাওয়া যায়নি।'], 404);
        }

        if (!$version->concept_id) {
            return response()->json(['message' => 'Publish করতে কনসেপ্ট ট্যাগ আবশ্যিক।'], 422);
        }

        $question = DB::table('questions')->where('id', $version->question_id)->first();
        $parts = DB::table('parts')->where('question_version_id', $id)->get();

        if ($question->type === 'mcq') {
            $correctCount = DB::table('mcq_options')
                ->whereIn('part_id', $parts->pluck('id'))
                ->where('is_correct', true)
                ->count();
            if ($correctCount !== 1) {
                return response()->json(['message' => 'MCQ-তে ঠিক ১টি সঠিক বিকল্প থাকতে হবে।'], 422);
            }
        } else {
            $criteriaSum = (int) DB::table('criteria')
                ->whereIn('part_id', $parts->pluck('id'))
                ->sum('max_score');
            if ($criteriaSum !== (int) $version->marks) {
                return response()->json(['message' => 'Criteria নম্বরের যোগফল ও মোট নম্বর সমান হতে হবে।'], 422);
            }
        }

        DB::table('question_versions')->where('id', $id)->update([
            'status' => 'published',
            'published_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'publish_question_version', 'question_version', $id);

        return response()->json(['message' => 'প্রশ্ন প্রকাশিত হয়েছে।']);
    }

    public function toggleActive(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate(['is_active' => ['required', 'boolean']]);
        DB::table('questions')->where('id', $id)->update([
            'is_active' => $validated['is_active'],
            'updated_at' => now(),
        ]);

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'toggle_question_active', 'question', $id, $validated);

        return response()->json(['message' => 'অবস্থা হালনাগাদ হয়েছে।']);
    }
}
