<?php

namespace Tests\Feature;

use Database\Seeders\Class6BanglaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Class6BanglaSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_six_bangla_bank_has_ten_localized_mcqs_per_charupath_lesson(): void
    {
        $this->seed(Class6BanglaSeeder::class);
        $this->seed(Class6BanglaSeeder::class);

        $expectedChapters = [
            'bangla' => [
                'সততার পুরস্কার',
                'মিনু',
                'নীল নদ আর পিরামিডের দেশ',
                'তোলপাড়',
                'আকাশ',
                'মাদার তেরেসা',
                'আমাদের লোকশিল্প',
                'কত কাল ধরে',
                'কার্টুন, ব্যঙ্গচিত্র ও পোস্টারের ভাষা',
                'জন্মভূমি',
                'সুখ',
                'মানুষ জাতি',
                'ঝিঙে ফুল',
                'আসমানি',
                'চিঠি বিলি',
                'বাঁচতে দাও',
                'পাখির কাছে ফুলের কাছে',
                'ফাগুন মাস',
            ],
            'english' => [
                'The Reward of Honesty',
                'Minu',
                'The Nile and the Land of Pyramids',
                'Upheaval',
                'The Sky',
                'Mother Teresa',
                'Our Folk Art',
                'For How Long',
                'The Language of Cartoons, Caricatures, and Posters',
                'Homeland',
                'Happiness',
                'The Human Race',
                'The Ridge Gourd Flower',
                'Asmani',
                'Delivering Letters',
                'Let Us Live',
                'To the Birds, To the Flowers',
                'The Month of Falgun',
            ],
        ];
        $correctAnswerPositions = [0, 0, 0, 0];

        foreach ($expectedChapters as $medium => $chapterNames) {
            $subjectName = $medium === 'bangla' ? 'বাংলা' : 'Bangla';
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
                    ->select('questions.id', 'qv.id as version_id', 'qv.stem', 'qv.textbook_ref', 'qv.concept_id')
                    ->get();

                $this->assertCount(10, $questions);
                foreach ($questions as $question) {
                    $this->assertNotNull($question->concept_id);
                    $this->assertSame(
                        'NCTB 2026 Class 6 Charupath, Lesson '.$chapter->order_no.' (original question)',
                        $question->textbook_ref
                    );
                    $hasBanglaStem = preg_match('/[\x{0980}-\x{09FF}]/u', $question->stem) === 1;
                    $this->assertSame($medium === 'bangla', $hasBanglaStem);

                    $options = DB::table('parts')
                        ->join('mcq_options', 'mcq_options.part_id', '=', 'parts.id')
                        ->where('parts.question_version_id', $question->version_id)
                        ->orderBy('mcq_options.order_no')
                        ->select('mcq_options.text', 'mcq_options.is_correct')
                        ->get();

                    $this->assertCount(4, $options);
                    $correctCount = 0;
                    foreach ($options as $optionIndex => $option) {
                        $hasBanglaOption = preg_match('/[\x{0980}-\x{09FF}]/u', $option->text) === 1;
                        $this->assertSame($medium === 'bangla', $hasBanglaOption);

                        if ($option->is_correct) {
                            $correctCount++;
                            $correctAnswerPositions[$optionIndex]++;
                        }
                    }

                    $this->assertSame(1, $correctCount);
                }
            }
        }

        $this->assertSame([90, 90, 90, 90], $correctAnswerPositions);
    }
}
