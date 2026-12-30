<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\DhakaTime;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $profile = DB::table('student_profiles')->where('user_id', $user->id)->first();

        $subjectsQuery = DB::table('subjects')->where('is_active', true);
        if ($profile) {
            $subjectsQuery->where('class_level', $profile->class_level)->where('medium', $profile->medium);
            if ($profile->stream) {
                $subjectsQuery->where(fn ($q) => $q->whereNull('stream')->orWhere('stream', $profile->stream));
            }
        }
        $subjects = $subjectsQuery->get();
        $progressMap = DB::table('chapter_progress')->where('user_id', $user->id)->get()->keyBy('chapter_id');

        $totalChapters = 0;
        $completedChapters = 0;
        $subjectSummaries = [];
        $subjectScores = [];

        foreach ($subjects as $sub) {
            $chapters = DB::table('chapters')->where('subject_id', $sub->id)->where('is_active', true)->get();
            $subTotal = count($chapters);
            $subDone = 0;
            $subMastered = 0;
            $subInProgress = 0;
            foreach ($chapters as $ch) {
                $p = $progressMap->get($ch->id);
                if ($p?->status === 'completed') {
                    $subDone++;
                }
                if ($p?->status === 'in_progress') {
                    $subInProgress++;
                }
                if ($p?->is_mastered) {
                    $subMastered++;
                }
            }
            $totalChapters += $subTotal;
            $completedChapters += $subDone;

            $pct = $subTotal > 0 ? round(($subDone / $subTotal) * 100) : 0;
            $subjectSummaries[] = [
                'id' => $sub->id,
                'name' => $sub->name,
                'completed_count' => $subDone,
                'in_progress_count' => $subInProgress,
                'total_count' => $subTotal,
                'mastered_count' => $subMastered,
                'progress_percent' => $pct,
            ];

            $avgScore = DB::table('attempts')
                ->join('chapters', 'chapters.id', '=', 'attempts.chapter_id')
                ->where('attempts.user_id', $user->id)
                ->where('chapters.subject_id', $sub->id)
                ->where('attempts.kind', 'official')
                ->where('attempts.total_marks', '>', 0)
                ->selectRaw('AVG((attempts.score / attempts.total_marks) * 100) as avg_pct')
                ->value('avg_pct');

            if ($avgScore !== null) {
                $subjectScores[] = ['label' => $sub->name, 'percent' => round((float) $avgScore)];
            }
        }

        // Daily creative limit
        $limit = (int) (DB::table('settings')->where('key', 'daily_creative_limit')->value('value') ?? 3);
        $usedToday = DB::table('creative_usage')
            ->where('user_id', $user->id)
            ->where('usage_date', DhakaTime::todayDate())
            ->whereIn('status', ['reserved', 'consumed'])
            ->count();

        // Upcoming exams
        $exams = DB::table('student_exams')->where('user_id', $user->id)->whereNotNull('exam_date')->orderBy('exam_date')->get();
        $upcoming = [];
        foreach ($exams as $ex) {
            $chIds = DB::table('exam_chapters')->where('student_exam_id', $ex->id)->pluck('chapter_id');
            $remCount = $chIds->filter(fn ($cid) => ($progressMap->get($cid)?->status ?? 'not_started') !== 'completed')->count();
            $lagging = collect($subjectSummaries)->sortBy('progress_percent')->first();
            $upcoming[] = [
                'id' => $ex->id,
                'name' => $ex->name,
                'exam_date' => $ex->exam_date,
                'remaining_chapters_count' => $remCount,
                'lagging_subject' => $lagging['name'] ?? null,
            ];
        }

        // Latest result
        $latestAttempt = DB::table('attempts')
            ->join('chapters', 'chapters.id', '=', 'attempts.chapter_id')
            ->where('attempts.user_id', $user->id)
            ->whereIn('attempts.status', ['submitted', 'graded', 'finalized'])
            ->orderByDesc('attempts.submitted_at')
            ->select('attempts.*', 'chapters.name as chapter_name')
            ->first();

        $todayTasks = DB::table('study_plan_items')
            ->leftJoin('chapters', 'chapters.id', '=', 'study_plan_items.chapter_id')
            ->where('study_plan_items.user_id', $user->id)
            ->where('study_plan_items.is_done', false)
            ->orderBy('study_plan_items.priority')
            ->limit(4)
            ->select('study_plan_items.*', 'chapters.name as chapter_name')
            ->get();

        $activeMistakes = DB::table('mistakes')
            ->where('user_id', $user->id)
            ->whereIn('status', ['new', 'practicing', 'repeated'])
            ->count();

        $weeklyActual = array_fill(0, 7, 0.0);
        $weeklyLabels = [];
        $today = DhakaTime::now();
        for ($dayIndex = 6; $dayIndex >= 0; $dayIndex--) {
            $date = $today->subDays($dayIndex);
            $weeklyLabels[] = $date->format('D');
        }

        $studySections = DB::table('attempt_sections')
            ->join('attempts', 'attempts.id', '=', 'attempt_sections.attempt_id')
            ->where('attempts.user_id', $user->id)
            ->where('attempt_sections.status', 'submitted')
            ->whereNotNull('attempt_sections.started_at')
            ->whereNotNull('attempt_sections.submitted_at')
            ->select('attempt_sections.started_at', 'attempt_sections.submitted_at')
            ->get();

        foreach ($studySections as $section) {
            $started = CarbonImmutable::parse($section->started_at, DhakaTime::TZ);
            $submitted = CarbonImmutable::parse($section->submitted_at, DhakaTime::TZ);
            $minutes = max(0, min(240, $started->diffInMinutes($submitted)));
            $age = $today->startOfDay()->diffInDays($submitted->startOfDay());
            if ($age >= 0 && $age < 7) {
                $weeklyActual[6 - $age] += $minutes / 60;
            }
        }

        $weeklyActual = array_map(fn (float $hours): float => round($hours, 2), $weeklyActual);
        $monthlyActual = [0.0, 0.0, 0.0, 0.0];
        foreach ($studySections as $section) {
            $submitted = CarbonImmutable::parse($section->submitted_at, DhakaTime::TZ);
            $started = CarbonImmutable::parse($section->started_at, DhakaTime::TZ);
            $minutes = max(0, min(240, $started->diffInMinutes($submitted)));
            $age = $today->startOfDay()->diffInDays($submitted->startOfDay());
            if ($age >= 0 && $age < 28) {
                $weekIndex = intdiv((27 - $age), 7);
                $monthlyActual[$weekIndex] += $minutes / 60;
            }
        }
        $monthlyActual = array_map(fn (float $hours): float => round($hours, 2), $monthlyActual);

        return response()->json([
            'overall_progress_percent' => $totalChapters > 0 ? round(($completedChapters / $totalChapters) * 100) : 0,
            'completed_chapters_count' => $completedChapters,
            'total_chapters_count' => $totalChapters,
            'subjects' => $subjectSummaries,
            'subject_scores' => $subjectScores,
            'upcoming_exams' => $upcoming,
            'today_tasks' => $todayTasks,
            'study_consistency' => [
                'weekly' => [
                    'labels' => $weeklyLabels,
                    'actual' => $weeklyActual,
                    'target' => array_fill(0, 7, 2.5),
                ],
                'monthly' => [
                    'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    'actual' => $monthlyActual,
                    'target' => array_fill(0, 4, 17.5),
                ],
            ],
            'daily_creative_limit' => [
                'limit' => $limit,
                'used' => $usedToday,
                'remaining' => max(0, $limit - $usedToday),
            ],
            'latest_result' => $latestAttempt ? [
                'attempt_id' => $latestAttempt->id,
                'chapter_name' => $latestAttempt->chapter_name,
                'status' => $latestAttempt->status,
                'advice' => "প্রাপ্ত নম্বর: {$latestAttempt->score} / {$latestAttempt->total_marks}",
            ] : null,
            'mistakes_summary' => [
                'active_count' => $activeMistakes,
            ],
        ]);
    }
}
