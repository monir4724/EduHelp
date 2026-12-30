<?php

namespace Tests\Feature;

use Database\Seeders\Class6BanglaGrammarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Class6BanglaGrammarSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_six_bangla_grammar_bank_has_ten_localized_mcqs_per_nctb_chapter(): void
    {
        $this->seed(Class6BanglaGrammarSeeder::class);
        $this->seed(Class6BanglaGrammarSeeder::class);

        $expectedChapters = [
            'bangla' => [
                'ভাষা ও বাংলা ভাষা',
                'ধ্বনিতত্ত্ব',
                'রূপতত্ত্ব',
                'বাক্যতত্ত্ব',
                'বাগর্থ',
                'বানান',
                'বিরামচিহ্ন',
                'অভিধান',
                'অনুধাবন',
                'সারাংশ ও সারমর্ম রচনা',
                'ভাবসম্প্রসারণ',
                'পত্র রচনা',
                'অনুচ্ছেদ রচনা',
                'প্রবন্ধ রচনা',
            ],
            'english' => [
                'Language and the Bangla Language',
                'Phonology',
                'Morphology',
                'Syntax',
                'Word and Sentence Meaning',
                'Spelling',
                'Punctuation',
                'Dictionary',
                'Reading Comprehension',
                'Writing a Summary and a Gist',
                'Expanding an Idea',
                'Letter Writing',
                'Paragraph Writing',
                'Essay Writing',
            ],
        ];
        $correctAnswerPositions = [0, 0, 0, 0];

        foreach ($expectedChapters as $medium => $chapterNames) {
            $subjectName = $medium === 'bangla'
                ? 'বাংলা ব্যাকরণ ও নির্মিতি'
                : 'Bangla Grammar and Composition';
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
                        'NCTB 2026 Class 6 Bangla Grammar and Composition, Chapter '.$chapter->order_no.' (original question)',
                        $question->textbook_ref
                    );
                    if ($medium === 'bangla') {
                        $this->assertMatchesRegularExpression('/[\x{0980}-\x{09FF}]/u', $question->stem);
                    } else {
                        $this->assertMatchesRegularExpression('/[A-Za-z]/', $question->stem);
                    }

                    $options = DB::table('parts')
                        ->join('mcq_options', 'mcq_options.part_id', '=', 'parts.id')
                        ->where('parts.question_version_id', $question->version_id)
                        ->orderBy('mcq_options.order_no')
                        ->select('mcq_options.text', 'mcq_options.is_correct')
                        ->get();

                    $this->assertCount(4, $options);
                    $correctCount = 0;
                    foreach ($options as $optionIndex => $option) {
                        if ($medium === 'bangla') {
                            $this->assertMatchesRegularExpression('/[\x{0980}-\x{09FF}]/u', $option->text);
                        } else {
                            $this->assertMatchesRegularExpression('/[A-Za-z]/', $option->text);
                        }

                        if ($option->is_correct) {
                            $correctCount++;
                            $correctAnswerPositions[$optionIndex]++;
                        }
                    }

                    $this->assertSame(1, $correctCount);
                }
            }
        }

        $this->assertSame([70, 70, 70, 70], $correctAnswerPositions);
    }
}
