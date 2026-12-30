<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class6BanglaGrammarSeeder extends Seeder
{
    private const CHAPTERS = [
        ['ভাষা ও বাংলা ভাষা', 'Language and the Bangla Language'],
        ['ধ্বনিতত্ত্ব', 'Phonology'],
        ['রূপতত্ত্ব', 'Morphology'],
        ['বাক্যতত্ত্ব', 'Syntax'],
        ['বাগর্থ', 'Word and Sentence Meaning'],
        ['বানান', 'Spelling'],
        ['বিরামচিহ্ন', 'Punctuation'],
        ['অভিধান', 'Dictionary'],
        ['অনুধাবন', 'Reading Comprehension'],
        ['সারাংশ ও সারমর্ম রচনা', 'Writing a Summary and a Gist'],
        ['ভাবসম্প্রসারণ', 'Expanding an Idea'],
        ['পত্র রচনা', 'Letter Writing'],
        ['অনুচ্ছেদ রচনা', 'Paragraph Writing'],
        ['প্রবন্ধ রচনা', 'Essay Writing'],
    ];

    /**
     * Each item contains Bangla/English stems, paired localized options, and the zero-based answer index.
     *
     * @var array<int, array<int, array{string, string, array<int, array{string, string}>, int}>>
     */
    private const QUESTIONS = [
        1 => [
            ['ভাষার প্রধান কাজ কী?', 'What is the main function of language?', [['মনের ভাব প্রকাশ ও যোগাযোগ করা', 'To express ideas and communicate'], ['শুধু ছবি আঁকা', 'Only to draw pictures'], ['শুধু হিসাব করা', 'Only to calculate'], ['শুধু গান গাওয়া', 'Only to sing']], 0],
            ['ভাষার দুটি প্রধান রূপ কোনটি?', 'What are the two main forms of language?', [['মৌখিক ও লিখিত', 'Oral and written'], ['দৃশ্য ও অদৃশ্য', 'Visible and invisible'], ['দেশি ও বিদেশি', 'Local and foreign'], ['ছোট ও বড়', 'Small and large']], 0],
            ['কথা বলার সময় ভাষা কোন রূপে ব্যবহৃত হয়?', 'Which form of language is used when speaking?', [['মৌখিক', 'Oral'], ['লিখিত', 'Written'], ['চিত্রলিপি', 'Pictographic'], ['সংকেতলিপি', 'Coded writing']], 0],
            ['অক্ষর লিখে ভাব প্রকাশ করা ভাষার কোন রূপ?', 'Which form of language expresses ideas using written letters?', [['লিখিত', 'Written'], ['মৌখিক', 'Oral'], ['অঙ্গভঙ্গি', 'Gestural'], ['বাদ্যযন্ত্র', 'Musical']], 0],
            ['শিশু সাধারণত প্রথম যে ভাষা শেখে তাকে কী বলে?', 'What is the language a child usually learns first called?', [['মাতৃভাষা', 'Mother tongue'], ['বিদেশি ভাষা', 'Foreign language'], ['ইশারা', 'Gesture'], ['উপলিপি', 'Subscript']], 0],
            ['বাংলা ভাষা কোন দেশের রাষ্ট্রভাষা?', 'In which country is Bangla the state language?', [['বাংলাদেশ', 'Bangladesh'], ['জাপান', 'Japan'], ['মিশর', 'Egypt'], ['নেপাল', 'Nepal']], 0],
            ['একই ভাষার আঞ্চলিক রূপকে কী বলা হয়?', 'What is a regional variety of the same language called?', [['উপভাষা', 'Dialect'], ['বর্ণ', 'Letter'], ['বাক্য', 'Sentence'], ['প্রবাদ', 'Proverb']], 0],
            ['কোন যোগাযোগপদ্ধতিতে হাতের ইশারা ব্যবহার করা হয়?', 'Which communication method uses hand signs?', [['সংকেত ভাষা', 'Sign language'], ['লিখিত ভাষা', 'Written language'], ['উপভাষা', 'Dialect'], ['শব্দকোষ', 'Glossary']], 0],
            ['ভাষার মাধ্যমে মানুষ কী প্রকাশ করতে পারে?', 'What can people express through language?', [['ভাব, অনুভূতি ও অভিজ্ঞতা', 'Ideas, feelings, and experiences'], ['শুধু উচ্চতা', 'Only height'], ['শুধু আবহাওয়া', 'Only weather'], ['শুধু রং', 'Only colors']], 0],
            ['পরস্পরের কথা বুঝতে ভাষার কোন দিকটি জরুরি?', 'What aspect of language is essential for understanding one another?', [['অর্থপূর্ণ সংকেত ও প্রচলিত নিয়ম', 'Meaningful signs and shared conventions'], ['শুধু সুন্দর হাতের লেখা', 'Only beautiful handwriting'], ['শুধু জোরে কথা বলা', 'Only speaking loudly'], ['শুধু একই বয়স হওয়া', 'Only being the same age']], 0],
        ],
        2 => [
            ['বাগ্‌যন্ত্রের সাহায্যে তৈরি অর্থপূর্ণ ধ্বনিকে কী বলে?', 'What do we call a meaningful sound made by the speech organs?', [['ভাষার ধ্বনি', 'A speech sound'], ['বিরামচিহ্ন', 'Punctuation'], ['অনুচ্ছেদ', 'Paragraph'], ['প্রবাদ', 'Proverb']], 0],
            ['এক বা একাধিক ধ্বনি মিলে কী গঠিত হয়?', 'What is formed by one or more sounds?', [['শব্দ', 'A word'], ['অনুচ্ছেদ', 'A paragraph'], ['প্রবন্ধ', 'An essay'], ['বিরামচিহ্ন', 'A punctuation mark']], 0],
            ['ধ্বনি লেখার জন্য ব্যবহৃত চিহ্নকে কী বলে?', 'What is a written sign used to represent a sound called?', [['বর্ণ', 'A letter'], ['বাক্য', 'A sentence'], ['সারাংশ', 'A summary'], ['উপভাষা', 'A dialect']], 0],
            ['যে বর্ণ উচ্চারণে অন্য বর্ণের সাহায্য লাগে না, তাকে কী বলে?', 'What is a letter that can be pronounced without another letter called?', [['স্বরবর্ণ', 'A vowel'], ['ব্যঞ্জনবর্ণ', 'A consonant'], ['যুক্তবর্ণ', 'A conjunct letter'], ['যতিচিহ্ন', 'A punctuation mark']], 0],
            ['যে বর্ণ উচ্চারণে স্বরবর্ণের সহায়তা লাগে, তাকে কী বলে?', 'What is a letter that needs a vowel’s help in pronunciation called?', [['ব্যঞ্জনবর্ণ', 'A consonant'], ['স্বরবর্ণ', 'A vowel'], ['শব্দ', 'A word'], ['বাক্য', 'A sentence']], 0],
            ['“ক” থেকে “খ” করলে “কাল” শব্দটি “খাল” হয়—এতে কী বদলেছে?', 'Changing “k” to “kh” changes “kal” to “khal.” What has changed?', [['একটি ধ্বনি', 'One sound'], ['পুরো অনুচ্ছেদ', 'The whole paragraph'], ['বিরামচিহ্ন', 'The punctuation'], ['বাক্যের ক্রম', 'The sentence order']], 0],
            ['“অ” কোন ধরনের বর্ণ?', 'What type of letter is “অ” (a)?', [['স্বরবর্ণ', 'A vowel'], ['ব্যঞ্জনবর্ণ', 'A consonant'], ['যুক্তবর্ণ', 'A conjunct letter'], ['যতিচিহ্ন', 'A punctuation mark']], 0],
            ['“ক” কোন ধরনের বর্ণ?', 'What type of letter is “ক” (ka)?', [['ব্যঞ্জনবর্ণ', 'A consonant'], ['স্বরবর্ণ', 'A vowel'], ['দাঁড়ি', 'A full stop'], ['শব্দ', 'A word']], 0],
            ['কথার সময় উচ্চারিত ধ্বনি কোনটির সঙ্গে সম্পর্কিত?', 'Which unit is directly related to a sound spoken aloud?', [['উচ্চারণ', 'Pronunciation'], ['অনুচ্ছেদ', 'A paragraph'], ['অভিধান', 'A dictionary'], ['সারমর্ম', 'A gist']], 0],
            ['ভাষার ধ্বনি হতে হলে আওয়াজটি কেমন হওয়া দরকার?', 'What must a sound be like to count as a speech sound?', [['অর্থবোধক ও ভাষায় ব্যবহৃত', 'Meaningful and used in language'], ['যেকোনো পশুর ডাক', 'Any animal call'], ['শুধু দীর্ঘ', 'Only long'], ['শুধু জোরে', 'Only loud']], 0],
        ],
        3 => [
            ['শব্দের মূল অংশকে কী বলা হয়?', 'What is the main base of a word called?', [['প্রকৃতি', 'A root or base'], ['বিরামচিহ্ন', 'Punctuation'], ['অনুচ্ছেদ', 'A paragraph'], ['সারাংশ', 'A summary']], 0],
            ['প্রকৃতির আগে যুক্ত হয়ে নতুন শব্দ গঠন করে কোনটি?', 'What can attach before a base to form a new word?', [['উপসর্গ', 'A prefix'], ['বিভক্তি', 'An inflectional ending'], ['দাঁড়ি', 'A full stop'], ['যোজক', 'A conjunction']], 0],
            ['প্রকৃতির পরে যুক্ত হয়ে শব্দ গঠন করে কোনটি?', 'What can attach after a base to form a word?', [['প্রত্যয়', 'A suffix'], ['উপসর্গ', 'A prefix'], ['কমা', 'A comma'], ['উদ্ধৃতি চিহ্ন', 'Quotation marks']], 0],
            ['“অসুখ” শব্দে “অ” কী?', 'What is “অ” (a-) in the word “অসুখ” (unwellness)?', [['উপসর্গ', 'A prefix'], ['প্রত্যয়', 'A suffix'], ['বিশেষ্য', 'A noun'], ['বিরামচিহ্ন', 'Punctuation']], 0],
            ['“বন্ধুত্ব” শব্দে “ত্ব” কী কাজ করেছে?', 'What function does “ত্ব” serve in “বন্ধুত্ব” (friendship)?', [['প্রত্যয় হিসেবে নতুন শব্দ গঠন', 'It forms a new word as a suffix'], ['বাক্যের শেষে বিরতি', 'A pause at the end of a sentence'], ['শব্দের আগে উপসর্গ', 'A prefix before a word'], ['বাক্যকে প্রশ্ন করা', 'Turning a sentence into a question']], 0],
            ['একটি শব্দের বদলে আরেকটি শব্দ বসিয়ে নতুন অর্থবোধক শব্দ হলে, তা কী?', 'What is formed when a word part is replaced to create a meaningful new word?', [['শব্দগঠন', 'Word formation'], ['অনুচ্ছেদ', 'A paragraph'], ['বিরাম', 'A pause'], ['সারমর্ম', 'A gist']], 0],
            ['“পাঠক” শব্দে “পাঠ” কোন অংশ?', 'What part is “পাঠ” (reading) in “পাঠক” (reader)?', [['শব্দের প্রকৃতি', 'The word base'], ['বিরামচিহ্ন', 'Punctuation'], ['বাক্যের ক্রিয়া', 'The sentence verb'], ['উপসর্গ', 'A prefix']], 0],
            ['“অন্যায়” শব্দে “অ” যুক্ত হওয়ায় কী অর্থ তৈরি হয়েছে?', 'What meaning is created by adding “অ” to “ন্যায়” (justice)?', [['ন্যায়ের বিপরীত অর্থ', 'The opposite of justice'], ['ন্যায়ের বহুবচন', 'The plural of justice'], ['একটি প্রশ্ন', 'A question'], ['একটি বিরতি', 'A pause']], 0],
            ['শব্দের গঠন নিয়ে ব্যাকরণের কোন শাখায় আলোচনা হয়?', 'Which branch of grammar studies word structure?', [['রূপতত্ত্ব', 'Morphology'], ['বাক্যতত্ত্ব', 'Syntax'], ['বাগর্থ', 'Semantics'], ['বিরামচিহ্ন', 'Punctuation']], 0],
            ['শব্দে উপসর্গ বা প্রত্যয় যোগ করলে সাধারণত কী হয়?', 'What usually happens when a prefix or suffix is added to a word base?', [['নতুন শব্দ বা নতুন অর্থ তৈরি হয়', 'A new word or meaning is formed'], ['শব্দটি বিরামচিহ্ন হয়', 'The word becomes punctuation'], ['বাক্যটি প্রশ্ন হয়ে যায়', 'The sentence becomes a question'], ['শব্দের উচ্চারণ বন্ধ হয়', 'The word can no longer be pronounced']], 0],
        ],
        4 => [
            ['যে উক্তি সম্পূর্ণ ভাব প্রকাশ করে তাকে কী বলে?', 'What do we call an utterance that expresses a complete thought?', [['বাক্য', 'A sentence'], ['ধ্বনি', 'A sound'], ['বর্ণ', 'A letter'], ['উপসর্গ', 'A prefix']], 0],
            ['একটি বাক্যের অর্থ বুঝতে কোন দুটি পক্ষের যোগাযোগ দরকার?', 'Which two sides communicate in a sentence?', [['বক্তা ও শ্রোতা', 'A speaker and a listener'], ['লেখক ও মুদ্রক', 'An author and a printer'], ['ক্রেতা ও বিক্রেতা', 'A buyer and a seller'], ['চাষি ও কারিগর', 'A farmer and an artisan']], 0],
            ['“আমরা গ্রামে বাস করি।” বাক্যটি কোন ধরনের?', 'What type of sentence is “We live in a village”?', [['বিবৃতিমূলক', 'Declarative'], ['প্রশ্নবোধক', 'Interrogative'], ['আদেশসূচক', 'Imperative'], ['বিস্ময়সূচক', 'Exclamatory']], 0],
            ['“তুমি কি বইটি পড়েছ?” বাক্যটি কোন ধরনের?', 'What type of sentence is “Have you read the book?”', [['প্রশ্নবোধক', 'Interrogative'], ['বিবৃতিমূলক', 'Declarative'], ['আদেশসূচক', 'Imperative'], ['প্রার্থনাসূচক', 'Optative']], 0],
            ['“দয়া করে দরজাটি বন্ধ করো।” বাক্যটি কী প্রকাশ করে?', 'What does “Please close the door” express?', [['অনুরোধ', 'A request'], ['প্রশ্ন', 'A question'], ['বিস্ময়', 'Surprise'], ['অতীত ঘটনা', 'A past event']], 0],
            ['একটি বাক্যের শব্দগুলো কোনভাবে সাজানো থাকা দরকার?', 'How should the words in a sentence be arranged?', [['অর্থপূর্ণ ও ব্যাকরণসম্মত ক্রমে', 'In a meaningful and grammatical order'], ['যেকোনো এলোমেলো ক্রমে', 'In any random order'], ['শুধু বর্ণানুক্রমে', 'Only alphabetically'], ['শুধু ছোট থেকে বড়', 'Only from short to long']], 0],
            ['“আহা, কী সুন্দর ফুল!” বাক্যটি কোন ভাব প্রকাশ করে?', 'What feeling does “Ah, what a beautiful flower!” express?', [['বিস্ময় বা আবেগ', 'Wonder or emotion'], ['সাধারণ নির্দেশ', 'A plain instruction'], ['তথ্য অনুসন্ধান', 'A request for information'], ['শর্ত', 'A condition']], 0],
            ['বাক্যের শেষে সাধারণত কোন চিহ্ন বসে?', 'Which mark is generally placed at the end of a sentence?', [['দাঁড়ি বা উপযুক্ত সমাপ্তিচিহ্ন', 'A full stop or suitable end mark'], ['হাইফেন', 'A hyphen'], ['বন্ধনী', 'Parentheses'], ['কমা', 'A comma']], 0],
            ['“যদি মন দিয়ে পড়ো, তবে ভালো করবে।” বাক্যটি কোন সম্পর্ক দেখায়?', 'What relationship does “If you study attentively, you will do well” show?', [['শর্ত ও ফল', 'A condition and its result'], ['প্রশ্ন ও উত্তর', 'A question and an answer'], ['সম্বোধন ও নাম', 'An address and a name'], ['তুলনা ও রং', 'A comparison and a color']], 0],
            ['বাক্যে ক্রিয়াপদ সাধারণত কী জানায়?', 'What does a verb generally tell us in a sentence?', [['কাজ বা অবস্থা', 'An action or state'], ['শুধু নাম', 'Only a name'], ['বিরতি', 'A pause'], ['শব্দের বানান', 'A word’s spelling']], 0],
        ],
        5 => [
            ['অভিধানে সাধারণত শব্দের কোন তথ্য থাকে?', 'What information about a word is usually found in a dictionary?', [['অর্থ', 'Meaning'], ['বাক্যের বক্তা', 'The speaker of a sentence'], ['অনুচ্ছেদের দৈর্ঘ্য', 'The length of a paragraph'], ['লেখকের বয়স', 'The author’s age']], 0],
            ['একই শব্দ ভিন্ন প্রসঙ্গে ভিন্ন অর্থ দিতে পারে—এটি কোন বিষয়?', 'A word may have different meanings in different contexts. Which topic is this?', [['বাগর্থ', 'Semantics'], ['বর্ণমালা', 'The alphabet'], ['বিরামচিহ্ন', 'Punctuation'], ['হস্তাক্ষর', 'Handwriting']], 0],
            ['“আমার মন পুড়ছে” বাক্যে “পুড়ছে” কী বোঝায়?', 'What does “burning” mean in “My heart is burning”?', [['মনের কষ্ট বা যন্ত্রণা', 'Emotional pain or distress'], ['আগুনে দগ্ধ হওয়া', 'Being burned by fire'], ['রান্না করা', 'Cooking'], ['রং করা', 'Painting']], 0],
            ['শব্দের আভিধানিক অর্থ কোথায় খুঁজে পাওয়া যায়?', 'Where can a word’s dictionary meaning be found?', [['অভিধানে', 'In a dictionary'], ['শুধু ছবিতে', 'Only in a picture'], ['শিরোনামে', 'In a title'], ['দাঁড়িতে', 'At a full stop']], 0],
            ['কোন বিষয় বাক্যের প্রসঙ্গ অনুযায়ী অর্থ বোঝাতে সাহায্য করে?', 'What helps explain meaning according to a sentence’s context?', [['প্রসঙ্গ', 'Context'], ['বর্ণের আকার', 'The shape of a letter'], ['পাতার রং', 'The color of a page'], ['শব্দের দৈর্ঘ্য', 'The length of a word']], 0],
            ['“সে পরীক্ষায় ভালো ফল করেছে”—এখানে “ফল” বলতে কী বোঝায়?', 'What does “result” mean in “She did well in the examination”?', [['পরীক্ষার পরিণাম', 'The outcome of the examination'], ['গাছের ফল', 'Fruit from a tree'], ['ফুলের পাপড়ি', 'A flower petal'], ['খাবারের স্বাদ', 'The taste of food']], 0],
            ['একটি শব্দের একাধিক অর্থ থাকতে পারে কি?', 'Can one word have more than one meaning?', [['হ্যাঁ, প্রসঙ্গভেদে থাকতে পারে', 'Yes, depending on context'], ['না, কখনোই নয়', 'No, never'], ['শুধু কবিতায় পারে', 'Only in poetry'], ['শুধু বিদেশি শব্দে পারে', 'Only in foreign words']], 0],
            ['“ঠান্ডা মাথায় ভাবো” কথাটিতে “ঠান্ডা” কোন অর্থে ব্যবহৃত?', 'What does “cool” mean in “Think with a cool head”?', [['শান্ত ও স্থিরভাবে', 'Calmly and steadily'], ['কম তাপমাত্রায়', 'At a low temperature'], ['বরফ দিয়ে', 'With ice'], ['ভেজা অবস্থায়', 'While wet']], 0],
            ['শব্দ ও বাক্যের অর্থ নিয়ে আলোচনা করে কোন শাখা?', 'Which branch discusses the meaning of words and sentences?', [['বাগর্থ', 'Semantics'], ['ধ্বনিতত্ত্ব', 'Phonology'], ['রূপতত্ত্ব', 'Morphology'], ['বিরামচিহ্ন', 'Punctuation']], 0],
            ['বাগর্থ বুঝতে পাঠকের কোন দক্ষতা কাজে লাগে?', 'Which reader skill helps in understanding meaning?', [['প্রসঙ্গ ও ব্যবহারের দিকে মনোযোগ', 'Paying attention to context and usage'], ['শুধু অক্ষর গোনা', 'Only counting letters'], ['পাতা ভাঁজ করা', 'Folding the page'], ['বাক্য না পড়া', 'Not reading the sentence']], 0],
        ],
        6 => [
            ['প্রমিত বানান বলতে কী বোঝায়?', 'What does standard spelling mean?', [['স্বীকৃত নিয়ম অনুযায়ী শব্দ লেখা', 'Writing words according to accepted rules'], ['যেভাবে খুশি লেখা', 'Writing in any preferred way'], ['শুধু বড় অক্ষরে লেখা', 'Writing only in capital letters'], ['শব্দ বাদ দিয়ে লেখা', 'Writing by omitting words']], 0],
            ['কোনো শব্দের সঠিক বানান যাচাই করতে কোথায় দেখা যায়?', 'Where can you check the correct spelling of a word?', [['অভিধান', 'A dictionary'], ['ক্যালেন্ডার', 'A calendar'], ['মানচিত্র', 'A map'], ['ঘড়ি', 'A clock']], 0],
            ['একই লেখায় একই শব্দের বানান কেমন রাখা উচিত?', 'How should the spelling of the same word be kept within one text?', [['একই ও নিয়মমাফিক', 'Consistent and rule-based'], ['প্রতিবার আলাদা', 'Different each time'], ['এলোমেলো', 'Random'], ['শুধু সংক্ষিপ্ত', 'Always abbreviated']], 0],
            ['“বাংলাদেশ” শব্দের প্রথম বর্ণ কোনটি?', 'What is the first letter of “বাংলাদেশ” (Bangladesh)?', [['ব', 'The letter ba'], ['আ', 'The letter a'], ['দ', 'The letter da'], ['শ', 'The letter sha']], 0],
            ['বানান ভুল হলে পাঠকের কী অসুবিধা হতে পারে?', 'What difficulty can a spelling error cause a reader?', [['শব্দের অর্থ বুঝতে বিভ্রান্তি', 'Confusion about the word’s meaning'], ['পাতা দ্রুত উল্টানো', 'Turning pages faster'], ['কাগজ ভারী হওয়া', 'The paper becoming heavier'], ['লেখা রঙিন হওয়া', 'The writing becoming colorful']], 0],
            ['নতুন বা অপরিচিত শব্দের বানান শেখার ভালো উপায় কী?', 'What is a good way to learn the spelling of an unfamiliar word?', [['অভিধান দেখে সঠিক রূপটি মনে রাখা', 'Check a dictionary and learn the correct form'], ['অনুমান করে বারবার লেখা', 'Guess and write it repeatedly'], ['স্বরবর্ণ বাদ দেওয়া', 'Omit the vowels'], ['শব্দটি না পড়া', 'Avoid reading the word']], 0],
            ['লেখা জমা দেওয়ার আগে বানান পরীক্ষা কেন করা হয়?', 'Why should spelling be checked before submitting writing?', [['ভুল সংশোধন ও স্পষ্টতা নিশ্চিত করতে', 'To correct errors and ensure clarity'], ['লেখা লম্বা করতে', 'To make the writing longer'], ['অনুচ্ছেদ মুছে দিতে', 'To erase paragraphs'], ['শিরোনাম লুকাতে', 'To hide the title']], 0],
            ['বাংলা বানান শেখার ক্ষেত্রে কোনটি সহায়ক?', 'Which resource helps when learning Bangla spelling?', [['পাঠ্যবই ও নির্ভরযোগ্য অভিধান', 'Textbooks and a reliable dictionary'], ['শুধু অনুমান', 'Guesswork only'], ['অন্যের ভুল নকল করা', 'Copying someone else’s errors'], ['বিরামচিহ্ন বাদ দেওয়া', 'Omitting punctuation']], 0],
            ['বানান অধ্যায়ে প্রধানত কী শেখা হয়?', 'What is mainly learned in the spelling chapter?', [['শব্দের শুদ্ধ লিখিত রূপ', 'The correct written form of words'], ['কবিতার ছন্দমাত্রা', 'Poetic meter'], ['চিঠির ডাকটিকিট', 'Postage stamps for letters'], ['বাক্যের আবেগ', 'The emotion of a sentence']], 0],
            ['একটি শব্দের উচ্চারণ ও বানান নিয়ে সন্দেহ হলে কী করা উচিত?', 'What should you do when unsure about a word’s pronunciation or spelling?', [['শিক্ষক বা অভিধানের সাহায্য নেওয়া', 'Consult a teacher or dictionary'], ['নিজে নতুন বানান বানানো', 'Invent a new spelling'], ['শব্দটি সব সময় বড় করে লেখা', 'Always write it in large letters'], ['বাক্য থেকে শব্দটি বাদ দেওয়া', 'Delete the word from the sentence']], 0],
        ],
        7 => [
            ['বাক্যের শেষে সাধারণত কোন বিরামচিহ্ন বসে?', 'Which punctuation mark usually ends a declarative sentence?', [['দাঁড়ি', 'A full stop'], ['কমা', 'A comma'], ['হাইফেন', 'A hyphen'], ['কোলন', 'A colon']], 0],
            ['প্রশ্নবোধক বাক্যের শেষে কোন চিহ্ন বসে?', 'Which mark is placed at the end of a question?', [['প্রশ্নবোধক চিহ্ন', 'A question mark'], ['দাঁড়ি', 'A full stop'], ['কমা', 'A comma'], ['উদ্ধৃতি চিহ্ন', 'Quotation marks']], 0],
            ['একই বাক্যে অল্প বিরতি বোঝাতে কোন চিহ্ন ব্যবহার করা হয়?', 'Which mark is used for a short pause within a sentence?', [['কমা', 'A comma'], ['দাঁড়ি', 'A full stop'], ['প্রশ্নবোধক চিহ্ন', 'A question mark'], ['বন্ধনী', 'Parentheses']], 0],
            ['উদ্ধৃত কারও সরাসরি কথা দেখাতে কোন চিহ্ন ব্যবহার হয়?', 'Which mark can show someone’s exact spoken words?', [['উদ্ধৃতি চিহ্ন', 'Quotation marks'], ['কমা', 'A comma'], ['হাইফেন', 'A hyphen'], ['দাঁড়ি', 'A full stop']], 0],
            ['“বাহ, কী চমৎকার!” বাক্যের শেষে কোন চিহ্নটি উপযুক্ত?', 'Which mark is suitable at the end of “Wow, how wonderful!”?', [['বিস্ময়সূচক চিহ্ন', 'An exclamation mark'], ['প্রশ্নবোধক চিহ্ন', 'A question mark'], ['কমা', 'A comma'], ['কোলন', 'A colon']], 0],
            ['তালিকার কয়েকটি উপাদান আলাদা করতে কোন চিহ্ন কাজে লাগে?', 'Which mark can separate items in a list?', [['কমা', 'A comma'], ['প্রশ্নবোধক চিহ্ন', 'A question mark'], ['দাঁড়ি', 'A full stop'], ['উদ্ধৃতি চিহ্ন', 'Quotation marks']], 0],
            ['বিরামচিহ্ন লেখায় কী সাহায্য করে?', 'How does punctuation help writing?', [['বিরতি, ভাব ও বাক্যের ধরন বুঝতে', 'Readers understand pauses, meaning, and sentence type'], ['শুধু শব্দের রং বদলাতে', 'Only change the color of words'], ['অক্ষরের উচ্চতা বাড়াতে', 'Increase the height of letters'], ['কাগজের মাপ নির্ধারণে', 'Determine paper size']], 0],
            ['“তুমি কোথায় যাচ্ছ?” বাক্যটি কোন চিহ্ন দিয়ে শেষ হয়?', 'Which mark ends “Where are you going?”?', [['প্রশ্নবোধক চিহ্ন', 'A question mark'], ['দাঁড়ি', 'A full stop'], ['কমা', 'A comma'], ['হাইফেন', 'A hyphen']], 0],
            ['“রাহিম, দরজাটি খোলো।” বাক্যে “রাহিম”-এর পরে কমা কেন?', 'Why is there a comma after “Rahim” in “Rahim, open the door”?', [['সম্বোধন আলাদা করে দেখাতে', 'To set off the direct address'], ['প্রশ্ন করতে', 'To make it a question'], ['উদ্ধৃতি শুরু করতে', 'To begin a quotation'], ['বাক্য শেষ করতে', 'To end the sentence']], 0],
            ['বিরামচিহ্ন না থাকলে পাঠকের কী হতে পারে?', 'What may happen to a reader if punctuation is missing?', [['বাক্যের অর্থ ও বিরতি বুঝতে অসুবিধা', 'Difficulty understanding sentence meaning and pauses'], ['শব্দগুলো নিজে থেকেই মুছে যাবে', 'The words will disappear'], ['পাতার সংখ্যা কমবে', 'The number of pages will decrease'], ['সব শব্দ বিশেষ্য হবে', 'All words will become nouns']], 0],
        ],
        8 => [
            ['অভিধানে শব্দগুলো সাধারণত কোন ক্রমে সাজানো থাকে?', 'In what order are words usually arranged in a dictionary?', [['বর্ণানুক্রমে', 'Alphabetically'], ['দৈর্ঘ্য অনুযায়ী', 'By length'], ['রঙ অনুযায়ী', 'By color'], ['গল্পের ক্রমে', 'In story order']], 0],
            ['অভিধান ব্যবহারের আগে কোনটি জানা সহায়ক?', 'What is helpful to know before using a dictionary?', [['বর্ণমালার ক্রম', 'Alphabetical order'], ['ঋতুর নাম', 'The names of seasons'], ['গণিতের সূত্র', 'Mathematical formulas'], ['মানচিত্রের চিহ্ন', 'Map symbols']], 0],
            ['কোনো শব্দের অর্থ খুঁজতে অভিধানে কী খোঁজা হয়?', 'What do you look up in a dictionary to find a word’s meaning?', [['শব্দটির মূল লিখিত রূপ', 'The word’s written form'], ['শুধু বাক্যের শেষ চিহ্ন', 'Only the sentence-ending mark'], ['লেখকের ঠিকানা', 'The author’s address'], ['পাতার নম্বর ছাড়া কিছু নয়', 'Nothing but a page number']], 0],
            ['সমার্থক শব্দ খুঁজতে কোন বইটি কাজে লাগে?', 'Which book can help you find synonyms?', [['অভিধান', 'A dictionary'], ['ক্যালেন্ডার', 'A calendar'], ['মানচিত্র', 'A map'], ['খাতা', 'A notebook']], 0],
            ['একটি শব্দের বিপরীত অর্থ জানার জন্য কোথায় দেখা যায়?', 'Where can you look to learn a word’s opposite meaning?', [['অভিধান', 'A dictionary'], ['ঘড়ি', 'A clock'], ['আবহাওয়ার তালিকা', 'A weather chart'], ['রেল সময়সূচি', 'A train timetable']], 0],
            ['বর্ণানুক্রমে সাজানো শব্দ খুঁজতে কোন কৌশলটি কাজে লাগে?', 'What helps locate a word in alphabetical order?', [['প্রথম বর্ণ মিলিয়ে খোঁজা', 'Start by matching the first letter'], ['শেষ পৃষ্ঠা থেকে পড়া', 'Read from the last page'], ['পাতার রং দেখা', 'Check the page color'], ['শব্দের অর্থ আন্দাজ করা', 'Guess the word’s meaning']], 0],
            ['দ্বিভাষিক অভিধান কী তথ্য দিতে পারে?', 'What information can a bilingual dictionary provide?', [['এক ভাষার শব্দের অন্য ভাষার সমতুল্য', 'An equivalent word in another language'], ['শুধু ছবি আঁকার নিয়ম', 'Only rules for drawing'], ['শুধু দেশের রাজধানী', 'Only national capitals'], ['শুধু কবিতার ছন্দ', 'Only poetic meter']], 0],
            ['অভিধান ব্যবহারের একটি উপকারিতা কী?', 'What is one benefit of using a dictionary?', [['শব্দের অর্থ ও ব্যবহার শেখা', 'Learning word meanings and usage'], ['চিঠির ঠিকানা জানা', 'Finding a letter’s address'], ['ঘড়ির সময় দেখা', 'Checking the time'], ['দূরত্ব মাপা', 'Measuring distance']], 0],
            ['অভিধানে কোনো শব্দ না পেলে প্রথমে কী করা উচিত?', 'What should you do first if you cannot find a word in a dictionary?', [['বানান ও বর্ণক্রম আবার যাচাই করা', 'Check the spelling and alphabetical order again'], ['অভিধান বন্ধ করে দেওয়া', 'Close the dictionary immediately'], ['শব্দটি উল্টো লেখা', 'Write the word backward'], ['সব বর্ণ বাদ দেওয়া', 'Remove all the letters']], 0],
            ['শব্দের সঠিক অর্থ নির্বাচনে কোনটি জরুরি?', 'What is important when choosing the correct meaning of a word?', [['বাক্যের প্রসঙ্গ মিলিয়ে দেখা', 'Check how the word fits the sentence context'], ['শুধু শব্দের দৈর্ঘ্য দেখা', 'Look only at word length'], ['পাতার নম্বর দেখা', 'Look only at the page number'], ['লেখার রং দেখা', 'Look at the text color']], 0],
        ],
        9 => [
            ['অনুধাবন বলতে কী বোঝায়?', 'What does reading comprehension mean?', [['পড়ে বিষয়বস্তু বুঝতে পারা', 'Understanding what has been read'], ['শুধু দ্রুত পড়া', 'Only reading quickly'], ['শুধু সুন্দর করে লেখা', 'Only writing neatly'], ['বইয়ের পৃষ্ঠা গোনা', 'Counting book pages']], 0],
            ['অনুচ্ছেদের মূল বক্তব্য জানতে কোনটি করতে হয়?', 'What should you do to identify a passage’s main idea?', [['পুরো অংশ মনোযোগ দিয়ে পড়া', 'Read the whole passage attentively'], ['শুধু শিরোনাম দেখা', 'Look only at the title'], ['শেষ শব্দটি পড়া', 'Read only the last word'], ['কঠিন শব্দ এড়ানো', 'Skip difficult words']], 0],
            ['পাঠ্যাংশভিত্তিক প্রশ্নের উত্তর কী দিয়ে সমর্থন করা উচিত?', 'What should support an answer to a passage-based question?', [['পাঠ্যাংশের তথ্য', 'Information from the passage'], ['সম্পূর্ণ অপ্রাসঙ্গিক কল্পনা', 'Entirely unrelated imagination'], ['শুধু ব্যক্তিগত অনুমান', 'Only a personal guess'], ['অন্য অধ্যায়ের শিরোনাম', 'The title of another chapter']], 0],
            ['কোনো শব্দের অর্থ না বুঝলে অনুধাবনের সময় কী করা ভালো?', 'What is helpful when a word’s meaning is unclear during reading?', [['বাক্যের প্রসঙ্গ থেকে অর্থ অনুমান ও যাচাই করা', 'Infer from context and check the meaning'], ['পুরো পাঠ বাদ দেওয়া', 'Skip the entire passage'], ['প্রশ্নের উত্তর না পড়ে লেখা', 'Answer without reading the question'], ['শব্দটি মুছে ফেলা', 'Erase the word']], 0],
            ['লেখকের উদ্দেশ্য বুঝতে কোনটি সাহায্য করে?', 'What helps a reader understand the writer’s purpose?', [['লেখার বিষয়, ভঙ্গি ও বক্তব্য লক্ষ্য করা', 'Notice the topic, tone, and message'], ['শুধু পৃষ্ঠার রং দেখা', 'Look only at the page color'], ['শুধু শব্দ গোনা', 'Only count the words'], ['লেখকের নাম বাদ দেওয়া', 'Ignore the author’s name']], 0],
            ['পাঠ্যাংশের সরাসরি তথ্যভিত্তিক প্রশ্নের উত্তর কোথা থেকে পাওয়া যায়?', 'Where can you find an answer to a direct factual question about a passage?', [['পাঠ্যাংশে', 'In the passage'], ['ক্যালেন্ডারে', 'In a calendar'], ['মানচিত্রে', 'On a map'], ['অভিধানের প্রচ্ছদে', 'On a dictionary cover']], 0],
            ['একটি অনুচ্ছেদের সব বাক্য সাধারণত কী করে?', 'What do all the sentences in a paragraph generally do?', [['একটি কেন্দ্রীয় বিষয়কে ব্যাখ্যা বা সমর্থন করে', 'Explain or support one central topic'], ['সম্পূর্ণ আলাদা বিষয় নিয়ে কথা বলে', 'Discuss entirely unrelated topics'], ['শুধু প্রশ্ন করে', 'Only ask questions'], ['একই শব্দ বারবার লেখে', 'Repeat the same word']], 0],
            ['অনুধাবন যাচাইয়ের প্রশ্নের উত্তর লেখার আগে কী করা উচিত?', 'What should you do before answering a comprehension question?', [['প্রশ্নটি ভালোভাবে বুঝে প্রাসঙ্গিক অংশ খোঁজা', 'Understand the question and find the relevant part'], ['যেকোনো বাক্য নকল করা', 'Copy any sentence'], ['পাঠ না পড়ে উত্তর লেখা', 'Answer without reading'], ['শুধু শেষ অনুচ্ছেদ দেখা', 'Look only at the last paragraph']], 0],
            ['“কেন” প্রশ্নের উত্তরে সাধারণত কী দিতে হয়?', 'What is generally needed in an answer to a “why” question?', [['কারণ বা যুক্তি', 'A reason or explanation'], ['শুধু একটি নাম', 'Only a name'], ['একটি বিরামচিহ্ন', 'A punctuation mark'], ['অপ্রাসঙ্গিক উদাহরণ', 'An unrelated example']], 0],
            ['অনুধাবনে নিজের ভাষায় উত্তর লেখার সুবিধা কী?', 'What is an advantage of answering in your own words?', [['বিষয়টি বুঝেছি কি না বোঝা যায়', 'It shows whether the material is understood'], ['মূল তথ্য হারিয়ে যায়', 'The main information is lost'], ['প্রশ্নটি বদলে যায়', 'The question changes'], ['লেখা পড়া যায় না', 'The writing becomes unreadable']], 0],
        ],
        10 => [
            ['সারাংশে কী রাখা হয়?', 'What is included in a summary?', [['মূল বক্তব্যের সংক্ষিপ্ত রূপ', 'A concise version of the main ideas'], ['সব উদাহরণের পূর্ণ বিবরণ', 'Every example in full detail'], ['সম্পূর্ণ নতুন গল্প', 'A completely new story'], ['শুধু শিরোনাম', 'Only the title']], 0],
            ['সারাংশ লেখার আগে কী করা দরকার?', 'What should be done before writing a summary?', [['মূল পাঠ মনোযোগ দিয়ে পড়া', 'Read the original passage carefully'], ['শেষ বাক্য বাদ দেওয়া', 'Skip the last sentence'], ['শুধু কঠিন শব্দ গোনা', 'Only count difficult words'], ['নতুন বিষয় যোগ করা', 'Add a new topic']], 0],
            ['সারাংশে কোন বিষয় এড়ানো উচিত?', 'What should be avoided in a summary?', [['অপ্রয়োজনীয় খুঁটিনাটি ও পুনরাবৃত্তি', 'Unnecessary details and repetition'], ['মূল বক্তব্য', 'The main idea'], ['গুরুত্বপূর্ণ তথ্য', 'Important facts'], ['সংক্ষিপ্ত ভাষা', 'Concise wording']], 0],
            ['সারমর্ম সাধারণত কোন ধরনের লেখার ভাব তুলে ধরে?', 'What kind of writing does a gist usually capture?', [['কবিতা বা ভাবঘন রচনার মূল ভাব', 'The central idea of a poem or reflective text'], ['শুধু ঠিকানা', 'Only an address'], ['শুধু বিজ্ঞাপন', 'Only an advertisement'], ['শুধু শব্দতালিকা', 'Only a word list']], 0],
            ['সারাংশে লেখকের মূল বক্তব্য কেমনভাবে প্রকাশ করা হয়?', 'How should the author’s main point be expressed in a summary?', [['নিজের সংক্ষিপ্ত ভাষায়', 'In concise words of your own'], ['মূল লেখার প্রতিটি বাক্য হুবহু তুলে', 'By copying every sentence verbatim'], ['শুধু প্রশ্ন আকারে', 'Only as questions'], ['বিষয় বদলে', 'By changing the topic']], 0],
            ['সারাংশের দৈর্ঘ্য সাধারণত কেমন হওয়া উচিত?', 'How long should a summary generally be?', [['মূল লেখার চেয়ে অনেক সংক্ষিপ্ত', 'Much shorter than the original'], ['মূল লেখার চেয়ে সব সময় দীর্ঘ', 'Always longer than the original'], ['একই শব্দসংখ্যার', 'Exactly the same length'], ['কমপক্ষে একটি বইয়ের সমান', 'At least as long as a book']], 0],
            ['সারমর্ম লেখার সময় কোনটি সবচেয়ে জরুরি?', 'What is most important when writing a gist?', [['কবিতা বা রচনার অন্তর্নিহিত ভাব বোঝা', 'Understand the underlying idea of the poem or text'], ['শুধু ছন্দ গোনা', 'Only count the meter'], ['সব শব্দের বানান বদলানো', 'Change the spelling of every word'], ['নতুন চরিত্র তৈরি করা', 'Create a new character']], 0],
            ['সারাংশে ব্যক্তিগত অপ্রাসঙ্গিক মতামত যোগ করা উচিত কি?', 'Should irrelevant personal opinions be added to a summary?', [['না, মূল বক্তব্যেই থাকা উচিত', 'No, stay focused on the main ideas'], ['হ্যাঁ, যত বেশি সম্ভব', 'Yes, as much as possible'], ['শুধু শেষে যোগ করা উচিত', 'Only at the end'], ['শুধু শিরোনামে যোগ করা উচিত', 'Only in the title']], 0],
            ['সারাংশ ও সারমর্মের সাধারণ লক্ষ্য কী?', 'What is the shared goal of a summary and a gist?', [['মূল বক্তব্য সংক্ষেপে উপস্থাপন করা', 'Present the main idea concisely'], ['লেখা দীর্ঘ করা', 'Make the writing longer'], ['নতুন ঘটনা যোগ করা', 'Add new events'], ['প্রশ্ন বাদ দেওয়া', 'Remove questions']], 0],
            ['সারাংশ লেখার পর কোনটি যাচাই করা ভালো?', 'What is useful to check after writing a summary?', [['মূল লেখার গুরুত্বপূর্ণ ভাব বাদ পড়েছে কি না', 'Whether an important idea from the original was omitted'], ['কাগজের ওজন', 'The weight of the paper'], ['লেখার কালির রং', 'The color of the ink'], ['পাতার মাপ', 'The size of the page']], 0],
        ],
        11 => [
            ['ভাবসম্প্রসারণে কী করা হয়?', 'What is done when expanding an idea?', [['সংক্ষিপ্ত ভাবের অর্থ ব্যাখ্যা করে বিস্তৃত করা', 'Explain and develop a concise idea'], ['লেখা থেকে মূল কথা বাদ দেওয়া', 'Remove the main idea'], ['শুধু শিরোনাম লেখা', 'Write only a title'], ['কোনো সম্পর্কহীন গল্প বলা', 'Tell an unrelated story']], 0],
            ['ভাবসম্প্রসারণ লেখার শুরুতে কী বোঝা জরুরি?', 'What is important to understand before expanding an idea?', [['মূল উক্তি বা ভাবের অর্থ', 'The meaning of the original saying or idea'], ['শুধু লেখকের বয়স', 'Only the writer’s age'], ['পাতার সংখ্যা', 'The number of pages'], ['লেখার রং', 'The color of the text']], 0],
            ['ভাবসম্প্রসারণে উদাহরণ কেন ব্যবহার করা হয়?', 'Why are examples used when expanding an idea?', [['ভাবটি স্পষ্ট করতে', 'To clarify the idea'], ['মূল বক্তব্য আড়াল করতে', 'To hide the main point'], ['লেখা অসংলগ্ন করতে', 'To make the writing incoherent'], ['শব্দের বানান বদলাতে', 'To change word spellings']], 0],
            ['একটি ভালো ভাবসম্প্রসারণে কোন গুণ থাকা দরকার?', 'What quality should a good expansion of an idea have?', [['প্রাসঙ্গিকতা ও ধারাবাহিকতা', 'Relevance and coherence'], ['অসংলগ্নতা', 'Incoherence'], ['অতিরিক্ত পুনরাবৃত্তি', 'Excessive repetition'], ['বিষয়বিচ্যুতি', 'Digression']], 0],
            ['ভাবসম্প্রসারণের শেষে কী করা যায়?', 'What can be done at the end of an expanded idea?', [['মূল ভাবের তাৎপর্য সংক্ষেপে টানা', 'Briefly restate the significance of the idea'], ['একটি নতুন বিষয় শুরু করা', 'Start a new topic'], ['সব উদাহরণ মুছে ফেলা', 'Erase all examples'], ['প্রশ্নচিহ্ন বসানো', 'Add a question mark']], 0],
            ['“পরিশ্রম সৌভাগ্যের প্রসূতি”—এই ভাবের সঙ্গে কোন বক্তব্য মেলে?', 'Which statement matches the idea “Hard work gives birth to good fortune”?', [['চেষ্টা সাফল্যের সম্ভাবনা বাড়ায়', 'Effort increases the chance of success'], ['সাফল্য শুধু ঘুমালে আসে', 'Success comes only by sleeping'], ['পরিশ্রমের কোনো ফল নেই', 'Hard work has no result'], ['ভাগ্যই সব, কাজের দরকার নেই', 'Only luck matters; work is unnecessary']], 0],
            ['ভাবসম্প্রসারণে বিষয়ের বাইরে চলে গেলে কী সমস্যা হয়?', 'What problem arises if an expansion goes off topic?', [['মূল বক্তব্য দুর্বল হয়', 'The main idea becomes weaker'], ['লেখা আরও স্পষ্ট হয়', 'The writing becomes clearer'], ['শব্দের অর্থ স্থির হয়', 'Word meanings become fixed'], ['বাক্য নিজে থেকে ছোট হয়', 'Sentences become shorter automatically']], 0],
            ['ভাবসম্প্রসারণে কোনটি প্রমাণ বা ব্যাখ্যা হিসেবে কাজে লাগে?', 'What can serve as support or explanation in an expanded idea?', [['যুক্তি ও প্রাসঙ্গিক উদাহরণ', 'Reasoning and relevant examples'], ['অপ্রাসঙ্গিক তালিকা', 'An unrelated list'], ['শুধু বিরামচিহ্ন', 'Punctuation alone'], ['অন্যের ঠিকানা', 'Someone else’s address']], 0],
            ['ভাবসম্প্রসারণে ভাষা কেমন হওয়া উচিত?', 'What should the language of an expanded idea be like?', [['সহজ, স্পষ্ট ও সংযুক্ত', 'Simple, clear, and connected'], ['অস্পষ্ট ও এলোমেলো', 'Unclear and disorganized'], ['শুধু দুর্বোধ্য শব্দে ভরা', 'Filled only with obscure words'], ['বিষয়ের সঙ্গে সম্পর্কহীন', 'Unrelated to the topic']], 0],
            ['ভাবসম্প্রসারণের মূল লক্ষ্য কী?', 'What is the main goal of expanding an idea?', [['ভাবের তাৎপর্য পাঠকের কাছে পরিষ্কার করা', 'Make the significance of an idea clear to the reader'], ['মূল ভাব গোপন করা', 'Hide the main idea'], ['অর্থহীন শব্দ বাড়ানো', 'Add meaningless words'], ['কবিতার পঙ্‌ক্তি বদলানো', 'Change a poem’s lines']], 0],
        ],
        12 => [
            ['ব্যক্তিগত চিঠিতে সাধারণত কাকে লেখা হয়?', 'To whom is a personal letter usually written?', [['পরিচিত বা আপনজনকে', 'A friend, relative, or someone familiar'], ['অজানা সব পাঠককে', 'Every unknown reader'], ['শুধু সংবাদপত্রকে', 'Only a newspaper'], ['শুধু অভিধানকে', 'Only a dictionary']], 0],
            ['আনুষ্ঠানিক পত্রে ভাষা কেমন হওয়া উচিত?', 'What should the language of a formal letter be like?', [['ভদ্র ও প্রমিত', 'Polite and standard'], ['অশোভন ও কথ্য', 'Rude and slang-filled'], ['অস্পষ্ট ও অসম্পূর্ণ', 'Unclear and incomplete'], ['শুধু ছড়ার মতো', 'Only like a rhyme']], 0],
            ['চিঠির শুরুতে সাধারণত কোন তথ্যটি থাকে?', 'What information is generally placed near the beginning of a letter?', [['সম্বোধন', 'A salutation'], ['উপসংহার', 'A conclusion'], ['শব্দার্থ তালিকা', 'A glossary'], ['অনুচ্ছেদের শিরোনাম', 'A paragraph heading']], 0],
            ['চিঠির মূল অংশে কী লেখা হয়?', 'What is written in the body of a letter?', [['চিঠি লেখার উদ্দেশ্য ও প্রয়োজনীয় বক্তব্য', 'The purpose and necessary message of the letter'], ['শুধু ডাকটিকিটের দাম', 'Only the cost of a stamp'], ['শুধু প্রাপকের নাম', 'Only the recipient’s name'], ['অন্য বিষয়ে গল্প', 'A story on another topic']], 0],
            ['চিঠির শেষে কোনটি থাকা স্বাভাবিক?', 'What is commonly included at the end of a letter?', [['বিদায়সূচক সম্ভাষণ ও লেখকের নাম', 'A closing and the writer’s name'], ['নতুন শিরোনাম', 'A new title'], ['শুধু প্রশ্নমালা', 'Only a questionnaire'], ['শব্দের বর্ণানুক্রম', 'Alphabetical word order']], 0],
            ['আবেদনপত্র কাকে উদ্দেশ করে লেখা হয়?', 'To whom is an application letter addressed?', [['যিনি সংশ্লিষ্ট বিষয়ে সিদ্ধান্ত নিতে পারেন', 'The person responsible for the matter'], ['যেকোনো অচেনা শিশুকে', 'Any unfamiliar child'], ['শুধু বন্ধুকে', 'Only a friend'], ['কোনো নির্দিষ্ট পাঠক ছাড়া', 'No particular reader']], 0],
            ['চিঠিতে তারিখ লেখার উপকারিতা কী?', 'Why is it useful to include a date in a letter?', [['চিঠি লেখার সময় জানা যায়', 'It shows when the letter was written'], ['চিঠির অর্থ বদলে যায়', 'It changes the letter’s meaning'], ['প্রাপকের নাম জানা যায়', 'It reveals the recipient’s name'], ['বানান ঠিক হয়ে যায়', 'It corrects spelling automatically']], 0],
            ['চিঠির বক্তব্য কেমন হওয়া উচিত?', 'What should a letter’s message be like?', [['উদ্দেশ্য অনুযায়ী স্পষ্ট ও সংক্ষিপ্ত', 'Clear and concise for its purpose'], ['অপ্রাসঙ্গিক ও দীর্ঘ', 'Irrelevant and lengthy'], ['ইচ্ছাকৃতভাবে অস্পষ্ট', 'Deliberately unclear'], ['শুধু প্রশ্নে ভরা', 'Made only of questions']], 0],
            ['প্রাপকের ঠিকানা সাধারণত কোন পত্রে খুব গুরুত্বপূর্ণ?', 'For which kind of letter is the recipient’s address especially important?', [['ডাকযোগে পাঠানো চিঠি', 'A letter sent by post'], ['মৌখিক আলাপ', 'A spoken conversation'], ['কবিতার পঙ্‌ক্তি', 'A line of poetry'], ['শব্দকোষ', 'A dictionary']], 0],
            ['চিঠি লেখার আগে কোন বিষয়টি ঠিক করা উচিত?', 'What should be decided before writing a letter?', [['চিঠির উদ্দেশ্য ও প্রাপক', 'The letter’s purpose and recipient'], ['পাতার রং', 'The page color'], ['কলমের দৈর্ঘ্য', 'The length of the pen'], ['বইয়ের মূল্য', 'The price of a book']], 0],
        ],
        13 => [
            ['অনুচ্ছেদে সাধারণত কয়টি প্রধান বিষয় থাকে?', 'How many main topics does a paragraph usually have?', [['একটি কেন্দ্রীয় বিষয়', 'One central topic'], ['অনেক সম্পর্কহীন বিষয়', 'Many unrelated topics'], ['কোনো বিষয়ই নয়', 'No topic at all'], ['শুধু প্রশ্ন', 'Questions only']], 0],
            ['অনুচ্ছেদের প্রথম বাক্যটি কী করতে পারে?', 'What can the first sentence of a paragraph do?', [['বিষয়টি পরিচয় করিয়ে দিতে', 'Introduce the topic'], ['সব বক্তব্য শেষ করতে', 'End every point'], ['লেখকের ঠিকানা জানাতে', 'Give the writer’s address'], ['অভিধানের ক্রম দেখাতে', 'Show dictionary order']], 0],
            ['অনুচ্ছেদের বাক্যগুলোর মধ্যে কী থাকা উচিত?', 'What should exist among a paragraph’s sentences?', [['বিষয়গত সংযোগ', 'Unity of topic'], ['সম্পূর্ণ বিচ্ছিন্নতা', 'Complete separation'], ['অর্থহীন পুনরাবৃত্তি', 'Meaningless repetition'], ['এলোমেলো ক্রম', 'Random order']], 0],
            ['অনুচ্ছেদের মূল বক্তব্যকে কীভাবে সমর্থন করা যায়?', 'How can a paragraph’s main point be supported?', [['প্রাসঙ্গিক তথ্য ও উদাহরণ দিয়ে', 'With relevant facts and examples'], ['অপ্রাসঙ্গিক গল্প দিয়ে', 'With unrelated stories'], ['শুধু বিরামচিহ্ন দিয়ে', 'With punctuation alone'], ['শব্দ বাদ দিয়ে', 'By omitting words']], 0],
            ['একটি অনুচ্ছেদে অপ্রাসঙ্গিক বাক্য ঢুকলে কী ক্ষতি হয়?', 'What happens if an irrelevant sentence is added to a paragraph?', [['বিষয়ের ঐক্য নষ্ট হয়', 'The unity of the topic is weakened'], ['মূল বক্তব্য আরও পরিষ্কার হয়', 'The main point becomes clearer'], ['বানান নিজে ঠিক হয়', 'Spelling corrects itself'], ['শিরোনাম অপ্রয়োজনীয় হয়', 'The title becomes unnecessary']], 0],
            ['অনুচ্ছেদের শেষ বাক্য কী করতে পারে?', 'What can the final sentence of a paragraph do?', [['মূল বক্তব্য গুছিয়ে শেষ করতে', 'Bring the main point to a close'], ['নতুন অনুচ্ছেদ মাঝখানে শুরু করতে', 'Start a new paragraph in the middle'], ['বিষয় বদলে দিতে', 'Change the topic'], ['শুধু নাম লিখতে', 'Write only a name']], 0],
            ['“আমার বিদ্যালয়” অনুচ্ছেদে কোন বিষয়টি প্রাসঙ্গিক?', 'Which detail is relevant to a paragraph about “My School”?', [['বিদ্যালয়ের পরিবেশ ও কার্যক্রম', 'The school’s environment and activities'], ['সমুদ্রের গভীরতা', 'The depth of the ocean'], ['মঙ্গলগ্রহের আবহাওয়া', 'The weather on Mars'], ['অন্য দেশের মুদ্রা', 'Another country’s currency']], 0],
            ['অনুচ্ছেদ সাধারণত কীভাবে আলাদা করে দেখানো হয়?', 'How is a paragraph usually set apart?', [['নতুন লাইনে শুরু করে', 'By beginning on a new line'], ['প্রতিটি বাক্য মুছে দিয়ে', 'By deleting every sentence'], ['শুধু বড় অক্ষর লিখে', 'By using only capital letters'], ['কমা বাদ দিয়ে', 'By omitting commas']], 0],
            ['অনুচ্ছেদ লেখার আগে কোন পরিকল্পনাটি উপকারী?', 'What planning is useful before writing a paragraph?', [['মূল বিষয় ও কয়েকটি সহায়ক তথ্য ঠিক করা', 'Choose the main idea and supporting details'], ['সব বিরামচিহ্ন মুছে ফেলা', 'Remove all punctuation'], ['বিষয়ের বাইরে চলে যাওয়া', 'Move away from the topic'], ['শেষ বাক্য আগে বাদ দেওয়া', 'Omit the final sentence first']], 0],
            ['একটি ভালো অনুচ্ছেদ কেমন হওয়া উচিত?', 'What should a good paragraph be like?', [['একটি বিষয়ে সংহত ও বোধগম্য', 'Unified and clear about one topic'], ['অনেক বিষয়ে এলোমেলো', 'Randomly about many topics'], ['শুধু শিরোনামসমৃদ্ধ', 'Made only of headings'], ['অর্থহীন বাক্যে পূর্ণ', 'Filled with meaningless sentences']], 0],
        ],
        14 => [
            ['প্রবন্ধ লেখার আগে কোনটি নির্ধারণ করা দরকার?', 'What should be decided before writing an essay?', [['বিষয় ও লেখার উদ্দেশ্য', 'The topic and purpose'], ['শেষ পাতার রং', 'The color of the last page'], ['কলমের দাম', 'The price of the pen'], ['বইয়ের মলাট', 'The book cover']], 0],
            ['প্রবন্ধের ভূমিকা অংশে কী করা হয়?', 'What is done in an essay’s introduction?', [['বিষয়টির পরিচয় ও প্রেক্ষাপট দেওয়া', 'Introduce the topic and its context'], ['সব উদাহরণ বাদ দেওয়া', 'Remove all examples'], ['শুধু স্বাক্ষর লেখা', 'Write only a signature'], ['উপসংহার পুনরাবৃত্তি করা', 'Repeat the conclusion']], 0],
            ['প্রবন্ধের মূল অংশে কী থাকে?', 'What does the body of an essay contain?', [['বিষয়ভিত্তিক আলোচনা ও যুক্তি', 'Discussion and reasoning about the topic'], ['শুধু শিরোনাম', 'Only a title'], ['শুধু লেখকের ঠিকানা', 'Only the writer’s address'], ['অপ্রাসঙ্গিক শব্দতালিকা', 'An unrelated word list']], 0],
            ['প্রবন্ধের উপসংহারে কী করা উচিত?', 'What should be done in an essay’s conclusion?', [['আলোচনার মূল কথা গুছিয়ে শেষ করা', 'Bring the main discussion to a clear close'], ['নতুন বিষয় শুরু করা', 'Start a new topic'], ['ভূমিকা বাদ দেওয়া', 'Delete the introduction'], ['প্রশ্নের উত্তর না দেওয়া', 'Avoid answering the question']], 0],
            ['প্রবন্ধের অনুচ্ছেদগুলো কীভাবে সাজানো উচিত?', 'How should an essay’s paragraphs be organized?', [['যুক্তিসংগত ধারাবাহিকতায়', 'In a logical sequence'], ['এলোমেলোভাবে', 'Randomly'], ['শুধু বর্ণানুক্রমে', 'Only alphabetically'], ['গুরুত্বহীনতা অনুযায়ী', 'By irrelevance']], 0],
            ['প্রবন্ধে উদাহরণ ব্যবহারের উদ্দেশ্য কী?', 'What is the purpose of using examples in an essay?', [['বক্তব্যকে স্পষ্ট ও সমর্থিত করা', 'Clarify and support the argument'], ['বিষয় আড়াল করা', 'Hide the topic'], ['লেখা অসংলগ্ন করা', 'Make the essay incoherent'], ['শিরোনাম বদলানো', 'Change the title']], 0],
            ['প্রবন্ধে কোন ধরনের তথ্য ব্যবহার করা উচিত?', 'What kind of information should be used in an essay?', [['বিষয়ের সঙ্গে প্রাসঙ্গিক ও নির্ভরযোগ্য তথ্য', 'Relevant and reliable information'], ['শোনা অযাচাইকৃত গুজব', 'Unverified rumors'], ['সম্পূর্ণ সম্পর্কহীন তথ্য', 'Completely unrelated facts'], ['ইচ্ছাকৃতভাবে ভুল তথ্য', 'Deliberately false information']], 0],
            ['প্রবন্ধের ভাষা কেমন হওয়া উচিত?', 'What should the language of an essay be like?', [['স্পষ্ট, প্রমিত ও বিষয়োপযোগী', 'Clear, standard, and suitable for the topic'], ['অস্পষ্ট ও অশোভন', 'Unclear and rude'], ['শুধু কথ্য শব্দে ভরা', 'Filled only with slang'], ['অর্থহীন পুনরাবৃত্তিপূর্ণ', 'Meaningless and repetitive']], 0],
            ['একটি প্রবন্ধে শিরোনামের কাজ কী?', 'What is the function of an essay title?', [['আলোচ্য বিষয়ের পরিচয় দেওয়া', 'Identify the subject being discussed'], ['মূল বক্তব্য মুছে ফেলা', 'Erase the main point'], ['অনুচ্ছেদের সংখ্যা বাড়ানো', 'Increase the number of paragraphs'], ['বানান নিয়ম বদলানো', 'Change spelling rules']], 0],
            ['প্রবন্ধ জমা দেওয়ার আগে কী করা ভালো?', 'What is helpful to do before submitting an essay?', [['বিষয়, ধারাবাহিকতা ও বানান পুনরায় দেখা', 'Review the topic, organization, and spelling'], ['সব বাক্য মুছে ফেলা', 'Delete every sentence'], ['শিরোনাম না পড়া', 'Avoid reading the title'], ['উপসংহার বাদ দেওয়া', 'Remove the conclusion']], 0],
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $curriculumVersionId = DB::table('curriculum_versions')
                ->where('name', 'NCTB ২০২৬')
                ->value('id');

            if (! $curriculumVersionId) {
                $curriculumVersionId = DB::table('curriculum_versions')->insertGetId([
                    'name' => 'NCTB ২০২৬',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach (['bangla' => 0, 'english' => 1] as $medium => $languageIndex) {
                $subjectName = $medium === 'bangla'
                    ? 'বাংলা ব্যাকরণ ও নির্মিতি'
                    : 'Bangla Grammar and Composition';
                $subject = DB::table('subjects')
                    ->where('version_id', $curriculumVersionId)
                    ->where('class_level', 6)
                    ->where('medium', $medium)
                    ->where('name', $subjectName)
                    ->first();

                $subjectId = $subject?->id ?? DB::table('subjects')->insertGetId([
                    'version_id' => $curriculumVersionId,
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

                        $rotation = ($chapterIndex * count(self::QUESTIONS[$chapterIndex + 1]) + $questionIndex) % count($options);
                        $options = array_merge(array_slice($options, $rotation), array_slice($options, 0, $rotation));
                        $correctIndex = ($correctIndex - $rotation + count($options)) % count($options);

                        $questionId = DB::table('questions')->insertGetId([
                            'chapter_id' => $chapterId,
                            'type' => 'mcq',
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $questionVersionId = DB::table('question_versions')->insertGetId([
                            'question_id' => $questionId,
                            'version_number' => 1,
                            'status' => 'published',
                            'stem' => $localizedStem,
                            'textbook_ref' => 'NCTB 2026 Class 6 Bangla Grammar and Composition, Chapter '.($chapterIndex + 1).' (original question)',
                            'marks' => 1,
                            'concept_id' => $conceptId,
                            'published_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $partId = DB::table('parts')->insertGetId([
                            'question_version_id' => $questionVersionId,
                            'prompt' => $localizedStem,
                            'marks' => 1,
                            'order_no' => 1,
                        ]);

                        foreach ($options as $optionIndex => $option) {
                            DB::table('mcq_options')->insert([
                                'part_id' => $partId,
                                'text' => $option[$languageIndex],
                                'is_correct' => $optionIndex === $correctIndex,
                                'order_no' => $optionIndex + 1,
                            ]);
                        }
                    }
                }
            }
        });
    }
}
