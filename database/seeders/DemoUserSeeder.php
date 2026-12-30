<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Ensure System Admin exists
        User::updateOrCreate(
            ['email' => 'admin@eduhelp.local'],
            [
                'name' => 'System Admin',
                'role' => 'admin',
                'is_system' => true,
            ]
        );

        // Demo School
        $schoolId = DB::table('schools')->where('name', 'মতিঝিল সরকারি বালক উচ্চ বিদ্যালয়')->value('id');
        if (! $schoolId) {
            $schoolId = DB::table('schools')->insertGetId([
                'name' => 'মতিঝিল সরকারি বালক উচ্চ বিদ্যালয়',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Demo Teacher
        User::updateOrCreate(
            ['email' => 'teacher@eduhelp.local'],
            [
                'name' => 'ডেমো শিক্ষক (মোঃ রাশেদ)',
                'role' => 'teacher',
                'is_system' => false,
            ]
        );

        // Demo Student
        $student = User::updateOrCreate(
            ['email' => 'student@eduhelp.local'],
            [
                'name' => 'ডেমো শিক্ষার্থী (তানভীর আহমেদ)',
                'role' => 'student',
                'is_system' => false,
            ]
        );

        DB::table('student_profiles')->updateOrInsert(
            ['user_id' => $student->id],
            [
                'class_level' => 6,
                'medium' => 'bangla',
                'stream' => null,
                'fourth_subject_id' => null,
                'school_id' => $schoolId,
                'academic_year' => 2026,
                'email_reminders' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // Create exam system & upcoming exams if not present
        if (! DB::table('student_exams')->where('user_id', $student->id)->exists()) {
            $sysId = DB::table('exam_systems')->insertGetId([
                'school_id' => $schoolId,
                'system_type' => 'three_exam',
                'name' => 'তিন পরীক্ষা পদ্ধতি',
                'academic_year' => 2026,
                'is_verified' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $exam1Id = DB::table('student_exams')->insertGetId([
                'user_id' => $student->id,
                'exam_system_id' => $sysId,
                'name' => 'প্রথম সাময়িক',
                'exam_date' => $now->copy()->addDays(14)->toDateString(),
                'order_no' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('student_exams')->insert([
                [
                    'user_id' => $student->id,
                    'exam_system_id' => $sysId,
                    'name' => 'দ্বিতীয় সাময়িক',
                    'exam_date' => $now->copy()->addDays(90)->toDateString(),
                    'order_no' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'user_id' => $student->id,
                    'exam_system_id' => $sysId,
                    'name' => 'বার্ষিক',
                    'exam_date' => $now->copy()->addDays(180)->toDateString(),
                    'order_no' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);

            $chapters = DB::table('chapters')
                ->join('subjects', 'subjects.id', '=', 'chapters.subject_id')
                ->where('subjects.class_level', 6)
                ->where('subjects.is_active', true)
                ->orderBy('chapters.id')
                ->select('chapters.*')
                ->get();
            foreach ($chapters as $idx => $ch) {
                DB::table('exam_chapters')->insertOrIgnore([
                    'student_exam_id' => $exam1Id,
                    'chapter_id' => $ch->id,
                ]);

                $status = $idx < 3 ? 'completed' : ($idx < 5 ? 'in_progress' : 'not_started');
                DB::table('chapter_progress')->updateOrInsert(
                    ['user_id' => $student->id, 'chapter_id' => $ch->id],
                    [
                        'status' => $status,
                        'status_since' => $now->copy()->subDays(3),
                        'completed_at' => $status === 'completed' ? $now->copy()->subDays(3) : null,
                        'is_mastered' => $idx === 0,
                        'mastered_at' => $idx === 0 ? $now->copy()->subDay() : null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }

            // Sample study plan tasks
            $firstPendingCh = $chapters->skip(3)->first();
            $secondPendingCh = $chapters->skip(4)->first();
            if ($firstPendingCh) {
                DB::table('study_plan_items')->insert([
                    'user_id' => $student->id,
                    'chapter_id' => $firstPendingCh->id,
                    'title' => "{$firstPendingCh->name} পড়া শেষ করুন",
                    'reason' => 'প্রথম সাময়িক পরীক্ষার ১৪ দিন বাকি',
                    'is_done' => false,
                    'priority' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            if ($secondPendingCh) {
                DB::table('study_plan_items')->insert([
                    'user_id' => $student->id,
                    'chapter_id' => $secondPendingCh->id,
                    'title' => "{$secondPendingCh->name} — MCQ অনুশীলন",
                    'reason' => 'দুর্বল অংশের পুনরাবৃত্তি',
                    'is_done' => false,
                    'priority' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
