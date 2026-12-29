<?php

namespace App\Http\Controllers\Jobs;

use App\Http\Controllers\Controller;
use App\Modules\Grading\EvaluationFinalizer;
use App\Modules\Grading\Grader;
use App\Support\DhakaTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class SchedulerController extends Controller
{
    public function autosubmit(): JsonResponse
    {
        $expired = DB::table('attempt_sections')
            ->where('status', 'in_progress')
            ->whereNotNull('deadline_at')
            ->where('deadline_at', '<', now())
            ->limit(25)
            ->get();

        $count = 0;
        foreach ($expired as $sec) {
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
            EvaluationFinalizer::checkAttempt($sec->attempt_id);
            $count++;
        }

        return response()->json(['autosubmitted' => $count]);
    }

    public function grade(Grader $grader): JsonResponse
    {
        // Re-queue jobs stuck in processing > 10 minutes
        DB::table('grading_jobs')
            ->where('status', 'processing')
            ->where('locked_at', '<', now()->subMinutes(10))
            ->update(['status' => 'pending', 'locked_at' => null, 'updated_at' => now()]);

        $driver = DB::getDriverName();
        $jobs = DB::transaction(function () use ($driver) {
            $q = DB::table('grading_jobs')->where('status', 'pending')->orderBy('id')->limit(5);
            if ($driver === 'pgsql') {
                $q->lock('for update skip locked');
            }
            $rows = $q->get();
            if ($rows->isNotEmpty()) {
                DB::table('grading_jobs')->whereIn('id', $rows->pluck('id'))->update([
                    'status' => 'processing',
                    'locked_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            return $rows;
        });

        $processed = 0;
        foreach ($jobs as $job) {
            try {
                $answer = DB::table('answers')->where('id', $job->answer_id)->first();
                $part = DB::table('parts')->where('id', $answer->part_id)->first();
                $qv = DB::table('question_versions')->where('id', $answer->question_version_id)->first();
                $criteria = DB::table('criteria')->where('part_id', $part->id)->orderBy('order_no')->get();

                $result = $grader->grade([
                    'question' => $qv->stem ?? '',
                    'stimulus' => $qv->stimulus,
                    'prompt' => $part->prompt,
                    'key_points' => $part->key_points,
                    'answer_text' => (string) $answer->answer_text,
                    'criteria' => $criteria->map(fn ($c) => ['id' => $c->id, 'description' => $c->description, 'max_score' => $c->max_score])->all(),
                    'image_urls' => [],
                ]);

                $totalScore = 0;
                $critResults = $result['criteria'] ?? [];
                foreach ($critResults as $cr) {
                    $totalScore += ((int) ($cr['score'] ?? 0)) > 0 ? 1 : 0;
                }

                DB::transaction(function () use ($job, $answer, $result, $critResults, $totalScore) {
                    $evalId = DB::table('evaluations')->insertGetId([
                        'answer_id' => $answer->id,
                        'grader_type' => 'ai',
                        'score' => $totalScore,
                        'raw_response' => json_encode($result, JSON_UNESCAPED_UNICODE),
                        'created_at' => now(),
                    ]);

                    foreach ($critResults as $cr) {
                        DB::table('criterion_results')->insert([
                            'evaluation_id' => $evalId,
                            'criterion_id' => (int) $cr['id'],
                            'score' => ((int) ($cr['score'] ?? 0)) > 0 ? 1 : 0,
                            'evidence' => $cr['evidence'] ?? null,
                            'missing' => $cr['missing'] ?? null,
                            'mistake_type' => $cr['mistake_type'] ?? null,
                        ]);
                    }

                    DB::table('answers')->where('id', $answer->id)->update([
                        'status' => 'graded',
                        'score' => $totalScore,
                        'updated_at' => now(),
                    ]);

                    DB::table('grading_jobs')->where('id', $job->id)->update([
                        'status' => 'done',
                        'updated_at' => now(),
                    ]);
                });

                EvaluationFinalizer::checkAttempt($answer->attempt_id);
                $processed++;
            } catch (Throwable $e) {
                $attempts = $job->attempts_count + 1;
                $failed = $attempts >= 5;
                DB::table('grading_jobs')->where('id', $job->id)->update([
                    'status' => $failed ? 'failed' : 'pending',
                    'attempts_count' => $attempts,
                    'locked_at' => null,
                    'error_message' => mb_substr($e->getMessage(), 0, 500),
                    'updated_at' => now(),
                ]);
                if ($failed) {
                    DB::table('answers')->where('id', $job->answer_id)->update(['status' => 'failed', 'updated_at' => now()]);
                }
            }
        }

        return response()->json(['processed' => $processed]);
    }

    public function remind(): JsonResponse
    {
        $today = DhakaTime::todayDate();
        $created = 0;

        $exams = DB::table('student_exams')->whereNotNull('exam_date')->get();
        foreach ($exams as $ex) {
            $days = DhakaTime::now()->startOfDay()->diffInDays(\Carbon\CarbonImmutable::parse($ex->exam_date, DhakaTime::TZ)->startOfDay(), false);
            if (in_array($days, [30, 15, 7, 1], true)) {
                $dedupe = "exam_rem:{$ex->user_id}:{$ex->id}:{$today}";
                $inserted = DB::table('notifications')->insertOrIgnore([
                    'user_id' => $ex->user_id,
                    'type' => 'exam_reminder',
                    'title' => "{$ex->name} পরীক্ষার {$days} দিন বাকি",
                    'body' => 'আপনার সিলেবাস ও বাকি অধ্যায়গুলো দেখে নিন।',
                    'target_url' => "/syllabus.html?exam={$ex->id}",
                    'dedupe_key' => $dedupe,
                    'created_at' => now(),
                ]);
                $created += $inserted;
            }
        }

        return response()->json(['reminders_created' => $created]);
    }
}
