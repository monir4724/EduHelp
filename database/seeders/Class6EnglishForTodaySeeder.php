<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class6EnglishForTodaySeeder extends Seeder
{
    private const CHAPTERS = [
        ['নতুন বিদ্যালয়ে যাওয়া', 'Going to a New School'],
        ['অভিনন্দন! ভালো করেছ!', 'Congratulations! Well Done!'],
        ['রেলওয়ে স্টেশনে', 'At a Railway Station'],
        ['তুমি কোথা থেকে এসেছ?', 'Where are You From?'],
        ['তোমার কাজের জন্য ধন্যবাদ', 'Thanks for Your Work'],
        ['কী সুন্দর গন্ধ!', 'It Smells Good!'],
        ['হাত ধরে হাঁটা', 'Holding Hands'],
        ['মুদি দোকানে কেনাকাটা', 'Grocery Shopping'],
        ['স্বাস্থ্যই সম্পদ', 'Health is Wealth'],
        ['প্রতিকার: আধুনিক ও ঐতিহ্যবাহী', 'Remedies: Modern and Traditional'],
        ['শুনতে পেলে শুনছি?', 'Are You Listening?—1'],
        ['বাংলাদেশের অদেখা সৌন্দর্য', 'An Unseen Beauty of Bangladesh'],
        ['আমাদের গৌরব', 'Our Pride'],
        ['সিংহের লোমশ কেশর', 'The Lion’s Mane'],
        ['এক বৃদ্ধের বাড়ি', 'An Old People’s Home'],
        ['নৌকায় নদী ভ্রমণ', 'Boats Sail on the Rivers'],
        ['শুনতে পেলে শুনছি?—২', 'Are You Listening?—2'],
        ['নিজের নাস্তা তৈরি', 'Make Your Snacks'],
        ['থামো, দেখো ও শুনো', 'Stop, Look and Listen'],
        ['হাসন রাজা: বাংলাদেশের গরিমা', 'Hason Raja: The Mystic Bard of Bangladesh'],
        ['বিশ্বের বিস্ময়—১', 'Wonders of the World—1'],
        ['বিশ্বের বিস্ময়—২', 'Wonders of the World—2'],
        ['আমরা একটি বৈশ্বিক গ্রামে বাস করি', 'We Live in a Global Village'],
        ['আমাদের শ্রমজীবী মানুষ', 'Our Wage Earners'],
        ['বাংলাদেশের সম্মিলিত সংগীতানুষ্ঠান', 'The Concert for Bangladesh'],
        ['কাপড় কেনা', 'Buying Clothes'],
        ['আঁদ্রে', 'Andre'],
        ['শুনতে পেলে শুনছি?—৩', 'Are You Listening?—3'],
        ['পরীক্ষা নেওয়া', 'Taking a Test'],
        ['আমরা কী করা উচিত?', 'What Should We Do?'],
        ['অতিরিক্ত ও অপর্যাপ্ত পানি', 'Too Much or Too Little Water'],
        ['রোবিনের জন্য আমন্ত্রণ', 'An Invitation for Robin'],
        ['বাগান', 'The Garden'],
    ];

    /**
     * Lesson-specific, exercise-based MCQs. Each item is
     * [Bangla stem, English stem, [[Bangla option, English option], ...], correct index].
     *
     * @var array<int, array<int, array{string, string, array<int, array{string, string}>, int}>>
     */
    private const QUESTIONS = [
        1 => [
            ['তারুণের তথ্যভিত্তিক ফর্মে “I am 11 years old” কোন তথ্যের উত্তর?', 'In Tarun’s information form, “I am 11 years old” answers which detail?', [['বয়স', 'Age'], ['পেশা', 'Occupation'], ['দেশ', 'Country'], ['শখ', 'Hobby']], 0],
            ['তারুণের ফর্মে brown eyes ও brown hair কোন তথ্যভিত্তিক ধারায় বসবে?', 'Where should “brown eyes” and “brown hair” appear in Tarun’s form?', [['দেহের চেহারামূলক বর্ণনা', 'Physical description'], ['প্রিয় খাবার', 'Favourite food'], ['বড় বোনের নাম', 'Sister’s name'], ['স্কুলের নাম', 'School name']], 0],
            ['Tarun likes reading comics and collecting stamps. এর একটি উপযুক্ত বাংলা অর্থ কী?', 'What is a suitable Bangla meaning of “reading comics and collecting stamps”?', [['কমিকবই পড়া ও ডাকটিকিট সংগ্রহ', 'Reading comics and collecting stamps'], ['নৌকা চালানো ও মাছ ধরা', 'Sailing boats and fishing'], ['গান করা ও নাচ', 'Singing and dancing'], ['খেলা ও রান্না', 'Playing and cooking']], 0],
            ['তারুণের প্রিয় তিনটি জিনিসের নাম বসিয়ে ফর্মটি পূরণ করার ক্ষেত্রে কোন অনুশীলনের কথা এসেছে?', 'Which exercise type is used to fill Tarun’s personal information?', [['ফর্ম পূরণ', 'Filling a form'], ['শব্দের বিপরীতার্থক', 'Finding antonyms'], ['ছড়া আবৃত্তি', 'Reciting a rhyme'], ['মানচিত্র আঁকা', 'Drawing a map']], 0],
            ['তারুণের hobbies-এর বাংলা প্রতিশব্দ কোনটি?', 'Which is the Bangla meaning of “hobbies”?', [['শখ', 'Hobbies'], ['স্কুল', 'School'], ['বাড়ি', 'Home'], ['বয়স', 'Age']], 0],
            ['“I am good at playing football” বাক্যে Tarun কোন দক্ষতার কথা বলছে?', 'What ability does Tarun describe in “I am good at playing football”?', [['ফুটবল খেলা', 'Playing football'], ['গান লেখা', 'Writing songs'], ['দোকান চালানো', 'Running a shop'], ['বই বিক্রি করা', 'Selling books']], 0],
            ['তারুণের প্রথম দিন কোনভাবে পাঠ্যের অনুধাবনে সাহায্য করে?', 'Which question type helps with the passage about Tarun’s first day?', [['নির্দিষ্ট তথ্য নির্বাচন', 'Selecting specific information'], ['কেবল ছন্দ মিলানো', 'Only matching rhythm'], ['শুধু অনুবাদ করা', 'Only translating'], ['চিত্র অঙ্কন করা', 'Drawing a picture']], 0],
            ['তারুণের বাবা বিদ্যালয়ের কোথায় বিদায় দিয়েছিলেন?', 'Where did Tarun’s father say goodbye?', [['বিদ্যালয় ফটক', 'School gate'], ['বাজার', 'Market'], ['রেলস্টেশন', 'Railway station'], ['বইমেলা', 'Book fair']], 0],
            ['Tarun walked into his classroom. “walked into” কোন কাজের অর্থ?', 'What does “walked into” mean in that sentence?', [['শ্রেণিকক্ষে প্রবেশ করা', 'Entered the classroom'], ['স্কুল ত্যাগ করা', 'Left the school'], ['ঘুমানো', 'Slept'], ['দৌড়ানো', 'Ran']], 0],
            ['Tarun-এর নিজের সম্পর্কে শর্ট প্যারাগ্রাফ লেখার জন্য কোন ধাপে প্রস্তুতি নেওয়া হয়?', 'What preparation helps write a short paragraph about Tarun?', [['ফর্মে তার তথ্য সাজানো', 'Ordering his information in the form'], ['শুধু শব্দ মুখস্থ করা', 'Only memorising words'], ['রেল টিকিট কেনা', 'Buying a train ticket'], ['বাগান তৈরি করা', 'Making a garden']], 0],
        ],
        2 => [
            ['“I’ve got an A in my English test” কোন ভালো খবর জানাচ্ছে?', 'What good news is given by “I’ve got an A in my English test”?', [['ইংরেজিতে A পেয়েছে', 'An A was obtained in English'], ['এখনই বিদেশ যাবে', 'Going abroad immediately'], ['বিদ্যালয়ে যাবে না', 'Will not go to school'], ['বই হারিয়েছে', 'A book is lost']], 0],
            ['রুটিন ব্যবহারিক কথোপকথনে কোন প্রতিক্রিয়া congratulations-কে স্বাভাবিক উত্তর দেয়?', 'Which is a natural reply to “Congratulations”?', [['Thank you', 'Thank you'], ['Where is the bus?', 'Where is the bus?'], ['Don’t go', 'Don’t go'], ['It is raining', 'It is raining']], 0],
            ['“Baba, can I call you again?” Lily এখানে কী করতে চাইছে?', 'What does Lily want to do in “Baba, can I call you again”?', [['পরে আবার ফোন করতে', 'Call again later'], ['ফোন বন্ধ করতে', 'Switch off the phone'], ['বাবাকে বিদ্যালয়ে নিতে', 'Take Baba to school'], ['নাস্তা করতে', 'Have a snack']], 0],
            ['Rahul-এর নতুন অ্যালবাম কোন সংবাদ বহন করে?', 'What news is given about Rahul’s new album?', [['এটি প্রকাশ পেয়েছে', 'It has been released'], ['এটি বিদ্যালয়ের পত্রিকা', 'It is a school magazine'], ['এটি হারিয়ে গেছে', 'It is lost'], ['এটি একটি পরীক্ষার ফর্ম', 'It is an exam form']], 0],
            ['“Hello, Nina!” কে বলবে?', 'Who might say “Hello, Nina”?', [['আলাপ শুরু করা ব্যক্তি', 'A person beginning a conversation'], ['নিনা নিজে', 'Nina herself'], ['বই বিক্রেতা', 'A bookseller'], ['টিকিট পরীক্ষক', 'A ticket examiner']], 0],
            ['একজনের পরিচয় চাওয়ার উপযুক্ত বাক্য কোনটি?', 'Which is a suitable expression for asking someone’s name?', [['What is your name?', 'What is your name?'], ['Who is cleaning?', 'Who is cleaning?'], ['Are you eating?', 'Are you eating?'], ['How much is it?', 'How much is it?']], 0],
            ['ভালো সংবাদে স্বাচ্ছন্দ্যমূলক response কোনটি?', 'Which is a suitable response to good news?', [['I’m very happy for you!', 'I’m very happy for you!'], ['Give me your ticket.', 'Give me your ticket.'], ['Do not tell me.', 'Do not tell me.'], ['Close the door.', 'Close the door.']], 0],
            ['Rahul গায়ক হিসেবে কোন গান করতে ভালোবাসে?', 'What kind of songs does Rahul sing?', [['লোকগান', 'Folk songs'], ['চিকিৎসার নির্দেশ', 'Medical instructions'], ['বাজারের তালিকা', 'A shopping list'], ['পরীক্ষার নিয়ম', 'Test rules']], 0],
            ['“Well done” কোন ধরনের অভিব্যক্তি?', 'What kind of expression is “Well done”?', [['প্রশংসা', 'Praise'], ['অর্ডার', 'An order'], ['দুঃখপ্রকাশ', 'A condolence'], ['পরিচয়', 'An introduction']], 0],
            ['ছোট dialogue-completion-এর জন্য কোন অংশ নির্বাচন করা হবে?', 'Which item is suitable for dialogue completion practice?', [['নিনার হেসে অভিনন্দন জানানোর বাক্য', 'Nina’s congratulatory response'], ['পুরো ভূগোল ম্যাপ', 'A full geography map'], ['একটি গাণিতিক সমীকরণ', 'A mathematical equation'], ['বৃক্ষের প্রজাতি তালিকা', 'A list of tree species']], 0],
        ],
        3 => [
            ['রেলস্টেশনে মানুষের দীর্ঘ লাইন কোথায় দেখা যায়?', 'Where is the long line of people seen?', [['টিকিট কাউন্টারে', 'At the ticket counter'], ['বিদ্যালয় হাউসে', 'At a school hall'], ['বইমেলার ধারে', 'At a book fair'], ['বাগানে', 'In a garden']], 0],
            ['ব্র্যাকেট অনুযায়ী opposite: see off-এর বিপরীত প্রেক্ষিত কোনটি?', 'Choose the opposite situation of “see off”.', [['welcome', 'Welcome'], ['depart', 'Depart'], ['announce', 'Announce'], ['crowd', 'Crowd']], 0],
            ['ticket counter-এর বাংলা শব্দ কোনটি?', 'What is the Bangla for “ticket counter”?', [['টিকিট কাউন্টার', 'Ticket counter'], ['বিক্রয়ঘর', 'Selling room'], ['রান্নাঘর', 'Kitchen'], ['পরীক্ষাকক্ষ', 'Examination room']], 0],
            ['বয়স্ক দম্পতি কী ধরনের জায়গা খুঁজছিল?', 'What kind of place were the elderly couple looking for?', [['বসার শান্ত জায়গা', 'A quiet place to sit'], ['গরম ঝর্ণা', 'A hot spring'], ['বাজারের গাড়ি', 'A market truck'], ['বাগানের ফুল', 'Garden flowers']], 0],
            ['heavy-এর বিপরীতার্থক কোনটি?', 'Which is the opposite of “heavy”?', [['light', 'Light'], ['busy', 'Busy'], ['crowded', 'Crowded'], ['quiet', 'Quiet']], 0],
            ['quiet-এর বিপরীতার্থক কোনটি?', 'Which is the opposite of “quiet”?', [['noisy', 'Noisy'], ['light', 'Light'], ['receive', 'Receive'], ['short', 'Short']], 0],
            ['drop-off-এর বিপরীত শব্দের টানা জোড়া কোনটি?', 'Which pair is correct for opposites?', [['pick up / drop', 'Pick up / drop'], ['see / hear', 'See / hear'], ['buy / sell', 'Buy / sell'], ['light / dark', 'Light / dark']], 0],
            ['station-এর text-based প্রশ্নে কোন তথ্য গ্রহণযোগ্য?', 'Which information belongs to the railway-station passage?', [['crowd, queue, ticket counter', 'Crowd, queue, ticket counter'], ['rainforest, animals, river', 'Rainforest, animals, river'], ['wage, work, family', 'Wage, work, family'], ['test, marks, classroom', 'Test, marks, classroom']], 0],
            ['একজন মোটা স্যুটকেস বহন করছে—কোন বর্ণনামূলক শব্দ ব্যবহার হবে?', 'Which descriptive word fits carrying heavy suitcases?', [['heavy', 'Heavy'], ['empty', 'Empty'], ['delicious', 'Delicious'], ['tall', 'Tall']], 0],
            ['ট্রেন ছাড়ার সময় whistling শব্দটি কী বোঝায়?', 'What does “whistling” describe at train departure?', [['ট্রেনের হুইসেল বাজানো', 'The train whistle'], ['পাখির পিঠে বসা', 'Sitting on a bird'], ['রান্না করা', 'Cooking'], ['ফোন করা', 'Making a call']], 0],
        ],
        4 => [
            ['James Collins কোথা থেকে এসেছেন?', 'Where did James Collins come from?', [['ইংল্যান্ড', 'England'], ['বাংলাদেশ', 'Bangladesh'], ['ভারত', 'India'], ['কানাডা', 'Canada']], 0],
            ['বুকফেয়ারে Mamun কাকে পরিচয় করিয়ে দিলেন?', 'Whom did Mamun introduce at the book fair?', [['James ও Akash', 'James and Akash'], ['Rahul ও Nina', 'Rahul and Nina'], ['Tarun ও Lily', 'Tarun and Lily'], ['Sajjad ও Mamun', 'Sajjad and Mamun']], 0],
            ['অবিলম্বে পরিচয়কর্ণের সঠিক ইংরেজি কোনটি?', 'Which is a suitable introduction sentence?', [['Nice to meet you.', 'Nice to meet you.'], ['Put away the books.', 'Put away the books.'], ['My food smells good.', 'My food smells good.'], ['The train is heavy.', 'The train is heavy.']], 0],
            ['কোলাহলের মধ্যে কানে না গেলে কার কাজ করবে?', 'What helps when a name cannot be heard in noise?', [['নামটি আবার স্পষ্টভাবে বলা', 'Repeat the name clearly'], ['ঠিকই বলি না', 'Do not say it'], ['দোকান বন্ধ করা', 'Close the shop'], ['টিকিট ফেলে দেওয়া', 'Throw away the ticket']], 0],
            ['“I’m from England” বাক্যে from কোন তথ্য প্রকাশ করে?', 'What information is shown by “I’m from England”?', [['origin/country', 'Origin/country'], ['occupation', 'Occupation'], ['weight', 'Weight'], ['time', 'Time']], 0],
            ['কাকে কোথা থেকে এসেছে জানতে কোন প্রশ্ন?', 'Which question asks for a person’s origin?', [['Where are you from?', 'Where are you from?'], ['What are you buying?', 'What are you buying?'], ['Why are you cooking?', 'Why are you cooking?'], ['When is the test?', 'When is the test?']], 0],
            ['“My name is Akash” কোন ধরনের তথ্য?', 'What information does “My name is Akash” give?', [['নাম', 'Name'], ['বয়স', 'Age'], ['ফলাফল', 'Result'], ['পেশা', 'Occupation']], 0],
            ['Introducing people-এর শ্রেণিভিত্তিক pattern কী?', 'Which pattern is used for introducing people?', [['এমন ব্যক্তি + origin/name + reply', 'Person + origin/name + reply'], ['shopping list only', 'Shopping list only'], ['test instruction only', 'Test instruction only'], ['poem recitation only', 'Poem recitation only']], 0],
            ['“Nice to meet you” এর সহজ উত্তর কোনটি?', 'Which is a suitable reply to “Nice to meet you”?', [['Nice to meet you, too.', 'Nice to meet you, too.'], ['I am at the station.', 'I am at the station.'], ['It is half a kilo.', 'It is half a kilo.'], ['Wash your hands.', 'Wash your hands.']], 0],
            ['বইমেলার পরিবেশে পরিচয় ছন্দে কোন শব্দ দরকার?', 'Which word is important when speaking an introduction in a fair?', [['clearly', 'Clearly'], ['quietly only', 'Quietly only'], ['silently', 'Silently'], ['carelessly', 'Carelessly']], 0],
        ],
        5 => [
            ['street cleaner-এর বাংলা কোনটি?', 'What is the Bangla meaning of “street cleaner”?', [['পরিচ্ছন্নতাকর্মী', 'Street cleaner'], ['নার্স', 'Nurse'], ['ডাকপিয়ন', 'Postman'], ['ওয়েট্রেস', 'Waitress']], 0],
            ['হাসপাতালের রোগীর chămৎকার কে করে?', 'Who cares for patients?', [['নার্স', 'Nurse'], ['ডাকপিয়ন', 'Postman'], ['ওয়েট্রেস', 'Waitress'], ['রিকশাচালক', 'Rickshaw-puller']], 0],
            ['ছবি অনুযায়ী একটি waitress-কী করে?', 'What does a waitress do?', [['খাবার পরিবেশন করে', 'Serves food'], ['চিঠি বিতরণ করে', 'Delivers letters'], ['পথ পরিষ্কার করে', 'Clears streets'], ['হাঁপানির চিকিৎসা করে', 'Treats asthma']], 0],
            ['রিকশাচালক কোন পরিবহন বহন করে?', 'What does a rickshaw-puller provide?', [['যাত্রী পরিবহন', 'Passenger transport'], ['চিকিৎসা', 'Medical care'], ['চিঠি বিতরণ', 'Letter delivery'], ['সংবাদপত্র প্রকাশ', 'Newspaper publication']], 0],
            ['postman-এর কাজ কোনটি?', 'What does a postman do?', [['চিঠি ও প্যাকেট পৌঁছে দেয়', 'Delivers letters and parcels'], ['খাবার রান্না করে', 'Cooks food'], ['বইমেলা সাজায়', 'Organises book fairs'], ['ট্রেনের ইঞ্জিন চালায়', 'Drives a train']], 0],
            ['সংবাদপত্র নিয়ে বাড়ি ঘুরে বেড়ান কে?', 'Who goes house to house delivering newspapers?', [['সংবাদপত্র বিক্রেতা', 'Newspaper hawker'], ['নার্স', 'Nurse'], ['টিকিট বিক্রেতা', 'Ticket seller'], ['ডাকপিয়ন', 'Postman']], 0],
            ['যে ব্যক্তির কাজ ও কৃতিত্বের জন্য ধন্যবাদ বলা হচ্ছে তাকে কীভাবে সম্বোধন করবেন?', 'How should you express thanks for someone’s work?', [['Thank you for your work.', 'Thank you for your work.'], ['Why are you here?', 'Why are you here?'], ['Give me your seat.', 'Give me your seat.'], ['Do not work.', 'Do not work.']], 0],
            ['“occupation” শব্দটির উপযুক্ত বাংলা কী?', 'What is the Bangla meaning of “occupation”?', [['পেশা', 'Occupation'], ['জ্বর', 'Fever'], ['পথ', 'Road'], ['নাস্তা', 'Snack']], 0],
            ['কোনটি matching exercise-এর একটি সঠিক জোড়া?', 'Which is a correct matching pair?', [['nurse—care for patients', 'Nurse—care for patients'], ['nurse—fly a plane', 'Nurse—fly a plane'], ['nurse—sell trains', 'Nurse—sell trains'], ['nurse—cook maps', 'Nurse—cook maps']], 0],
            ['community helper-এর কাজের গুরুত্ব কী?', 'What is the importance of community helpers?', [['তারা সমাজের দৈনন্দিন সেবা নিশ্চিত করে', 'They provide everyday services'], ['তারা কোনো কাজ করে না', 'They do no work'], ['তারা শুধু ছুটি নেয়', 'They only take holidays'], ['তারা বই পড়ে না', 'They never read']], 0],
        ],
        6 => [
            ['মিলা শনিবার কেন স্কুল থেকে বাড়ি ফিরেছে?', 'Why did Mila come home on Saturday?', [['এটি তার বাবা-মায়ের সপ্তাহান্তের প্রস্তুতি', 'It was the weekend school schedule'], ['সে পরীক্ষা দিয়েছে', 'She took an exam'], ['সে বিদেশ গেছে', 'She went abroad'], ['সে বাজারে চাকরি করেছে', 'She worked at market']], 0],
            ['বাবা Saturday কী রান্না করেন?', 'What does Baba cook on Saturday?', [['morog polao', 'Morog polao'], ['fried rice with no meal', 'Fried rice'], ['toast only', 'Toast only'], ['noodles', 'Noodles']], 0],
            ['Mila smelled the food. Which sense is used?', 'Which sense is used when Mila smelled the food?', [['smell', 'Smell'], ['taste', 'Taste'], ['hearing', 'Hearing'], ['touch', 'Touch']], 0],
            ['“It smells good” এ কি tense-এর বাক্য?', 'What type of sentence is “It smells good”?', [['বর্তমান অনুভূতি প্রকাশ', 'Present sense description'], ['অতীত দুঃখ', 'Past sadness'], ['ভবিষ্যৎ পরিকল্পনা', 'Future plan'], ['কমান্ড', 'A command']], 0],
            ['খাবারের আগে wash hands কেন বলা হয়েছে?', 'Why is washing hands mentioned before eating?', [['স্বাস্থ্যবিধি', 'For hygiene'], ['গান শেখা', 'To learn a song'], ['ট্রেন ধরা', 'To catch a train'], ['বই পড়া', 'To read a book']], 0],
            ['Mila’s younger sisters কোথায় আছে?', 'Where are Mila’s younger sisters?', [['living room', 'Living room'], ['ticket counter', 'Ticket counter'], ['book fair', 'Book fair'], ['school gate', 'School gate']], 0],
            ['“delicious” শব্দের বাংলা কোনটি?', 'What is the Bangla meaning of “delicious”?', [['খুব সুস্বাদু', 'Very delicious'], ['খুব নোনা', 'Very salty'], ['খুব গরম', 'Very hot'], ['খুব ফ্যাকাশে', 'Very pale']], 0],
            ['Dialogue-তে “Can I try some?” কোন request?', 'What request is made by “Can I try some”?', [['স্বাদ নেওয়ার অনুমতি', 'Permission to taste'], ['পথপরিচয়', 'Asking directions'], ['বিদায় জানানো', 'Saying goodbye'], ['টিকিট নেওয়া', 'Buying a ticket']], 0],
            ['খাবার বর্ণনায় কোন পাঁচ sense-word ব্যবহার হতে পারে?', 'Which sensory words describe food?', [['smell, taste, delicious, hot', 'Smell, taste, delicious, hot'], ['train, station, ticket, crowd', 'Train, station, ticket, crowd'], ['nurse, doctor, postman, cleaner', 'Nurse, doctor, postman, cleaner'], ['test, write, copy, read', 'Test, write, copy, read']], 0],
            ['Baba-এর cooking-এ food safety-এর উপযুক্ত নিয়ম কোনটি?', 'Which food-safety instruction is appropriate?', [['হাত ধুয়ে খেতে আসা', 'Wash hands before eating'], ['কাঁচা খাবার লাল করে খাওয়া', 'Eating everything raw'], ['তাপমাত্রা না দেখা', 'Ignoring temperature'], ['জ্বর থাকলেও অযত্ন করা', 'Ignoring sickness']], 0],
        ],
        7 => [
            ['Holding Hands কবিতায় কোন প্রাণী হাঁটার কথা বলা হয়েছে?', 'Which animals are described walking in “Holding Hands”?', [['Elephants', 'Elephants'], ['Horses', 'Horses'], ['Deer', 'Deer'], ['Lions', 'Lions']], 0],
            ['হাতিরা কী ধরে হাঁটে?', 'What do the elephants hold while walking?', [['Trunks and tails', 'Trunks and tails'], ['Hands and hats', 'Hands and hats'], ['Ropes and umbrellas', 'Ropes and umbrellas'], ['Leaves and flowers', 'Leaves and flowers']], 0],
            ['হাতিরা কোথা দিয়ে যায়?', 'Where do the elephants walk?', [['Trails', 'Trails'], ['Tea stalls', 'Tea stalls'], ['Classrooms', 'Classrooms'], ['Ticket counters', 'Ticket counters']], 0],
            ['Circus rings কোন কবিতার দৃশ্যের সঙ্গে সম্পর্কিত?', 'Which poem’s scene includes circus rings?', [['Holding Hands', 'Holding Hands'], ['The Garden', 'The Garden'], ['Our Pride', 'Our Pride'], ['Andre', 'Andre']], 0],
            ['কবিতায় hands শব্দটি किसে থেকে উদ্ভূত?', 'How is the title “Hands” used in the poem?', [['সংযোগ বা সহায়তার ধারণা', 'Connection or togetherness'], ['খাবারের গন্ধ', 'A food smell'], ['পরীক্ষার নির্দেশ', 'A test instruction'], ['পানির ঘাটতি', 'A shortage of water']], 0],
            ['কবিতাটি কোন ধরনের পাঠ?', 'What type of text is “Holding Hands”?', [['কবিতা', 'Poem'], ['বক্তৃতা', 'Speech'], ['ডায়রি', 'Diary'], ['বিজ্ঞাপন', 'Advertisement']], 0],
            ['কবিতার line repeating-এর লক্ষ্য কী?', 'What is the purpose of reciting a repeated poem line?', [['ছন্দ ও উচ্চারণ অনুশীলন', 'Practising rhythm and pronunciation'], ['শুধু হিসাব শেখা', 'Only learning arithmetic'], ['দোকান সাজানো', 'Only arranging shops'], ['পেশা তালিকা করা', 'Listing occupations']], 0],
            ['কবিতায় কখনো হয় “Elephants are handy”—এই বাক্যে handy মানে কী?', 'What does “handy” mean in “Elephants are handy”?', [['দক্ষ ও উপকারী', 'Useful and helpful'], ['খুব ভারী', 'Very heavy'], ['খুব ছোট', 'Very small'], ['অদৃশ্য', 'Invisible']], 0],
            ['poem-এর সঙ্গে কোন কর্মীধাপ উপযুক্ত?', 'Which activity is suitable with the poem?', [['read aloud with partners', 'Read aloud with partners'], ['buy groceries', 'Buy groceries'], ['take a medicine', 'Take a medicine'], ['check a train ticket', 'Check a train ticket']], 0],
            ['“Holding Hands” পাঠে কোন মূল সম্পর্ক প্রকাশ পায়?', 'What relationship is expressed in “Holding Hands”?', [['একে অন্যের সঙ্গে সংযুক্ত থাকা', 'Staying connected'], ['একে অন্যকে হারানো', 'Getting separated'], ['খুব দ্রুত দৌড়ানো', 'Running very fast'], ['নীরবতা ভাঙা', 'Breaking silence']], 0],
        ],
        8 => [
            ['ইমরানের বাড়িতে কে আসবে?', 'Who is coming to Imran’s house?', [['Guests', 'Guests'], ['Teachers', 'Teachers'], ['Postmen', 'Postmen'], ['Strangers without food', 'Strangers without food']], 0],
            ['ইমরানের মা কী তৈরি করতে চান?', 'What does Imran’s mother plan to cook?', [['Dinner', 'Dinner'], ['A test paper', 'A test paper'], ['A train timetable', 'A train timetable'], ['A garden map', 'A garden map']], 0],
            ['আধা কেজি কোন item?', 'Which quantity means half a kilogram?', [['1/2 kg', '1/2 kg'], ['2 kg', '2 kg'], ['10 kg', '10 kg'], ['1 litre', '1 litre']], 0],
            ['পোটেটো shopping-এর জন্য কোন word?', 'Which word is used for potatoes?', [['potatoes', 'Potatoes'], ['tomatoes', 'Tomatoes'], ['beans', 'Beans'], ['cucumbers', 'Cucumbers']], 0],
            ['shopping list কেন তৈরি করা হয়?', 'Why is a shopping list made?', [['প্রয়োজনীয় item মনে রাখা', 'To remember needed items'], ['পরীক্ষা বাতিল করা', 'To cancel a test'], ['ট্রেন গাড়ি চালানো', 'To drive a train'], ['কবিতা লেখার ছন্দ', 'To create poem rhythm']], 0],
            ['কারrots-এর Bangla নাম কোনটি?', 'What is the Bangla name for carrots?', [['গাজর', 'Gajar'], ['বেগুন', 'Begun'], ['শসা', 'Shosha'], ['টমেটো', 'Tomato']], 0],
            ['ইমরানকে কত কেজি beans আনতে বলা হয়েছে?', 'How much beans was Imran asked to buy?', [['Half a kg', 'Half a kg'], ['One kg', 'One kg'], ['Two kg', 'Two kg'], ['Four kg', 'Four kg']], 0],
            ['বাড়িতে ইতোমধ্যে কোন সবজি আছে?', 'Which vegetables were already at home?', [['Beans, carrot, cucumber and eggplants', 'Beans, carrot, cucumber and eggplants'], ['Fish and rice only', 'Fish and rice only'], ['Milk and tea', 'Milk and tea'], ['Bread and honey', 'Bread and honey']], 0],
            ['Market vocabulary-তে “How much” কী জানতে চায়?', 'What does “How much” ask in shopping?', [['পরিমাণ বা খরচ', 'Amount or cost'], ['কার name', 'A person’s name'], ['বয়স', 'Age'], ['ঠান্ডা আবহাওয়া', 'Cold weather']], 0],
            ['সঠিক shopping dialogue কোনটি?', 'Which is a suitable shopping dialogue?', [['I need half a kilogram of potatoes.', 'I need half a kilogram of potatoes.'], ['I am reading the test.', 'I am reading the test.'], ['The poem smells good.', 'The poem smells good.'], ['The train is a garden.', 'The train is a garden.']], 0],
        ],
        9 => [
            ['headache কোন ধরনের সমস্যা?', 'What is a headache?', [['মাথায় ব্যথা', 'Pain in the head'], ['পা ভাঙা', 'Broken leg'], ['কানের কটিব্যথা', 'Ear injury'], ['পেট ফোলা', 'Swollen stomach']], 0],
            ['সাধারণ cold-এর লক্ষণ কোনটি?', 'Which is a common cold symptom?', [['Sneeze or runny nose', 'Sneeze or runny nose'], ['Strong appetite', 'Strong appetite'], ['Fast reading', 'Fast reading'], ['Loud music', 'Loud music']], 0],
            ['toothache কোন স্থানকে বোঝায়?', 'Where is a toothache felt?', [['দাঁতে', 'In a tooth'], ['কানের ভেতর', 'In the ear'], ['গলায়', 'In the throat'], ['হাতের আঙুলে', 'In a finger']], 0],
            ['fever কী নির্দেশ করে?', 'What does fever indicate?', [['শরীরের উষ্ণতা বেড়ে গেছে', 'Body temperature is high'], ['পা ঠান্ডা', 'Cold feet'], ['ভালো গন্ধ', 'Pleasant smell'], ['তীব্র শব্দ', 'A loud sound']], 0],
            ['cough-এর বিপরীত করণের জন্য কোন শব্দ?', 'Which word describes repeated coughing?', [['cough', 'Cough'], ['smile', 'Smile'], ['jump', 'Jump'], ['sleep', 'Sleep']], 0],
            ['burn কোন ধরনের আঘাত?', 'What is a burn?', [['গরম জ্বালায় হওয়া ক্ষত', 'An injury caused by heat'], ['নরম বস্তু', 'A soft object'], ['মিষ্টি খাবার', 'Sweet food'], ['খুব ঠান্ডা পানি', 'Very cold water']], 0],
            ['backache কোথায় হয়?', 'Where does a backache occur?', [['পিঠে', 'In the back'], ['দাঁতে', 'In a tooth'], ['কপালে', 'On the forehead'], ['হাতের তালুতে', 'In the palm']], 0],
            ['skin injury কোন ছবি বা শব্দের সঙ্গে মিলে?', 'Which description matches a skin injury?', [['ত্বকের কাটা বা ক্ষত', 'A cut or wound on skin'], ['সাবলীল পড়া', 'Fluent reading'], ['নৌকা ভেলা', 'A boat raft'], ['শহরের মানচিত্র', 'A city map']], 0],
            ['Health is Wealth-এর মূল message?', 'What is the message of “Health is Wealth”?', [['সুস্বাস্থ্য জীবনের মূল্যবান সম্পদ', 'Good health is a valuable asset'], ['বই পড়ার দরকার নেই', 'Reading is unnecessary'], ['খালি শারীরিক কাজ ভালো', 'Only physical work is good'], ['রোগ লুকিয়ে রাখা', 'Hide all illness']], 0],
            ['স্বাস্থ্য সমস্যা থাকলে কোন প্রশ্ন প্রাসঙ্গিক?', 'Which question is appropriate for describing an illness?', [['What is the problem?', 'What is the problem?'], ['Where is the garden?', 'Where is the garden?'], ['Who is the cleaner?', 'Who is the cleaner?'], ['How heavy is the train?', 'How heavy is the train?']], 0],
        ],
        10 => [
            ['Paracetamol কোন type-এর remedy?', 'Which type of remedy is paracetamol?', [['Modern medicine', 'Modern medicine'], ['Traditional herb', 'Traditional herb'], ['Fruit', 'Fruit'], ['Vegetable', 'Vegetable']], 0],
            ['Holy basil/tulsi কোন ধরনের উপাদান?', 'What kind of item is tulsi?', [['Traditional herbal plant', 'Traditional herbal plant'], ['Modern tablet', 'Modern tablet'], ['Train ticket', 'Train ticket'], ['Shopping list', 'Shopping list']], 0],
            ['Neem কোন উদ্ভিদ?', 'What is neem?', [['ঔষধি গাছ', 'A medicinal tree'], ['চিত্রশিল্পের পেন্সিল', 'A drawing pencil'], ['পরিবহন যন্ত্র', 'A vehicle'], ['খেলার মাঠ', 'A playground']], 0],
            ['Honey কোথায় ব্যবহার করা হয়?', 'What is honey used as in remedies?', [['Traditional natural ingredient', 'Traditional natural ingredient'], ['Antacid tablet', 'Antacid tablet'], ['Skin machine', 'Skin machine'], ['Train counter', 'Train counter']], 0],
            ['Turmeric কোনটি?', 'What is turmeric?', [['Traditional spice', 'Traditional spice'], ['Modern pain tablet', 'Modern pain tablet'], ['Poem title', 'Poem title'], ['Ticket machine', 'Ticket machine']], 0],
            ['Antacid কোন সমস্যার সঙ্গে সাধারণত যোগ?', 'What is an antacid associated with?', [['গ্যাস্ট্রিক/পেটের অম্লতা', 'Acidity or stomach upset'], ['দাঁতের ঝিনঝিন', 'Tooth pain'], ['কফি বিস্ফোরণ', 'Coffee spilling'], ['বই হারানো', 'Losing a book']], 0],
            ['Savlon কোন ধরনের item?', 'What kind of item is Savlon?', [['Antiseptic', 'Antiseptic'], ['Poem', 'Poem'], ['Fruit', 'Fruit'], ['Clothing', 'Clothing']], 0],
            ['Aloe vera কী?', 'What is aloe vera?', [['Traditional plant', 'Traditional plant'], ['Modern bus', 'Modern bus'], ['Wage report', 'Wage report'], ['Test rule', 'Test rule']], 0],
            ['আধুনিক ও ঐতিহ্যবাহী প্রতিকারের মিলানো pattern?', 'Which matching pattern is correct?', [['Paracetamol—modern; neem—traditional', 'Paracetamol—modern; neem—traditional'], ['Neem—train; paracetamol—poem', 'Neem—train; paracetamol—poem'], ['Honey—bus; tulsi—ticket', 'Honey—bus; tulsi—ticket'], ['Savlon—clothing; turmeric—test', 'Savlon—clothing; turmeric—test']], 0],
            ['ওষুধ নেওয়ার আগে safety নিয়ে কী করা উচিত?', 'What should be done before using medicine?', [['স্বাস্থ্যকর্মীর পরামর্শ ও লেবেল দেখা', 'Consult a health professional and read the label'], ['যথেচ্ছ পরিমাণ নেওয়া', 'Take any amount'], ['লেবেল না দেখা', 'Ignore the label'], ['ক্লাস ফেলে নেওয়া', 'Skip class without need']], 0],
        ],
        11 => [
            ['shed শব্দটির উপযুক্ত pair কোনটি?', 'Which word pairs with “shed” in the listening exercise?', [['shade', 'Shade'], ['paper', 'Paper'], ['test', 'Test'], ['mane', 'Mane']], 0],
            ['pepper এবং কোন word-এর sound pattern তুলনা করা হয়েছে?', 'Which word contrasts with “pepper” in the sound exercise?', [['paper', 'Paper'], ['shade', 'Shade'], ['pen', 'Pen'], ['wait', 'Wait']], 0],
            ['wet-এর opposite listening pair কোনটি?', 'Which is the opposite pair of “wet”?', [['dry', 'Dry'], ['pain', 'Pain'], ['man', 'Man'], ['shed', 'Shed']], 0],
            ['pen/pain pair-এর কোনটির অর্থ লেখার যন্ত্র?', 'Which word in the pen/pain pair means a writing tool?', [['pen', 'Pen'], ['pain', 'Pain'], ['wait', 'Wait'], ['mane', 'Mane']], 0],
            ['man/mane pair-এর mane কোন প্রাণীর বৈশিষ্ট্য?', 'What belongs to “mane” in the man/mane pair?', [['লোমশ ঘাড়ের চুল', 'The hair around a lion’s neck'], ['একজন মানুষ', 'A man'], ['একটি পেন', 'A pen'], ['একটি ছায়া', 'A shade']], 0],
            ['test/taste pair কোনটি সঠিক উচ্চারণভেদ?', 'Which pair contrasts pronouncing test and taste?', [['test / taste', 'Test / taste'], ['wet / pen', 'Wet / pen'], ['man / mane', 'Man / mane'], ['shed / shade', 'Shed / shade']], 0],
            ['listening practice-এর মূল skill কী?', 'What is the main skill in this listening practice?', [['শব্দের উচ্চারণ ও অর্থের পার্থক্য', 'Pronunciation and meaning differences'], ['শুধু কবিতা মুখস্থ', 'Only poem memorisation'], ['গণনার তালিকা', 'Arithmetic listing'], ['বাগান সাজানো', 'Garden arrangement']], 0],
            ['“shade” কোন বস্তুর আলো? ', 'What does “shade” refer to?', [['রোদ থেকে আশ্রয়', 'Shelter from sunlight'], ['বৃষ্টির পরিমাণ', 'Amount of rain'], ['ফুলের গন্ধ', 'Flower smell'], ['টিকিটের দাম', 'Ticket price']], 0],
            ['wait/wet pair-এর wait অর্থ কী?', 'What does “wait” mean?', [['অপেক্ষা করা', 'To wait'], ['ভিজে যাওয়া', 'To become wet'], ['লিখে রাখা', 'To write'], ['দেখে নেওয়া', 'To see']], 0],
            ['correct listening-এর জন্য কী করতে হবে?', 'What should you do for correct listening practice?', [['focus on word sound, stress and meaning', 'Focus on word sound, stress and meaning'], ['শুধু চোখ বন্ধ করা', 'Only close the eyes'], ['শব্দ এড়িয়ে যাওয়া', 'Ignore every word'], ['ঘন ঘন কথাটা অনুমান করা', 'Guess repeatedly']], 0],
        ],
        12 => [
            ['Birishiri কোন জেলার সীমান্ত অঞ্চলে আছে?', 'In which region is Birishiri located?', [['নেত্রকোনা সীমান্ত অঞ্চল', 'The Netrakona border region'], ['ঢাকা সমুদ্রতট', 'Dhaka seashore'], ['কক্সবাজার পাহাড়', 'Cox’s Bazar hills'], ['সিলেট মেট্রো', 'Sylhet metro']], 0],
            ['Shusong Durgapur-এর river কোনটি?', 'Which river is mentioned near Shusong Durgapur?', [['Someshwari', 'Someshwari'], ['Padma', 'Padma'], ['Meghna', 'Meghna'], ['Jamuna', 'Jamuna']], 0],
            ['Indian state of Meghalaya কোথায় দেখা যায়?', 'Where can the hills of Meghalaya be seen from Birishiri?', [['ব্রিটিশদের দিক?', 'The adjacent Indian hills'], ['সমুদ্রের নিচে', 'Under the sea'], ['ঢাকার বাজারে', 'In Dhaka market'], ['একটি খামারে', 'In a farm']], 0],
            ['পাঠ্যে পাথরের রঙের সাথে কোন দৃশ্য তুলনা হয়েছে?', 'What is compared with the scenery in the passage?', [['ceramic mountain', 'A ceramic mountain'], ['railway station', 'A railway station'], ['test paper', 'A test paper'], ['shopping list', 'A shopping list']], 0],
            ['বিরিশিরি কোন ধরণের tourist spot হিসাবে পরিচিত?', 'What kind of tourist spot is Birishiri described as?', [['Quiet and less known', 'Quiet and less known'], ['Very crowded mall', 'A very crowded mall'], ['Industrial port', 'An industrial port'], ['School playground', 'A school playground']], 0],
            ['passage-এর text-based question কোনটি হবে?', 'Which question is suitable for the passage?', [['What natural features can visitors see?', 'What natural features can visitors see?'], ['How many tests are in the class?', 'How many tests are in the class?'], ['What is a wage earner?', 'What is a wage earner?'], ['Who wears a turban?', 'Who wears a turban?']], 0],
            ['“unseen” পাঠের beauty কোথায়?', 'What beauty is described as unseen in this lesson?', [['less-known natural landscapes', 'Less-known natural landscapes'], ['শহরের ট্রাফিক', 'City traffic'], ['পরীক্ষার কক্ষে', 'An examination room'], ['বাজারের তালিকা', 'A shopping list']], 0],
            ['Sangমেশ্বরীর স্বচ্ছতা সম্পর্কে কোন শব্দ ব্যবহার হয়?', 'Which word describes the river water in the passage?', [['crystal clear', 'Crystal clear'], ['muddy and black', 'Muddy and black'], ['dry and dusty', 'Dry and dusty'], ['hot and salty', 'Hot and salty']], 0],
            ['tourist spot selection-এ কোন activities উপযুক্ত?', 'Which activity is suitable at a tourist spot?', [['sightseeing and taking photos', 'Sightseeing and taking photos'], ['writing test answers without reading', 'Writing test answers without reading'], ['buying a train ticket only', 'Only buying a train ticket'], ['ignoring the environment', 'Ignoring the environment']], 0],
            ['paragraph writing-এর জন্য কোন structure?', 'Which structure is suitable for a short travel paragraph?', [['place, features, activities, feeling', 'Place, features, activities, feeling'], ['shopping quantity only', 'Shopping quantity only'], ['test instruction only', 'Test instruction only'], ['occupations in a table', 'Occupations in a table']], 0],
        ],
        13 => [
            ['December 16 কোন জাতীয় দিনের কথা বলা হয়েছে?', 'Which national day is mentioned for December 16?', [['Victory Day', 'Victory Day'], ['Independence Day', 'Independence Day'], ['Language Movement Day', 'Language Movement Day'], ['Eid Day', 'Eid Day']], 0],
            ['1971 সালে বাংলাদেশ কী অর্জন করে?', 'What did Bangladesh achieve in 1971?', [['independence', 'Independence'], ['a shopping centre', 'A shopping centre'], ['a new river', 'A new river'], ['a mountain', 'A mountain']], 0],
            ['31-gun salute কখন শুরু হয়?', 'When does the 31-gun salute begin?', [['At dawn', 'At dawn'], ['At midnight', 'At midnight'], ['At noon', 'At noon'], ['At sunset', 'At sunset']], 0],
            ['জাতীয় পতাকা কোথায় উত্তোলন করা হয়?', 'Where is the national flag raised at dawn?', [['Government buildings and private institutions', 'Government buildings and private institutions'], ['শুধু হাসপাতালের বেডে', 'Only hospital beds'], ['রেলস্টেশনের নিচে', 'Below railway stations'], ['বাগানের ফুলের নিচে', 'Under garden flowers']], 0],
            ['National Parade Ground-এর অনুষ্ঠান কীভাবে অনুষ্ঠিত হয়?', 'What takes place at the National Parade Ground?', [['military parade and national homage', 'A military parade and national homage'], ['শুধু মুদি কেনাকাটা', 'Only grocery shopping'], ['শুধু কবিতা পাঠ', 'Only poetry reading'], ['শুধু নৌকা মেরামত', 'Only boat repair']], 0],
            ['Victory Day-এর মূল শিক্ষা কোনটি?', 'What is one central message of Victory Day?', [['জাতির sacrifice ও মুক্তির স্মৃতি', 'Remembering sacrifice and freedom'], ['শুধু খাবার আনন্দ', 'Only enjoying food'], ['বিদেশ ভ্রমণ বাধ্যতামূলক', 'Foreign travel is compulsory'], ['বিদ্যালয় বন্ধ রাখা', 'Keeping school closed']], 0],
            ['National flag-এর রং ও প্রতীক কী প্রকাশ করে?', 'What do the national flag’s red disc and green field symbolize?', [['যুদ্ধ ও রক্তদান ও সবুজ দেশ', 'The sacrifices of war and the green land'], ['বাজার ও ট্রেন', 'A market and train'], ['পানি ও নৌকা', 'Water and boats'], ['পেশা ও বেতন', 'Occupation and wages']], 0],
            ['কোনটি Victory Day celebrations-এর অংশ নয়?', 'Which is not part of Victory Day celebrations?', [['গোপন যুদ্ধপরিকল্পনা প্রকাশ', 'Publishing secret war plans'], ['military parade', 'A military parade'], ['national flag', 'A national flag'], ['homage to martyrs', 'Homage to martyrs']], 0],
            ['Different schools ও cultural organisations কোন কাজ করে?', 'What do schools and cultural organisations do on Victory Day?', [['organise programmes and pay homage', 'Organise programmes and pay homage'], ['সব বই গোপন করে', 'Hide all books'], ['রেলগাড়ি বন্ধ করে', 'Stop all trains'], ['বাজার তালিকা বানায়', 'Make a shopping list']], 0],
            ['প্রবন্ধে “pride” কোন অনুভূতি?', 'What feeling is meant by “pride” in this lesson?', [['স্বাধীনতা ও জাতীয় মর্যাদার গর্ব', 'Pride in freedom and national dignity'], ['অন্যায় লাজ', 'Shame in injustice'], ['কোনো সাফল্য নেই', 'No achievement'], ['পেশার লোভ', 'Greed for work']], 0],
        ],
        14 => [
            ['Lion-এর mane কোথায় থাকে?', 'Where is a lion’s mane?', [['মাথা ও ঘাড়ের 주변ে', 'Around the head and neck'], ['লেজের ডগায়', 'At the tip of the tail'], ['পায়ের নিচে', 'Under the paws'], ['কানের ভেতর', 'Inside the ears']], 0],
            ['mane শব্দের অর্থ কোনটি?', 'What does “mane” mean?', [['লোমশ ঘাড়ের চুল', 'The hair around a lion’s neck'], ['শেয়ালের লেজ', 'A fox’s tail'], ['রেলস্টেশনের হাঁটা', 'A railway walkway'], ['খাবারের গন্ধ', 'A food smell']], 0],
            ['lion-এর বৈশিষ্ট্য কোনটি?', 'Which feature describes a lion?', [['Strong and powerful', 'Strong and powerful'], ['Small and weak', 'Small and weak'], ['Flying', 'Flying'], ['Aquatic only', 'Aquatic only']], 0],
            ['text-এর সঙ্গে কোন প্রশ্ন উপযুক্ত?', 'Which question is suitable for the text?', [['Why is a lion called the king of beasts?', 'Why is a lion called the king of beasts?'], ['How much potatoes to buy?', 'How much potatoes to buy?'], ['Where is the nurse?', 'Where is the nurse?'], ['What is a test rule?', 'What is a test rule?']], 0],
            ['poem-like description-এ mane কোন role?', 'What role does the mane play in description?', [['A protective and impressive feature', 'A protective and impressive feature'], ['A source of petrol', 'A source of petrol'], ['A writing tool', 'A writing tool'], ['A type of clothing', 'A type of clothing']], 0],
            ['lion’s mane-এ কোন adjective যুক্ত হতে পারে?', 'Which adjective can describe a mane?', [['golden and thick', 'Golden and thick'], ['slippery and wet', 'Slippery and wet'], ['thin and transparent', 'Thin and transparent'], ['cold and tasteless', 'Cold and tasteless']], 0],
            ['lion কে কোন title দেওয়া হয়?', 'What title is often given to a lion?', [['king of beasts', 'King of beasts'], ['king of rivers', 'King of rivers'], ['king of skies', 'King of skies'], ['king of markets', 'King of markets']], 0],
            ['কবিতায় mane-এর ছবি কোন আনন্দ দেয়?', 'What idea does the mane create in the lesson?', [['strength and majesty', 'Strength and majesty'], ['weakness and silence', 'Weakness and silence'], ['fear of study', 'Fear of study'], ['confusion in shopping', 'Confusion in shopping']], 0],
            ['short paragraph planning-এর উপাদান কোনটি?', 'Which detail belongs in a lion paragraph?', [['appearance, habit, place', 'Appearance, habit, place'], ['ticket, queue, crowd', 'Ticket, queue, crowd'], ['price, quantity, seller', 'Price, quantity, seller'], ['test, score, teacher', 'Test, score, teacher']], 0],
            ['lion-এর mane ও human hair-এর সাদৃশ্য কোথায়?', 'What is a simple comparison of mane and human hair?', [['উভয়ই মাথা বা ঘাড় অংশের চুলের মতো', 'Both are hair-like around head or neck'], ['উভয়ই পানি', 'Both are water'], ['উভয়ই ধাতব', 'Both are metal'], ['উভয়ই খাবারের smell', 'Both are food smells']], 0],
        ],
        15 => [
            ['Old People’s Home কোথায় অবস্থান করে?', 'Where is an old people’s home for?', [['বয়স্কদের খাদ্য, ঘুম ও যত্নের জন্য', 'For elderly people to receive food, sleep and care'], ['শিশুদের পরীক্ষার জন্য', 'For children’s examinations'], ['ট্রেন চালকদের জন্য', 'For train drivers'], ['গাছপালা বিক্রির জন্য', 'For selling plants']], 0],
            ['বয়স্কদের সম্মান করা কোন civic value?', 'Respecting elderly people is what value?', [['গ্রন্থ ও পরিবারমানবিকতা', 'Care and community responsibility'], ['শুধু প্রতিযোগিতা', 'Competition only'], ['শুধু ব্যক্তিগত লাভ', 'Personal profit only'], ['শুধু নিষেধাজ্ঞা', 'Restriction only']], 0],
            ['Home-এর residents কী ধরনের সেবা পেতে পারেন?', 'Which services can residents receive?', [['food, medical care and company', 'Food, medical care and company'], ['train driving lessons', 'Train driving lessons'], ['shopping bills', 'Shopping bills'], ['test copying', 'Test copying']], 0],
            ['কোন বাক্যটি respectful invitation?', 'Which is a respectful way to invite an elder?', [['Would you like to come with us?', 'Would you like to come with us?'], ['Sit down and be silent!', 'Sit down and be silent!'], ['Go away now!', 'Go away now!'], ['Give me everything!', 'Give me everything!']], 0],
            ['old people-এর সঙ্গে conversation-এ কী avoid করতে হবে?', 'What should be avoided in conversations with elders?', [['অবহেলাকর ভাষা', 'Disrespectful language'], ['ধীরে ও clear কথা', 'Slow and clear speech'], ['কথা শেষ হওয়া পর্যন্ত ধৈর্য', 'Waiting until they finish'], ['সাহায্য offer করা', 'Offering help']], 0],
            ['passage-এর text-based question কোনটি?', 'Which question suits a text about an old people’s home?', [['How are elderly residents cared for?', 'How are elderly residents cared for?'], ['How heavy is the train?', 'How heavy is the train?'], ['How many pots are in the garden?', 'How many pots are in the garden?'], ['How fast is the bus?', 'How fast is the bus?']], 0],
            ['কমিউনিটির জন্য elderly care-এর সুবিধা কী?', 'What benefit does elderly care bring to a community?', [['যত্ন ও সম্মান বৃদ্ধি', 'It promotes care and respect'], ['কম লোকের সাহায্য', 'It reduces help'], ['শুধু পড়াশোনা বন্ধ', 'It stops education'], ['পানি নষ্ট', 'It wastes water']], 0],
            ['“company” শব্দটি এখানে কী বোঝায়?', 'What does “company” mean in this context?', [['সঙ্গ ও মানুষিক সহায়তা', 'Companionship and emotional support'], ['একটি ব্যবসা প্রতিষ্ঠান', 'A business firm'], ['একটি train', 'A train'], ['একটি exercise', 'An exercise']], 0],
            ['কোন volunteering activity উপযুক্ত?', 'Which activity is suitable for helping an old people’s home?', [['পাঠ করে শুনানো বা সংগীত পরিবেশন', 'Reading or singing'], ['পাঠ্যবই চুরি', 'Stealing textbooks'], ['বড়াই উৎসব লুট', 'Looting a festival'], ['হাঁটার পথ বন্ধ করা', 'Blocking walking paths']], 0],
            ['elderly residents সম্পর্কে সংক্ষিপ্ত paragraph-এ কী রাখলে balanced হয়?', 'What makes a balanced paragraph about elderly residents?', [['needs, respect and community support', 'Needs, respect and community support'], ['শুধু বয়সের joke', 'Only age jokes'], ['শুধু ঘুমের ছবি', 'Only sleep pictures'], ['শুধু খাবারের দাম', 'Only food prices']], 0],
        ],
        16 => [
            ['Boats sail on rivers মানে কী?', 'What does “Boats sail on the rivers” mean?', [['নৌকা নদীতে চলাচল করে', 'Boats travel on rivers'], ['নৌকা আকাশে যায়', 'Boats fly'], ['নৌকা দোকানে থাকে', 'Boats stay in shops'], ['নৌকা পরীক্ষায় বসে', 'Boats take tests']], 0],
            ['বাঙালির নদীভিত্তিক transport কোনটি?', 'Which is a river-based transport?', [['Boat', 'Boat'], ['Car', 'Car'], ['Aeroplane', 'Aeroplane'], ['Bicycle', 'Bicycle']], 0],
            ['boat sail-এর সঙ্গে কোন natural force?', 'Which natural force helps a boat sail?', [['wind', 'Wind'], ['electric switch', 'Electric switch'], ['test alarm', 'Test alarm'], ['hospital bell', 'Hospital bell']], 0],
            ['কবিতায় nian river-এর imagery কী হতে পারে?', 'What imagery is used for boats on rivers?', [['flowing water and passing banks', 'Flowing water and passing banks'], ['crowded train ticket', 'Crowded train ticket'], ['hospital bed', 'Hospital bed'], ['shopping counter', 'Shopping counter']], 0],
            ['শব্দত্মক image: boat’s sail কোন রূপ?', 'What does a boat’s sail look like in the poem?', [['পতাকাভাবে বায়ুর দিকে ফুলে ওঠা কাপড়', 'A cloth filled by wind'], ['একটি ছোট বাস', 'A small bus'], ['একটি পুরোনো কবিতা', 'An old poem'], ['একটি টেস্ট কাগজ', 'A test paper']], 0],
            ['boat ও river-এর pair কোনটি logical?', 'Which pair is logically correct?', [['boat—river', 'Boat—river'], ['boat—hospital', 'Boat—hospital'], ['boat—classroom', 'Boat—classroom'], ['boat—market bill', 'Boat—market bill']], 0],
            ['কবিতার recitation pattern কী?', 'What is suitable for reciting this poem?', [['clear lines and steady rhythm', 'Clear lines and steady rhythm'], ['fast without pauses', 'Fast without pauses'], ['whispering numbers only', 'Whispering numbers only'], ['reading a shopping list', 'Reading a shopping list']], 0],
            ['river bank-এর বাংলা কোনটি?', 'What is “river bank”?', [['নদীর তীর', 'River bank'], ['নদীর দেউরি', 'River gate'], ['নদীর চিকিৎসা', 'River treatment'], ['নদীর বাজার', 'River market']], 0],
            ['boats are useful-কোন ভাব?', 'What idea is expressed by the usefulness of boats?', [['They help travel and transport', 'They help travel and transport'], ['They stop all people', 'They stop all people'], ['They measure temperature', 'They measure temperature'], ['They clean classrooms', 'They clean classrooms']], 0],
            ['Bangladesh-এর river-centered life কোন ভাষাপাশে?', 'How are rivers connected to life in Bangladesh?', [['transport, fishing and livelihoods', 'Transport, fishing and livelihoods'], ['only desert travel', 'Only desert travel'], ['only mountain climbing', 'Only mountain climbing'], ['only test-taking', 'Only test-taking']], 0],
        ],
        17 => [
            ['Are You Listening?—2-এ listening-এর অন্যতম উদ্দীপনা কোনটি?', 'What is a key listening cue in “Are You Listening?—2”?', [['speaker’s stress and pause', 'Speaker’s stress and pause'], ['shopping price only', 'Shopping price only'], ['river distance only', 'River distance only'], ['house plan', 'House plan']], 0],
            ['speaker-এর instruction শুনে কোন word পার্থক্য মনে রাখবে?', 'Which word pair requires listening to stress?', [['present / present', 'Present / present'], ['boat / river', 'Boat / river'], ['wage / work', 'Wage / work'], ['test / pen', 'Test / pen']], 0],
            ['intended meaning বুঝতে আগে কী শুনবে?', 'What helps identify intended meaning when listening?', [['tone, context and stress', 'Tone, context and stress'], ['শুধু উচ্চ শব্দ', 'Only volume'], ['চোখ বন্ধ করা', 'Closing eyes'], ['কোনো শব্দ না বলা', 'Not saying any words']], 0],
            ['Which response follows a question about a place?', 'কোন উত্তরটি স্থানের প্রশ্নের পরে মানানসই?', [['It is at the station.', 'It is at the station.'], ['I am reading two pens.', 'I am reading two pens.'], ['The river is a test.', 'The river is a test.'], ['My food is walking.', 'My food is walking.']], 0],
            ['dialogue listening-এর সময় কোন কাজ নয়?', 'Which is not useful during dialogue listening?', [['শুরুতে পুরো কথা অনুমান করে ফেলা', 'Guessing every answer before listening'], ['জোরে ও ধীরে repetition', 'Repeating at slow and normal speed'], ['speaker-এর pause লক্ষ্য করা', 'Noting pauses'], ['বিশ্বাসযোগ্য keyword লেখা', 'Writing reliable keywords']], 0],
            ['intonation question-এর শেষে কেমন ওঠানামা?', 'What happens to intonation at the end of a question?', [['It usually rises', 'It usually rises'], ['It is always silent', 'It is always silent'], ['It drops to zero', 'It drops to zero'], ['It becomes a picture', 'It becomes a picture']], 0],
            ['clear listening-এর জন্য room কোথায়?', 'What helps listening become clear?', [['দুষ্প্রভাব এড়িয়ে শান্ত পরিবেশ', 'A quiet place without distraction'], ['দ্রুত উচ্চস্বরে কথা', 'Talking very loudly'], ['সব শব্দের ভুল করা', 'Making every word wrong'], ['কান বন্ধ করা', 'Blocking the ears']], 0],
            ['Can you repeat that? কোন request?', 'What does “Can you repeat that?” request?', [['আবার বলার অনুরোধ', 'A request to say it again'], ['বই কেনার অনুরোধ', 'A request to buy a book'], ['বাগানে যাওয়ার নির্দেশ', 'A garden direction'], ['পেশা তালিকার প্রশ্ন', 'A question for occupation names']], 0],
            ['listen-and-respond exercise-এ step কোনটি?', 'Which sequence is useful for listen-and-respond?', [['listen, note key words, respond', 'Listen, note key words, respond'], ['respond, listen, erase', 'Respond, listen, erase'], ['guess, sleep, answer', 'Guess, sleep, answer'], ['read all, ignore sound', 'Read all, ignore sound']], 0],
            ['speaker-এর meaning নিশ্চিত করতে কোন প্রশ্ন?', 'Which question checks the meaning clearly?', [['What do you mean?', 'What do you mean?'], ['How many trees are wet?', 'How many trees are wet?'], ['Which boat is yellow?', 'Which boat is yellow?'], ['Who is cleaning the test?', 'Who is cleaning the test?']], 0],
        ],
        18 => [
            ['Make Your Snacks lesson-এর মূল skill?', 'What is the main skill in “Make Your Snacks”?', [['instructions, sequence and ingredients', 'Instructions, sequence and ingredients'], ['only poem recitation', 'Only poem recitation'], ['train timetable', 'Train timetable'], ['river geography', 'River geography']], 0],
            ['snack recipe-তে first step কী?', 'What should be first in a snack recipe?', [['প্রয়োজনীয় উপাদান gather করা', 'Gather the ingredients'], ['খাবার খাওয়া শেষ', 'Finish eating'], ['খাবারের গন্ধ অনুমান', 'Guess the smell'], ['বাসা ছেড়ে যাওয়া', 'Leave home']], 0],
            ['knife handling-এর safety instruction?', 'Which knife instruction is safe?', [['গুরুত্বসহকারে ও প্রাপ্তবয়স্কের তত্ত্বাবধানে ব্যবহার', 'Use carefully with adult supervision'], ['দৌড়াতে দৌড়াতে ব্যবহার', 'Use while running'], ['ঘুমিয়ে ব্যবহার', 'Use while sleeping'], ['নিরাপত্তা না দেখা', 'Ignore safety']], 0],
            ['“cut” instruction এর বাংলা?', 'What does “cut” mean in a recipe?', [['কাটা', 'Cut'], ['মেশানো', 'Mix'], ['ধুয়া', 'Wash'], ['ওভেনে দেওয়া', 'Bake']], 0],
            ['“mix” instruction এর সঠিক কর্ম?', 'What action does “mix” mean?', [['একত্রে মেশানো', 'Combine ingredients'], ['অদৃশ্য করা', 'Hide'], ['লাফানো', 'Jump'], ['ঘুমানো', 'Sleep']], 0],
            ['ingredients কী?', 'What are ingredients?', [['recipe-তে ব্যবহারিত উপাদান', 'Items used in a recipe'], ['test scores', 'Test scores'], ['river banks', 'River banks'], ['train stations', 'Train stations']], 0],
            ['নিরাপদ snack preparation-এর step?', 'Which is a safe snack-preparation step?', [['হাত ধুয়ে clean utensils ব্যবহার', 'Wash hands and use clean utensils'], ['ময়লা পাত্রে মেশানো', 'Mix in dirty utensils'], ['হাত না ধোয়া', 'Skip washing hands'], ['raw meat সরাসরি খাওয়া', 'Eat raw meat']], 0],
            ['recipe sequencing-এর first/next/last word?', 'Which words show recipe sequence?', [['first, next, finally', 'First, next, finally'], ['river, boat, train', 'River, boat, train'], ['test, marks, score', 'Test, marks, score'], ['nurse, postman, cleaner', 'Nurse, postman, cleaner']], 0],
            ['snack-এর taste describe করতে কোন word?', 'Which word describes a snack taste?', [['crispy and tasty', 'Crispy and tasty'], ['crowded and noisy', 'Crowded and noisy'], ['heavy and old', 'Heavy and old'], ['silent and blue', 'Silent and blue']], 0],
            ['recipe instruction শুনে কোন response?', 'Which is a correct response to “Wash the vegetables”?', [['vegetables wash করে তারপর cut করা', 'Wash then cut the vegetables'], ['নদীতে vegetables ফেলে দেওয়া', 'Throw vegetables in a river'], ['টেস্ট কাগজে আঁকা', 'Draw on test paper'], ['পথ পরিষ্কার করা', 'Clean the road']], 0],
        ],
        19 => [
            ['Stop, Look and Listen কোন safety rule?', 'What safety rule is in “Stop, Look and Listen”?', [['road-crossing before acting', 'Stop, look and listen before crossing'], ['হুড়োহুড়ি রাস্তা পার হওয়া', 'Rushing across'], ['চোখ বন্ধ করে দৌড়ানো', 'Running with eyes closed'], ['টিকিট কাউন্টারে ঘুমানো', 'Sleeping at a counter']], 0],
            ['রাস্তা পার হওয়ার আগে কোন দিকে দেখতে হবে?', 'Which way should you look before crossing?', [['both directions', 'Both directions'], ['শুধু আকাশ', 'Only the sky'], ['শুধু দোকান', 'Only shops'], ['শুধু মাটি', 'Only the ground']], 0],
            ['traffic light green হলে কী বোঝায়?', 'What does a green traffic light mean?', [['যেতে পারা, কিন্তু দুই দিকে দেখে', 'Proceed but watch both directions'], ['সবসময় বন্ধ থাকা', 'Always stop'], ['চোখ বন্ধ করা', 'Close your eyes'], ['নৌকা সওয়া', 'Ride a boat']], 0],
            ['red light-এর meaning?', 'What does red mean at a crossing?', [['Stop', 'Stop'], ['Walk', 'Walk'], ['Run', 'Run'], ['Listen later', 'Listen later']], 0],
            ['zebra crossing কোথায়?', 'What is a zebra crossing for?', [['পথচারী নিরাপদে রাস্তা পার হওয়া', 'Safe crossing for pedestrians'], ['গরু পালন', 'Rearing cows'], ['বাজারের খরচ', 'Market spending'], ['নৌকা বানানো', 'Building boats']], 0],
            ['পথচারীকে safest action কী?', 'What is the safest pedestrian action?', [['footpath থেকে designated crossing ব্যবহার', 'Use a designated crossing'], ['ট্রাফিকের মাঝে দাঁড়ানো', 'Standing in traffic'], ['চলন্ত গাড়ির সামনে চলে যাওয়া', 'Walking in front of moving cars'], ['হ্যান্ডফোনে কথা বলা', 'Talking on a phone while crossing']], 0],
            ['listen step এর গুরুত্ব?', 'Why is the listening step important?', [['যানবাহনের approaching sound ধরা', 'To notice approaching vehicles'], ['সুর শোনা', 'To hear music'], ['কবিতা শেখা', 'To learn poetry'], ['বাজারের ফল', 'To buy fruit']], 0],
            ['কোন statement instruction অনুযায়ী?', 'Which is a safety instruction?', [['Look to the left and right.', 'Look to the left and right.'], ['Throw away the map.', 'Throw away the map.'], ['Buy a boat.', 'Buy a boat.'], ['Write a poem.', 'Write a poem.']], 0],
            ['school child-এর road sense?', 'What does good road sense include?', [['stop, look, listen and cross carefully', 'Stop, look, listen and cross carefully'], ['run, jump and shout', 'Run, jump and shout'], ['ignore signals', 'Ignore signals'], ['hide the crossing', 'Hide the crossing']], 0],
            ['সঠিক safety dialogue?', 'Which is a suitable safety dialogue?', [['Wait until all vehicles stop.', 'Wait until all vehicles stop.'], ['Cross before looking.', 'Cross before looking.'], ['Play between cars.', 'Play between cars.'], ['Close your ears.', 'Close your ears.']], 0],
        ],
        20 => [
            ['Hason Raja কোন জেলার বাড়ির লোক?', 'Which area is Hason Raja associated with?', [['সিলেট', 'Sylhet'], ['নওগাঁ', 'Naogaon'], ['কক্সবাজার', 'Cox’s Bazar'], ['চাঁদপুর', 'Chandpur']], 0],
            ['হাসন রাজা কীধরনের কবি?', 'What kind of poet was Hason Raja?', [['Mystic bard', 'Mystic bard'], ['News reporter', 'News reporter'], ['Cricket player', 'Cricket player'], ['Architect', 'Architect']], 0],
            ['Text অনুযায়ী তিনজন mystic bard কে?', 'Who are the three mystic poets mentioned?', [['Lalon Shah, Hason Raja, Shah Abdul Karim', 'Lalon Shah, Hason Raja, Shah Abdul Karim'], ['Tarun, Sajjad, Mamun', 'Tarun, Sajjad, Mamun'], ['James, Akash, Rahul', 'James, Akash, Rahul'], ['Robin, Andre, Lily', 'Robin, Andre, Lily']], 0],
            ['Hason Raja-এর জন্ম কোন সময়?', 'When was Hason Raja born?', [['1854', '1854'], ['1901', '1901'], ['1971', '1971'], ['2001', '2001']], 0],
            ['প্রথমে তিনি কী অবস্থায় বড় হন?', 'How did he live in his youth?', [['Comfort and luxury', 'With comfort and luxury'], ['শুধু পাহাড়ে', 'Only in a mountain'], ['নৌকায় চাকরি', 'Working on a boat'], ['বিদ্যালয় হাউসে', 'In a school hall']], 0],
            ['material possessions meaningless কেন?', 'Why did possessions become meaningless to him?', [['সত্যিকারের শান্তি ও জীবনধর্ম গভীরতর মনে হলো', 'He came to value spiritual truth more deeply'], ['টাকা বিলুপ্ত হলো', 'Money disappeared'], ['তিনি গান ভুলে গেলেন', 'He forgot songs'], ['তিনি রাজা ছিলেন না', 'He was not a king']], 0],
            ['mystic poet-এর মূল বিষয়?', 'What subject did mystic poets explore?', [['God, life and love', 'God, life and love'], ['train timetable', 'Train timetable'], ['shopping quantity', 'Shopping quantity'], ['test marks', 'Test marks']], 0],
            ['Hason Raja কী দিয়েছেন?', 'What did Hason Raja contribute?', [['Songs and poems', 'Songs and poems'], ['Railway trains', 'Railway trains'], ['School uniforms', 'School uniforms'], ['Market vegetables', 'Market vegetables']], 0],
            ['text reading-এ কোন detail important?', 'Which detail is important in the text?', [['জন্ম, জীবন এবং spiritual change', 'Birth, life and spiritual change'], ['দুধের দাম', 'Milk price'], ['bookfair map', 'Bookfair map'], ['road signal', 'Road signal']], 0],
            ['mystic poets কোন অনুভূতির মাধ্যমে মানুষকে মানবতা শেখায়?', 'What feeling did mystic poets express about humanity?', [['deep spirituality and love', 'Deep spirituality and love'], ['পরীক্ষা ভীতি', 'Fear of tests'], ['বাজারের হিসাব', 'Market calculations'], ['শহরের ট্রাফিক', 'City traffic']], 0],
        ],
        21 => [
            ['Wonders of the World-1 কোন ধরনের text?', 'What kind of text is “Wonders of the World—1”?', [['information text', 'Information text'], ['shopping dialogue', 'Shopping dialogue'], ['test instruction', 'Test instruction'], ['road safety rule', 'Road safety rule']], 0],
            ['বিশ্বের বিখ্যাত বিস্ময় সম্পর্কে কোন question?', 'Which question suits the lesson?', [['Which place is a famous wonder?', 'Which place is a famous wonder?'], ['What is the cleaner’s name?', 'What is the cleaner’s name?'], ['How much water is in a cup?', 'How much water in a cup?'], ['What is a snack recipe?', 'What is a snack recipe?']], 0],
            ['text-based answer-এর জন্য কী read করতে হবে?', 'What should be read for a text-based answer?', [['বিশেষ নাম ও location', 'Names and locations'], ['শুধু ছবি', 'Only pictures'], ['শুধু কাগজের মার্জিন', 'Only page margins'], ['শুধু জীবনবৃত্তান্ত নয়', 'Not only biographies']], 0],
            ['wonder-এর বাংলা meaning?', 'What is the Bangla meaning of “wonder”?', [['অসাধারণ বিস্ময়', 'An extraordinary marvel'], ['সাধারণ বাজার', 'An ordinary market'], ['পরীক্ষার ব্যায়াম', 'A test exercise'], ['বয়স্কের ঘর', 'An old people’s home']], 0],
            ['প্রাচীন monument কোথায় আসবে?', 'Where would an ancient monument be described?', [['Wonders of the World', 'Wonders of the World'], ['Grocery Shopping', 'Grocery Shopping'], ['Taking a Test', 'Taking a Test'], ['Health is Wealth', 'Health is Wealth']], 0],
            ['photo দেখে question answer করার skill?', 'What skill is used with a photo and a short passage?', [['observe and interpret', 'Observe and interpret'], ['cook and serve', 'Cook and serve'], ['cross a road', 'Cross a road'], ['buy a ticket', 'Buy a ticket']], 0],
            ['Wonders পাঠে কোন information objective?', 'What information is an objective in this lesson?', [['place, location and feature', 'Place, location and feature'], ['medicine dose', 'Medicine dose'], ['classroom noise', 'Classroom noise'], ['shopping quantity', 'Shopping quantity']], 0],
            ['which can be a wonder-এর উপযুক্ত adjective?', 'Which adjective fits a wonder?', [['remarkable', 'Remarkable'], ['ordinary', 'Ordinary'], ['invisible', 'Invisible'], ['forgotten', 'Forgotten']], 0],
            ['reading comprehension-এ main idea কী?', 'What is a main-idea question?', [['Entire passage-এর মূল ভাব', 'The central idea of the passage'], ['শুধু চিঠির সালাম', 'Only a letter greeting'], ['শুধু দাম', 'Only a price'], ['শুধু ছবি', 'Only a picture']], 0],
            ['বিশ্বের wonder জানতে কোন source?', 'Which source is suitable for learning about world wonders?', [['text, photos and reliable facts', 'Text, photos and reliable facts'], ['শুধু rumor', 'Only rumours'], ['শুধু guess', 'Only guesses'], ['শুধু shopping list', 'Only a shopping list']], 0],
        ],
        22 => [
            ['Wonders of the World-2 কোন ধরনের activities?', 'What activities are included in “Wonders of the World—2”?', [['reading and matching landmarks', 'Reading and matching landmarks'], ['shopping only', 'Shopping only'], ['test copying', 'Test copying'], ['road crossing only', 'Road crossing only']], 0],
            ['কোনটি Wonder-এর সঙ্গে location-এর matching?', 'Which is a proper landmark-to-location idea?', [['name with country or place', 'Name with country or place'], ['name with unknown number', 'Name with unknown number'], ['name with recipe', 'Name with recipe'], ['name with medicine', 'Name with medicine']], 0],
            ['text passage থেকে কোন detail নিতে হবে?', 'Which detail is useful from a wonder passage?', [['construction, location or story', 'Construction, location or story'], ['কেবল দৈর্ঘ্য', 'Only length'], ['কেবল ছড়া', 'Only rhyme'], ['কেবল দামের নম্বর', 'Only price']], 0],
            ['world wonder-এর image দেখে কী describe করা যায়?', 'What can be described from a wonder image?', [['shape, place and appearance', 'Shape, place and appearance'], ['nurse’s duty only', 'Nurse’s duty only'], ['shopping price', 'Shopping price'], ['test schedule', 'Test schedule']], 0],
            ['reading note-এর উপযোগী keyword?', 'Which keyword helps make reading notes?', [['landmark, location, age, feature', 'Landmark, location, age, feature'], ['poem, snack, train', 'Poem, snack, train'], ['cough, fever, burn', 'Cough, fever, burn'], ['wage, cleaner, postman', 'Wage, cleaner, postman']], 0],
            ['why does it interest people?', 'কোন উত্তরটি wonder-এর attraction explain করতে পারে?', [['Because it is remarkable and historic', 'Because it is remarkable and historic'], ['Because it is a test rule', 'Because it is a test rule'], ['Because it is a shopping bill', 'Because it is a shopping bill'], ['Because it is a medicine box', 'Because it is a medicine box']], 0],
            ['match exercise-এ accuracy-এর মানে?', 'What ensures accuracy in a matching exercise?', [['এক-এক করে evidence মিলানো', 'Matching each item with evidence'], ['অনুমান করে পুরো তালিকা সাজানো', 'Guessing all matches'], ['উত্তর না দেখা', 'Ignoring the answer'], ['শুধু বড় শব্দ লেখা', 'Writing only large words']], 0],
            ['বিশ্ববিখ্যাত স্থান সম্পর্কে প্রশ্নে wh-word?', 'Which question word asks for the place of a wonder?', [['where', 'Where'], ['how many', 'How many'], ['who', 'Who'], ['when', 'When']], 0],
            ['world wonder সম্পর্কে short answer-এ কী?', 'What should be included in a short answer?', [['direct fact and brief reason', 'Direct fact and brief reason'], ['শুধু ঝাঁকুনি করা', 'Only a shaking gesture'], ['unrelated poem', 'An unrelated poem'], ['shopping order', 'A shopping order']], 0],
            ['passage-এর central information identify করার জন্য?', 'What helps identify central information in a passage?', [['headings, repeated names and key facts', 'Headings, repeated names and key facts'], ['all advertisement words', 'All advertisement words'], ['only page colors', 'Only page colors'], ['only option length', 'Only option length']], 0],
        ],
        23 => [
            ['Sohan currently কোথায় peacekeeping mission-এ?', 'Where is Sohan working on a peacekeeping mission?', [['Congo', 'Congo'], ['Bangladesh', 'Bangladesh'], ['England', 'England'], ['Australia', 'Australia']], 0],
            ['Congo কোন মহাদেশে?', 'In which continent is Congo?', [['Africa', 'Africa'], ['Asia', 'Asia'], ['Europe', 'Europe'], ['America', 'America']], 0],
            ['Sohan-এর mission-এর উদ্দেশ্য?', 'What is the purpose of Sohan’s mission?', [['রক্ষাবাহিনী ও humanitarian help', 'Peacekeeping and humanitarian help'], ['শুধু shopping', 'Only shopping'], ['শুধু test-taking', 'Only test-taking'], ['শুধু river travel', 'Only river travel']], 0],
            ['Congo-এর problems কোনটি?', 'Which problem is mentioned in Sohan’s letter?', [['political and ethnic conflict', 'Political and ethnic conflict'], ['গ্রামীন শান্তি অর্জিত', 'Complete rural peace'], ['নদীর চলাচল বন্ধ', 'No rivers'], ['শুধু ফসলের excess', 'Only excess crops']], 0],
            ['UN peacekeeping team কী কাজ করে?', 'What does a UN peacekeeping team do?', [['শান্তি রক্ষা ও মানবসেবা', 'Maintain peace and provide humanitarian help'], ['market control', 'Control markets'], ['exam answer copy', 'Copy exam answers'], ['road building only', 'Only build roads']], 0],
            ['letter-এর features কোনগুলো?', 'Which features belong to a letter?', [['salutation, body and closing', 'Salutation, body and closing'], ['shopping quantity only', 'Shopping quantity only'], ['test score only', 'Test score only'], ['poem rhyme only', 'Poem rhyme only']], 0],
            ['Ashar Sontoso-এর background?', 'What is Ashar Sontoso’s background?', [['Indonesia-born and moved to Singapore', 'Born in Indonesia and moved to Singapore'], ['Bangladesh-born soldier', 'Born in Bangladesh and a soldier'], ['Congo teacher', 'A teacher from Congo'], ['Sylhet farmer', 'A farmer from Sylhet']], 0],
            ['global village-এর معنى?', 'What does “global village” mean?', [['world communities are closely connected', 'World communities are closely connected'], ['শুধু একটি দেশ', 'Only one country'], ['শুধু দূরত্ব বোঝায়', 'Only distance'], ['শুধু nউকোর journey', 'Only a boat journey']], 0],
            ['letter reading-এর question type?', 'Which question is suitable for Sohan’s letter?', [['Where is Sohan and what is he doing?', 'Where is Sohan and what is he doing?'], ['How to wash hands?', 'How to wash hands?'], ['What is a lunch recipe?', 'What is a lunch recipe?'], ['How to cross safely?', 'How to cross safely?']], 0],
            ['হুমানিটেরিয়ান help-কী?', 'What is humanitarian help?', [['people in need-কে food, water and medical support', 'Food, water and medical support for people in need'], ['শুধু পরীক্ষার পাস', 'Only passing an exam'], ['শুধু বাজার ঘুরা', 'Only visiting the market'], ['শুধু কবিতা পড়া', 'Only reading poetry']], 0],
        ],
        24 => [
            ['wage earner কে?', 'Who is a wage earner?', [['যে কাজের বিনিময়ে বেতন বা wages পায়', 'A person paid for work'], ['যে পড়াশোনা করে না', 'A person who never studies'], ['যে কিনা নৌকা তৈরি করে না', 'A person who does not build boats'], ['যে শুধু গাড়ি চালায় না', 'A person who never drives']], 0],
            ['rickshaw-puller-এর কাজ কী?', 'What work does a rickshaw-puller do?', [['যাত্রী পরিবহন', 'Transport passengers'], ['ঘর তৈরি', 'Build houses'], ['চাকরি দেবার ওষুধ', 'Give medicine'], ['নাম লেখার test', 'Write test names']], 0],
            ['day labourer কী করে?', 'What does a day labourer usually do?', [['daily manual work', 'Daily manual work'], ['কেবল কবিতা লেখা', 'Only write poems'], ['কেবল দীর্ঘ পরীক্ষা', 'Only take long exams'], ['কেবল shopping তালিকা লেখা', 'Only write shopping lists']], 0],
            ['nurse-এর role?', 'What is a nurse’s role?', [['patient care', 'Caring for patients'], ['train driving', 'Driving trains'], ['boat sailing', 'Sailing boats'], ['wage reporting', 'Reporting wages']], 0],
            ['কোন wage earner street clean করে?', 'Which wage earner cleans streets?', [['cleaner', 'Cleaner'], ['teacher', 'Teacher'], ['waiter', 'Waiter'], ['poet', 'Poet']], 0],
            ['domestic worker-এর কাজ?', 'What may a domestic worker do?', [['Household cleaning and care', 'Household cleaning and care'], ['পঞ্চাশ কেজি বই বিক্রি', 'Sell fifty kg books'], ['প্যাট্রোল চালানো', 'Drive patrol'], ['নতুন ভাষা তৈরি', 'Invent a language']], 0],
            ['কাজের সম্মান ও safety কেন দরকার?', 'Why is work respect and safety important?', [['Every worker deserves dignity and protection', 'Every worker deserves dignity and protection'], ['শুধু ধনীদের কাজ', 'Only rich people work'], ['worker-এর health irrelevant', 'Worker health is irrelevant'], ['শিল্প ফেলে দিতে হবে', 'Industry must be abandoned']], 0],
            ['community helper-এর সাথে wage earner-এর relation?', 'How are community helpers related to wage earners?', [['বেশিরভাগ wage earner community help করে', 'Many wage earners provide community services'], ['কেউই community-র', 'None are in communities'], ['সব wage earner poem লেখে', 'All wage earners write poems'], ['তারা কোনো কাজ না করেই বেতন নেয়', 'They receive wages without work']], 0],
            ['কোন job fair বা interview question?', 'Which question helps identify an occupation?', [['What work do you do?', 'What work do you do?'], ['How does the poem smell?', 'How does the poem smell?'], ['What is the river test?', 'What is the river test?'], ['How many animals fly?', 'How many animals fly?']], 0],
            ['workplace safety example?', 'Which is an example of workplace safety?', [['পরিচ্ছন্নতাকর্মীর gloves এবং mask', 'Gloves and mask for a cleaner'], ['চালককে আসনের seatbelt না দেওয়া', 'Giving a driver no seatbelt'], ['রান্নাঘরে gas leak না ঠিক করা', 'Ignoring a kitchen gas leak'], ['নurse-কে PPE না দেওয়া', 'Giving no protection to a nurse']], 0],
        ],
        25 => [
            ['The Concert for Bangladesh কোন purpose ছিল?', 'What was the purpose of “The Concert for Bangladesh”?', [['Bangladesh-এর দুর্যোগ relief fundraising', 'Fundraising for Bangladesh relief'], ['শুধু মিউজিক চ্যালেঞ্জ', 'Only a music competition'], ['শুধু পরীক্ষার প্রচার', 'Only exam promotion'], ['শুধু sports event', 'Only a sports event']], 0],
            ['concert-এর সংগীতকর্ম কোনভাবেই হয়?', 'What made the concert effective?', [['recognized musicians performed for charity', 'Recognised musicians performed for charity'], ['শুধু silent reading', 'Only silent reading'], ['শুধু poster না থাকল', 'Only no posters'], ['শুধু private shopping', 'Only private shopping']], 0],
            ['charity concert কী করে?', 'What does a charity concert do?', [['audience-এর অনুদান মানুষিক relief fund raise করে', 'Raises funds for people in need'], ['শুধু exam marks ছাপায়', 'Only prints exam marks'], ['শুধু medicine উৎপাদন', 'Only manufactures medicine'], ['শুধু road map', 'Only makes road maps']], 0],
            ['concert-এর social message?', 'What social message is associated with the concert?', [['এতিম-সহায়তা ও আন্তর্জাতিক solidarity', 'Support and international solidarity'], ['কেবল দাম বৃদ্ধি', 'Only rising prices'], ['কেবল map ভুল', 'Only wrong maps'], ['কেবল test copying', 'Only test copying']], 0],
            ['textual clue নিয়ে কোন question?', 'Which question is suitable for a text-based reading?', [['Who organised or performed?', 'Who organised or performed?'], ['How much shampoo?', 'How much shampoo?'], ['Where is the garden seed?', 'Where is the garden seed?'], ['Which road is red?', 'Which road is red?']], 0],
            ['concert-এর audience কী করেছিল?', 'What did the audience do?', [['donated and supported the cause', 'Donated and supported the cause'], ['শুধু ঘুমিয়েছিল', 'Only slept'], ['শুধু shopping canceled', 'Only cancelled shopping'], ['শুধু পরীক্ষার নাম লিখেছে', 'Only wrote exam names']], 0],
            ['benefit concert ও normal concert difference?', 'What makes a benefit concert different?', [['profit goes to a charitable purpose', 'Profit goes to a charitable purpose'], ['শুধু কবিতা নেই', 'It has no poetry'], ['শুধু free admission', 'It is always free admission'], ['শুধু test rules', 'It contains test rules']], 0],
            ['Bangladesh relief event-এর timing context?', 'Which context fits the concert in the lesson?', [['Bangladesh-এর humanitarian need', 'Humanitarian need in Bangladesh'], ['বড় বৃষ্টির বাজার', 'A fruit market'], ['শুধু school routine', 'Only a school routine'], ['শুধু clothing size', 'Only clothing size']], 0],
            ['concert summary-তে কোন key detail?', 'Which detail belongs in a concert summary?', [['artists, purpose and donation', 'Artists, purpose and donation'], ['ingredients, knife and mix', 'Ingredients, knife and mix'], ['road, signal and pavement', 'Road, signal and pavement'], ['nurse, pill and burn', 'Nurse, pill and burn']], 0],
            ['main idea question-এর উত্তর কোথায়?', 'Where can the main idea of the concert be found?', [['title, purpose and audience response', 'Title, purpose and audience response'], ['শুধু photo-এর ফ্রেম', 'Only the photo frame'], ['শুধু option length', 'Only option length'], ['শুধু page number', 'Only the page number']], 0],
        ],
        26 => [
            ['Buying Clothes lesson-এর shopping goal?', 'What is the goal in “Buying Clothes”?', [['সঠিক size, style ও price খুঁজে নেওয়া', 'Finding the right size, style and price'], ['শুধু কবিতা পড়া', 'Only reading poetry'], ['শুধু টিকিট কেনা', 'Only buying tickets'], ['শুধু ওষুধ নেওয়া', 'Only taking medicine']], 0],
            ['clothes size দেখতে কোন প্রশ্ন?', 'Which question asks for clothes size?', [['What size do you need?', 'What size do you need?'], ['What is your fever?', 'What is your fever?'], ['Where is the river?', 'Where is the river?'], ['Who is cleaning?', 'Who is cleaning?']], 0],
            ['shopping assistant কে দামে প্রশ্ন?', 'What should you ask about a clothes price?', [['How much does it cost?', 'How much does it cost?'], ['How deep is the test?', 'How deep is the test?'], ['How many lions fly?', 'How many lions fly?'], ['How long is the poem smell?', 'How long is the poem smell?']], 0],
            ['“fitting room” কী?', 'What is a fitting room?', [['পোশাক পরার ও size মিলানোর কক্ষ', 'A room for trying clothes'], ['রেলস্টেশনের টিকিট কাউন্টার', 'A railway ticket counter'], ['ওষুধের দোকান', 'A pharmacy'], ['বাগানের ফুলের কক্ষ', 'A flower room']], 0],
            ['fabric বলতে কী বোঝায়?', 'What does “fabric” mean?', [['পোশাক বানানোর কাপড়ের উপাদান', 'The material used to make clothes'], ['নদীর জেল', 'A river fisherman'], ['পরীক্ষার নম্বর', 'An exam mark'], ['রাস্তাঘাট', 'A road']], 0],
            ['polite shop dialogue কোনটি?', 'Which is a polite clothing-shop dialogue?', [['Could I try this shirt, please?', 'Could I try this shirt, please?'], ['Give this now, or else!', 'Give this now, or else!'], ['This poem is mine!', 'This poem is mine!'], ['Close the river!', 'Close the river!']], 0],
            ['size mismatch হলে যা করতে হবে?', 'What should you do if clothes do not fit?', [['বড় বা ছোট size ask করা', 'Ask for a larger or smaller size'], ['কাপড়ে লিখে ফেলা', 'Write on the clothes'], ['শুধু ঘরে রেখে দেওয়া', 'Only leave it at home'], ['কাউকে চিৎকার করা', 'Shout at someone']], 0],
            ['color ও size shopping में কোন details?', 'Which details are important in clothes shopping?', [['color, size, fabric and price', 'Colour, size, fabric and price'], ['fever, cough and burn', 'Fever, cough and burn'], ['boat, river and sail', 'Boat, river and sail'], ['test, marks and copy', 'Test, marks and copy']], 0],
            ['quality buy করার লক্ষ্যে কি?', 'What supports a wise clothing purchase?', [['দাম, fit ও প্রয়োজন মিলিয়ে নেওয়া', 'Considering cost, fit and need'], ['শুধু সবচেয়ে flashy কাপড়', 'Only the flashiest clothes'], ['size না দেখে', 'Ignoring size'], ['লেনদেনের warranty না নেওয়া', 'Ignoring any return terms']], 0],
            ['clothes shopping dialogue-এর polite closing?', 'Which is a polite closing in a shop dialogue?', [['Thank you. I’ll take it.', 'Thank you. I’ll take it.'], ['Give me everything!', 'Give me everything!'], ['Why are you talking?', 'Why are you talking?'], ['Run outside now.', 'Run outside now.']], 0],
        ],
        27 => [
            ['Andre কোথা থেকে এসেছে?', 'Where is Andre from?', [['অস্ট্রেলিয়া', 'Australia'], ['বাংলাদেশ', 'Bangladesh'], ['ভারত', 'India'], ['কেনিয়া', 'Kenya']], 0],
            ['Andre-এর বয়স কত?', 'How old is Andre?', [['13', '13'], ['10', '10'], ['11', '11'], ['15', '15']], 0],
            ['Andre-এর hair ও eye কী?', 'What are Andre’s hair and eyes like?', [['blond hair and blue eyes', 'Blond hair and blue eyes'], ['black hair and brown eyes', 'Black hair and brown eyes'], ['white hair and green eyes', 'White hair and green eyes'], ['curly hair and red eyes', 'Curly hair and red eyes']], 0],
            ['Andre কিসে দারুণ?', 'What is Andre good at?', [['skating', 'Skating'], ['nursing', 'Nursing'], ['selling trains', 'Selling trains'], ['writing tests', 'Writing tests']], 0],
            ['Andre-এর hobby কী?', 'What is Andre’s hobby?', [['reading and cycling', 'Reading and cycling'], ['cooking morog polao', 'Cooking morog polao'], ['cleaning rivers', 'Cleaning rivers'], ['taking medicine', 'Taking medicine']], 0],
            ['Andre-কেই কোন place নাম?', 'Where is Andre on the page profile?', [['Australia', 'Australia'], ['Congo', 'Congo'], ['Sylhet', 'Sylhet'], ['Birishiri', 'Birishiri']], 0],
            ['profile table-এর purpose?', 'What is the purpose of Andre’s profile table?', [['personal facts organized clearly', 'Organising personal facts clearly'], ['রেনু বাদ্যযন্ত্রের হিসাব', 'Counting musical instruments'], ['shopping list', 'A shopping list'], ['test rule', 'A test rule']], 0],
            ['Andre-এর physical description কোন category?', 'Which category includes hair and eye colour?', [['appearance', 'Appearance'], ['occupation', 'Occupation'], ['wage', 'Wage'], ['test score', 'Test score']], 0],
            ['Andre-এর age ও location কোন information?', 'Which details are included in Andre’s profile?', [['age, country and name', 'Age, country and name'], ['salary and recipe', 'Salary and recipe'], ['poem and medicine', 'Poem and medicine'], ['road and signal', 'Road and signal']], 0],
            ['profile থেকে short paragraph writing-এর first step?', 'What first step helps write Andre’s short paragraph?', [['facts select করে correct order দেওয়া', 'Select facts and put them in order'], ['ম্যাপ থেকে নাম কপি', 'Copy a map name'], ['শুধু adjectives guess', 'Guess adjectives only'], ['shopping item বানানো', 'Create shopping items']], 0],
        ],
        28 => [
            ['Are You Listening?—3-এ কোন skill প্রধান?', 'What is the main skill in “Are You Listening?—3”?', [['listening for directions and specific information', 'Listening for directions and specific information'], ['poem memorisation only', 'Poem memorisation only'], ['clothes matching', 'Clothes matching'], ['shopping size', 'Shopping size']], 0],
            ['direction listening-এ কোন marker?', 'Which marker helps follow directions?', [['left, right, straight, next', 'Left, right, straight and next'], ['fever, cough, burn', 'Fever, cough and burn'], ['boat, river, sail', 'Boat, river and sail'], ['wage, worker, job', 'Wage, worker and job']], 0],
            ['“Turn left” মানে?', 'What does “Turn left” mean?', [['বাম দিকে ঘুরা', 'Turn to the left'], ['ডান দিকে ঘুরা', 'Turn to the right'], ['পেছনে যাওয়া', 'Go backwards'], ['দাঁড়িয়ে থাকা', 'Stay still']], 0],
            ['speaker-এর instruction ভুল হলে first action?', 'What if you miss a listening instruction?', [['শান্তভাবে পলিসিত বলুন “please repeat”', 'Ask politely to repeat it'], ['সব অনুমান করে ফেলো', 'Guess everything'], ['ঘর থেকে চলে যাও', 'Leave the room'], ['ইংরেজি বলব না', 'Stop all English']], 0],
            ['specific information listening-এ কী লিখবে?', 'What should you note while listening for specific information?', [['name, number, place or time', 'Name, number, place or time'], ['রং বর্ণনা কেবল', 'Only colour descriptions'], ['শব্দের অনুবাদ নয়', 'Not only translations'], ['সব poem line', 'Every poem line']], 0],
            ['“You’re at the station” কোন location response?', 'What location is stated in “You’re at the station”?', [['railway station', 'A railway station'], ['old people’s home', 'An old people’s home'], ['concert hall', 'A concert hall'], ['garden', 'A garden']], 0],
            ['paired listening-এর benefit?', 'What is a benefit of paired listening?', [['question and answer practice', 'Practising questions and answers'], ['only silent reading', 'Only silent reading'], ['only copying answers', 'Only copying answers'], ['only guessing', 'Only guessing']], 0],
            ['“go straight” direction?', 'What does “go straight” mean?', [['সরাসরি সামনে চলা', 'Walk forward'], ['right turn', 'Turn right'], ['left turn', 'Turn left'], ['stop immediately', 'Stop immediately']], 0],
            ['listening accuracy বাড়াতে কোন strategy?', 'Which strategy improves listening accuracy?', [['listen twice and identify keywords', 'Listen twice and identify keywords'], ['শুনেই উত্তর না করা', 'Never listening for answers'], ['eyes closed and no attention', 'Close eyes and ignore speech'], ['fast guessing', 'Fast guessing']], 0],
            ['speaker’s last direction নিয়ম?', 'What should you do when the speaker gives the final direction?', [['key place বা action অনুযায়ী respond করা', 'Respond according to the key place or action'], ['আগের direction ignore করা', 'Ignore the previous direction'], ['new topic change করা', 'Change the topic'], ['question না শুনে লেখা', 'Write before listening']], 0],
        ],
        29 => [
            ['Taking a Test lesson-এর first instruction?', 'What is the first instruction in the test passage?', [['teacher may ask no noise', 'The teacher asks students not to make noise'], ['everyone leaves immediately', 'Everyone leaves immediately'], ['teacher gives shopping list', 'The teacher gives a shopping list'], ['students cook snacks', 'Students make snacks']], 0],
            ['“Be quiet” means?', 'What does “Be quiet” mean?', [['Do not make noise', 'Do not make noise'], ['Speak loudly', 'Speak loudly'], ['Leave the room', 'Leave the room'], ['Read every answer aloud', 'Read every answer aloud']], 0],
            ['student should do before test?', 'What should a student do before a test?', [['read instructions carefully', 'Read instructions carefully'], ['copy a neighbor', 'Copy a neighbour'], ['throw away the paper', 'Throw away the paper'], ['sleep through it', 'Sleep through it']], 0],
            ['“Do not talk” instruction-এ কোন action prohibited?', 'Which action is prohibited by “Do not talk”?', [['talking in class', 'Talking in class'], ['writing name', 'Writing a name'], ['sitting carefully', 'Sitting carefully'], ['checking time', 'Checking time']], 0],
            ['“Put away” একটি instruction—বাক্যে কী?', 'What does “put away” mean?', [['place something aside neatly', 'Place something aside neatly'], ['bring something closer', 'Bring something closer'], ['eat it', 'Eat it'], ['throw it away', 'Throw it away']], 0],
            ['test paper receive করার পরে immediate skill?', 'What should you do immediately after receiving a test paper?', [['instructions read ও নাম/date fill করা', 'Read instructions and fill name/date'], ['answer before reading', 'Answer before reading'], ['copy a friend', 'Copy a friend'], ['leave all blanks', 'Leave all blanks']], 0],
            ['“Copy from someone else”—এটি কখন করবেন না?', 'What does “Do not copy” mean?', [['নিজে উত্তর লিখতে হবে', 'Write the answer yourself'], ['সব answer aloud বলবে', 'Say every answer aloud'], ['teacher-এর কথা না শুনবে', 'Ignore the teacher'], ['নাম না লিখবে', 'Do not write the name']], 0],
            ['exam time instruction-এর safe response?', 'Which is a safe test-taking response?', [['manage time and review answers', 'Manage time and review answers'], ['rush and leave blanks', 'Rush and leave blanks'], ['talk to classmates', 'Talk to classmates'], ['use hidden notes', 'Use hidden notes']], 0],
            ['“cannot” instruction-এর purpose?', 'What does “cannot” express in test instructions?', [['a rule or prohibition', 'A rule or prohibition'], ['a promise', 'A promise'], ['a celebration', 'A celebration'], ['a shopping list', 'A shopping list']], 0],
            ['honest exam behavior?', 'Which behavior is honest in a test?', [['work independently and use approved materials', 'Work independently and use approved materials'], ['copy a neighbor', 'Copy a neighbour'], ['hide a clue', 'Hide a clue'], ['talk during the test', 'Talk during the test']], 0],
        ],
        30 => [
            ['What Should We Do? lesson-এর main concern?', 'What is the main concern in “What Should We Do”?', [['পরিবেশ ও মানবসুরক্ষার জন্য responsible action', 'Responsible action for environment and human safety'], ['শুধু কাপড় কেনা', 'Only buying clothes'], ['শুধু নৌকা চালানো', 'Only sailing boats'], ['শুধু পরীক্ষার পাস', 'Only passing tests']], 0],
            ['অবাঞ্ছিত waste সংরক্ষণে কোন instruction?', 'Which instruction helps manage waste?', [['keep it in a bin', 'Keep it in a bin'], ['নদীতে ফেলে দেওয়া', 'Throw it in a river'], ['রাস্তার ধারে রাখা', 'Leave it beside a road'], ['জলাশয়ে বিস্ফোরণ', 'Drop it in water']], 0],
            ['সম্পদের ব্যবহারে responsible action?', 'Which action is responsible?', [['save water and electricity', 'Save water and electricity'], ['tap left running', 'Leave a tap running'], ['lights left on unnecessarily', 'Leave lights on unnecessarily'], ['কাগজ waste করা', 'Waste paper']], 0],
            ['pollution কমাতে কোন step?', 'Which step reduces pollution?', [['reuse, reduce and recycle', 'Reuse, reduce and recycle'], ['more plastic waste', 'Create more plastic waste'], ['no garbage bins', 'Use no garbage bins'], ['burn waste openly', 'Burn waste openly']], 0],
            ['community action-এ কোন কাজ?', 'Which action can a community take together?', [['clean and plant together', 'Clean and plant together'], ['শুধু complaints করা', 'Only complain'], ['pollute the river', 'Pollute the river'], ['ignore public land', 'Ignore public land']], 0],
            ['“Should” word-এর meaning?', 'What does “should” express?', [['advice or recommendation', 'Advice or recommendation'], ['past fact', 'Past fact'], ['impossible event', 'Impossible event'], ['shopping amount', 'Shopping amount']], 0],
            ['environment protection-এর প্রথম step?', 'What is a first step in environmental protection?', [['identify harmful behavior', 'Identify harmful behaviour'], ['ignore waste', 'Ignore waste'], ['buy unlimited plastic', 'Buy unlimited plastic'], ['leave taps open', 'Leave taps open']], 0],
            ['what should we do with rubbish?', 'কোন উত্তরটি শব্দের সাথে মানানসই?', [['Put it in a bin.', 'Put it in a bin.'], ['Leave it near a river.', 'Leave it near a river.'], ['Burn it indoors.', 'Burn it indoors.'], ['Throw it on the road.', 'Throw it on the road.']], 0],
            ['সামাজিক দায়িত্ব কোনটি?', 'Which is a social responsibility?', [['সহপাঠী ও প্রতিবেশীর পরিবেশ রক্ষা', 'Protecting the environment for classmates and neighbours'], ['সব pollution নিজে করি', 'Create pollution oneself'], ['নদীকে নষ্ট করি', 'Spoil the river'], ['বাঘাই করি না', 'Never care']], 0],
            ['safe advice-এর suitable question?', 'Which question asks for advice in a lesson?', [['What should we do?', 'What should we do?'], ['How heavy is the lion?', 'How heavy is the lion?'], ['Who bought potatoes?', 'Who bought potatoes?'], ['Which poem smells good?', 'Which poem smells good?']], 0],
        ],
        31 => [
            ['Too Much or Too Little Water lesson-এর issue?', 'What issue is discussed in “Too Much or Too Little Water”?', [['পানি excess বা scarcity', 'Too much or too little water'], ['শুধু clothing size', 'Only clothing size'], ['শুধু test marks', 'Only test marks'], ['শুধু poetry rhyme', 'Only poetry rhyme']], 0],
            ['বন্যা কোন সমস্যা?', 'What is a flood?', [['অতিরিক্ত পানিতে জমি ও জনপদ ডুবানো', 'Land and settlements covered by excess water'], ['পানির সম্পূর্ণ অভাব', 'Complete lack of water'], ['মেঘহীন বাতাস', 'Wind without clouds'], ['শুধু ছোট নদী', 'A small river only']], 0],
            ['দুর্ভিক্ষ বা drought-এর কারণ?', 'What can too little rain cause?', [['drought', 'Drought'], ['flood', 'Flood'], ['boat sailing', 'Boat sailing'], ['concert', 'Concert']], 0],
            ['বন্যায় safe action?', 'What is safe during floods?', [['move to higher ground and follow warnings', 'Move to higher ground and follow warnings'], ['নিম্নস্থানে থাকি', 'Stay in low areas'], ['নদীতে swim করি', 'Swim in floodwater'], ['current ignore করি', 'Ignore the current']], 0],
            ['drought-এর practical response?', 'What is a practical response to drought?', [['save and reuse water wisely', 'Save and reuse water wisely'], ['পানির tap open রাখা', 'Leave taps open'], ['কাছের বাগান মাটিতে জলে লাগানো', 'Ignore garden watering'], ['pollute remaining water', 'Pollute remaining water']], 0],
            ['heavy rain-এর সঙ্গে flood risk?', 'Why can heavy rain increase flood risk?', [['can overwhelm drains and rivers', 'It can overwhelm drains and rivers'], ['শুকিয়ে যায় পানি', 'It always dries water'], ['পানির অভাব হয়', 'It always causes drought'], ['নদী চলে যায়', 'It removes rivers']], 0],
            ['water conversation-এর compare phrase?', 'Which phrase contrasts water problems?', [['too much / too little', 'Too much / too little'], ['near / far', 'Near / far'], ['bright / dark', 'Bright / dark'], ['hot / cold', 'Hot / cold']], 0],
            ['community should prepare for floods by?', 'What preparation helps against floods?', [['warning plans, clean drains and safe routes', 'Warning plans, clean drains and safe routes'], ['drains blocked রাখা', 'Leaving drains blocked'], ['low road use', 'Using low roads'], ['forecast ignore করা', 'Ignoring forecasts']], 0],
            ['বৃষ্টিপাত ও পানি ব্যবহারের relation?', 'How are rainfall and water use related?', [['নদী ও reservoir rainfall-র দ্বারা replenished হয়', 'Rain replenishes rivers and reservoirs'], ['rain never affects water', 'Rain never affects water'], ['rain removes all drinking water', 'Rain removes all drinking water'], ['no relation exists', 'No relation exists']], 0],
            ['text reading objective?', 'What should a reader identify in the text?', [['cause, effect and response', 'Cause, effect and response'], ['only poem title', 'Only the poem title'], ['only clothes size', 'Only clothes size'], ['only test mark', 'Only test mark']], 0],
        ],
        32 => [
            ['Robin-এর জন্য কোন occasion-এর invitation?', 'Which occasion is mentioned for Robin’s invitation?', [['picnic or school party', 'A picnic or school party'], ['exam cancellation', 'An exam cancellation'], ['shopping closing', 'A shop closing'], ['doctor appointment', 'A doctor appointment']], 0],
            ['invitation letter-এর main parts?', 'What are the main parts of an invitation?', [['host, date, time and place', 'Host, date, time and place'], ['size, price and fabric', 'Size, price and fabric'], ['fever, cough and burn', 'Fever, cough and burn'], ['boat, river and sail', 'Boat, river and sail']], 0],
            ['invitation accept করতে কোন reply?', 'Which reply accepts an invitation politely?', [['Thank you. I would love to come.', 'Thank you. I would love to come.'], ['I do not know why.', 'I do not know why.'], ['Close the letter.', 'Close the letter.'], ['No place is needed.', 'No place is needed.']], 0],
            ['invitation decline করতে সঠিক phrase?', 'Which phrase politely declines an invitation?', [['I am sorry, I cannot come.', 'I am sorry, I cannot come.'], ['I have stolen the place.', 'I have stolen the place.'], ['You must wait forever.', 'You must wait forever.'], ['Do not tell me the time.', 'Do not tell me the time.']], 0],
            ['letter closing-এর আগে কোন thanks?', 'What shows thanks in an invitation reply?', [['Thank you for inviting me.', 'Thank you for inviting me.'], ['Go away now.', 'Go away now.'], ['I am at the market.', 'I am at the market.'], ['Read your test.', 'Read your test.']], 0],
            ['invitation detail missing হলে কী করবে?', 'What should you do if an invitation has missing details?', [['শুধু ask host for date, time or place', 'Ask the host for date, time or place'], ['random guess করা', 'Guess randomly'], ['কাউকে না বলা', 'Tell no one'], ['ছুটে যাওয়া', 'Leave immediately']], 0],
            ['formal invitation-তে tone?', 'What tone should a formal invitation have?', [['clear and polite', 'Clear and polite'], ['angry and rude', 'Angry and rude'], ['confusing and silent', 'Confusing and silent'], ['hurried and secret', 'Hurried and secret']], 0],
            ['letter থেকে কোন key date?', 'Which key detail should be noted in an invitation?', [['day and date', 'Day and date'], ['poem length', 'Poem length'], ['lion height', 'Lion height'], ['river water smell', 'River water smell']], 0],
            ['RSVP মানে কী?', 'What does RSVP mean in an invitation?', [['আগে পৌঁছানোর/যোগ দেওয়ার উত্তর দিন', 'Please respond to the invitation'], ['কাপড় কিনুন', 'Buy clothes'], ['টেস্ট লিখুন', 'Take a test'], ['বাগান লাগান', 'Plant a garden']], 0],
            ['invitation reply-এর complete structure?', 'Which structure is suitable for a reply?', [['greeting, response, reason and closing', 'Greeting, response, reason and closing'], ['only size', 'Only size'], ['only a poem word', 'Only a poem word'], ['only a number', 'Only a number']], 0],
        ],
        33 => [
            ['The Garden-এর কবিতা writer কে?', 'Who wrote “The Garden”?', [['Arnold Lobel', 'Arnold Lobel'], ['Leonore M. Link', 'Leonore M. Link'], ['James Collins', 'James Collins'], ['Hason Raja', 'Hason Raja']], 0],
            ['story-এর first line কোথায় Frog আছে?', 'Where was Frog in the opening?', [['in his garden', 'In his garden'], ['in a railway station', 'In a railway station'], ['at a book fair', 'At a book fair'], ['in a test room', 'In a test room']], 0],
            ['Toad কোন request করে?', 'What request does Toad make to Frog?', [['plant some flower seeds', 'Give some flower seeds to plant'], ['buy a train ticket', 'Buy a train ticket'], ['take a test', 'Take a test'], ['give a speech', 'Give a speech']], 0],
            ['Frog seeds কীভাবে দিতে সাহায্য করে?', 'How does Frog help Toad get seeds planted?', [['বীজ দিয়ে সহায়তা করে', 'He gives seeds and encouragement'], ['বীজ নষ্ট করে', 'He destroys the seeds'], ['বীজ চুরি করে', 'He steals the seeds'], ['বীজ মেঝেতে ফেলে', 'He throws them on the floor']], 0],
            ['Toad অনেক দেরি করছে? তার অধীরতা কী?', 'Why does Toad become impatient?', [['flowers grow slowly', 'The flowers grow slowly'], ['the seeds are expensive', 'The seeds are expensive'], ['Frog goes abroad', 'Frog goes abroad'], ['rain never comes', 'Rain never comes']], 0],
            ['story-এর মূল lesson?', 'What is the main lesson of “The Garden”?', [['ধৈর্য এবং যত্নে growth আসে', 'Patience and care help growth'], ['বৃদ্ধির জন্য চিৎকার করা', 'Shout at plants to grow'], ['বীজ বন্ধ দরকার', 'Seeds need no care'], ['বাগানে সবাই দৌড়ায়', 'Everyone runs in gardens']], 0],
            ['dialogue punctuation-এ কোন mark?', 'Which punctuation mark ends a question in the story?', [['question mark', 'Question mark'], ['comma only', 'Comma only'], ['quotation mark only', 'Quotation mark only'], ['exclamation mark only', 'Exclamation mark only']], 0],
            ['“How soon?” Toad-এর অর্থ?', 'What does “How soon?” mean here?', [['flowers will grow when', 'When the flowers will grow'], ['how heavy the seed', 'How heavy the seed is'], ['where is the station', 'Where the station is'], ['who is the cleaner', 'Who the cleaner is']], 0],
            ['Frog কেন Toad-কে ধৈর্য রাখতে বলে?', 'Why might Frog ask Toad to be patient?', [['plants need time to grow', 'Plants need time to grow'], ['plants grow instantly', 'Plants grow instantly'], ['seeds have no purpose', 'Seeds have no purpose'], ['Toad must leave', 'Toad must leave']], 0],
            ['story comprehension-এর key words?', 'Which words summarize the story best?', [['garden, seeds, patience, growth', 'Garden, seeds, patience and growth'], ['ticket, queue, train', 'Ticket, queue and train'], ['test, score, copy', 'Test, score and copy'], ['market, size, clothes', 'Market, size and clothes']], 0],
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
                $subjectName = $medium === 'bangla' ? 'ইংরেজি' : 'English For Today';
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
                        ? $chapterName.' — পাঠ-ভিত্তিক অনুশীলন'
                        : $chapterName.' — Lesson-based Practice';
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

                    $localizedStems = array_map(
                        fn (array $question): string => $medium === 'bangla' ? $question[0] : $question[1],
                        self::QUESTIONS[$chapterIndex + 1]
                    );
                    $staleQuestionIds = DB::table('questions')
                        ->join('question_versions as qv', 'qv.question_id', '=', 'questions.id')
                        ->where('questions.chapter_id', $chapterId)
                        ->where('questions.type', 'mcq')
                        ->whereNotIn('qv.stem', $localizedStems)
                        ->pluck('questions.id');

                    if ($staleQuestionIds->isNotEmpty()) {
                        $staleVersionIds = DB::table('question_versions')
                            ->whereIn('question_id', $staleQuestionIds)
                            ->pluck('id');
                        $stalePartIds = DB::table('parts')
                            ->whereIn('question_version_id', $staleVersionIds)
                            ->pluck('id');
                        if ($stalePartIds->isNotEmpty()) {
                            DB::table('mcq_options')->whereIn('part_id', $stalePartIds)->delete();
                            DB::table('parts')->whereIn('id', $stalePartIds)->delete();
                        }
                        DB::table('question_versions')->whereIn('id', $staleVersionIds)->delete();
                        DB::table('questions')->whereIn('id', $staleQuestionIds)->delete();
                    }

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
                            'textbook_ref' => 'NCTB 2026 Class 6 English For Today, Lesson '.($chapterIndex + 1).', exercise/pattern-based MCQ',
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
