<?php

namespace Tests\Feature;

use Database\Seeders\Class6AnandapathSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Class6AnandapathSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_six_anandapath_bank_has_ten_localized_mcqs_per_selection(): void
    {
        $this->seed(Class6AnandapathSeeder::class);
        $this->seed(Class6AnandapathSeeder::class);

        $expectedChapters = [
            'bangla' => [
                'সাত ভাই চম্পা',
                'আলাউদ্দিনের চেরাগ',
                'আষাঢ়ের এক রাতে',
                'মামার বিয়ের বরযাত্রী',
                'আদুভাই',
                'মারমা রূপকথা: হলুদ টিয়া সাদা টিয়া',
                'একটি সুখী গাছের গল্প',
                'অতিথি',
                'নাটিকা: অমল ও দইওয়ালা',
                'ভ্রমণ-কাহিনি: বিলাতের প্রকৃতি',
            ],
            'english' => [
                'Seven Brothers Champa',
                'Aladdin’s Lamp',
                'One Night in Ashar',
                'Uncle’s Wedding Procession',
                'Adu Bhai',
                'Marma Folk Tale: Yellow Parrot, White Parrot',
                'A Story of a Happy Tree',
                'The Guest',
                'Play: Amal and the Dairyman',
                'Travelogue: Nature in Britain',
            ],
        ];
        $correctAnswerPositions = [0, 0, 0, 0];

        foreach ($expectedChapters as $medium => $chapterNames) {
            $subjectName = $medium === 'bangla' ? 'আনন্দপাঠ' : 'Anandapath';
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
                        'NCTB 2026 Class 6 Anandapath, Selection '.$chapter->order_no.' (original question)',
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

        $this->assertSame([50, 50, 50, 50], $correctAnswerPositions);
    }
}
