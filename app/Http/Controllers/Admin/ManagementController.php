<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManagementController extends Controller
{
    public function stats(): JsonResponse
    {
        return response()->json([
            'users_count' => DB::table('users')->whereNull('deleted_at')->count(),
            'attempts_count' => DB::table('attempts')->count(),
            'pending_evaluations_count' => DB::table('grading_jobs')->whereIn('status', ['pending', 'processing'])->count(),
            'failed_evaluations_count' => DB::table('grading_jobs')->where('status', 'failed')->count(),
            'draft_questions_count' => DB::table('question_versions')->where('status', 'draft')->count(),
        ]);
    }

    public function rules(): JsonResponse
    {
        $limit = (int) (DB::table('settings')->where('key', 'daily_creative_limit')->value('value') ?? 3);
        $blueprints = DB::table('test_blueprints')
            ->join('subjects', 'subjects.id', '=', 'test_blueprints.subject_id')
            ->select('test_blueprints.*', 'subjects.name as subject_name')
            ->get();
        $schemes = DB::table('mark_schemes')
            ->join('subjects', 'subjects.id', '=', 'mark_schemes.subject_id')
            ->select('mark_schemes.*', 'subjects.name as subject_name')
            ->get();

        return response()->json([
            'settings' => ['daily_creative_limit' => $limit],
            'blueprints' => $blueprints,
            'mark_schemes' => $schemes,
        ]);
    }

    public function updateBlueprint(Request $request, int $subject): JsonResponse
    {
        $validated = $request->validate([
            'mcq_count' => ['required', 'integer', 'min:0'],
            'short_count' => ['required', 'integer', 'min:0'],
            'creative_count' => ['required', 'integer', 'min:0'],
        ]);

        DB::table('test_blueprints')->updateOrInsert(
            ['subject_id' => $subject],
            array_merge($validated, ['updated_at' => now(), 'created_at' => now()])
        );

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'update_blueprint', 'subject', $subject, $validated);
        return response()->json(['message' => 'Blueprint হালনাগাদ হয়েছে।']);
    }

    public function updateMarkScheme(Request $request, int $subject): JsonResponse
    {
        $validated = $request->validate([
            'creative' => ['required', 'integer', 'min:0'],
            'short' => ['required', 'integer', 'min:0'],
            'mcq' => ['required', 'integer', 'min:0'],
            'practical' => ['required', 'integer', 'min:0'],
        ]);

        DB::table('mark_schemes')->updateOrInsert(
            ['subject_id' => $subject],
            array_merge($validated, ['updated_at' => now(), 'created_at' => now()])
        );

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'update_mark_scheme', 'subject', $subject, $validated);
        return response()->json(['message' => 'নম্বর বণ্টন হালনাগাদ হয়েছে।']);
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate(['daily_creative_limit' => ['required', 'integer', 'between:1,20']]);
        DB::table('settings')->updateOrInsert(
            ['key' => 'daily_creative_limit'],
            ['value' => (string) $validated['daily_creative_limit'], 'updated_at' => now(), 'created_at' => now()]
        );

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'update_daily_limit', 'settings', null, $validated);
        return response()->json(['message' => 'সেটিংস সংরক্ষণ হয়েছে।']);
    }

    public function evaluations(Request $request): JsonResponse
    {
        $status = $request->query('status');
        $query = DB::table('grading_jobs')->orderByDesc('updated_at');
        if ($status) {
            $query->where('status', $status);
        }
        return response()->json(['evaluations' => $query->limit(100)->get()]);
    }

    public function regradeAnswer(int $id): JsonResponse
    {
        $job = DB::table('grading_jobs')->where('answer_id', $id)->first();
        if (!$job || $job->status !== 'failed') {
            return response()->json(['message' => 'শুধু ব্যর্থ মূল্যায়ন আবার চালানো যায়।'], 422);
        }

        DB::table('grading_jobs')->where('id', $job->id)->update([
            'status' => 'pending',
            'attempts_count' => 0,
            'error_message' => null,
            'updated_at' => now(),
        ]);
        DB::table('answers')->where('id', $id)->update(['status' => 'queued', 'updated_at' => now()]);

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'regrade_answer', 'answer', $id);
        return response()->json(['message' => 'পুনরায় মূল্যায়নের জন্য পাঠানো হয়েছে।']);
    }

    public function schools(): JsonResponse
    {
        $schools = DB::table('schools')->whereNull('merged_into_id')->orderBy('name')->get();
        $systems = DB::table('exam_systems')->get()->groupBy('school_id');

        foreach ($schools as $s) {
            $s->exam_systems = ($systems->get($s->id) ?? collect())->values();
        }

        return response()->json(['schools' => $schools]);
    }

    public function mergeSchool(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate(['target_school_id' => ['required', 'integer', 'exists:schools,id', "different:{$id}"]]);
        $targetId = (int) $validated['target_school_id'];

        DB::transaction(function () use ($id, $targetId) {
            DB::table('student_profiles')->where('school_id', $id)->update(['school_id' => $targetId]);
            DB::table('exam_systems')->where('school_id', $id)->update(['school_id' => $targetId]);
            DB::table('schools')->where('id', $id)->update(['merged_into_id' => $targetId, 'updated_at' => now()]);
        });

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'merge_school', 'school', $id, ['target_school_id' => $targetId]);
        return response()->json(['message' => 'স্কুল একত্র করা হয়েছে।']);
    }

    public function verifyExamSystem(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate(['is_verified' => ['required', 'boolean']]);
        DB::table('exam_systems')->where('id', $id)->update([
            'is_verified' => $validated['is_verified'],
            'updated_at' => now(),
        ]);

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'verify_exam_system', 'exam_system', $id, $validated);
        return response()->json(['message' => 'কাঠামো যাচাই হালনাগাদ হয়েছে।']);
    }

    public function users(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $query = User::withTrashed()->orderByDesc('id');
        if ($q !== '') {
            $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }
        return response()->json(['users' => $query->limit(100)->get()]);
    }

    public function updateUser(Request $request, int $id): JsonResponse
    {
        $user = User::withTrashed()->findOrFail($id);
        if ($user->is_system) {
            return response()->json(['message' => 'System user পরিবর্তন করা যাবে না।'], 403);
        }

        $validated = $request->validate([
            'role' => ['sometimes', 'in:student,teacher'],
            'is_disabled' => ['sometimes', 'boolean'],
        ]);

        if (isset($validated['role'])) {
            $user->role = $validated['role'];
            $user->save();
        }
        if (array_key_exists('is_disabled', $validated)) {
            if ($validated['is_disabled']) {
                $user->delete();
            } else {
                $user->restore();
            }
        }

        $admin = Auth::guard('admin')->user();
        AuditLogger::log($admin->id, $admin->name, 'update_user', 'user', $id, $validated);
        return response()->json(['message' => 'ব্যবহারকারী হালনাগাদ হয়েছে।']);
    }

    public function logs(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $query = DB::table('audit_logs')->orderByDesc('id');
        if ($q !== '') {
            $query->where('action', 'like', "%{$q}%");
        }
        return response()->json(['logs' => $query->limit(150)->get()]);
    }
}
