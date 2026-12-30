<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class6BanglaSeeder extends Seeder
{
    private const CHAPTERS = [
        ['সততার পুরস্কার', 'The Reward of Honesty'],
        ['মিনু', 'Minu'],
        ['নীল নদ আর পিরামিডের দেশ', 'The Nile and the Land of Pyramids'],
        ['তোলপাড়', 'Upheaval'],
        ['আকাশ', 'The Sky'],
        ['মাদার তেরেসা', 'Mother Teresa'],
        ['আমাদের লোকশিল্প', 'Our Folk Art'],
        ['কত কাল ধরে', 'For How Long'],
        ['কার্টুন, ব্যঙ্গচিত্র ও পোস্টারের ভাষা', 'The Language of Cartoons, Caricatures, and Posters'],
        ['জন্মভূমি', 'Homeland'],
        ['সুখ', 'Happiness'],
        ['মানুষ জাতি', 'The Human Race'],
        ['ঝিঙে ফুল', 'The Ridge Gourd Flower'],
        ['আসমানি', 'Asmani'],
        ['চিঠি বিলি', 'Delivering Letters'],
        ['বাঁচতে দাও', 'Let Us Live'],
        ['পাখির কাছে ফুলের কাছে', 'To the Birds, To the Flowers'],
        ['ফাগুন মাস', 'The Month of Falgun'],
    ];

    /**
     * Each item contains Bangla/English stems, paired localized options, and the zero-based answer index.
     *
     * @var array<int, array<int, array{string, string, array<int, array{string, string}>, int}>>
     */
    private const QUESTIONS = [
        1 => [
            ['গল্পে আল্লাহর দূত কাদের পরীক্ষা করেন?', 'Whom does the angel test in the story?', [['তিনজন অসুস্থ ও দরিদ্র মানুষ', 'Three ill and poor people'], ['তিনজন রাজা', 'Three kings'], ['তিনজন সৈনিক', 'Three soldiers'], ['তিনজন ব্যবসায়ী', 'Three merchants']], 0],
            ['প্রথম ব্যক্তির কী সমস্যা ছিল?', 'What condition did the first man have?', [['ধবলরোগ', 'Vitiligo'], ['অন্ধত্ব', 'Blindness'], ['বধিরতা', 'Deafness'], ['খোঁড়া পা', 'A limp']], 0],
            ['টাকওয়ালা ব্যক্তি কী ফিরে পেতে চেয়েছিল?', 'What did the bald man wish to regain?', [['মাথার চুল', 'His hair'], ['দৃষ্টিশক্তি', 'His eyesight'], ['শ্রবণশক্তি', 'His hearing'], ['নিজের বাড়ি', 'His house']], 0],
            ['অন্ধ ব্যক্তি প্রথমে কী কামনা করেছিল?', 'What did the blind man first wish for?', [['দৃষ্টিশক্তি', 'His eyesight'], ['একটি উট', 'A camel'], ['সোনার মুদ্রা', 'Gold coins'], ['নতুন পোশাক', 'New clothes']], 0],
            ['তিনজনের মধ্যে কে বিপদে পড়া অতিথিকে সাহায্য করতে রাজি হয়?', 'Which of the three agrees to help the visitor in need?', [['প্রাক্তন অন্ধ ব্যক্তি', 'The formerly blind man'], ['প্রাক্তন ধবলরোগী', 'The formerly leprous man'], ['প্রাক্তন টাকওয়ালা', 'The formerly bald man'], ['কেউই নয়', 'None of them']], 0],
            ['সাহায্যপ্রার্থী ব্যক্তি আসলে কে ছিলেন?', 'Who was the supposed traveler really?', [['পরীক্ষা নিতে আসা ফেরেশতা', 'The angel who came to test them'], ['একজন রাজা', 'A king'], ['একজন চিকিৎসক', 'A physician'], ['একজন ব্যবসায়ী', 'A merchant']], 0],
            ['গল্পে কৃতজ্ঞতার বিপরীত আচরণ কোনটি?', 'Which behavior contrasts with gratitude in the story?', [['নিজের অতীত অস্বীকার করা', 'Denying one’s past'], ['অতিথিকে আপ্যায়ন করা', 'Welcoming a guest'], ['অসুস্থের সেবা করা', 'Caring for the ill'], ['সত্য কথা বলা', 'Telling the truth']], 0],
            ['গল্পটির প্রধান শিক্ষা কী?', 'What is the story’s central lesson?', [['সততা ও কৃতজ্ঞতা মূল্যবান', 'Honesty and gratitude matter'], ['সম্পদই সব সুখের উৎস', 'Wealth is the source of all happiness'], ['অতীত ভুলে যাওয়াই ভালো', 'It is best to forget the past'], ['শুধু শক্তিমানরাই সফল হয়', 'Only the strong succeed']], 0],
            ['অতিথি কেন তিনজনের কাছে সাহায্য চান?', 'Why does the visitor ask the three people for help?', [['তাদের দয়া ও কৃতজ্ঞতা যাচাই করতে', 'To test their kindness and gratitude'], ['তাদের সম্পদ কিনতে', 'To buy their possessions'], ['তাদের কাজ দিতে', 'To offer them work'], ['তাদের পথ দেখাতে', 'To show them the way']], 0],
            ['কোন চরিত্রটি উপকার পাওয়ার পরও নিজের কথা সত্যভাবে স্বীকার করে?', 'Which character truthfully acknowledges his past after receiving help?', [['প্রাক্তন অন্ধ ব্যক্তি', 'The formerly blind man'], ['প্রাক্তন টাকওয়ালা', 'The formerly bald man'], ['প্রাক্তন ধবলরোগী', 'The formerly leprous man'], ['ফেরেশতা', 'The angel']], 0],
        ],
        2 => [
            ['মিনু গল্পের কেন্দ্রীয় চরিত্র কে?', 'Who is the central character of “Minu”?', [['মিনু', 'Minu'], ['যোগেন বসাক', 'Yogen Basak'], ['পিসিমা', 'The aunt'], ['শুকতারা', 'The morning star']], 0],
            ['মিনুর সঙ্গে কোন দুটি বৈশিষ্ট্য যুক্ত?', 'Which two conditions are associated with Minu?', [['সে বোবা এবং কিছুটা কানে কম শোনে', 'She cannot speak and has limited hearing'], ['সে অন্ধ ও বোবা', 'She is blind and cannot speak'], ['সে হাঁটতে পারে না', 'She cannot walk'], ['সে কিছুই বুঝতে পারে না', 'She cannot understand anything']], 0],
            ['মিনু চারপাশের জগৎ প্রধানত কীভাবে অনুভব করে?', 'How does Minu mainly experience the world around her?', [['দৃষ্টির মাধ্যমে', 'Through sight'], ['শুধু শব্দের মাধ্যমে', 'Only through sound'], ['লেখার মাধ্যমে', 'Through writing'], ['মানচিত্রের মাধ্যমে', 'Through maps']], 0],
            ['মিনুর কল্পনায় শুকতারার পরিচয় কী?', 'What is the morning star in Minu’s imagination?', [['একজন পরিচিত সই', 'A familiar friend'], ['একজন শিক্ষক', 'A teacher'], ['একটি খেলনা', 'A toy'], ['একটি নৌকা', 'A boat']], 0],
            ['মিনু সাধারণত দিনের কোন সময়ে ঘুম থেকে ওঠে?', 'At what time of day does Minu usually wake up?', [['খুব ভোরে', 'Very early in the morning'], ['দুপুরে', 'At noon'], ['সন্ধ্যায়', 'In the evening'], ['মধ্যরাতে', 'At midnight']], 0],
            ['গল্পে মিনুর কল্পনাশক্তি কেমনভাবে ফুটে ওঠে?', 'How is Minu’s imagination portrayed in the story?', [['সে দেখা জগৎকে নিজের রঙে কল্পনা করে', 'She imagines the world she sees in her own way'], ['সে কেবল অন্যের কথা নকল করে', 'She only copies what others say'], ['সে প্রকৃতি লক্ষ্য করে না', 'She does not notice nature'], ['সে সবকিছুকে ভয় পায়', 'She is afraid of everything']], 0],
            ['যোগেন বসাক মিনুকে কী দিয়েছিলেন?', 'What had Yogen Basak provided Minu?', [['আশ্রয়', 'Shelter'], ['একটি বিদ্যালয়', 'A school'], ['একটি দোকান', 'A shop'], ['একটি নৌকা', 'A boat']], 0],
            ['মিনুর কোন ইন্দ্রিয়টি গল্পে বিশেষভাবে গুরুত্বপূর্ণ?', 'Which sense is especially important in the story of Minu?', [['দৃষ্টিশক্তি', 'Sight'], ['স্বাদ', 'Taste'], ['গন্ধ', 'Smell'], ['স্পর্শমাত্র', 'Touch alone']], 0],
            ['মিনুর চরিত্র আমাদের কী উপলব্ধি করায়?', 'What does Minu’s character help us understand?', [['প্রত্যেকে নিজস্বভাবে পৃথিবীকে অনুভব করে', 'People experience the world in their own ways'], ['কল্পনাশক্তি শুধু কথার ওপর নির্ভর করে', 'Imagination depends only on speech'], ['প্রকৃতির সঙ্গে শিশুর সম্পর্ক নেই', 'Children have no connection with nature'], ['শুধু বই পড়েই সব শেখা যায়', 'Everything can be learned only from books']], 0],
            ['মিনুকে বর্ণনা করতে কোন গুণটি সবচেয়ে উপযুক্ত?', 'Which quality best describes Minu?', [['কল্পনাপ্রবণ ও সংবেদনশীল', 'Imaginative and sensitive'], ['নিষ্ঠুর ও উদাসীন', 'Cruel and indifferent'], ['অহংকারী ও রাগী', 'Arrogant and angry'], ['অলস ও নির্দয়', 'Lazy and unkind']], 0],
        ],
        3 => [
            ['“নীল নদ আর পিরামিডের দেশ” কোন ধরনের রচনা?', 'What kind of writing is “The Nile and the Land of Pyramids”?', [['ভ্রমণভিত্তিক গদ্য', 'Travel writing'], ['রূপকথা', 'A fairy tale'], ['বৈজ্ঞানিক কল্পকাহিনি', 'Science fiction'], ['নাটক', 'A play']], 0],
            ['রচনাটির লেখক কে?', 'Who wrote the selection?', [['সৈয়দ মুজতবা আলী', 'Syed Mujtaba Ali'], ['শওকত ওসমান', 'Shawkat Osman'], ['কামরুল হাসান', 'Quamrul Hassan'], ['আনিসুজ্জামান', 'Anisuzzaman']], 0],
            ['রচনায় কোন নদীর কথা বিশেষভাবে এসেছে?', 'Which river is featured in the selection?', [['নীল নদ', 'The Nile'], ['পদ্মা', 'The Padma'], ['যমুনা', 'The Jamuna'], ['মেঘনা', 'The Meghna']], 0],
            ['নীল নদ ও পিরামিড কোন দেশের পরিচিত নিদর্শন?', 'The Nile and the pyramids are well-known features of which country?', [['মিশর', 'Egypt'], ['বাংলাদেশ', 'Bangladesh'], ['জাপান', 'Japan'], ['নেপাল', 'Nepal']], 0],
            ['লেখক যাত্রাপথে কোন বন্দরের কথা উল্লেখ করেন?', 'Which port does the writer mention during the journey?', [['সুয়েজ', 'Suez'], ['চট্টগ্রাম', 'Chattogram'], ['কলকাতা', 'Kolkata'], ['করাচি', 'Karachi']], 0],
            ['মিশরের মরুভূমির দৃশ্য লেখকের কাছে কেমন মনে হয়?', 'How does the Egyptian desert scene seem to the writer?', [['অপরিচিত ও বিস্ময়কর', 'Unfamiliar and remarkable'], ['বাংলার মতো সবুজ', 'Green like Bengal'], ['বরফে ঢাকা', 'Covered in snow'], ['শহরের মতো জনাকীর্ণ', 'Crowded like a city']], 0],
            ['রচনায় সূর্যাস্তের আকাশের বর্ণনা কোন অনুভূতি জাগায়?', 'What feeling does the description of the sunset sky evoke?', [['রঙ ও দৃশ্যের প্রতি মুগ্ধতা', 'Wonder at the colors and scenery'], ['ভয় ও আতঙ্ক', 'Fear and panic'], ['রাগ ও বিরক্তি', 'Anger and annoyance'], ['একঘেয়েমি', 'Boredom']], 0],
            ['পিরামিড কীসের নিদর্শন হিসেবে পরিচিত?', 'What are the pyramids known as evidence of?', [['প্রাচীন মিশরীয় সভ্যতা', 'Ancient Egyptian civilization'], ['আধুনিক শিল্পবিপ্লব', 'The modern industrial revolution'], ['বাংলার নদীবন্দর', 'Bengal’s river ports'], ['মেরু অঞ্চলের জীবন', 'Life in the polar regions']], 0],
            ['লেখক ভ্রমণের বিবরণে কোন বিষয়টি পাশাপাশি তুলে ধরেন?', 'What does the writer bring together in the travel account?', [['প্রকৃতি ও মানুষের তৈরি ঐতিহাসিক স্থাপনা', 'Nature and human-made historical monuments'], ['শুধু খেলাধুলা ও বিনোদন', 'Only sports and entertainment'], ['কৃষিকাজ ও কারখানা', 'Farming and factories'], ['যুদ্ধের অস্ত্র ও প্রশিক্ষণ', 'Weapons and military training']], 0],
            ['এই রচনা পড়ে পাঠক প্রধানত কী পায়?', 'What does a reader mainly gain from this selection?', [['অন্য দেশের ভূগোল ও সংস্কৃতি সম্পর্কে ধারণা', 'An impression of another country’s geography and culture'], ['গণিতের সূত্র', 'Mathematical formulas'], ['রান্নার নির্দেশনা', 'Cooking instructions'], ['চিকিৎসার নিয়ম', 'Medical instructions']], 0],
        ],
        4 => [
            ['“তোলপাড়” গল্পে সাবু কী খবর নিয়ে বাড়ি ফেরে?', 'What news does Sabु bring home in “Upheaval”?', [['ঢাকায় সামরিক হামলা ও হত্যার খবর', 'News of a military attack and killings in Dhaka'], ['একটি বন্যার খবর', 'News of a flood'], ['একটি মেলার খবর', 'News of a fair'], ['একটি নতুন বিদ্যালয়ের খবর', 'News of a new school']], 0],
            ['ঘটনার সময় সাবু কাকে খবরটি জানায়?', 'To whom does Sabु tell the news?', [['তার মা জৈতুন বিবিকে', 'His mother, Zaitun Bibi'], ['তার শিক্ষককে', 'His teacher'], ['যোগেন বসাককে', 'Yogen Basak'], ['একজন সৈনিককে', 'A soldier']], 0],
            ['সাবুর গ্রামের নাম কী?', 'What is the name of Sabु’s village?', [['গাবতলি', 'Gabtoli'], ['রসুলপুর', 'Rasulpur'], ['সুয়েজ', 'Suez'], ['শ্রীপিয়েত', 'Skopje']], 0],
            ['গাবতলি ঢাকা থেকে কত দূরে বলা হয়েছে?', 'How far from Dhaka is Gabtoli described as being?', [['প্রায় পঞ্চাশ মাইল', 'About fifty miles'], ['প্রায় পাঁচ মাইল', 'About five miles'], ['প্রায় পাঁচশ মাইল', 'About five hundred miles'], ['প্রায় এক হাজার মাইল', 'About one thousand miles']], 0],
            ['ঢাকা থেকে খবর গ্রামে পৌঁছাতে দেরি হতো কেন?', 'Why did news from Dhaka usually take time to reach the village?', [['যাতায়াতের সুবিধা কম ছিল', 'Transport links were limited'], ['গ্রামে কেউ থাকত না', 'Nobody lived in the village'], ['সব রাস্তা বরফে ঢাকা ছিল', 'All roads were covered in snow'], ['কেউ খবর শুনতে চাইত না', 'Nobody wanted to hear the news']], 0],
            ['গল্পে পঁচিশে মার্চের রাত কোন বৃহত্তর ঘটনার সঙ্গে যুক্ত?', 'The night of 25 March in the story is connected with which larger event?', [['বাংলাদেশের মুক্তিযুদ্ধের সূচনা-পর্ব', 'The opening period of Bangladesh’s Liberation War'], ['একটি ফসল উৎসব', 'A harvest festival'], ['একটি ঘূর্ণিঝড়', 'A cyclone'], ['একটি রাজ্যাভিষেক', 'A coronation']], 0],
            ['সাবুর উত্তেজনা কীভাবে বোঝা যায়?', 'How can Sabु’s distress be recognized?', [['তার শরীর কাঁপছিল এবং মুঠি শক্ত হচ্ছিল', 'He was trembling and clenching his fists'], ['সে আনন্দে গান গাইছিল', 'He was singing happily'], ['সে নিশ্চিন্তে ঘুমাচ্ছিল', 'He was sleeping peacefully'], ['সে হাসতে হাসতে কথা বলছিল', 'He was laughing as he spoke']], 0],
            ['“তোলপাড়” শিরোনামটি কোন পরিস্থিতির সঙ্গে মানানসই?', 'Which situation fits the title “Upheaval”?', [['সহিংসতার খবরে মানুষের জীবনে সৃষ্ট অস্থিরতা', 'The turmoil violence brings to people’s lives'], ['শান্ত গ্রামীণ উৎসব', 'A peaceful village festival'], ['পরীক্ষার প্রস্তুতি', 'Preparing for an exam'], ['নদীতে নৌকা চালানো', 'Sailing a boat on a river']], 0],
            ['গল্পে গ্রামের মানুষের ওপর শহরের ঘটনার প্রভাব কী?', 'How does the city’s event affect people in the village?', [['ভয় ও উদ্বেগ ছড়িয়ে পড়ে', 'Fear and anxiety spread'], ['তাদের জীবন বদলায় না', 'Their lives are unaffected'], ['সবাই শহরে বেড়াতে যায়', 'Everyone visits the city'], ['তারা নতুন ব্যবসা শুরু করে', 'They start new businesses']], 0],
            ['গল্পটির কেন্দ্রীয় আবহ কোনটি?', 'What is the central mood of the story?', [['উদ্বেগ ও মানবিক বেদনা', 'Anxiety and human suffering'], ['কৌতুক ও খেলা', 'Comedy and play'], ['রোমাঞ্চকর ভ্রমণ', 'Exciting travel'], ['রূপকথার বিস্ময়', 'Fairy-tale wonder']], 0],
        ],
        5 => [
            ['“আকাশ” প্রবন্ধের লেখক কে?', 'Who wrote the essay “The Sky”?', [['আবদুল্লাহ আল-মুতী', 'Abdullah Al-Muti'], ['মুহম্মদ শহীদুল্লাহ', 'Muhammad Shahidullah'], ['সৈয়দ মুজতবা আলী', 'Syed Mujtaba Ali'], ['সঞ্জীদা খাতুন', 'Sanjida Khatun']], 0],
            ['প্রবন্ধে আকাশের নীল দেখানোর একটি কারণ কী?', 'What is one reason the sky appears blue in the essay?', [['বায়ুমণ্ডলের গ্যাসের অণু আলো ছড়ায়', 'Gas molecules in the atmosphere scatter light'], ['সমুদ্রের পানি আকাশে উঠে যায়', 'Sea water rises into the sky'], ['চাঁদের আলো দিনে পড়ে', 'Moonlight shines during the day'], ['মেঘ নীল রং তৈরি করে', 'Clouds create blue pigment']], 0],
            ['বায়ুমণ্ডল কোনটির মিশ্রণ হিসেবে বর্ণিত হয়েছে?', 'How is the atmosphere described?', [['বিভিন্ন গ্যাসের মিশ্রণ', 'A mixture of different gases'], ['শুধু জলীয় বাষ্প', 'Water vapor only'], ['কঠিন ধাতুর স্তর', 'A layer of solid metal'], ['শুধু ধুলোর কণা', 'Dust particles only']], 0],
            ['সাদা মেঘ মূলত কী দিয়ে তৈরি ক্ষুদ্র কণার সমষ্টি?', 'What are the tiny particles forming white clouds mainly made of?', [['পানি', 'Water'], ['লোহা', 'Iron'], ['বালি', 'Sand'], ['লবণ', 'Salt']], 0],
            ['মেঘের পানির কণা বড় ও ভারী হলে কী হতে পারে?', 'What may happen when cloud droplets become larger and heavier?', [['মেঘ কালো দেখাতে পারে', 'The cloud may appear dark'], ['আকাশ সবুজ হয়ে যায়', 'The sky turns green'], ['বৃষ্টি অসম্ভব হয়', 'Rain becomes impossible'], ['বায়ুমণ্ডল অদৃশ্য হয়', 'The atmosphere disappears']], 0],
            ['দিনের আকাশে লাল আভা কখন বেশি দেখা যায়?', 'When is a reddish glow often seen in the sky?', [['ভোরে বা সন্ধ্যায়', 'At dawn or dusk'], ['শুধু মধ্যরাতে', 'Only at midnight'], ['শুধু দুপুরে', 'Only at noon'], ['বর্ষার প্রতিটি মুহূর্তে', 'At every moment in the rainy season']], 0],
            ['আকাশ সম্পর্কে প্রবন্ধটি কোন দৃষ্টিভঙ্গি উৎসাহিত করে?', 'What way of thinking does the essay encourage about the sky?', [['প্রকৃতিকে পর্যবেক্ষণ করে বৈজ্ঞানিকভাবে বোঝা', 'Observing nature and understanding it scientifically'], ['প্রাকৃতিক ঘটনা এড়িয়ে চলা', 'Avoiding natural phenomena'], ['সব ব্যাখ্যা কল্পনার ওপর ছেড়ে দেওয়া', 'Leaving every explanation to imagination'], ['আবহাওয়া নিয়ে না ভাবা', 'Not thinking about weather']], 0],
            ['মেঘের রং বদলানোর সঙ্গে কোন বিষয়টি সম্পর্কিত?', 'What is related to changes in cloud color?', [['মেঘের পানিকণার অবস্থা ও সূর্যালোক', 'The state of cloud droplets and sunlight'], ['মাটির উর্বরতা', 'Soil fertility'], ['নদীর গভীরতা', 'River depth'], ['গাছের বয়স', 'The age of trees']], 0],
            ['প্রবন্ধের বিষয়বস্তু কোন শাখার সঙ্গে সবচেয়ে বেশি সম্পর্কিত?', 'Which field is most closely related to the essay’s subject?', [['প্রাকৃতিক বিজ্ঞান', 'Natural science'], ['ব্যাকরণ', 'Grammar'], ['নাট্যকলা', 'Theatre'], ['প্রাচীন মুদ্রা', 'Ancient coins']], 0],
            ['লেখক আকাশের রং ও মেঘের ব্যাখ্যা দিয়ে কী দেখান?', 'What does the writer show by explaining sky colors and clouds?', [['দৈনন্দিন দৃশ্যের পেছনেও বৈজ্ঞানিক কারণ থাকে', 'Everyday sights have scientific explanations'], ['আকাশ সব সময় একই রঙের', 'The sky is always the same color'], ['মেঘের কোনো বাস্তব গঠন নেই', 'Clouds have no physical structure'], ['রাতেই কেবল আকাশ দেখা যায়', 'The sky can only be seen at night']], 0],
        ],
        6 => [
            ['মাদার তেরেসার জন্মনাম কী ছিল?', 'What was Mother Teresa’s birth name?', [['আ্যাগনেস গোনজা বোজাঝিউ', 'Agnes Gonxha Bojaxhiu'], ['মেরি কুরি', 'Marie Curie'], ['ফ্লোরেন্স নাইটিঙ্গেল', 'Florence Nightingale'], ['সিস্টার নিবেদিতা', 'Sister Nivedita']], 0],
            ['মাদার তেরেসা কোথায় জন্মগ্রহণ করেন?', 'Where was Mother Teresa born?', [['স্কপিয়ে', 'Skopje'], ['ঢাকা', 'Dhaka'], ['কায়রো', 'Cairo'], ['লন্ডন', 'London']], 0],
            ['মাদার তেরেসা কোন ধরনের কাজের জন্য পরিচিত?', 'What kind of work is Mother Teresa known for?', [['দরিদ্র ও অসহায় মানুষের সেবা', 'Serving poor and vulnerable people'], ['সামরিক নেতৃত্ব', 'Military leadership'], ['মহাকাশ গবেষণা', 'Space research'], ['চিত্রকর্ম', 'Painting']], 0],
            ['কোন বিশ্বঘটনা তাঁর শৈশবে গভীর প্রভাব ফেলেছিল?', 'Which world event deeply affected her childhood?', [['প্রথম বিশ্বযুদ্ধ', 'World War I'], ['চন্দ্রাভিযান', 'The Moon landing'], ['শিল্পবিপ্লব', 'The Industrial Revolution'], ['বার্লিন প্রাচীর নির্মাণ', 'The construction of the Berlin Wall']], 0],
            ['পাঠে মাদার তেরেসার কোন গুণটি বিশেষভাবে গুরুত্ব পায়?', 'Which quality of Mother Teresa is especially emphasized?', [['মানবপ্রেম', 'Compassion for humanity'], ['ক্ষমতার লোভ', 'Desire for power'], ['প্রতিহিংসা', 'Revenge'], ['অলসতা', 'Laziness']], 0],
            ['তাঁর সেবার মূল লক্ষ্য কারা ছিলেন?', 'Who were the main recipients of her service?', [['অসহায় ও দুঃখী মানুষ', 'People who were poor and suffering'], ['শুধু ধনী পর্যটক', 'Wealthy tourists only'], ['প্রভাবশালী শাসক', 'Powerful rulers'], ['কেবল বিজ্ঞানী', 'Scientists only']], 0],
            ['পাঠে তাঁর জীবনের কোন দিকটি পাঠকের কাছে অনুকরণীয়?', 'Which aspect of her life is presented as worthy of emulation?', [['অন্যের দুঃখে পাশে দাঁড়ানো', 'Standing by people in distress'], ['নিজের স্বার্থ আগে দেখা', 'Putting self-interest first'], ['অন্যকে অবহেলা করা', 'Ignoring others'], ['সেবা এড়িয়ে চলা', 'Avoiding service']], 0],
            ['মানুষকে ভালোবাসার মাধ্যমে মাদার তেরেসা কী অর্জন করেন?', 'What does Mother Teresa achieve through love and service?', [['মানুষের হৃদয়ে সম্মান', 'Respect in people’s hearts'], ['রাজসিংহাসন', 'A royal throne'], ['সামরিক পদ', 'A military rank'], ['ব্যবসায়িক মুনাফা', 'Business profit']], 0],
            ['এই জীবনীমূলক পাঠের ধরন কী?', 'What is the form of this biographical selection?', [['জীবনীমূলক গদ্য', 'Biographical prose'], ['গণিতের সমস্যা', 'A mathematics problem'], ['ভ্রমণকাহিনি', 'A travelogue'], ['নাট্যসংলাপ', 'Dramatic dialogue']], 0],
            ['পাঠটি শিক্ষার্থীকে কোন মূল্যবোধে উদ্বুদ্ধ করে?', 'Which value does the selection encourage in students?', [['সেবা ও সহমর্মিতা', 'Service and empathy'], ['অহংকার ও বৈষম্য', 'Pride and discrimination'], ['ভয় ও নীরবতা', 'Fear and silence'], ['অপচয় ও প্রতিযোগিতা', 'Waste and rivalry']], 0],
        ],
        7 => [
            ['লোকশিল্পের সঙ্গে কোন শিল্পের ঘনিষ্ঠ সম্পর্ক রয়েছে?', 'Which kind of art is closely connected with folk art?', [['গ্রামীণ কুটিরশিল্প', 'Rural cottage crafts'], ['মহাকাশ প্রযুক্তি', 'Space technology'], ['যন্ত্রপ্রকৌশল', 'Mechanical engineering'], ['সামরিক স্থাপত্য', 'Military architecture']], 0],
            ['ঢাকার মসলিন কোন গুণের জন্য বিখ্যাত ছিল?', 'What quality made Dhaka muslin famous?', [['অত্যন্ত সূক্ষ্ম বুনন', 'Exceptionally fine weaving'], ['পাথরের মতো শক্ত হওয়া', 'Being hard like stone'], ['ভারী ধাতব নকশা', 'Heavy metal patterns'], ['জলরোধী হওয়া', 'Being waterproof']], 0],
            ['জামদানি কোন ঐতিহ্যের ধারাবাহিকতার উদাহরণ?', 'Jamdani is an example of the continuation of which tradition?', [['বস্ত্রবয়নশিল্প', 'Textile weaving'], ['মৃৎশিল্প', 'Pottery'], ['নৌকা নির্মাণ', 'Boat building'], ['কাগজ তৈরি', 'Papermaking']], 0],
            ['নকশিকাঁথা তৈরিতে কোন কাজটি প্রধান?', 'Which activity is central to making a nakshi kantha?', [['সেলাই ও নকশা করা', 'Stitching and creating patterns'], ['ধাতু গলানো', 'Melting metal'], ['কাঠ কাটা', 'Cutting wood'], ['পাথর খোদাই', 'Carving stone']], 0],
            ['লোকশিল্পের একটি গুরুত্বপূর্ণ বৈশিষ্ট্য কী?', 'What is an important feature of folk art?', [['স্থানীয় জীবন ও দক্ষতার প্রকাশ', 'Expression of local life and skill'], ['শুধু যন্ত্রে তৈরি হওয়া', 'Being made only by machines'], ['বিদেশি উপকরণের ওপর নির্ভরতা', 'Dependence on imported materials'], ['ব্যবহারের অযোগ্য হওয়া', 'Being unusable']], 0],
            ['লোকশিল্প কেন সাংস্কৃতিক ঐতিহ্য হিসেবে মূল্যবান?', 'Why is folk art valuable as cultural heritage?', [['এটি মানুষের জীবনধারা ও সৃজনশীলতা ধরে রাখে', 'It preserves people’s way of life and creativity'], ['এটি ইতিহাস মুছে দেয়', 'It erases history'], ['এটি কেবল বাজারদর বোঝায়', 'It only indicates market prices'], ['এটি প্রকৃতিকে বদলে দেয়', 'It changes nature']], 0],
            ['লেখক কোন শিল্পকর্মের বিলুপ্তির আশঙ্কা প্রকাশ করেন?', 'Which craft does the writer describe as having disappeared?', [['মসলিন', 'Muslin'], ['জামদানি', 'Jamdani'], ['মাটির পুতুল', 'Clay dolls'], ['বাঁশের ঝুড়ি', 'Bamboo baskets']], 0],
            ['কুটিরশিল্প সাধারণত কোথায় তৈরি হয়?', 'Where are cottage crafts generally made?', [['ঘরোয়া বা ছোট কর্মস্থলে', 'In homes or small workshops'], ['বড় সমুদ্রবন্দরে', 'At large seaports'], ['মহাকাশকেন্দ্রে', 'At space stations'], ['শুধু রাজপ্রাসাদে', 'Only in royal palaces']], 0],
            ['লোকশিল্প টিকিয়ে রাখতে কোন কাজটি সহায়ক?', 'What helps preserve folk art?', [['কারিগরদের দক্ষতা ও ঐতিহ্যকে মূল্য দেওয়া', 'Valuing artisans’ skills and traditions'], ['স্থানীয় পণ্য ব্যবহার বন্ধ করা', 'Stopping the use of local products'], ['পুরোনো নকশা নষ্ট করা', 'Destroying old designs'], ['কারিগরদের কাজ উপেক্ষা করা', 'Ignoring artisans’ work']], 0],
            ['“আমাদের লোকশিল্প” পাঠের মূল বিষয় কী?', 'What is the main subject of “Our Folk Art”?', [['বাংলার লোকজ শিল্পঐতিহ্য', 'Bengal’s folk-art heritage'], ['আধুনিক মহাকাশযান', 'Modern spacecraft'], ['সমুদ্রের প্রাণী', 'Sea animals'], ['বিদেশি রাজনীতি', 'Foreign politics']], 0],
        ],
        8 => [
            ['“কত কাল ধরে” পাঠে কোন দেশের ইতিহাস আলোচিত?', 'The selection “For How Long” discusses the history of which country?', [['বাংলাদেশের', 'Bangladesh'], ['মিশরের', 'Egypt'], ['জাপানের', 'Japan'], ['ইতালির', 'Italy']], 0],
            ['লেখকের মতে ইতিহাস বলতে কী বোঝায়?', 'According to the writer, what does history include?', [['সব মানুষের জীবন ও কর্মকথা', 'The lives and activities of all people'], ['শুধু রাজাদের কাহিনি', 'Only stories of kings'], ['শুধু যুদ্ধের তালিকা', 'Only a list of wars'], ['শুধু রাজধানীর নাম', 'Only the names of capitals']], 0],
            ['পাঠে বাংলাদেশের ইতিহাসের সময়কাল আনুমানিক কত বলা হয়েছে?', 'About how long is Bangladesh’s history said to span?', [['প্রায় আড়াই হাজার বছর বা তারও বেশি', 'About 2,500 years or more'], ['প্রায় পঞ্চাশ বছর', 'About fifty years'], ['প্রায় পাঁচশ বছর', 'About five hundred years'], ['প্রায় দশ হাজার বছর নিশ্চিতভাবে', 'Exactly ten thousand years']], 0],
            ['পুরোনো সময়ের অনেক কথা জানা কঠিন কেন?', 'Why is it difficult to know many details about the distant past?', [['অনেক তথ্য এখনো অজানা বা অস্পষ্ট', 'Much information remains unknown or unclear'], ['কোনো মানুষ তখন বাস করত না', 'No people lived then'], ['লিখিত ইতিহাস সব হারিয়ে গেছে', 'All written history has vanished'], ['দেশে কোনো পরিবর্তন ঘটেনি', 'The country never changed']], 0],
            ['পাঠে ইতিহাসের কোন দৃষ্টিভঙ্গিকে গুরুত্ব দেওয়া হয়েছে?', 'Which view of history is emphasized in the selection?', [['সাধারণ মানুষের জীবনও ইতিহাসের অংশ', 'Ordinary people’s lives are part of history'], ['শুধু শাসকেরাই ইতিহাস তৈরি করে', 'Only rulers make history'], ['কৃষকের জীবন ইতিহাসে অপ্রাসঙ্গিক', 'Farmers’ lives are irrelevant to history'], ['ইতিহাস কেবল রাজপ্রাসাদ নিয়ে', 'History is only about palaces']], 0],
            ['ইতিহাস জানার একটি উপকারিতা কী?', 'What is one benefit of learning history?', [['অতীতের মানুষের জীবন বুঝতে পারা', 'Understanding how people lived in the past'], ['ভবিষ্যৎ নিশ্চিতভাবে বলে দেওয়া', 'Predicting the future with certainty'], ['সব পুরোনো বস্তু নতুন করা', 'Making every old object new'], ['ভূগোলের প্রয়োজন দূর করা', 'Eliminating the need for geography']], 0],
            ['পাঠে রাজা আসার আগে কারা দেশের কাজ করত?', 'Who is described as doing the country’s work before kings arrived?', [['চাষি ও সাধারণ মানুষ', 'Farmers and ordinary people'], ['শুধু বিদেশি সৈন্য', 'Foreign soldiers only'], ['শুধু ব্যবসায়ী', 'Merchants only'], ['কেউই নয়', 'Nobody']], 0],
            ['লেখক ইতিহাসকে কাদের গল্প হিসেবে দেখতে বলেন?', 'Whose stories does the writer ask us to see as history?', [['সমাজের সব স্তরের মানুষের', 'People from every part of society'], ['শুধু ধনী পরিবারের', 'Wealthy families only'], ['শুধু বিজয়ীদের', 'Victors only'], ['শুধু রাজকর্মচারীদের', 'Royal officials only']], 0],
            ['“কত কাল ধরে” কোন ধরনের পাঠ?', 'What kind of selection is “For How Long”?', [['ইতিহাসভিত্তিক তথ্যগদ্য', 'Informative historical prose'], ['কৌতুকনাট্য', 'A comedy'], ['রূপকথা', 'A fairy tale'], ['ভ্রমণকবিতা', 'A travel poem']], 0],
            ['অতীতের জীবন সম্পর্কে ধারণা পেতে কোন বিষয়টি জরুরি?', 'What is important for understanding life in the past?', [['বিভিন্ন মানুষের জীবনযাত্রা সম্পর্কে খোঁজ নেওয়া', 'Studying how different people lived'], ['শুধু রাজাদের পোশাক দেখা', 'Looking only at kings’ clothes'], ['সব প্রমাণ উপেক্ষা করা', 'Ignoring all evidence'], ['বর্তমানের সঙ্গে অতীত গুলিয়ে ফেলা', 'Confusing the present with the past']], 0],
        ],
        9 => [
            ['কার্টুন, ব্যঙ্গচিত্র ও পোস্টার কীসের মাধ্যম?', 'Cartoons, caricatures, and posters are forms of what?', [['মতপ্রকাশের', 'Expression'], ['শস্য উৎপাদনের', 'Crop production'], ['সংখ্যা গণনার', 'Counting numbers'], ['আবহাওয়া মাপার', 'Measuring weather']], 0],
            ['ব্যঙ্গচিত্র হাসির পাশাপাশি কী প্রকাশ করতে পারে?', 'Besides humor, what can a caricature express?', [['সমাজের অসংগতি', 'Social problems'], ['গণিতের সূত্র', 'Mathematical formulas'], ['নদীর গভীরতা', 'River depth'], ['গাছের বয়স', 'The age of trees']], 0],
            ['আন্দোলনে পোস্টার ও কার্টুন কীভাবে ভূমিকা রাখতে পারে?', 'How can posters and cartoons contribute to a movement?', [['মানুষকে সচেতন ও উজ্জীবিত করে', 'By informing and inspiring people'], ['খবর গোপন করে', 'By hiding information'], ['যোগাযোগ বন্ধ করে', 'By stopping communication'], ['ইতিহাস মুছে দেয়', 'By erasing history']], 0],
            ['একটি ছোট কার্টুন কখন শক্তিশালী হয়?', 'When can a small cartoon be powerful?', [['যখন অল্প ছবিতে প্রতিবাদের কথা বোঝায়', 'When it conveys protest through a simple image'], ['যখন তাতে কোনো বক্তব্য থাকে না', 'When it has no message'], ['যখন কেউ তা বুঝতে পারে না', 'When nobody can understand it'], ['যখন তা শুধু সাজসজ্জা হয়', 'When it is only decoration']], 0],
            ['পাঠে বাংলাদেশের কোন গণঅভ্যুত্থানের উল্লেখ আছে?', 'Which mass uprisings in Bangladesh are mentioned?', [['১৯৬৯ ও ২০২৪ সালের', 'Those of 1969 and 2024'], ['১৯৪৭ ও ১৯৫২ সালের', 'Those of 1947 and 1952'], ['শুধু ১৯৭১ সালের', 'Only that of 1971'], ['১৯৯০ ও ২০০১ সালের', 'Those of 1990 and 2001']], 0],
            ['গ্রাফিতি সাধারণত কোথায় দেখা যায়?', 'Where is graffiti commonly seen?', [['দেয়ালে', 'On walls'], ['নদীর তলায়', 'Under rivers'], ['মেঘের মধ্যে', 'Inside clouds'], ['বইয়ের মলাটের ভেতরে', 'Inside book covers']], 0],
            ['রাজনৈতিক কার্টুনের প্রধান উদ্দেশ্য কী হতে পারে?', 'What can be a main purpose of a political cartoon?', [['সমসাময়িক বিষয় নিয়ে সমালোচনা বা মত প্রকাশ', 'To comment on or criticize current issues'], ['বীজ বপন করা', 'To plant seeds'], ['সংগীত শেখানো', 'To teach music'], ['দূরত্ব মাপা', 'To measure distance']], 0],
            ['পাঠে কার্টুনের কোন শক্তির কথা বলা হয়েছে?', 'What power of cartoons is described in the selection?', [['অল্প কথায় গভীর বক্তব্য জানানো', 'Communicating a strong message with few words'], ['জটিল যন্ত্র চালানো', 'Operating complex machines'], ['বৃষ্টি থামানো', 'Stopping rain'], ['খাদ্য সংরক্ষণ', 'Preserving food']], 0],
            ['চিত্রশিল্পীরা আন্দোলনে কীভাবে অংশ নিতে পারেন?', 'How can artists take part in a movement?', [['কার্টুন, ব্যঙ্গচিত্র ও পোস্টার এঁকে', 'By creating cartoons, caricatures, and posters'], ['শুধু নীরব থেকে', 'Only by remaining silent'], ['খবর মুছে দিয়ে', 'By erasing news'], ['রাস্তা বন্ধ করে', 'By blocking roads']], 0],
            ['এই পাঠের মূল বক্তব্য কোনটি?', 'Which statement best captures the selection’s main idea?', [['ছবি সামাজিক বক্তব্য ও প্রতিবাদের শক্তিশালী মাধ্যম', 'Images can be powerful tools for social expression and protest'], ['ছবি কখনো মানুষের ভাব প্রকাশ করে না', 'Images never express people’s ideas'], ['পোস্টারের কোনো সামাজিক ভূমিকা নেই', 'Posters have no social role'], ['কার্টুন কেবল শিশুদের বিনোদন', 'Cartoons are only children’s entertainment']], 0],
        ],
        10 => [
            ['“জন্মভূমি” কবিতার কবি কে?', 'Who wrote the poem “Homeland”?', [['রবীন্দ্রনাথ ঠাকুর', 'Rabindranath Tagore'], ['কামিনী রায়', 'Kamini Roy'], ['জসীমউদ্দীন', 'Jasimuddin'], ['হুমায়ুন আজাদ', 'Humayun Azad']], 0],
            ['“জন্মভূমি” কোন ধরনের সাহিত্যকর্ম?', 'What kind of literary work is “Homeland”?', [['কবিতা', 'A poem'], ['নাটক', 'A play'], ['ভ্রমণকাহিনি', 'A travelogue'], ['জীবনী', 'A biography']], 0],
            ['জন্মভূমি বলতে কী বোঝায়?', 'What does “homeland” mean?', [['যে দেশ বা ভূমিতে মানুষের জন্ম ও শিকড়', 'The country or land where a person is born and has roots'], ['বিদেশের কোনো শহর', 'A city abroad'], ['একটি বিদ্যালয়', 'A school'], ['একটি নদীবন্দর', 'A river port']], 0],
            ['জন্মভূমির প্রতি ভালোবাসা কোন অনুভূতির উদাহরণ?', 'Love for one’s homeland is an example of which feeling?', [['দেশপ্রেম', 'Patriotism'], ['ঈর্ষা', 'Jealousy'], ['অলসতা', 'Laziness'], ['উদাসীনতা', 'Indifference']], 0],
            ['কবিতায় জন্মভূমিকে আপন মনে হওয়ার কারণ কী?', 'Why does one feel a bond with the homeland?', [['স্মৃতি, পরিচয় ও আপন পরিবেশের জন্য', 'Because of memories, identity, and familiar surroundings'], ['শুধু দূরত্বের জন্য', 'Only because of distance'], ['তার আবহাওয়া সব সময় একই বলে', 'Because its weather never changes'], ['সেখানে কোনো মানুষ থাকে না বলে', 'Because nobody lives there']], 0],
            ['কবিতাটি পাঠকের মনে কোন মূল্যবোধ জাগায়?', 'Which value does the poem awaken in readers?', [['নিজের দেশ ও মানুষের প্রতি মমতা', 'Affection for one’s country and people'], ['অন্যের দেশকে অবজ্ঞা', 'Disdain for other countries'], ['প্রকৃতির প্রতি ভয়', 'Fear of nature'], ['ইতিহাস ভুলে যাওয়া', 'Forgetting history']], 0],
            ['জন্মভূমি নিয়ে কবিতা পাঠে কোন বিষয়টি উপলব্ধি করা যায়?', 'What can readers understand from a poem about the homeland?', [['দেশ মানুষের পরিচয়ের অংশ', 'The homeland is part of people’s identity'], ['দেশের সঙ্গে মানুষের কোনো সম্পর্ক নেই', 'People have no connection to their country'], ['শুধু শহরই জন্মভূমি', 'Only a city can be a homeland'], ['ভাষা পরিচয়ের অংশ নয়', 'Language is not part of identity']], 0],
            ['রবীন্দ্রনাথ ঠাকুর কোন পরিচয়ে পরিচিত?', 'By what literary identity is Rabindranath Tagore known?', [['কবি ও সাহিত্যিক', 'A poet and writer'], ['চিত্রকর ও কারিগর', 'A painter and artisan'], ['সৈনিক ও সেনাপতি', 'A soldier and general'], ['গণিতবিদ', 'A mathematician']], 0],
            ['দেশপ্রেমের সঙ্গে কোন আচরণটি সামঞ্জস্যপূর্ণ?', 'Which behavior is consistent with patriotism?', [['দেশের মানুষ ও ঐতিহ্যকে সম্মান করা', 'Respecting the country’s people and heritage'], ['দেশের ইতিহাস অবহেলা করা', 'Neglecting the country’s history'], ['সবার ভাষাকে তুচ্ছ করা', 'Belittling everyone’s language'], ['প্রকৃতি নষ্ট করা', 'Destroying nature']], 0],
            ['কবিতাটির শিরোনাম পাঠককে কোন বিষয়ের দিকে নিয়ে যায়?', 'What subject does the poem’s title lead readers to consider?', [['নিজের জন্মভূমির প্রতি টান', 'Attachment to one’s homeland'], ['মহাকাশ ভ্রমণ', 'Space travel'], ['খেলাধুলার নিয়ম', 'Rules of sports'], ['প্রাচীন মুদ্রা', 'Ancient coins']], 0],
        ],
        11 => [
            ['“সুখ” কবিতার কবি কে?', 'Who wrote the poem “Happiness”?', [['কামিনী রায়', 'Kamini Roy'], ['রবীন্দ্রনাথ ঠাকুর', 'Rabindranath Tagore'], ['সত্যেন্দ্রনাথ দত্ত', 'Satyendranath Dutta'], ['আল মাহমুদ', 'Al Mahmud']], 0],
            ['কবিতায় সুখ লাভের জন্য কোন পথের কথা বলা হয়েছে?', 'What path to happiness is suggested in the poem?', [['কর্ম ও অন্যের কল্যাণে অংশ নেওয়া', 'Working and contributing to others’ well-being'], ['সব কাজ এড়িয়ে চলা', 'Avoiding all work'], ['শুধু নিজের কথা ভাবা', 'Thinking only of oneself'], ['অন্যকে কষ্ট দেওয়া', 'Causing others pain']], 0],
            ['কবিতায় সংসারকে কোন রূপে কল্পনা করা হয়েছে?', 'How is life in the world portrayed in the poem?', [['কর্মের ক্ষেত্র হিসেবে', 'As a field of action'], ['খালি মরুভূমি হিসেবে', 'As an empty desert'], ['নীরব কারাগার হিসেবে', 'As a silent prison'], ['খেলাঘর হিসেবে', 'As a playhouse']], 0],
            ['অন্যের জন্য কাজ করলে কোন অনুভূতি জন্মাতে পারে?', 'What feeling may arise from working for others?', [['অর্থপূর্ণ সুখ', 'Meaningful happiness'], ['শুধু বিরক্তি', 'Only annoyance'], ['ভয়', 'Fear'], ['ঈর্ষা', 'Jealousy']], 0],
            ['কবিতাটি কোন স্বার্থপর মানসিকতাকে নিরুৎসাহিত করে?', 'Which selfish attitude does the poem discourage?', [['শুধু নিজের সুখ খোঁজা', 'Seeking only one’s own happiness'], ['পরের পাশে দাঁড়ানো', 'Supporting others'], ['দায়িত্ব পালন', 'Fulfilling responsibilities'], ['কাজে অংশ নেওয়া', 'Taking part in work']], 0],
            ['“সুখ” কবিতার মূল ভাবের সঙ্গে কোনটি মেলে?', 'Which idea matches the central theme of “Happiness”?', [['পরের মঙ্গলে নিজের সুখ খুঁজে পাওয়া', 'Finding happiness in others’ welfare'], ['শুধু সম্পদ জমিয়ে রাখা', 'Only accumulating wealth'], ['কষ্ট দেখেও মুখ ফিরিয়ে নেওয়া', 'Turning away from suffering'], ['কাজ না করাই জীবনের লক্ষ্য', 'Making idleness life’s goal']], 0],
            ['কবিতার ভাষা পাঠককে কী করতে আহ্বান জানায়?', 'What does the poem’s voice invite readers to do?', [['সাহসের সঙ্গে কাজে ও কল্যাণে এগিয়ে যেতে', 'Step forward courageously in action and service'], ['সব দায়িত্ব ছেড়ে দিতে', 'Abandon all responsibility'], ['অন্যের সাফল্যে বাধা দিতে', 'Hinder others’ success'], ['সমাজ থেকে বিচ্ছিন্ন হতে', 'Withdraw from society']], 0],
            ['কামিনী রায় কোন সাহিত্যরূপে এখানে পরিচিত?', 'In what literary form is Kamini Roy represented here?', [['কবিতার রচয়িতা', 'The poet'], ['গল্পের কথক', 'The short-story narrator'], ['নাটকের অভিনেত্রী', 'The actor in a play'], ['ইতিহাসবিদ', 'The historian']], 0],
            ['কবিতার বক্তব্যে সুখের সঙ্গে কোন বিষয়টি যুক্ত?', 'What is linked with happiness in the poem’s message?', [['মানবকল্যাণে সক্রিয় ভূমিকা', 'Active contribution to human welfare'], ['নিষ্ক্রিয়তা', 'Inactivity'], ['অহংকার', 'Arrogance'], ['বিচ্ছিন্নতা', 'Isolation']], 0],
            ['কবিতাটি থেকে কোন জীবনদর্শন শেখা যায়?', 'What outlook on life can be learned from the poem?', [['কাজ ও পরোপকার জীবনকে সার্থক করে', 'Work and generosity make life meaningful'], ['মানুষ একা থাকলেই সুখী', 'People are happy only when alone'], ['অন্যের দুঃখ অগ্রাহ্য করা উচিত', 'Others’ suffering should be ignored'], ['সুখ কেবল ভাগ্যের ওপর নির্ভরশীল', 'Happiness depends only on luck']], 0],
        ],
        12 => [
            ['“মানুষ জাতি” কবিতার কবি কে?', 'Who wrote the poem “The Human Race”?', [['সত্যেন্দ্রনাথ দত্ত', 'Satyendranath Dutta'], ['কাজী নজরুল ইসলাম', 'Kazi Nazrul Islam'], ['শামসুর রাহমান', 'Shamsur Rahman'], ['হুমায়ুন আজাদ', 'Humayun Azad']], 0],
            ['কবিতায় পৃথিবীর মানুষের পরিচয় কীভাবে তুলে ধরা হয়েছে?', 'How are people of the world described in the poem?', [['একটি মানবজাতির অংশ হিসেবে', 'As members of one human race'], ['সম্পূর্ণ আলাদা জাতি হিসেবে', 'As entirely separate kinds'], ['শুধু ভাষার ভিত্তিতে', 'Only by their languages'], ['শুধু পেশার ভিত্তিতে', 'Only by their occupations']], 0],
            ['কবিতায় বাহ্যিক পার্থক্যের তুলনায় কোনটি বেশি গুরুত্বপূর্ণ?', 'What is more important than outward differences in the poem?', [['মানুষের অন্তরের মিল', 'The inner likeness of people'], ['পোশাকের রং', 'The color of clothing'], ['সম্পদের পরিমাণ', 'The amount of wealth'], ['বাসস্থানের উচ্চতা', 'The height of one’s home']], 0],
            ['মানুষের মৌলিক চাহিদার একটি উদাহরণ কী?', 'Which is an example of a basic human need?', [['খাদ্য', 'Food'], ['রাজমুকুট', 'A crown'], ['স্বর্ণমুদ্রা', 'Gold coins'], ['বিলাসবহুল প্রাসাদ', 'A luxurious palace']], 0],
            ['কবিতাটি কোন বিভেদকে অতিক্রম করতে বলে?', 'What kind of division does the poem encourage people to overcome?', [['বাহ্যিক রূপ ও বংশের অহংকার', 'Pride based on appearance and ancestry'], ['সহমর্মিতা', 'Empathy'], ['পারস্পরিক সহযোগিতা', 'Mutual cooperation'], ['মানবিক বন্ধন', 'Human bonds']], 0],
            ['“মানুষ জাতি” কবিতার মানবতাবাদী বক্তব্য কী?', 'What is the humanist message of “The Human Race”?', [['মানুষের মধ্যে মৌলিক মিল ও সমতা আছে', 'People share fundamental likeness and equality'], ['মানুষকে চেহারা দিয়ে বিচার করা উচিত', 'People should be judged by appearance'], ['একটি বংশই শ্রেষ্ঠ', 'One ancestry is superior'], ['দুর্বলদের বাদ দিতে হবে', 'The weak should be excluded']], 0],
            ['কবিতায় মানুষের মিল কোথায় নিহিত?', 'Where does the poem locate the likeness among people?', [['অন্তরের অনুভূতি ও মানবিক প্রয়োজনের মধ্যে', 'In inner feelings and human needs'], ['শুধু চুলের রঙে', 'Only in hair color'], ['শুধু পোশাকে', 'Only in clothing'], ['শুধু বাসস্থানে', 'Only in homes']], 0],
            ['কবিতাটি পাঠককে কোন আচরণে উদ্বুদ্ধ করে?', 'What behavior does the poem encourage?', [['সব মানুষের প্রতি সমমর্যাদা', 'Equal respect for all people'], ['বংশ নিয়ে অহংকার', 'Pride in ancestry'], ['অপরিচিতকে ঘৃণা', 'Hatred of strangers'], ['বৈষম্য বজায় রাখা', 'Maintaining discrimination']], 0],
            ['সত্যেন্দ্রনাথ দত্ত কোন সাহিত্যিক হিসেবে পরিচিত?', 'What kind of writer is Satyendranath Dutta known as?', [['কবি', 'A poet'], ['চিত্রশিল্পী', 'A painter'], ['ঔপন্যাসিক মাত্র', 'Only a novelist'], ['বিজ্ঞানী', 'A scientist']], 0],
            ['কবিতাটির সঙ্গে কোন বক্তব্যটি সবচেয়ে সামঞ্জস্যপূর্ণ?', 'Which statement best fits the poem?', [['বাহ্যিক ভিন্নতা থাকলেও মানবিক মর্যাদা সবার', 'Despite outward differences, everyone has human dignity'], ['মানুষের মূল্য সম্পদে নির্ধারিত হয়', 'A person’s worth is determined by wealth'], ['ভাষা আলাদা হলে মানবতা আলাদা হয়', 'Different languages mean different humanity'], ['শুধু একই বংশের মানুষ সমান', 'Only people of the same ancestry are equal']], 0],
        ],
        13 => [
            ['“ঝিঙে ফুল” কবিতার কবি কে?', 'Who wrote the poem “The Ridge Gourd Flower”?', [['কাজী নজরুল ইসলাম', 'Kazi Nazrul Islam'], ['জসীমউদ্দীন', 'Jasimuddin'], ['কামিনী রায়', 'Kamini Roy'], ['রবীন্দ্রনাথ ঠাকুর', 'Rabindranath Tagore']], 0],
            ['ঝিঙে ফুল সাধারণত কোথায় ফোটে?', 'Where does a ridge gourd flower usually bloom?', [['লতায়', 'On a vine'], ['পানির নিচে', 'Underwater'], ['পাথরের গায়ে', 'On a rock'], ['বরফের মধ্যে', 'In ice']], 0],
            ['কবিতায় ফুলটির সঙ্গে কোন প্রাকৃতিক পরিবেশের ছবি মেলে?', 'Which natural setting is associated with the flower in the poem?', [['পাতা, পাখি ও রোদময় দুপুর', 'Leaves, birds, and a sunny afternoon'], ['বরফঢাকা পাহাড়', 'Snow-covered mountains'], ['মরুভূমির ঝড়', 'A desert storm'], ['শহরের কারখানা', 'City factories']], 0],
            ['কবিতায় ফুলটির ভালোবাসা কোন দিকে?', 'What does the flower express love for?', [['মাটির মায়া', 'The affection of the earth'], ['সোনার প্রাসাদ', 'A golden palace'], ['দূরের গ্রহ', 'A distant planet'], ['যুদ্ধের ময়দান', 'A battlefield']], 0],
            ['কবিতার চিত্রকল্পে দুপুরটি কেমন?', 'How is the noon portrayed in the poem’s imagery?', [['রোদে উষ্ণ ও শান্ত', 'Warm and calm in the sunlight'], ['বরফে শীতল', 'Cold with ice'], ['ঝড়ে অন্ধকার', 'Dark with a storm'], ['কোলাহলে ভরা শহুরে', 'Noisy and urban']], 0],
            ['“ঝিঙে ফুল” কবিতায় কোন বিষয়টি মুখ্য?', 'What is central in “The Ridge Gourd Flower”?', [['প্রকৃতির ছোট্ট সৌন্দর্য', 'The small beauty of nature'], ['রাজদরবারের রাজনীতি', 'Politics at a royal court'], ['মহাকাশ অভিযান', 'A space mission'], ['যুদ্ধের ইতিহাস', 'The history of war']], 0],
            ['কবিতাটির দৃশ্যকল্প পাঠকের মনে কী জাগায়?', 'What do the poem’s images evoke in readers?', [['গ্রামবাংলার স্নিগ্ধ প্রকৃতি', 'The gentle nature of rural Bengal'], ['কারখানার শব্দ', 'The noise of factories'], ['মরুভূমির তাপ', 'The heat of a desert'], ['সমুদ্রের ঝড়', 'A sea storm']], 0],
            ['কবিতায় ফুলকে কোনভাবে উপস্থাপন করা হয়েছে?', 'How is the flower presented in the poem?', [['প্রকৃতির প্রাণবন্ত অংশ হিসেবে', 'As a lively part of nature'], ['জড় পাথর হিসেবে', 'As an inert stone'], ['শহরের যন্ত্র হিসেবে', 'As an urban machine'], ['ঐতিহাসিক স্মৃতিস্তম্ভ হিসেবে', 'As a historical monument']], 0],
            ['কাজী নজরুল ইসলাম বাংলা সাহিত্যে কোন পরিচয়ে সুপরিচিত?', 'By what identity is Kazi Nazrul Islam well known in Bangla literature?', [['কবি', 'A poet'], ['স্থপতি', 'An architect'], ['চিকিৎসক', 'A physician'], ['নাবিক', 'A sailor']], 0],
            ['কবিতায় প্রকৃতির প্রতি ভালোবাসা কীভাবে প্রকাশ পায়?', 'How is love for nature expressed in the poem?', [['ফুল, পাতা, পাখি ও মাটির ছবির মাধ্যমে', 'Through images of flowers, leaves, birds, and earth'], ['যন্ত্র ও অস্ত্রের বর্ণনায়', 'By describing machines and weapons'], ['শুধু শহরের সড়কে', 'Only through city streets'], ['বরফের দুর্গে', 'Through an ice fortress']], 0],
        ],
        14 => [
            ['“আসমানি” কবিতার কবি কে?', 'Who wrote the poem “Asmani”?', [['জসীমউদ্দীন', 'Jasimuddin'], ['আল মাহমুদ', 'Al Mahmud'], ['রবীন্দ্রনাথ ঠাকুর', 'Rabindranath Tagore'], ['সত্যেন্দ্রনাথ দত্ত', 'Satyendranath Dutta']], 0],
            ['আসমানির বাড়ি কোন গ্রামে?', 'In which village does Asmani live?', [['রসুলপুরে', 'Rasulpur'], ['গাবতলিতে', 'Gabtoli'], ['স্কপিয়েতে', 'Skopje'], ['সুয়েজে', 'Suez']], 0],
            ['আসমানির পরিবারের অভাব কোন অবস্থায় প্রকাশ পায়?', 'How is Asmani’s family’s poverty shown?', [['দুর্বল ঘর ও অপ্রতুল খাবারে', 'Through a fragile home and insufficient food'], ['বড় প্রাসাদে', 'Through a large palace'], ['অনেক গাড়িতে', 'Through many cars'], ['বিলাসী পোশাকে', 'Through luxurious clothing']], 0],
            ['বৃষ্টির সময় আসমানিদের ঘরে কী সমস্যা হয়?', 'What problem does the family face when it rains?', [['ঘরের ভেতর পানি পড়ে', 'Water leaks into the house'], ['ঘরটি বরফে জমে যায়', 'The house freezes over'], ['ঘরে আগুন লাগে', 'The house catches fire'], ['ঘরটি ভেসে সমুদ্রে যায়', 'The house floats out to sea']], 0],
            ['আসমানির অসুস্থতার সঙ্গে কোন পরিবেশগত সমস্যা যুক্ত?', 'Which environmental problem is linked to Asmani’s illness?', [['দূষিত পানি ও মশার উপদ্রব', 'Unsafe water and mosquitoes'], ['তুষারপাত', 'Snowfall'], ['শুষ্ক মরুভূমি', 'A dry desert'], ['আগ্নেয়গিরির ছাই', 'Volcanic ash']], 0],
            ['পরিবারটি চিকিৎসা পেতে বাধার মুখে পড়ে কেন?', 'Why does the family face difficulty getting treatment?', [['চিকিৎসার খরচ জোগানোর সামর্থ্য কম', 'They have little ability to afford treatment'], ['গ্রামে কোনো মানুষ নেই', 'There are no people in the village'], ['আসমানি চিকিৎসা চায় না', 'Asmani does not want treatment'], ['সব হাসপাতাল বরফে ঢাকা', 'All hospitals are covered in snow']], 0],
            ['কবিতাটি কোন সামাজিক বাস্তবতা সামনে আনে?', 'What social reality does the poem bring to light?', [['দারিদ্র্যে শিশুর কষ্ট', 'Children’s hardship in poverty'], ['রাজপরিবারের বিলাসিতা', 'The luxury of a royal family'], ['বিদেশ ভ্রমণের আনন্দ', 'The joy of foreign travel'], ['শহুরে খেলাধুলা', 'Urban sports']], 0],
            ['আসমানির দুরবস্থা দেখে পাঠকের কোন অনুভূতি জাগা স্বাভাবিক?', 'What feeling is natural for readers to have about Asmani’s hardship?', [['সহমর্মিতা', 'Empathy'], ['উপহাস', 'Mockery'], ['ঈর্ষা', 'Jealousy'], ['উদাসীনতা', 'Indifference']], 0],
            ['কবিতাটি সমাজের কাছে কী আহ্বান জানায়?', 'What does the poem ask society to do?', [['দরিদ্র শিশুর পাশে দাঁড়াতে', 'Support children living in poverty'], ['অসুস্থদের উপেক্ষা করতে', 'Ignore the sick'], ['শিশুদের শিক্ষা বন্ধ করতে', 'Stop children’s education'], ['অভাবকে স্বাভাবিক ধরে নিতে', 'Treat poverty as inevitable']], 0],
            ['“আসমানি” কবিতার কেন্দ্রীয় বিষয় কোনটি?', 'What is the central subject of “Asmani”?', [['এক দরিদ্র শিশুর জীবনসংগ্রাম', 'The struggles of a poor child'], ['এক ধনী ব্যবসায়ীর সাফল্য', 'A wealthy merchant’s success'], ['একটি যুদ্ধজাহাজ', 'A battleship'], ['একটি রাজকীয় উৎসব', 'A royal celebration']], 0],
        ],
        15 => [
            ['“চিঠি বিলি” কবিতার কবি কে?', 'Who wrote the poem “Delivering Letters”?', [['রোকনুজ্জামান খান', 'Rokonuzzaman Khan'], ['শামসুর রাহমান', 'Shamsur Rahman'], ['কাজী নজরুল ইসলাম', 'Kazi Nazrul Islam'], ['হুমায়ুন আজাদ', 'Humayun Azad']], 0],
            ['কবিতায় বৃষ্টির সময় কোন প্রাণী ছাতা নিয়ে চলেছে?', 'Which animal carries an umbrella in the rain in the poem?', [['ব্যাঙ', 'A frog'], ['বাঘ', 'A tiger'], ['হাতি', 'An elephant'], ['ঘোড়া', 'A horse']], 0],
            ['কবিতার আবহ কোন ঋতুর সঙ্গে বেশি মানানসই?', 'Which season best matches the poem’s setting?', [['বর্ষা', 'The monsoon'], ['শীত', 'Winter'], ['গ্রীষ্ম', 'Summer'], ['হেমন্ত', 'Late autumn']], 0],
            ['“চিঠি বিলি” শিরোনামটি কোন কাজের ইঙ্গিত দেয়?', 'What activity does the title “Delivering Letters” suggest?', [['চিঠি পৌঁছে দেওয়া', 'Taking letters to recipients'], ['ধান কাটা', 'Harvesting rice'], ['মাছ ধরা', 'Fishing'], ['গাছ লাগানো', 'Planting trees']], 0],
            ['কবিতায় ব্যাঙের চলার দৃশ্যটি কেমনভাবে উপস্থাপিত?', 'How is the frog’s journey presented in the poem?', [['ছন্দময় ও কৌতুকপূর্ণভাবে', 'In a rhythmic and playful way'], ['ভীতিকর যুদ্ধের মতো', 'Like a frightening war'], ['গম্ভীর বক্তৃতার মতো', 'Like a serious speech'], ['নীরব শোকের মতো', 'Like silent mourning']], 0],
            ['কবিতার প্রাণী ও পরিবেশের ছবি শিশুদের কী দেয়?', 'What do the animal and setting images offer children?', [['কল্পনা ও আনন্দ', 'Imagination and delight'], ['কঠিন বৈজ্ঞানিক সূত্র', 'Difficult scientific formulas'], ['রাজনৈতিক নির্দেশ', 'Political instructions'], ['পরীক্ষার নম্বর', 'Exam marks']], 0],
            ['কবিতায় ছাতা কেন দরকার হয়?', 'Why is an umbrella needed in the poem?', [['বৃষ্টি থেকে বাঁচতে', 'To stay protected from rain'], ['রোদে ঘুমাতে', 'To sleep in sunshine'], ['নদী পার হতে', 'To cross a river'], ['চিঠি লিখতে', 'To write a letter']], 0],
            ['শিশুতোষ কবিতার একটি বৈশিষ্ট্য এখানে কীভাবে দেখা যায়?', 'How is a feature of children’s poetry shown here?', [['সহজ ছন্দ ও কল্পনাময় দৃশ্য', 'Simple rhythm and imaginative scenes'], ['দীর্ঘ আইনগত ভাষা', 'Long legal language'], ['জটিল সমীকরণ', 'Complex equations'], ['শুধু ঐতিহাসিক তারিখ', 'Only historical dates']], 0],
            ['কবিতার ভাষা পাঠকের মধ্যে কোন অনুভূতি জাগায়?', 'What feeling does the poem’s language create?', [['হালকা মজা ও আনন্দ', 'Lighthearted fun and joy'], ['ভয় ও আতঙ্ক', 'Fear and panic'], ['রাগ ও হতাশা', 'Anger and despair'], ['একঘেয়েমি', 'Boredom']], 0],
            ['“চিঠি বিলি” কবিতার উপযোগী পাঠকগোষ্ঠী কারা?', 'Who is an especially suitable audience for “Delivering Letters”?', [['শিশু ও কিশোর পাঠক', 'Children and young readers'], ['শুধু জ্যোতির্বিদ', 'Astronomers only'], ['শুধু আইনজীবী', 'Lawyers only'], ['শুধু ইতিহাস গবেষক', 'History researchers only']], 0],
        ],
        16 => [
            ['“বাঁচতে দাও” কবিতার কবি কে?', 'Who wrote the poem “Let Us Live”?', [['শামসুর রাহমান', 'Shamsur Rahman'], ['আল মাহমুদ', 'Al Mahmud'], ['কামিনী রায়', 'Kamini Roy'], ['সৈয়দ মুজতবা আলী', 'Syed Mujtaba Ali']], 0],
            ['কবিতায় বাগানে কী ফুটতে দেখা যায়?', 'What is shown blooming in the garden?', [['গোলাপ', 'Roses'], ['পদ্ম', 'Lotuses'], ['শাপলা', 'Water lilies'], ['সূর্যমুখী', 'Sunflowers']], 0],
            ['কবিতায় রঙিন ঘুড়ির পেছনে কে ছোটে?', 'Who runs after the colorful kite in the poem?', [['একটি বালক', 'A boy'], ['একজন সৈনিক', 'A soldier'], ['একজন রাজা', 'A king'], ['একজন মাঝি', 'A boatman']], 0],
            ['কবিতায় শিশুরা কী করতে চায়?', 'What do the children want to do in the poem?', [['খেলতে, আঁকতে ও নাচতে', 'Play, draw, and dance'], ['শুধু ঘরে বসে থাকতে', 'Only sit indoors'], ['কাজ ছেড়ে পালাতে', 'Run away from work'], ['বই ছিঁড়তে', 'Tear books']], 0],
            ['“বাঁচতে দাও” শিরোনামে কোন আকাঙ্ক্ষা প্রকাশ পায়?', 'What wish is expressed by the title “Let Us Live”?', [['শিশুর স্বাভাবিক বিকাশ ও স্বাধীনতার সুযোগ', 'A chance for children’s natural growth and freedom'], ['শিশুদের সব আনন্দ বন্ধ করা', 'Ending all children’s joy'], ['প্রকৃতিকে দূরে সরানো', 'Keeping nature away'], ['সব খেলাধুলা নিষিদ্ধ করা', 'Banning all play']], 0],
            ['কবিতায় ফুল, ঘুড়ি ও শিশুর ছবি কী তৈরি করে?', 'What do the images of flowers, kites, and children create?', [['জীবন্ত ও আনন্দময় পরিবেশ', 'A lively and joyful setting'], ['যুদ্ধের ভয়াবহ দৃশ্য', 'A horrific scene of war'], ['শীতের নির্জনতা', 'Winter solitude'], ['কারখানার ব্যস্ততা', 'Factory bustle']], 0],
            ['কবিতার বক্তব্য কোন অধিকারের সঙ্গে সম্পর্কিত?', 'Which right is related to the poem’s message?', [['শিশুর খেলা ও সৃজনশীলতার অধিকার', 'Children’s right to play and create'], ['শিশুর বিশ্রাম কেড়ে নেওয়া', 'Taking away children’s rest'], ['প্রকৃতি ধ্বংসের অধিকার', 'The right to destroy nature'], ['অন্যকে চুপ করানোর অধিকার', 'The right to silence others']], 0],
            ['কবিতায় প্রকৃতির সঙ্গে শিশুর সম্পর্ক কেমন?', 'What is the child’s relationship with nature in the poem?', [['খেলাধুলা ও সৃষ্টির মাধ্যমে ঘনিষ্ঠ', 'Close through play and creativity'], ['সম্পূর্ণ বিচ্ছিন্ন', 'Completely separate'], ['শত্রুতাপূর্ণ', 'Hostile'], ['ভীতিকর', 'Frightening']], 0],
            ['শামসুর রাহমান কোন পরিচয়ে এখানে উপস্থিত?', 'In what role does Shamsur Rahman appear here?', [['কবিতার কবি', 'The poet'], ['গল্পের চরিত্র', 'A story character'], ['চিত্রশিল্পী', 'A painter'], ['ইতিহাসের শাসক', 'A historical ruler']], 0],
            ['কবিতাটি বড়দের কোন দায়িত্ব স্মরণ করায়?', 'What responsibility does the poem remind adults of?', [['শিশুর বেড়ে ওঠার অনুকূল পরিবেশ দেওয়া', 'Providing an environment where children can grow'], ['শিশুর কৌতূহল দমন করা', 'Suppressing children’s curiosity'], ['খেলার মাঠ বন্ধ করা', 'Closing playgrounds'], ['শিশুকে প্রকৃতি থেকে দূরে রাখা', 'Keeping children away from nature']], 0],
        ],
        17 => [
            ['“পাখির কাছে ফুলের কাছে” কবিতার কবি কে?', 'Who wrote the poem “To the Birds, To the Flowers”?', [['আল মাহমুদ', 'Al Mahmud'], ['জসীমউদ্দীন', 'Jasimuddin'], ['রবীন্দ্রনাথ ঠাকুর', 'Rabindranath Tagore'], ['সত্যেন্দ্রনাথ দত্ত', 'Satyendranath Dutta']], 0],
            ['কবিতার শিরোনামে কার কাছে মনের কথা বলার ইঙ্গিত আছে?', 'To whom does the title suggest speaking one’s thoughts?', [['পাখি ও ফুলের কাছে', 'To birds and flowers'], ['রাজা ও সৈন্যদের কাছে', 'To kings and soldiers'], ['নদী ও পাহাড়ের কাছে', 'To rivers and mountains'], ['শুধু শহরের মানুষের কাছে', 'Only to city people']], 0],
            ['কবিতার প্রকৃতিচিত্রে কোন পরিবেশ পাশাপাশি আসে?', 'Which settings appear side by side in the poem’s nature imagery?', [['শহর ও প্রকৃতির দৃশ্য', 'City and natural scenes'], ['মরুভূমি ও বরফক্ষেত্র', 'Desert and ice fields'], ['কারখানা ও মহাকাশ', 'Factories and outer space'], ['রাজপ্রাসাদ ও যুদ্ধক্ষেত্র', 'Palaces and battlefields']], 0],
            ['পাখি ও ফুলের সঙ্গে কথা বলার কল্পনা কী প্রকাশ করে?', 'What does the imagined conversation with birds and flowers express?', [['প্রকৃতির সঙ্গে অন্তরঙ্গতা', 'Intimacy with nature'], ['প্রকৃতির প্রতি বিরক্তি', 'Annoyance with nature'], ['শহর ছেড়ে যাওয়ার ভয়', 'Fear of leaving the city'], ['ইতিহাস ভুলে যাওয়া', 'Forgetting history']], 0],
            ['কবিতায় শহরের পরিবেশকে কীভাবে অনুভব করা হয়?', 'How is the city’s setting experienced in the poem?', [['কখনো ক্লান্ত ও ঝিমধরা', 'At times weary and still'], ['সব সময় বরফঢাকা', 'Always covered in snow'], ['সব সময় নির্জন মরুভূমি', 'Always a deserted desert'], ['কেবল আনন্দময় গ্রাম', 'Only a joyful village']], 0],
            ['প্রকৃতির কোন উপাদান কবিতায় বিশেষভাবে উপস্থিত?', 'Which elements of nature are especially present in the poem?', [['পাখি ও ফুল', 'Birds and flowers'], ['শুধু আগ্নেয়গিরি', 'Only volcanoes'], ['শুধু বরফ ও হিমবাহ', 'Only ice and glaciers'], ['শুধু ধাতব যন্ত্র', 'Only metal machines']], 0],
            ['কবিতার ভাষা প্রকৃতিকে কীভাবে কাছে আনে?', 'How does the poem’s language bring nature close?', [['প্রকৃতির সঙ্গে ব্যক্তিগত আলাপের অনুভূতি দিয়ে', 'By suggesting a personal conversation with nature'], ['প্রকৃতিকে সম্পূর্ণ নীরব করে', 'By making nature completely silent'], ['শুধু বৈজ্ঞানিক তালিকা দিয়ে', 'Only through scientific lists'], ['প্রকৃতিকে অদৃশ্য বলে', 'By saying nature is invisible']], 0],
            ['প্রকৃতির প্রতি মমতা কোন আচরণে প্রকাশ পায়?', 'What action expresses care for nature?', [['পাখি ও গাছপালাকে সুরক্ষা দেওয়া', 'Protecting birds and plants'], ['ফুল ছিঁড়ে ফেলা', 'Destroying flowers'], ['পাখির বাসা ভাঙা', 'Breaking birds’ nests'], ['গাছ কেটে ফেলা', 'Cutting down trees']], 0],
            ['আল মাহমুদ কোন সাহিত্যরূপে এখানে পরিচিত?', 'In what literary form is Al Mahmud represented here?', [['কবি', 'A poet'], ['ঐতিহাসিক', 'A historian'], ['বিজ্ঞানী', 'A scientist'], ['চিকিৎসক', 'A physician']], 0],
            ['কবিতাটির সঙ্গে কোন ভাবটি সবচেয়ে বেশি সামঞ্জস্যপূর্ণ?', 'Which idea best fits the poem?', [['প্রকৃতি মানুষের অনুভূতির সঙ্গী হতে পারে', 'Nature can accompany human feelings'], ['প্রকৃতি মানুষের জীবনে অপ্রয়োজনীয়', 'Nature is unnecessary to human life'], ['শহরে কোনো প্রকৃতি নেই', 'There is no nature in cities'], ['পাখি ও ফুলের কোনো সৌন্দর্য নেই', 'Birds and flowers have no beauty']], 0],
        ],
        18 => [
            ['“ফাগুন মাস” কবিতার কবি কে?', 'Who wrote the poem “The Month of Falgun”?', [['হুমায়ুন আজাদ', 'Humayun Azad'], ['শামসুর রাহমান', 'Shamsur Rahman'], ['কাজী নজরুল ইসলাম', 'Kazi Nazrul Islam'], ['আল মাহমুদ', 'Al Mahmud']], 0],
            ['ফাগুন বাংলা বছরের কোন ঋতুর মাস?', 'Falgun belongs to which season in the Bengali calendar?', [['বসন্ত', 'Spring'], ['বর্ষা', 'Monsoon'], ['শীত', 'Winter'], ['গ্রীষ্ম', 'Summer']], 0],
            ['কবিতায় ফাগুনে কোন প্রাকৃতিক পরিবর্তনের ছবি আছে?', 'What natural change is pictured during Falgun?', [['ঘাস ও ফুলের নতুন বিকাশ', 'New growth of grass and flowers'], ['চারদিকে তুষার জমা', 'Snow piling up everywhere'], ['নদী শুকিয়ে যাওয়া', 'Rivers drying up'], ['পাতা সব সময় ঝরে পড়া', 'Leaves falling constantly']], 0],
            ['ফাগুনের প্রকৃতির বর্ণনা কবিতায় কী অনুভূতি তৈরি করে?', 'What feeling do the descriptions of Falgun’s nature create?', [['নবজাগরণ ও প্রাণচাঞ্চল্য', 'Renewal and liveliness'], ['শুধু ভয়', 'Fear alone'], ['নিরাশা ও স্থবিরতা', 'Despair and stagnation'], ['শীতল একঘেয়েমি', 'Cold monotony']], 0],
            ['কবিতায় অতীতের কোন স্মৃতি ফিরে আসে?', 'What memory of the past returns in the poem?', [['ভাষার জন্য জীবন দেওয়া কিশোরদের স্মৃতি', 'The memory of young people who gave their lives for language'], ['একটি রাজ্যাভিষেক', 'A coronation'], ['একটি সমুদ্রযাত্রা', 'A sea voyage'], ['একটি ফসল কাটার উৎসব', 'A harvest celebration']], 0],
            ['ফাগুনের আনন্দের সঙ্গে কোন অনুভূতিও মিশে আছে?', 'Which feeling is mixed with the joy of Falgun?', [['ভাষা-শহিদদের স্মরণ', 'Remembrance of the language martyrs'], ['পরাজয়ের উল্লাস', 'Celebration of defeat'], ['অন্য দেশের প্রতি ঈর্ষা', 'Jealousy of another country'], ['শীতের ভয়', 'Fear of winter']], 0],
            ['কবিতায় প্রকৃতি ও ইতিহাসের সম্পর্ক কীভাবে ধরা পড়ে?', 'How are nature and history connected in the poem?', [['ঋতুর সৌন্দর্য স্মৃতিকে জাগিয়ে তোলে', 'The season’s beauty awakens memory'], ['ইতিহাস প্রকৃতিকে মুছে দেয়', 'History erases nature'], ['ঋতু বদলালে অতীত হারিয়ে যায়', 'The past vanishes when seasons change'], ['প্রকৃতির সঙ্গে মানুষের কোনো সম্পর্ক নেই', 'People have no relationship with nature']], 0],
            ['কবিতাটি পাঠককে কোন বিষয় মনে রাখতে বলে?', 'What does the poem ask readers to remember?', [['ভাষা ও আত্মত্যাগের ইতিহাস', 'The history of language and sacrifice'], ['শুধু ঋতুর নাম', 'Only the names of seasons'], ['বিদেশি রাজাদের তালিকা', 'A list of foreign kings'], ['খেলার নিয়ম', 'The rules of a game']], 0],
            ['হুমায়ুন আজাদ কোন পরিচয়ে এখানে উপস্থিত?', 'In what role does Humayun Azad appear here?', [['কবিতার রচয়িতা', 'The author of the poem'], ['লোকশিল্পী', 'A folk artist'], ['ভ্রমণকারী', 'A traveler'], ['চিকিৎসক', 'A physician']], 0],
            ['“ফাগুন মাস” কবিতার মূল ভাব কোনটি?', 'Which idea best captures the main theme of “The Month of Falgun”?', [['বসন্তের নবীনতা ও ভাষা-আন্দোলনের স্মৃতি', 'Spring’s renewal and the memory of the Language Movement'], ['শুধু শীতের কষ্ট', 'Only the hardship of winter'], ['মরুভূমির জীবন', 'Life in a desert'], ['আধুনিক যন্ত্রের আবিষ্কার', 'The invention of modern machines']], 0],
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
                $subjectName = $medium === 'bangla' ? 'বাংলা' : 'Bangla';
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
                        $rotation = ($chapterIndex * count(self::QUESTIONS[$chapterIndex + 1]) + $questionIndex) % count($options);
                        $options = array_merge(array_slice($options, $rotation), array_slice($options, 0, $rotation));
                        $correctIndex = ($correctIndex - $rotation + count($options)) % count($options);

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
                        $questionVersionId = DB::table('question_versions')->insertGetId([
                            'question_id' => $questionId,
                            'version_number' => 1,
                            'status' => 'published',
                            'stem' => $localizedStem,
                            'textbook_ref' => 'NCTB 2026 Class 6 Charupath, Lesson '.($chapterIndex + 1).' (original question)',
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
