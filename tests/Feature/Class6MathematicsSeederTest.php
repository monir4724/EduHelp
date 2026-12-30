<?php

namespace Tests\Feature;

use Database\Seeders\Class6MathematicsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Class6MathematicsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_six_mathematics_bank_has_ten_valid_mcqs_per_chapter_in_each_medium(): void
    {
        $this->seed(Class6MathematicsSeeder::class);
        $this->seed(Class6MathematicsSeeder::class);

        foreach ([
            'bangla' => [
                'গণিত',
                ['স্বাভাবিক সংখ্যা ও ভগ্নাংশ', 'অনুপাত ও শতকরা', 'পূর্ণসংখ্যা', 'বীজগণিতীয় রাশি', 'সরল সমীকরণ', 'জ্যামিতির মৌলিক ধারণা', 'ব্যবহারিক জ্যামিতি', 'তথ্য ও উপাত্ত'],
            ],
            'english' => [
                'Mathematics',
                ['Natural Numbers and Fractions', 'Ratios and Percentages', 'Integers', 'Algebraic Expressions', 'Simple Equations', 'Basic Geometric Ideas', 'Practical Geometry', 'Information and Data'],
            ],
        ] as $medium => [$subjectName, $chapterNames]) {
            $subject = DB::table('subjects')
                ->where('class_level', 6)
                ->where('medium', $medium)
                ->where('name', $subjectName)
                ->first();

            $this->assertNotNull($subject);
            $chapters = DB::table('chapters')
                ->where('subject_id', $subject->id)
                ->orderBy('order_no')
                ->get();
            $this->assertSame($chapterNames, $chapters->pluck('name')->all());

            foreach ($chapters as $chapter) {
                $questions = DB::table('questions')
                    ->join('question_versions as qv', 'qv.question_id', '=', 'questions.id')
                    ->where('questions.chapter_id', $chapter->id)
                    ->where('questions.type', 'mcq')
                    ->where('qv.status', 'published')
                    ->select('questions.id', 'qv.stem', 'qv.concept_id')
                    ->get();

                $this->assertCount(10, $questions);
                foreach ($questions as $question) {
                    $this->assertNotNull($question->concept_id);
                    $hasBangla = preg_match('/[\x{0980}-\x{09FF}]/u', $question->stem) === 1;
                    $this->assertSame($medium === 'bangla', $hasBangla);

                    $parts = DB::table('parts')->where('question_version_id', function ($query) use ($question) {
                        $query->select('id')->from('question_versions')->where('question_id', $question->id);
                    })->pluck('id');
                    $options = DB::table('mcq_options')->whereIn('part_id', $parts);

                    $this->assertSame(4, (clone $options)->count());
                    $this->assertSame(1, (clone $options)->where('is_correct', true)->count());
                }
            }
        }
    }
}
