<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // System Admin
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@eduhelp.local'],
            [
                'name' => 'System Admin',
                'role' => 'admin',
                'is_system' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // Default daily creative limit
        DB::table('settings')->updateOrInsert(
            ['key' => 'daily_creative_limit'],
            ['value' => '3', 'created_at' => $now, 'updated_at' => $now]
        );

        // Curriculum Version
        $versionId = DB::table('curriculum_versions')->insertGetId([
            'name' => 'NCTB ২০২৬',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $subjectsData = [
            ['name' => 'রসায়ন', 'stream' => 'science', 'is_fourth' => false, 'practical' => 25, 'chapters' => ['রসায়নের ধারণা', 'পদার্থের অবস্থা', 'মোল ধারণা ও রাসায়নিক গণনা']],
            ['name' => 'সাধারণ গণিত', 'stream' => 'science', 'is_fourth' => false, 'practical' => 0, 'chapters' => ['বাস্তব সংখ্যা', 'সেট ও ফাংশন', 'বীজগাণিতিক রাশি']],
            ['name' => 'উচ্চতর গণিত', 'stream' => 'science', 'is_fourth' => true, 'practical' => 25, 'chapters' => ['সেট ও ফাংশন', 'বীজগাণিতিক রাশি', 'জ্যামিতি']],
        ];

        foreach ($subjectsData as $s) {
            $subId = DB::table('subjects')->insertGetId([
                'version_id' => $versionId,
                'name' => $s['name'],
                'class_level' => 9,
                'medium' => 'bangla',
                'stream' => $s['stream'],
                'is_fourth_subject' => $s['is_fourth'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('test_blueprints')->insert([
                'subject_id' => $subId,
                'mcq_count' => 10,
                'short_count' => 3,
                'creative_count' => 1,
                'mcq_minutes' => 10,
                'short_minutes' => 9,
                'creative_minutes_per_q' => 20,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('mark_schemes')->insert([
                'subject_id' => $subId,
                'creative' => $s['practical'] > 0 ? 40 : 50,
                'short' => $s['practical'] > 0 ? 10 : 20,
                'mcq' => $s['practical'] > 0 ? 25 : 30,
                'practical' => $s['practical'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($s['chapters'] as $idx => $chName) {
                $chId = DB::table('chapters')->insertGetId([
                    'subject_id' => $subId,
                    'name' => $chName,
                    'order_no' => $idx + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $conceptId = DB::table('concepts')->insertGetId([
                    'chapter_id' => $chId,
                    'name' => $chName.' — মূল ধারণা',
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Seed 10 Published MCQs, 3 Short, 1 Creative per chapter
                for ($m = 1; $m <= 10; $m++) {
                    $qId = DB::table('questions')->insertGetId([
                        'chapter_id' => $chId,
                        'type' => 'mcq',
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $qvId = DB::table('question_versions')->insertGetId([
                        'question_id' => $qId,
                        'version_number' => 1,
                        'status' => 'published',
                        'stem' => "{$chName} — নমুনা বহুনির্বাচনি প্রশ্ন {$m}?",
                        'marks' => 1,
                        'concept_id' => $conceptId,
                        'published_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $partId = DB::table('parts')->insertGetId([
                        'question_version_id' => $qvId,
                        'marks' => 1,
                        'order_no' => 1,
                    ]);
                    for ($o = 1; $o <= 4; $o++) {
                        DB::table('mcq_options')->insert([
                            'part_id' => $partId,
                            'text' => "বিকল্প {$o}",
                            'is_correct' => $o === 1,
                            'order_no' => $o,
                        ]);
                    }
                }

                for ($sh = 1; $sh <= 3; $sh++) {
                    $qId = DB::table('questions')->insertGetId([
                        'chapter_id' => $chId,
                        'type' => 'short',
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $qvId = DB::table('question_versions')->insertGetId([
                        'question_id' => $qId,
                        'version_number' => 1,
                        'status' => 'published',
                        'stem' => "{$chName} — সংক্ষিপ্ত প্রশ্ন {$sh}: মূল ধারণাটি সংক্ষেপে ব্যাখ্যা করো।",
                        'marks' => 2,
                        'model_answer' => 'সঠিক সংজ্ঞা ও উদাহরণসহ সংক্ষিপ্ত ব্যাখ্যা।',
                        'concept_id' => $conceptId,
                        'published_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $partId = DB::table('parts')->insertGetId([
                        'question_version_id' => $qvId,
                        'prompt' => "{$chName} — সংক্ষিপ্ত প্রশ্ন {$sh}",
                        'marks' => 2,
                        'order_no' => 1,
                        'key_points' => 'মূল সংজ্ঞা; প্রাসঙ্গিক উদাহরণ',
                    ]);
                    DB::table('criteria')->insert([
                        ['part_id' => $partId, 'description' => 'সঠিক সংজ্ঞা বা তথ্য উল্লেখ করেছে', 'max_score' => 1, 'concept_id' => $conceptId, 'order_no' => 1],
                        ['part_id' => $partId, 'description' => 'যথাযথ ব্যাখ্যা বা উদাহরণ দিয়েছে', 'max_score' => 1, 'concept_id' => $conceptId, 'order_no' => 2],
                    ]);
                }

                $cqId = DB::table('questions')->insertGetId([
                    'chapter_id' => $chId,
                    'type' => 'creative',
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $cqvId = DB::table('question_versions')->insertGetId([
                    'question_id' => $cqId,
                    'version_number' => 1,
                    'status' => 'published',
                    'stimulus' => "{$chName} বিষয়ক একটি উদ্দীপক: পরীক্ষাগারে একটি নির্দিষ্ট পরিমাণ নমুনা নিয়ে পর্যবেক্ষণ করা হলো।",
                    'marks' => 10,
                    'model_answer' => 'ক, খ, গ ও ঘ অংশের আদর্শ উত্তর।',
                    'concept_id' => $conceptId,
                    'published_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $cqParts = [
                    ['label' => 'ক', 'prompt' => 'মূল সংজ্ঞাটি লেখো।', 'marks' => 1],
                    ['label' => 'খ', 'prompt' => 'ঘটনাটির কারণ ব্যাখ্যা করো।', 'marks' => 2],
                    ['label' => 'গ', 'prompt' => 'উদ্দীপকের আলোকে প্রয়োগ দেখাও।', 'marks' => 3],
                    ['label' => 'ঘ', 'prompt' => 'উদ্দীপকের ফলাফলের যৌক্তিক বিশ্লেষণ করো।', 'marks' => 4],
                ];
                foreach ($cqParts as $pIdx => $cp) {
                    $pId = DB::table('parts')->insertGetId([
                        'question_version_id' => $cqvId,
                        'label' => $cp['label'],
                        'prompt' => $cp['prompt'],
                        'marks' => $cp['marks'],
                        'order_no' => $pIdx + 1,
                    ]);
                    for ($c = 1; $c <= $cp['marks']; $c++) {
                        DB::table('criteria')->insert([
                            'part_id' => $pId,
                            'description' => "{$cp['label']} অংশের মানদণ্ড {$c}",
                            'max_score' => 1,
                            'concept_id' => $conceptId,
                            'order_no' => $c,
                        ]);
                    }
                }
            }
        }

        $this->call(Class6MathematicsSeeder::class);
        $this->call(Class6BanglaSeeder::class);
        $this->call(Class6BanglaGrammarSeeder::class);
        $this->call(Class6AnandapathSeeder::class);
        $this->call(Class6EnglishForTodaySeeder::class);
        $this->call(DemoUserSeeder::class);
    }
}
