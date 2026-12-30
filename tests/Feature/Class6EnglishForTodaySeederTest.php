<?php

namespace Tests\Feature;

use Database\Seeders\Class6EnglishForTodaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Class6EnglishForTodaySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_six_english_for_today_bank_has_ten_localized_mcqs_per_lesson(): void
    {
        $this->seed(Class6EnglishForTodaySeeder::class);
        $this->seed(Class6EnglishForTodaySeeder::class);

        $expectedChapters = [
            'bangla' => [
                'নতুন বিদ্যালয়ে যাওয়া',
                'অভিনন্দন! ভালো করেছ!',
                'রেলওয়ে স্টেশনে',
                'তুমি কোথা থেকে এসেছ?',
                'তোমার কাজের জন্য ধন্যবাদ',
                'কী সুন্দর গন্ধ!',
                'হাত ধরে হাঁটা',
                'মুদি দোকানে কেনাকাটা',
                'স্বাস্থ্যই সম্পদ',
                'প্রতিকার: আধুনিক ও ঐতিহ্যবাহী',
                'শুনতে পেলে শুনছি?',
                'বাংলাদেশের অদেখা সৌন্দর্য',
                'আমাদের গৌরব',
                'সিংহের লোমশ কেশর',
                'এক বৃদ্ধের বাড়ি',
                'নৌকায় নদী ভ্রমণ',
                'শুনতে পেলে শুনছি?—২',
                'নিজের নাস্তা তৈরি',
                'থামো, দেখো ও শুনো',
                'হাসন রাজা: বাংলাদেশের গরিমা',
                'বিশ্বের বিস্ময়—১',
                'বিশ্বের বিস্ময়—২',
                'আমরা একটি বৈশ্বিক গ্রামে বাস করি',
                'আমাদের শ্রমজীবী মানুষ',
                'বাংলাদেশের সম্মিলিত সংগীতানুষ্ঠান',
                'কাপড় কেনা',
                'আঁদ্রে',
                'শুনতে পেলে শুনছি?—৩',
                'পরীক্ষা নেওয়া',
                'আমরা কী করা উচিত?',
                'অতিরিক্ত ও অপর্যাপ্ত পানি',
                'রোবিনের জন্য আমন্ত্রণ',
                'বাগান',
            ],
            'english' => [
                'Going to a New School',
                'Congratulations! Well Done!',
                'At a Railway Station',
                'Where are You From?',
                'Thanks for Your Work',
                'It Smells Good!',
                'Holding Hands',
                'Grocery Shopping',
                'Health is Wealth',
                'Remedies: Modern and Traditional',
                'Are You Listening?—1',
                'An Unseen Beauty of Bangladesh',
                'Our Pride',
                'The Lion’s Mane',
                'An Old People’s Home',
                'Boats Sail on the Rivers',
                'Are You Listening?—2',
                'Make Your Snacks',
                'Stop, Look and Listen',
                'Hason Raja: The Mystic Bard of Bangladesh',
                'Wonders of the World—1',
                'Wonders of the World—2',
                'We Live in a Global Village',
                'Our Wage Earners',
                'The Concert for Bangladesh',
                'Buying Clothes',
                'Andre',
                'Are You Listening?—3',
                'Taking a Test',
                'What Should We Do?',
                'Too Much or Too Little Water',
                'An Invitation for Robin',
                'The Garden',
            ],
        ];
        $correctAnswerPositions = [0, 0, 0, 0];

        foreach ($expectedChapters as $medium => $chapterNames) {
            $subjectName = $medium === 'bangla' ? 'ইংরেজি' : 'English For Today';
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
                        'NCTB 2026 Class 6 English For Today, Lesson '.$chapter->order_no.', exercise/pattern-based MCQ',
                        $question->textbook_ref
                    );
                    $this->assertNotSame('', trim($question->stem));

                    $options = DB::table('parts')
                        ->join('mcq_options', 'mcq_options.part_id', '=', 'parts.id')
                        ->where('parts.question_version_id', $question->version_id)
                        ->orderBy('mcq_options.order_no')
                        ->select('mcq_options.text', 'mcq_options.is_correct')
                        ->get();

                    $this->assertCount(4, $options);
                    $correctCount = 0;
                    foreach ($options as $optionIndex => $option) {
                        $this->assertNotSame('', trim($option->text));

                        if ($option->is_correct) {
                            $correctCount++;
                            $correctAnswerPositions[$optionIndex]++;
                        }
                    }

                    $this->assertSame(1, $correctCount);
                }
            }
        }

        $this->assertSame([166, 164, 164, 166], $correctAnswerPositions);
    }
}
