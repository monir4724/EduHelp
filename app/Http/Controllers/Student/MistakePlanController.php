<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MistakePlanController extends Controller
{
    public function mistakes(Request $request): JsonResponse
    {
        $user = Auth::user();
        $status = $request->query('status');

        $query = DB::table('mistakes')
            ->join('chapters', 'chapters.id', '=', 'mistakes.chapter_id')
            ->join('subjects', 'subjects.id', '=', 'chapters.subject_id')
            ->leftJoin('concepts', 'concepts.id', '=', 'mistakes.concept_id')
            ->where('mistakes.user_id', $user->id)
            ->select(
                'mistakes.*',
                'chapters.name as chapter_name',
                'subjects.name as subject_name',
                'concepts.name as concept_name'
            )
            ->orderByDesc('mistakes.created_at');

        if ($status) {
            $query->where('mistakes.status', $status);
        }

        $list = $query->get()->map(function ($m) {
            $unlockAt = \Carbon\Carbon::parse($m->created_at)->addDays(2);
            $m->mastery_unlocked = now()->greaterThanOrEqualTo($unlockAt);
            $m->mastery_unlock_at = $unlockAt->toIso8601String();
            return $m;
        });

        return response()->json(['mistakes' => $list]);
    }

    public function plan(): JsonResponse
    {
        $user = Auth::user();
        $items = DB::table('study_plan_items')
            ->leftJoin('chapters', 'chapters.id', '=', 'study_plan_items.chapter_id')
            ->where('study_plan_items.user_id', $user->id)
            ->orderBy('study_plan_items.is_done')
            ->orderBy('study_plan_items.priority')
            ->select('study_plan_items.*', 'chapters.name as chapter_name')
            ->get();

        return response()->json(['items' => $items]);
    }

    public function updatePlan(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validate(['is_done' => ['required', 'boolean']]);

        $updated = DB::table('study_plan_items')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->update(['is_done' => $validated['is_done'], 'updated_at' => now()]);

        if (!$updated) {
            return response()->json(['message' => 'পরিকল্পনা পাওয়া যায়নি।'], 404);
        }

        return response()->json(['message' => 'হালনাগাদ হয়েছে।']);
    }

    public function notifications(): JsonResponse
    {
        $user = Auth::user();
        $items = DB::table('notifications')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $unread = DB::table('notifications')
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'notifications' => $items,
            'unread_count' => $unread,
        ]);
    }

    public function markNotificationRead(int $id): JsonResponse
    {
        $user = Auth::user();
        DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'পড়া হিসেবে চিহ্নিত হয়েছে।']);
    }
}
