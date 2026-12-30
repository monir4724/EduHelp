<?php

namespace App\Modules\Grading;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EvaluationFinalizer
{
    public static function checkAttempt(int $attemptId): void
    {
        $attempt = DB::table('attempts')->where('id', $attemptId)->first();
        if (! $attempt) {
            return;
        }

        $unsubmittedSections = DB::table('attempt_sections')
            ->where('attempt_id', $attemptId)
            ->where('status', '!=', 'submitted')
            ->count();

        if ($unsubmittedSections > 0) {
            return;
        }

        $pendingCount = DB::table('answers')
            ->where('attempt_id', $attemptId)
            ->whereNotIn('status', ['graded', 'finalized', 'appealed'])
            ->count();

        if ($pendingCount > 0) {
            return;
        }

        $totalScore = (float) DB::table('answers')
            ->where('attempt_id', $attemptId)
            ->sum('score');

        $totalMarks = (float) $attempt->total_marks;

        DB::table('attempts')->where('id', $attemptId)->update([
            'status' => 'graded',
            'score' => $totalScore,
            'updated_at' => now(),
        ]);

        // Update chapter mastery if completed >= 2 days ago and score >= 70%
        if ($totalMarks > 0 && ($totalScore / $totalMarks) >= 0.70 && $attempt->kind !== 'practice') {
            $progress = DB::table('chapter_progress')
                ->where('user_id', $attempt->user_id)
                ->where('chapter_id', $attempt->chapter_id)
                ->first();

            if ($progress && $progress->status === 'completed' && $progress->completed_at) {
                $daysSince = Carbon::parse($progress->completed_at)->diffInDays(now(), false);
                if ($daysSince >= 2) {
                    DB::table('chapter_progress')->where('id', $progress->id)->update([
                        'is_mastered' => true,
                        'mastered_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Notify student once
        $dedupeKey = "grade_done:{$attempt->user_id}:{$attemptId}";
        DB::table('notifications')->insertOrIgnore([
            'user_id' => $attempt->user_id,
            'type' => 'evaluation_ready',
            'title' => 'আপনার পরীক্ষার ফলাফল তৈরি হয়েছে',
            'body' => "প্রাপ্ত নম্বর: {$totalScore} / {$totalMarks}",
            'target_url' => "/result.html?id={$attemptId}",
            'chapter_id' => $attempt->chapter_id,
            'attempt_id' => $attemptId,
            'dedupe_key' => $dedupeKey,
            'created_at' => now(),
        ]);
    }
}
