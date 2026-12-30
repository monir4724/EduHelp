<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Grading\AiGrader;
use App\Modules\Grading\EvaluationFinalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class GradingPipelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_fallback_rejects_long_irrelevant_answer(): void
    {
        Config::set('services.ai.url', null);
        Config::set('services.ai.key', null);

        $grader = new AiGrader;
        $result = $grader->grade([
            'question' => 'সালোকসংশ্লেষণ কাকে বলে?',
            'stimulus' => null,
            'prompt' => 'সালোকসংশ্লেষণের সংজ্ঞা লেখো।',
            'key_points' => 'সূর্যালোক, ক্লোরোফিল, কার্বন ডাই-অক্সাইড, শর্করা খাদ্য',
            'answer_text' => 'আমি গতকাল বাজারে গিয়েছিলাম এবং অনেক আম ও কাঁঠাল কিনে বাড়ি ফিরে এলাম তারপর ঘুমিয়ে পড়লাম।',
            'criteria' => [
                ['id' => 1, 'description' => 'সূর্যালোক ও ক্লোরোফিলের ভূমিকা উল্লেখ করেছে', 'max_score' => 1],
                ['id' => 2, 'description' => 'শর্করা জাতীয় খাদ্য উৎপাদনের কথা লিখেছে', 'max_score' => 1],
            ],
            'image_urls' => [],
        ]);

        $this->assertSame(0, $result['criteria'][0]['score']);
        $this->assertSame(0, $result['criteria'][1]['score']);
        $this->assertNotEmpty($result['criteria'][0]['missing']);
    }

    public function test_local_fallback_passes_answer_matching_key_points(): void
    {
        Config::set('services.ai.url', null);
        Config::set('services.ai.key', null);

        $grader = new AiGrader;
        $result = $grader->grade([
            'question' => 'সালোকসংশ্লেষণ কাকে বলে?',
            'stimulus' => null,
            'prompt' => 'সালোকসংশ্লেষণের সংজ্ঞা লেখো।',
            'key_points' => 'সূর্যালোক ও ক্লোরোফিল; শর্করা খাদ্য উৎপাদন',
            'answer_text' => 'উদ্ভিদ সূর্যালোক ও ক্লোরোফিলের সাহায্যে শর্করা খাদ্য উৎপাদন করে।',
            'criteria' => [
                ['id' => 10, 'description' => 'সূর্যালোক ও ক্লোরোফিল উল্লেখ করেছে', 'max_score' => 1],
                ['id' => 11, 'description' => 'শর্করা খাদ্য উৎপাদনের কথা লিখেছে', 'max_score' => 1],
            ],
            'image_urls' => [],
        ]);

        $this->assertSame(1, $result['criteria'][0]['score']);
        $this->assertNull($result['criteria'][0]['mistake_type']);
        $this->assertSame(1, $result['criteria'][1]['score']);
        $this->assertNotEmpty($result['criteria'][0]['evidence']);
    }

    public function test_production_throws_when_ai_api_is_not_configured(): void
    {
        Config::set('services.ai.url', null);
        Config::set('services.ai.key', null);

        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $grader = new AiGrader;
            $this->expectException(RuntimeException::class);
            $grader->grade([
                'question' => 'Test',
                'stimulus' => null,
                'prompt' => null,
                'key_points' => null,
                'answer_text' => 'Some answer text',
                'criteria' => [
                    ['id' => 1, 'description' => 'Correct concept', 'max_score' => 1],
                ],
                'image_urls' => [],
            ]);
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_ai_grader_sends_image_urls_and_normalizes_response(): void
    {
        Config::set('services.ai.url', 'https://api.example.com/v1/chat/completions');
        Config::set('services.ai.key', 'test-key');
        Config::set('services.ai.model', 'gpt-4o-mini');

        Http::fake([
            'https://api.example.com/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'criteria' => [
                                ['id' => 1, 'score' => 5, 'evidence' => 'Good', 'missing' => '', 'mistake_type' => 'invalid'],
                            ],
                            'good' => 'Well explained',
                            'improve' => 'Add example',
                        ]),
                    ],
                ]],
            ]),
        ]);

        $grader = new AiGrader;
        $result = $grader->grade([
            'question' => 'Explain diagram',
            'stimulus' => null,
            'prompt' => null,
            'key_points' => 'cell wall',
            'answer_text' => 'See attached image',
            'criteria' => [
                ['id' => 1, 'description' => 'Identifies cell wall', 'max_score' => 1],
                ['id' => 2, 'description' => 'Explains function', 'max_score' => 1],
            ],
            'image_urls' => ['https://cdn.example.com/ans1.jpg'],
        ]);

        Http::assertSent(function ($request) {
            $content = $request['messages'][1]['content'] ?? null;

            return is_array($content)
                && ($content[0]['type'] ?? null) === 'text'
                && ($content[1]['type'] ?? null) === 'image_url'
                && ($content[1]['image_url']['url'] ?? null) === 'https://cdn.example.com/ans1.jpg';
        });

        // Score clamped to 1, mistake_type cleared on pass
        $this->assertSame(1, $result['criteria'][0]['score']);
        $this->assertNull($result['criteria'][0]['mistake_type']);

        // Missing criterion from AI response filled safely with score 0
        $this->assertSame(2, $result['criteria'][1]['id']);
        $this->assertSame(0, $result['criteria'][1]['score']);
        $this->assertSame('concept', $result['criteria'][1]['mistake_type']);
    }

    public function test_evaluation_finalizer_marks_mastery_after_two_days_only(): void
    {
        $student = User::create([
            'name' => 'Test Student',
            'email' => 'student-grading@example.com',
            'role' => 'student',
        ]);

        $versionId = DB::table('curriculum_versions')->insertGetId([
            'name' => 'Test V1',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $subjectId = DB::table('subjects')->insertGetId([
            'version_id' => $versionId,
            'name' => 'Science',
            'class_level' => 6,
            'medium' => 'bangla',
            'stream' => null,
            'is_fourth_subject' => false,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $chapterId = DB::table('chapters')->insertGetId([
            'subject_id' => $subjectId,
            'name' => 'Chapter 1',
            'order_no' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Case 1: completed 1 day ago -> NOT mastered
        $progressId = DB::table('chapter_progress')->insertGetId([
            'user_id' => $student->id,
            'chapter_id' => $chapterId,
            'status' => 'completed',
            'completed_at' => now()->subDay(),
            'is_mastered' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $attempt1 = DB::table('attempts')->insertGetId([
            'user_id' => $student->id,
            'chapter_id' => $chapterId,
            'kind' => 'official',
            'status' => 'submitted',
            'total_marks' => 10,
            'score' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('attempt_sections')->insert([
            'attempt_id' => $attempt1,
            'type' => 'mcq',
            'status' => 'submitted',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $qId = DB::table('questions')->insertGetId([
            'chapter_id' => $chapterId,
            'type' => 'short',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $qvId = DB::table('question_versions')->insertGetId([
            'question_id' => $qId,
            'version_number' => 1,
            'status' => 'published',
            'stem' => 'Q1',
            'marks' => 10,
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $partId = DB::table('parts')->insertGetId([
            'question_version_id' => $qvId,
            'marks' => 10,
            'order_no' => 1,
        ]);

        DB::table('answers')->insert([
            'attempt_id' => $attempt1,
            'question_version_id' => $qvId,
            'part_id' => $partId,
            'status' => 'graded',
            'score' => 8,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        EvaluationFinalizer::checkAttempt($attempt1);
        $this->assertFalse((bool) DB::table('chapter_progress')->where('id', $progressId)->value('is_mastered'));

        // Case 2: completed 3 days ago -> MASTERED
        DB::table('chapter_progress')->where('id', $progressId)->update([
            'completed_at' => now()->subDays(3),
        ]);

        EvaluationFinalizer::checkAttempt($attempt1);
        $this->assertTrue((bool) DB::table('chapter_progress')->where('id', $progressId)->value('is_mastered'));
    }
}
