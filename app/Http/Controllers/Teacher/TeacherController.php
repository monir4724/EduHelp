<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Modules\Grading\EvaluationFinalizer;
use App\Support\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function evaluations(Request $request): JsonResponse
    {
        $filter = $request->query('filter');
        $query = DB::table('answers')
            ->join('parts', 'parts.id', '=', 'answers.part_id')
            ->join('question_versions as qv', 'qv.id', '=', 'answers.question_version_id')
            ->join('questions as q', 'q.id', '=', 'qv.question_id')
            ->where('q.type', '!=', 'mcq')
            ->whereIn('answers.status', ['graded', 'appealed', 'finalized'])
            ->select(
                'answers.id as answer_id',
                'answers.attempt_id',
                'answers.answer_text',
                'answers.status',
                'answers.score',
                'parts.id as part_id',
                'parts.prompt',
                'qv.stimulus',
                'qv.stem'
            )
            ->orderByDesc('answers.updated_at');

        if ($filter === 'appealed') {
            $query->where('answers.status', 'appealed');
        } elseif ($filter === 'reviewed') {
            $query->where('answers.status', 'finalized');
        }

        $rows = $query->limit(50)->get();
        foreach ($rows as $row) {
            $latestEval = DB::table('evaluations')->where('answer_id', $row->answer_id)->orderByDesc('id')->first();
            $prevEval = DB::table('evaluations')->where('answer_id', $row->answer_id)->orderBy('id')->first();

            $row->ai_score = $latestEval?->score ?? $row->score;
            $row->previous_score = ($prevEval && $latestEval && $prevEval->id !== $latestEval->id) ? $prevEval->score : null;

            $criteria = DB::table('criteria')->where('part_id', $row->part_id)->orderBy('order_no')->get();
            $critScores = $latestEval
                ? DB::table('criterion_results')->where('evaluation_id', $latestEval->id)->pluck('score', 'criterion_id')
                : collect();

            foreach ($criteria as $c) {
                $c->score = $critScores->get($c->id, 0);
            }
            $row->criteria = $criteria;

            $row->images = DB::table('answer_images')->where('answer_id', $row->answer_id)->get()->map(fn ($im) => [
                'id' => $im->id,
                'signed_url' => Storage::disk($im->disk ?: 'local')->url($im->path),
            ]);
        }

        return response()->json(['evaluations' => $rows]);
    }

    public function overrideAnswer(Request $request, int $id): JsonResponse
    {
        $teacher = Auth::user();
        $answer = DB::table('answers')->where('id', $id)->first();
        if (!$answer) {
            return response()->json(['message' => 'উত্তর পাওয়া যায়নি।'], 404);
        }

        $validated = $request->validate([
            'criteria' => ['required', 'array'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $newScore = 0;
        foreach ($validated['criteria'] as $cScore) {
            $newScore += ((int) $cScore) > 0 ? 1 : 0;
        }

        DB::transaction(function () use ($teacher, $answer, $validated, $newScore) {
            $evalId = DB::table('evaluations')->insertGetId([
                'answer_id' => $answer->id,
                'grader_type' => 'teacher',
                'grader_id' => $teacher->id,
                'score' => $newScore,
                'reason' => $validated['reason'],
                'created_at' => now(),
            ]);

            foreach ($validated['criteria'] as $critId => $cScore) {
                DB::table('criterion_results')->insert([
                    'evaluation_id' => $evalId,
                    'criterion_id' => (int) $critId,
                    'score' => ((int) $cScore) > 0 ? 1 : 0,
                ]);
            }

            DB::table('answers')->where('id', $answer->id)->update([
                'score' => $newScore,
                'status' => 'finalized',
                'updated_at' => now(),
            ]);
        });

        EvaluationFinalizer::checkAttempt($answer->attempt_id);

        $attempt = DB::table('attempts')->where('id', $answer->attempt_id)->first();
        if ($attempt) {
            DB::table('notifications')->insert([
                'user_id' => $attempt->user_id,
                'type' => 'teacher_override',
                'title' => 'শিক্ষক আপনার উত্তরের নম্বর পর্যালোচনা করেছেন',
                'body' => "নতুন নম্বর: {$newScore} — {$validated['reason']}",
                'target_url' => "/result.html?id={$attempt->id}",
                'attempt_id' => $attempt->id,
                'created_at' => now(),
            ]);
        }

        AuditLogger::log($teacher->id, $teacher->name, 'teacher_override', 'answer', $id, ['new_score' => $newScore]);
        return response()->json(['message' => 'নম্বর সংশোধন হয়েছে।', 'score' => $newScore]);
    }

    public function appeals(): JsonResponse
    {
        $appeals = DB::table('appeals')
            ->join('answers', 'answers.id', '=', 'appeals.answer_id')
            ->where('appeals.status', 'appealed')
            ->select('appeals.*', 'answers.answer_text', 'answers.score as current_score')
            ->orderBy('appeals.created_at')
            ->get();

        return response()->json(['appeals' => $appeals]);
    }

    public function resolveAppeal(Request $request, int $id): JsonResponse
    {
        $teacher = Auth::user();
        $appeal = DB::table('appeals')->where('id', $id)->first();
        if (!$appeal) {
            return response()->json(['message' => 'আপত্তি পাওয়া যায়নি।'], 404);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:accepted,rejected'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($teacher, $appeal, $validated) {
            DB::table('appeals')->where('id', $appeal->id)->update([
                'status' => $validated['status'],
                'teacher_id' => $teacher->id,
                'resolution_reason' => $validated['reason'],
                'resolved_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('answers')->where('id', $appeal->answer_id)->update([
                'status' => 'finalized',
                'updated_at' => now(),
            ]);
        });

        $answer = DB::table('answers')->where('id', $appeal->answer_id)->first();
        if ($answer) {
            DB::table('notifications')->insert([
                'user_id' => $appeal->user_id,
                'type' => 'appeal_resolved',
                'title' => 'আপনার আপত্তি নিষ্পত্তি হয়েছে',
                'body' => $validated['reason'],
                'target_url' => "/result.html?id={$answer->attempt_id}",
                'attempt_id' => $answer->attempt_id,
                'created_at' => now(),
            ]);
        }

        AuditLogger::log($teacher->id, $teacher->name, 'resolve_appeal', 'appeal', $id, $validated);
        return response()->json(['message' => 'আপত্তি নিষ্পত্তি হয়েছে।']);
    }
}
