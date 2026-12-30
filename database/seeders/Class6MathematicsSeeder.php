<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class6MathematicsSeeder extends Seeder
{
    private const CHAPTERS = [
        ['স্বাভাবিক সংখ্যা ও ভগ্নাংশ', 'Natural Numbers and Fractions'],
        ['অনুপাত ও শতকরা', 'Ratios and Percentages'],
        ['পূর্ণসংখ্যা', 'Integers'],
        ['বীজগণিতীয় রাশি', 'Algebraic Expressions'],
        ['সরল সমীকরণ', 'Simple Equations'],
        ['জ্যামিতির মৌলিক ধারণা', 'Basic Geometric Ideas'],
        ['ব্যবহারিক জ্যামিতি', 'Practical Geometry'],
        ['তথ্য ও উপাত্ত', 'Information and Data'],
    ];

    private const QUESTIONS = [
        1 => [
            ['নিচের কোনটি ধনাত্মক স্বাভাবিক সংখ্যা?', 'Which of these is a positive natural number?', ['০', '১', '-১', '১/২'], 1],
            ['৪,০৭২ সংখ্যায় ৭-এর স্থানীয় মান কত?', 'What is the place value of 7 in 4,072?', ['৭', '৭০', '৭০০', '৭,০০০'], 1],
            ['কোন সংখ্যাটি ৩ দ্বারা বিভাজ্য?', 'Which number is divisible by 3?', ['১২৩', '১২৪', '১২৫', '১২৭'], 0],
            ['নিচের কোনটি মৌলিক সংখ্যা?', 'Which of these is a prime number?', ['১৫', '১৭', '২১', '২৭'], 1],
            ['১/২ + ১/৪ এর যোগফল কত?', 'What is 1/2 + 1/4?', ['১/৪', '২/৬', '৩/৪', '১'], 2],
            ['২/৫-এর সমতুল ভগ্নাংশ কোনটি?', 'Which fraction is equivalent to 2/5?', ['৪/১০', '৪/১২', '৫/১২', '৬/১০'], 0],
            ['১৮/২৪ সরল করলে কত হয়?', 'What is 18/24 in its simplest form?', ['২/৩', '৩/৪', '৪/৫', '৬/৮'], 1],
            ['০.৬-এর সমতুল ভগ্নাংশ কোনটি?', 'Which fraction is equivalent to 0.6?', ['৩/৫', '২/৫', '১/৬', '৬/১০০'], 0],
            ['৪ ও ৬-এর ল.সা.গু কত?', 'What is the LCM of 4 and 6?', ['২', '৬', '১২', '২৪'], 2],
            ['১৮ ও ৩০-এর গ.সা.গু কত?', 'What is the GCD of 18 and 30?', ['৩', '৬', '৯', '১৫'], 1],
        ],
        2 => [
            ['১২:১৮ অনুপাতটি সরল করলে কত হয়?', 'What is 12:18 in simplest form?', ['২:৩', '৩:২', '৪:৫', '৬:৯'], 0],
            ['৮০-এর ২৫% কত?', 'What is 25% of 80?', ['১৫', '২০', '২৫', '৪০'], 1],
            ['৩:৫ অনুপাতে মোট ৪০ ভাগ করলে প্রথম অংশ কত?', 'If 40 is divided in the ratio 3:5, what is the first part?', ['১০', '১৫', '২০', '২৫'], 1],
            ['২/৫-কে শতকরায় প্রকাশ করলে কত হয়?', 'What is 2/5 as a percentage?', ['২০%', '২৫%', '৪০%', '৫০%'], 2],
            ['৫০ থেকে ৬০ হলে শতকরা বৃদ্ধি কত?', 'What is the percentage increase from 50 to 60?', ['১০%', '১৫%', '২০%', '২৫%'], 2],
            ['২০০-এর ১৫% কত?', 'What is 15% of 200?', ['১৫', '২০', '৩০', '৪০'], 2],
            ['৫:৮-এর সমতুল অনুপাত কোনটি?', 'Which ratio is equivalent to 5:8?', ['৮:৫', '১০:১৬', '১৫:২০', '২০:৩০'], 1],
            ['০.২৫-কে শতকরায় প্রকাশ করলে কত হয়?', 'What is 0.25 as a percentage?', ['২.৫%', '২৫%', '৫০%', '৭৫%'], 1],
            ['৪:৭ অনুপাতে মোট ৩৩ ভাগ করলে প্রথম অংশ কত?', 'If 33 is divided in the ratio 4:7, what is the first part?', ['১১', '১২', '১৮', '২১'], 1],
            ['১২ জন মেয়ে ও ৮ জন ছেলের অনুপাত কত?', 'What is the ratio of 12 girls to 8 boys?', ['২:৩', '৩:২', '৩:৫', '৫:৩'], 1],
        ],
        3 => [
            ['-৭ + ১২ = কত?', 'What is -7 + 12?', ['-১৯', '-৫', '৫', '১৯'], 2],
            ['-৩ - ৫ = কত?', 'What is -3 - 5?', ['-৮', '-২', '২', '৮'], 0],
            ['|-৯| এর মান কত?', 'What is the absolute value of -9?', ['-৯', '০', '৯', '১৮'], 2],
            ['ছোট থেকে বড় ক্রম কোনটি?', 'Which list is in ascending order?', [
                ['-৫, -১, ০, ২', '-5, -1, 0, 2'],
                ['-১, -৫, ০, ২', '-1, -5, 0, 2'],
                ['০, -১, -৫, ২', '0, -1, -5, 2'],
                ['২, ০, -১, -৫', '2, 0, -1, -5'],
            ], 0],
            ['-৪ + (-৬) = কত?', 'What is -4 + (-6)?', ['-১০', '-২', '২', '১০'], 0],
            ['৮ - ১৩ = কত?', 'What is 8 - 13?', ['-২১', '-৫', '৫', '২১'], 1],
            ['-২ ও -৭-এর মধ্যে বড় কোনটি?', 'Which is greater, -2 or -7?', ['-৭', '-২', '০', 'দুটিই সমান'], 1],
            ['(-৩) × ৪ = কত?', 'What is (-3) × 4?', ['-১২', '-৭', '৭', '১২'], 0],
            ['১৮ ÷ (-৩) = কত?', 'What is 18 ÷ (-3)?', ['-৬', '-৩', '৩', '৬'], 0],
            ['-৫ + ৫ = কত?', 'What is -5 + 5?', ['-১০', '-১', '০', '১০'], 2],
        ],
        4 => [
            ['২x + ৩x সরল করলে কী হয়?', 'What is 2x + 3x simplified?', ['৫', '৫x', '৬x', 'x'], 1],
            ['a = ৪ হলে ২a + ৩-এর মান কত?', 'If a = 4, what is the value of 2a + 3?', ['৮', '৯', '১১', '১৪'], 2],
            ['৭y-তে y-এর সহগ কত?', 'What is the coefficient of y in 7y?', ['১', '৭', 'y', '৭y'], 1],
            ['৩(x + ২) প্রসারিত করলে কী হয়?', 'What is 3(x + 2) expanded?', ['৩x + ২', '৩x + ৫', '৩x + ৬', '৫x'], 2],
            ['৪p - ২p + ৫ সরল করলে কী হয়?', 'What is 4p - 2p + 5 simplified?', ['২p + ৫', '৬p + ৫', '২p - ৫', '৫p'], 0],
            ['x + x + ৪ সরল করলে কী হয়?', 'What is x + x + 4 simplified?', ['x + ৪', '২x + ৪', '২x + ৮', 'x² + ৪'], 1],
            ['২m + ৩m - ১ সরল করলে কী হয়?', 'What is 2m + 3m - 1 simplified?', ['৫m - ১', '৫m + ১', 'm - ১', '৬m'], 0],
            ['a = ৫ হলে ৩a - ২-এর মান কত?', 'If a = 5, what is the value of 3a - 2?', ['১০', '১১', '১৩', '১৫'], 2],
            ['৪x + ২y - ৩ রাশিতে কয়টি পদ আছে?', 'How many terms are in 4x + 2y - 3?', ['১', '২', '৩', '৪'], 2],
            ['a = ২, b = ৩ হলে a + 2b কত?', 'If a = 2 and b = 3, what is a + 2b?', ['৫', '৬', '৮', '১০'], 2],
        ],
        5 => [
            ['x + ৭ = ১৫ হলে x কত?', 'If x + 7 = 15, what is x?', ['৭', '৮', '৯', '২২'], 1],
            ['৩x = ২১ হলে x কত?', 'If 3x = 21, what is x?', ['৬', '৭', '১৮', '২৪'], 1],
            ['x/৪ = ৫ হলে x কত?', 'If x/4 = 5, what is x?', ['১', '৯', '২০', '২৫'], 2],
            ['২x + ৩ = ১৩ হলে x কত?', 'If 2x + 3 = 13, what is x?', ['৪', '৫', '৬', '৮'], 1],
            ['x - ৯ = ৪ হলে x কত?', 'If x - 9 = 4, what is x?', ['৫', '১১', '১৩', '৩৬'], 2],
            ['৫ + x = ১২ হলে x কত?', 'If 5 + x = 12, what is x?', ['৫', '৭', '১২', '১৭'], 1],
            ['৪x - ৮ = ১২ হলে x কত?', 'If 4x - 8 = 12, what is x?', ['৪', '৫', '৬', '৮'], 1],
            ['২(x + ৩) = ১৪ হলে x কত?', 'If 2(x + 3) = 14, what is x?', ['৩', '৪', '৫', '৭'], 1],
            ['x/৩ + ২ = ৬ হলে x কত?', 'If x/3 + 2 = 6, what is x?', ['৮', '১০', '১২', '১৮'], 2],
            ['৭x = ০ হলে x কত?', 'If 7x = 0, what is x?', ['-৭', '০', '১', '৭'], 1],
        ],
        6 => [
            ['সরল কোণের পরিমাপ কত?', 'How many degrees are in a straight angle?', ['৯০°', '১২০°', '১৮০°', '৩৬০°'], 2],
            ['সমকোণের পরিমাপ কত?', 'How many degrees are in a right angle?', ['৪৫°', '৯০°', '১৮০°', '২৭০°'], 1],
            ['ত্রিভুজের তিন কোণের সমষ্টি কত?', 'What is the sum of the three angles of a triangle?', ['৯০°', '১৮০°', '২৭০°', '৩৬০°'], 1],
            ['ত্রিভুজের দুই কোণ ৫০° ও ৬০° হলে তৃতীয় কোণ কত?', 'A triangle has angles 50° and 60°. What is its third angle?', ['৬০°', '৭০°', '৮০°', '৯০°'], 1],
            ['৩৫°-এর পূরক কোণ কত?', 'What is the complement of 35°?', ['৪৫°', '৫৫°', '৬৫°', '১৪৫°'], 1],
            ['১১০°-এর সম্পূরক কোণ কত?', 'What is the supplement of 110°?', ['৬০°', '৭০°', '৮০°', '১১০°'], 1],
            ['একটি রেখাংশের প্রান্তবিন্দু কয়টি?', 'How many endpoints does a line segment have?', ['০', '১', '২', 'অসংখ্য'], 2],
            ['চতুর্ভুজের বাহু কয়টি?', 'How many sides does a quadrilateral have?', ['৩', '৪', '৫', '৬'], 1],
            ['বৃত্তের ব্যাসার্ধ ৫ সেমি হলে ব্যাস কত?', 'If a circle has radius 5 cm, what is its diameter?', ['৫ সেমি', '১০ সেমি', '১৫ সেমি', '২৫ সেমি'], 1],
            ['তিন বাহুবিশিষ্ট বহুভুজকে কী বলে?', 'What is a polygon with three sides called?', [
                ['ত্রিভুজ', 'Triangle'],
                ['চতুর্ভুজ', 'Quadrilateral'],
                ['পঞ্চভুজ', 'Pentagon'],
                ['ষড়ভুজ', 'Hexagon'],
            ], 0],
        ],
        7 => [
            ['রেখাংশের লম্বদ্বিখণ্ডক আঁকতে কোন যন্ত্র দুটি লাগে?', 'Which two tools are used to construct a perpendicular bisector?', [
                ['কম্পাস ও স্কেল', 'Compass and ruler'],
                ['ক্যালকুলেটর ও স্কেল', 'Calculator and ruler'],
                ['চাঁদা ও ক্যালকুলেটর', 'Protractor and calculator'],
                ['শুধু চাঁদা', 'Protractor only'],
            ], 0],
            ['রেখাংশের লম্বদ্বিখণ্ডক আঁকতে কম্পাসের ব্যাসার্ধ কেমন হবে?', 'For a perpendicular bisector, how large should the compass radius be?', [
                ['রেখাংশের অর্ধেকের চেয়ে বেশি', 'Greater than half the segment'],
                ['শূন্য', 'Zero'],
                ['রেখাংশের অর্ধেকের চেয়ে কম', 'Less than half the segment'],
                ['রেখাংশের সমান হলেই হবে না', 'It must not equal the segment'],
            ], 0],
            ['কোণদ্বিখণ্ডক একটি কোণকে কীভাবে ভাগ করে?', 'How does an angle bisector divide an angle?', [
                ['দুটি সমান কোণে', 'Into two equal angles'],
                ['তিনটি সমান কোণে', 'Into three equal angles'],
                ['দুটি অসমান কোণে', 'Into two unequal angles'],
                ['কোনো ভাগ করে না', 'It does not divide it'],
            ], 0],
            ['৯০° কোণ আঁকতে কোন যন্ত্রটি সরাসরি সাহায্য করে?', 'Which tool directly helps draw a 90° angle?', [
                ['সমকোণী ত্রিভুজাকার স্কেল', 'Set square'],
                ['কম্পাস', 'Compass'],
                ['থার্মোমিটার', 'Thermometer'],
                ['ঘড়ি', 'Clock'],
            ], 0],
            ['দৈর্ঘ্য মাপতে কোন যন্ত্র ব্যবহার করা হয়?', 'Which tool is used to measure length?', [
                ['স্কেল', 'Ruler'],
                ['কম্পাস', 'Compass'],
                ['চাঁদা', 'Protractor'],
                ['ঘড়ি', 'Clock'],
            ], 0],
            ['কোণের পরিমাপ মাপতে কোন যন্ত্র ব্যবহার করা হয়?', 'Which tool is used to measure an angle?', [
                ['চাঁদা', 'Protractor'],
                ['কম্পাস', 'Compass'],
                ['স্কেল', 'Ruler'],
                ['ব্যালেন্স', 'Balance'],
            ], 0],
            ['৪ সেমি, ৫ সেমি ও ৬ সেমি বাহু দিয়ে ত্রিভুজ আঁকা সম্ভব কেন?', 'Why can a triangle be constructed with sides 4 cm, 5 cm, and 6 cm?', [
                ['যে কোনো দুই বাহুর যোগ তৃতীয় বাহুর চেয়ে বেশি', 'The sum of any two sides is greater than the third'],
                ['সব বাহু সমান', 'All sides are equal'],
                ['একটি বাহু শূন্য', 'One side is zero'],
                ['কোণগুলো ৯০°', 'All angles are 90°'],
            ], 0],
            ['একটি কোণ নকল করতে দুই চাপে কোন বিষয়টি একই রাখতে হয়?', 'When copying an angle with arcs, what must be kept the same?', [
                ['কম্পাসের ব্যাসার্ধ', 'The compass radius'],
                ['কাগজের রং', 'The paper color'],
                ['স্কেলের দৈর্ঘ্য', 'The ruler length'],
                ['কোণের নাম', 'The angle name'],
            ], 0],
            ['পরস্পর লম্ব দুটি সরলরেখা কী কোণ তৈরি করে?', 'What angle do two perpendicular lines form?', ['৪৫°', '৬০°', '৯০°', '১৮০°'], 2],
            ['বৃত্ত বা চাপ আঁকতে কোন যন্ত্র ব্যবহার করা হয়?', 'Which tool is used to draw a circle or arc?', [
                ['কম্পাস', 'Compass'],
                ['চাঁদা', 'Protractor'],
                ['স্কেল', 'Ruler'],
                ['সেট-স্কয়ার', 'Set square'],
            ], 0],
        ],
        8 => [
            ['৪, ৬, ৮-এর গড় কত?', 'What is the mean of 4, 6, and 8?', ['৫', '৬', '৭', '৮'], 1],
            ['৩, ৫, ৭-এর মধ্যক কত?', 'What is the median of 3, 5, and 7?', ['৩', '৫', '৭', '১৫'], 1],
            ['২, ৩, ৩, ৪ উপাত্তের প্রচুরক কত?', 'What is the mode of 2, 3, 3, 4?', ['২', '৩', '৪', '১২'], 1],
            ['২, ৫, ৯ উপাত্তের পরিসর কত?', 'What is the range of 2, 5, and 9?', ['৪', '৭', '৯', '১৬'], 1],
            ['২, ৪, ৬, ৮-এর গড় কত?', 'What is the mean of 2, 4, 6, and 8?', ['৪', '৫', '৬', '২০'], 1],
            ['কোনো মান উপাত্তে যতবার আসে, সেই সংখ্যাকে কী বলে?', 'What do we call the number of times a value occurs in data?', [
                ['গণসংখ্যা', 'Frequency'],
                ['মধ্যক', 'Median'],
                ['পরিসর', 'Range'],
                ['গড়', 'Mean'],
            ], 0],
            ['৫, ৭, ৯-এর মধ্যক কত?', 'What is the median of 5, 7, and 9?', ['৫', '৭', '৯', '২১'], 1],
            ['একটি গণসংখ্যা সারণিতে সব গণসংখ্যার যোগফল কী বোঝায়?', 'What does the sum of all frequencies in a frequency table represent?', [
                ['মোট উপাত্তের সংখ্যা', 'The total number of data values'],
                ['সবচেয়ে বড় উপাত্ত', 'The largest data value'],
                ['উপাত্তের গড়', 'The mean of the data'],
                ['উপাত্তের পরিসর', 'The range of the data'],
            ], 0],
            ['বিভিন্ন শ্রেণির সংখ্যা তুলনা করতে কোন চিত্রটি উপযোগী?', 'Which chart is useful for comparing values in different categories?', [
                ['দণ্ডচিত্র', 'Bar graph'],
                ['রেখাংশ', 'Line segment'],
                ['বৃত্তের ব্যাস', 'Circle diameter'],
                ['কোণদ্বিখণ্ডক', 'Angle bisector'],
            ], 0],
            ['উপাত্ত ১, ২, ২, ২, ৫-এর প্রচুরক কত?', 'What is the mode of the data 1, 2, 2, 2, 5?', ['১', '২', '৩', '৫'], 1],
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $versionId = DB::table('curriculum_versions')
                ->where('name', 'NCTB ২০২৬')
                ->value('id');

            if (! $versionId) {
                $versionId = DB::table('curriculum_versions')->insertGetId([
                    'name' => 'NCTB ২০২৬',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach (['bangla' => 0, 'english' => 1] as $medium => $languageIndex) {
                $subjectName = $medium === 'bangla' ? 'গণিত' : 'Mathematics';
                $subject = DB::table('subjects')
                    ->where('version_id', $versionId)
                    ->where('class_level', 6)
                    ->where('medium', $medium)
                    ->where('name', $subjectName)
                    ->first();

                $subjectId = $subject?->id ?? DB::table('subjects')->insertGetId([
                    'version_id' => $versionId,
                    'name' => $subjectName,
                    'class_level' => 6,
                    'medium' => $medium,
                    'stream' => null,
                    'is_fourth_subject' => false,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('test_blueprints')->updateOrInsert(
                    ['subject_id' => $subjectId],
                    [
                        'mcq_count' => 10,
                        'short_count' => 3,
                        'creative_count' => 1,
                        'mcq_minutes' => 10,
                        'short_minutes' => 9,
                        'creative_minutes_per_q' => 20,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                foreach (self::CHAPTERS as $chapterIndex => $names) {
                    $chapterName = $names[$languageIndex];
                    $chapter = DB::table('chapters')
                        ->where('subject_id', $subjectId)
                        ->where('name', $chapterName)
                        ->first();

                    $chapterId = $chapter?->id ?? DB::table('chapters')->insertGetId([
                        'subject_id' => $subjectId,
                        'name' => $chapterName,
                        'order_no' => $chapterIndex + 1,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $conceptName = $medium === 'bangla'
                        ? $chapterName.' — অনুশীলন'
                        : $chapterName.' — Practice';
                    $concept = DB::table('concepts')
                        ->where('chapter_id', $chapterId)
                        ->where('name', $conceptName)
                        ->first();
                    $conceptId = $concept?->id ?? DB::table('concepts')->insertGetId([
                        'chapter_id' => $chapterId,
                        'name' => $conceptName,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    foreach (self::QUESTIONS[$chapterIndex + 1] as $questionIndex => $question) {
                        [$stem, $englishStem, $options, $correctIndex] = $question;
                        $localizedStem = $medium === 'bangla' ? $stem : $englishStem;

                        $exists = DB::table('questions')
                            ->join('question_versions as qv', 'qv.question_id', '=', 'questions.id')
                            ->where('questions.chapter_id', $chapterId)
                            ->where('questions.type', 'mcq')
                            ->where('qv.stem', $localizedStem)
                            ->exists();
                        if ($exists) {
                            continue;
                        }

                        $questionId = DB::table('questions')->insertGetId([
                            'chapter_id' => $chapterId,
                            'type' => 'mcq',
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $versionIdForQuestion = DB::table('question_versions')->insertGetId([
                            'question_id' => $questionId,
                            'version_number' => 1,
                            'status' => 'published',
                            'stem' => $localizedStem,
                            'textbook_ref' => 'NCTB 2026 Class 6 Mathematics, Chapter '.($chapterIndex + 1).' (original question)',
                            'marks' => 1,
                            'concept_id' => $conceptId,
                            'published_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $partId = DB::table('parts')->insertGetId([
                            'question_version_id' => $versionIdForQuestion,
                            'prompt' => $localizedStem,
                            'marks' => 1,
                            'order_no' => 1,
                        ]);

                        foreach ($options as $optionIndex => $option) {
                            $text = is_array($option) ? $option[$languageIndex] : $this->localizedDigits($option, $medium);
                            DB::table('mcq_options')->insert([
                                'part_id' => $partId,
                                'text' => $text,
                                'is_correct' => $optionIndex === $correctIndex,
                                'order_no' => $optionIndex + 1,
                            ]);
                        }
                    }
                }
            }
        });
    }

    private function localizedDigits(string $value, string $medium): string
    {
        return $medium === 'bangla'
            ? strtr($value, '0123456789', '০১২৩৪৫৬৭৮৯')
            : $value;
    }
}
