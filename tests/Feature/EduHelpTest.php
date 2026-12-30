<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EduHelpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config()->set('services.admin.password_hash', Hash::make('secret-admin-pass'));
        config()->set('services.jobs.secret', 'test-job-secret');
    }

    public function test_unauthenticated_me_returns_401_and_student_cannot_access_admin_or_teacher(): void
    {
        $this->getJson('/api/me')->assertStatus(401);

        $student = User::create([
            'name' => 'Student One',
            'email' => 's1@example.com',
            'role' => 'student',
        ]);

        $this->actingAs($student, 'web')
            ->getJson('/api/admin/stats')
            ->assertStatus(401);

        $this->actingAs($student, 'web')
            ->getJson('/api/teacher/evaluations')
            ->assertStatus(403);
    }

    public function test_admin_login_and_publish_validation(): void
    {
        $this->postJson('/api/admin/login', ['password' => 'wrong'])->assertStatus(401);
        $this->postJson('/api/admin/login', ['password' => 'secret-admin-pass'])->assertOk();

        $this->getJson('/api/admin/stats')->assertOk()->assertJsonStructure(['users_count', 'draft_questions_count']);
    }

    public function test_profile_validation_requires_stream_for_class_9_plus(): void
    {
        $student = User::create(['name' => 'S2', 'email' => 's2@example.com', 'role' => 'student']);

        $this->actingAs($student, 'web')
            ->putJson('/api/profile', [
                'name' => 'S2',
                'class_level' => 9,
                'medium' => 'bangla',
            ])
            ->assertStatus(422);

        $this->actingAs($student, 'web')
            ->putJson('/api/profile', [
                'name' => 'S2',
                'class_level' => 8,
                'medium' => 'bangla',
            ])
            ->assertOk();
    }

    public function test_demo_student_is_class_six_and_dashboard_reports_real_structure(): void
    {
        $student = User::where('email', 'student@eduhelp.local')->first();
        $this->assertNotNull($student);

        $this->actingAs($student, 'web')
            ->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('profile.class_level', 6)
            ->assertJsonPath('profile.stream', null);

        $dashboard = $this->actingAs($student, 'web')
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'overall_progress_percent',
                'subjects',
                'study_consistency' => [
                    'weekly' => ['labels', 'actual', 'target'],
                    'monthly' => ['labels', 'actual', 'target'],
                ],
            ]);

        $subjects = $dashboard->json('subjects');
        $this->assertNotEmpty($subjects);
        foreach ($subjects as $subject) {
            $this->assertArrayHasKey('in_progress_count', $subject);
        }
    }

    public function test_full_exam_flow_hides_mcq_keys_enforces_deadline_and_grades_via_job(): void
    {
        $student = User::create(['name' => 'S3', 'email' => 's3@example.com', 'role' => 'student']);
        $chapterId = (int) DB::table('chapters')->value('id');

        // Cannot start official attempt before completing chapter
        $this->actingAs($student, 'web')
            ->postJson('/api/attempts', ['chapter_id' => $chapterId, 'kind' => 'official'])
            ->assertStatus(422);

        // Complete chapter
        $this->actingAs($student, 'web')
            ->putJson("/api/chapters/{$chapterId}/progress", ['status' => 'completed'])
            ->assertOk();

        // Create official attempt
        $attRes = $this->actingAs($student, 'web')
            ->postJson('/api/attempts', ['chapter_id' => $chapterId, 'kind' => 'official'])
            ->assertStatus(201);

        $attemptId = $attRes->json('attempt.id');

        // Show attempt before starting any section: no questions exposed
        $showBefore = $this->actingAs($student, 'web')->getJson("/api/attempts/{$attemptId}")->assertOk();
        $mcqSecId = $showBefore->json('sections.0.id');
        $this->assertEmpty($showBefore->json('sections.0.questions'));

        // Start MCQ section
        $this->actingAs($student, 'web')
            ->postJson("/api/attempts/{$attemptId}/sections/{$mcqSecId}/start")
            ->assertOk();

        $showMcq = $this->actingAs($student, 'web')->getJson("/api/attempts/{$attemptId}")->assertOk();
        $firstPart = $showMcq->json('sections.0.questions.0.parts.0');
        $this->assertArrayNotHasKey('is_correct', $firstPart['options'][0]);

        // Save MCQ answer
        $this->actingAs($student, 'web')
            ->putJson("/api/attempts/{$attemptId}/answers/{$firstPart['id']}", [
                'selected_option_id' => $firstPart['options'][0]['id'],
            ])
            ->assertOk();

        // Submit MCQ section (idempotent)
        $this->actingAs($student, 'web')->postJson("/api/attempts/{$attemptId}/sections/{$mcqSecId}/submit")->assertOk();
        $this->actingAs($student, 'web')->postJson("/api/attempts/{$attemptId}/sections/{$mcqSecId}/submit")->assertOk();

        // Start Short section, save answer, then expire deadline and verify 409
        $shortSecId = $showMcq->json('sections.1.id');
        $this->actingAs($student, 'web')->postJson("/api/attempts/{$attemptId}/sections/{$shortSecId}/start")->assertOk();
        $showShort = $this->actingAs($student, 'web')->getJson("/api/attempts/{$attemptId}")->assertOk();
        $shortPartId = $showShort->json('sections.1.questions.0.parts.0.id');

        $this->actingAs($student, 'web')
            ->putJson("/api/attempts/{$attemptId}/answers/{$shortPartId}", [
                'answer_text' => 'এটি একটি বিস্তারিত ও সঠিক সংজ্ঞাসহ ব্যাখ্যা।',
            ])
            ->assertOk();

        // Submit short section -> queues grading job
        $this->actingAs($student, 'web')->postJson("/api/attempts/{$attemptId}/sections/{$shortSecId}/submit")->assertOk();

        // Expire deadline check on Creative section
        $creSecId = $showShort->json('sections.2.id');
        $this->actingAs($student, 'web')->postJson("/api/attempts/{$attemptId}/sections/{$creSecId}/start")->assertOk();
        $showCre = $this->actingAs($student, 'web')->getJson("/api/attempts/{$attemptId}")->assertOk();
        $crePartId = $showCre->json('sections.2.questions.0.parts.0.id');

        DB::table('attempt_sections')->where('id', $creSecId)->update(['deadline_at' => now()->subMinute()]);
        $this->actingAs($student, 'web')
            ->putJson("/api/attempts/{$attemptId}/answers/{$crePartId}", ['answer_text' => 'late'])
            ->assertStatus(409);

        // Submit attempt & run grading job
        $this->actingAs($student, 'web')->postJson("/api/attempts/{$attemptId}/submit")->assertOk();

        $this->postJson('/api/jobs/grade', [], ['X-Job-Secret' => 'test-job-secret'])
            ->assertOk()
            ->assertJson(['processed' => 1]);

        $this->actingAs($student, 'web')
            ->getJson("/api/attempts/{$attemptId}/result")
            ->assertOk()
            ->assertJson(['has_pending_grading' => false]);
    }

    public function test_daily_creative_limit_blocks_fourth_creative_section(): void
    {
        $student = User::create(['name' => 'S4', 'email' => 's4@example.com', 'role' => 'student']);
        $chapters = DB::table('chapters')->limit(4)->pluck('id');

        foreach ($chapters as $idx => $chId) {
            DB::table('chapter_progress')->insert([
                'user_id' => $student->id,
                'chapter_id' => $chId,
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $att = $this->actingAs($student, 'web')
                ->postJson('/api/attempts', ['chapter_id' => $chId, 'kind' => 'official'])
                ->assertStatus(201);
            $aId = $att->json('attempt.id');
            $creSecId = DB::table('attempt_sections')->where('attempt_id', $aId)->where('type', 'creative')->value('id');

            $res = $this->actingAs($student, 'web')->postJson("/api/attempts/{$aId}/sections/{$creSecId}/start");
            if ($idx < 3) {
                $res->assertOk();
            } else {
                $res->assertStatus(422);
            }
        }
    }
}
