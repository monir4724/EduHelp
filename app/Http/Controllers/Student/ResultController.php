<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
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
            return response()->json(['message' => 'ফলাফল পাওয়া যায়নি।'], 404);
        }

        $aqs = DB::table('attempt_questions')
            ->join('question_versions as qv', 'qv.id', '=', 'attempt_questions.question_version_id')
            ->join('questions as q', 'q.id', '=', 'attempt_questions.question_id')
            ->where('attempt_questions.attempt_id', $id)
            ->orderBy('attempt_questions.id')
            ->select('q.id as question_id', 'q.type', 'qv.id as version_id', 'qv.stimulus', 'qv.stem', 'qv.model_answer')
            ->get();

        $answersMap = DB::table('answers')->where('attempt_id', $id)->get()->keyBy('part_id');
        $hasPending = false;
        $totalScore = 0.0;
        $questionsOut = [];

        foreach ($aqs as $aq) {
            $retriesUsed = DB::table('attempt_questions')
                ->join('attempts', 'attempts.id', '=', 'attempt_questions.attempt_id')
                ->where('attempts.user_id', $user->id)
                ->where('attempts.kind', 'retry')
                ->where('attempt_questions.question_id', $aq->question_id)
                ->count();

            $isClosed = DB::table('question_closures')
                ->where('user_id', $user->id)
                ->where('question_id', $aq->question_id)
                ->exists();

            $daysOld = $attempt->submitted_at ? now()->diffInDays($attempt->submitted_at) : 0;
            $modelUnlocked = $isClosed || $retriesUsed >= 2 || $daysOld >= 7;

            $parts = DB::table('parts')->where('question_version_id', $aq->version_id)->orderBy('order_no')->get();
            $partsOut = [];
            $gradedByAi = false;
            $needsReview = false;

            foreach ($parts as $part) {
                $ans = $answersMap->get($part->id);
                $status = $ans?->status ?? 'graded';
                if (in_array($status, ['queued', 'grading'], true)) {
                    $hasPending = true;
                }
                $score = (float) ($ans?->score ?? 0);
                $totalScore += $score;

                $eval = $ans
                    ? DB::table('evaluations')->where('answer_id', $ans->id)->orderByDesc('id')->first()
                    : null;

                if ($eval && $eval->grader_type === 'ai') {
                    $gradedByAi = true;
                }
                if ($eval && $eval->needs_review) {
                    $needsReview = true;
                }

                $critResults = $eval
                    ? DB::table('criterion_results')
                        ->join('criteria', 'criteria.id', '=', 'criterion_results.criterion_id')
                        ->where('criterion_results.evaluation_id', $eval->id)
                        ->select('criteria.description', 'criteria.max_score', 'criterion_results.score', 'criterion_results.evidence', 'criterion_results.missing')
                        ->get()
                    : [];

                $appeal = $ans ? DB::table('appeals')->where('answer_id', $ans->id)->first() : null;
                $raw = $eval && $eval->raw_response ? json_decode($eval->raw_response, true) : [];

                $partsOut[] = [
                    'answer_id' => $ans?->id,
                    'label' => $part->label,
                    'prompt' => $part->prompt,
                    'marks' => $part->marks,
                    'status' => $status,
                    'score' => $score,
                    'student_answer' => $ans?->answer_text,
                    'criteria' => $critResults,
                    'feedback' => [
                        'good' => $raw['good'] ?? null,
                        'improve' => $raw['improve'] ?? null,
                    ],
                    'appeal' => $appeal,
                    'can_appeal' => $ans && !$appeal && $aq->type !== 'mcq' && $daysOld <= 7 && in_array($status, ['graded', 'finalized'], true),
                    'model_answer' => $modelUnlocked ? $aq->model_answer : null,
                ];
            }

            $questionsOut[] = [
                'id' => $aq->question_id,
                'type' => $aq->type,
                'stimulus' => $aq->stimulus,
                'stem' => $aq->stem,
                'graded_by' => $gradedByAi ? 'ai' : 'system',
                'needs_review' => $needsReview,
                'can_retry' => !$modelUnlocked && $retriesUsed < 2 && $aq->type !== 'mcq',
                'retries_left' => max(0, 2 - $retriesUsed),
                'can_close_for_model' => !$modelUnlocked && $aq->type !== 'mcq',
                'parts' => $partsOut,
            ];
        }

        return response()->json([
            'attempt_id' => $attempt->id,
            'chapter_id' => $attempt->chapter_id,
            'chapter_name' => $attempt->chapter_name,
            'kind' => $attempt->kind,
            'score' => $totalScore,
            'total_marks' => $attempt->total_marks,
            'submitted_at' => $attempt->submitted_at,
            'is_partial' => $hasPending,
            'has_pending_grading' => $hasPending,
            'questions' => $questionsOut,
        ]);
    }

    public function closeQuestion(int $id): JsonResponse
    {
        $user = Auth::user();
        DB::table('question_closures')->insertOrIgnore([
            'user_id' => $user->id,
            'question_id' => $id,
            'reason' => 'user_viewed_model',
            'created_at' => now(),
        ]);

        return response()->json(['message' => 'মডেল উত্তর উন্মুক্ত হয়েছে।']);
    }

    public function appealAnswer(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $answer = DB::table('answers')
            ->join('attempts', 'attempts.id', '=', 'answers.attempt_id')
            ->where('answers.id', $id)
            ->where('attempts.user_id', $user->id)
            ->select('answers.*')
            ->first();

        if (!$answer) {
            return response()->json(['message' => 'উত্তর পাওয়া যায়নি।'], 404);
        }

        if ($answer->submitted_at && now()->diffInDays($answer->submitted_at) > 7) {
            return response()->json(['message' => 'ফল পাওয়ার ৭ দিনের মধ্যে আপত্তি জানাতে হয়।'], 422);
        }

        $exists = DB::table('appeals')->where('answer_id', $id)->exists();
        if ($exists) {
            return response()->json(['message' => 'এই উত্তরে আগেই আপত্তি জানানো হয়েছে।'], 409);
        }

        $validated = $request->validate(['reason' => ['required', 'string', 'max:1000']]);

        DB::transaction(function () use ($id, $user, $answer, $validated) {
            DB::table('appeals')->insert([
                'answer_id' => $id,
                'user_id' => $user->id,
                'reason' => $validated['reason'],
                'status' => 'appealed',
                'previous_score' => $answer->score,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('answers')->where('id', $id)->update(['status' => 'appealed', 'updated_at' => now()]);
        });

        return response()->json(['message' => 'আপনার আপত্তি জমা হয়েছে।'], 201);
    }
}
