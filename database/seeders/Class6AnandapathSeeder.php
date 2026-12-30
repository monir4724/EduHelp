<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Class6AnandapathSeeder extends Seeder
{
    private const CHAPTERS = [
        ['সাত ভাই চম্পা', 'Seven Brothers Champa'],
        ['আলাউদ্দিনের চেরাগ', 'Aladdin’s Lamp'],
        ['আষাঢ়ের এক রাতে', 'One Night in Ashar'],
        ['মামার বিয়ের বরযাত্রী', 'Uncle’s Wedding Procession'],
        ['আদুভাই', 'Adu Bhai'],
        ['মারমা রূপকথা: হলুদ টিয়া সাদা টিয়া', 'Marma Folk Tale: Yellow Parrot, White Parrot'],
        ['একটি সুখী গাছের গল্প', 'A Story of a Happy Tree'],
        ['অতিথি', 'The Guest'],
        ['নাটিকা: অমল ও দইওয়ালা', 'Play: Amal and the Dairyman'],
        ['ভ্রমণ-কাহিনি: বিলাতের প্রকৃতি', 'Travelogue: Nature in Britain'],
    ];

    /**
     * Each item contains Bangla/English stems, paired localized options, and the zero-based answer index.
     *
     * @var array<int, array<int, array{string, string, array<int, array{string, string}>, int}>>
     */
    private const QUESTIONS = [
        1 => [
            ['“সাত ভাই চম্পা” গল্পে ছোটো রানির কয়টি ছেলে ছিল?', 'How many sons did the younger queen have in “Seven Brothers Champa”?', [['সাতটি', 'Seven'], ['পাঁচটি', 'Five'], ['তিনটি', 'Three'], ['নয়টি', 'Nine']], 0],
            ['ছোটো রানির মেয়ের নাম কী?', 'What is the younger queen’s daughter called?', [['পারুল', 'Parul'], ['চম্পা', 'Champa'], ['মালতী', 'Malati'], ['কমলা', 'Kamala']], 0],
            ['সাত ভাই কীসে পরিণত হয়েছিল?', 'What did the seven brothers turn into?', [['চাঁপা ফুলগাছ', 'Champa flower trees'], ['আমগাছ', 'Mango trees'], ['শালিক পাখি', 'Mynah birds'], ['সোনার পাথর', 'Golden stones']], 0],
            ['পারুল কীসে পরিণত হয়েছিল?', 'What did Parul turn into?', [['পারুল ফুল', 'A Parul flower'], ['চাঁপা ফুল', 'A Champa flower'], ['প্রজাপতি', 'A butterfly'], ['নদী', 'A river']], 0],
            ['মালি ফুল তুলতে গিয়ে কী শুনেছিল?', 'What did the gardener hear while gathering flowers?', [['সাত ভাই চম্পাকে জাগানোর গান', 'A song calling the seven Champa brothers to wake'], ['রাজার যুদ্ধের ঘোষণা', 'The king’s announcement of war'], ['পাখিদের ডাক', 'Birds calling for food'], ['বৃষ্টির শব্দ', 'The sound of rain']], 0],
            ['বড়ো রানিরা ছোটো রানির সন্তানদের প্রতি কেমন আচরণ করেছিল?', 'How did the elder queens treat the younger queen’s children?', [['ঈর্ষা করে তাদের সরিয়ে দিয়েছিল', 'They grew jealous and had them cast away'], ['তাদের রাজা বানিয়েছিল', 'They made them kings'], ['তাদের বিদ্যালয়ে পাঠিয়েছিল', 'They sent them to school'], ['তাদের বাগান উপহার দিয়েছিল', 'They gave them a garden']], 0],
            ['গল্পে ছোটো রানির সন্তানদের কোন ফুলের সঙ্গে যুক্ত করা হয়েছে?', 'Which flowers are associated with the younger queen’s children?', [['চাঁপা ও পারুল', 'Champa and Parul'], ['শাপলা ও পদ্ম', 'Water lilies and lotuses'], ['গোলাপ ও জবা', 'Roses and hibiscus'], ['সূর্যমুখী ও গাঁদা', 'Sunflowers and marigolds']], 0],
            ['ভাইদের পরিচয় ফিরে পাওয়ার সূত্র কে প্রথম জানতে পারে?', 'Who first discovers the clue to the brothers’ identity?', [['ফুল তুলতে আসা মালি', 'The gardener who comes to gather flowers'], ['রাজ্যের সেনাপতি', 'The kingdom’s general'], ['একজন জেলে', 'A fisherman'], ['রাজ্যের চিকিৎসক', 'The royal physician']], 0],
            ['রাজা শেষ পর্যন্ত কী করেন?', 'What does the king finally do?', [['সন্তানদের রাজপ্রাসাদে ফিরিয়ে নেন', 'He brings the children back to the palace'], ['তাদের রাজ্যছাড়া করেন', 'He banishes them from the kingdom'], ['বাগানটি বিক্রি করেন', 'He sells the garden'], ['মালিকে শাস্তি দেন', 'He punishes the gardener']], 0],
            ['গল্পটির একটি মূল শিক্ষা কী?', 'What is one central lesson of the story?', [['হিংসা ও মিথ্যা শেষ পর্যন্ত প্রকাশ পায়', 'Jealousy and lies are eventually exposed'], ['সম্পদই সব সমস্যার সমাধান', 'Wealth solves every problem'], ['ক্ষমতাই ন্যায়ের মাপকাঠি', 'Power is the measure of justice'], ['প্রকৃতিকে অবহেলা করা উচিত', 'Nature should be ignored']], 0],
        ],
        2 => [
            ['“আলাউদ্দিনের চেরাগ” গল্পের নিশিনাথবাবু পেশায় কী ছিলেন?', 'What was Nishinath Babu’s profession in “Aladdin’s Lamp”?', [['অবসরপ্রাপ্ত স্কুলশিক্ষক', 'A retired schoolteacher'], ['জেলে', 'A fisherman'], ['রাজা', 'A king'], ['ব্যবসায়ী', 'A merchant']], 0],
            ['নিশিনাথবাবু কার সঙ্গে থাকতেন?', 'With whom did Nishinath Babu live?', [['একা', 'Alone'], ['সাত ভাইয়ের সঙ্গে', 'With seven brothers'], ['একদল ছাত্রের সঙ্গে', 'With a group of students'], ['রাজার সঙ্গে', 'With the king']], 0],
            ['নিশিনাথবাবু কোথায় পুরোনো চেরাগটি খুঁজে পান?', 'Where does Nishinath Babu find the old lamp?', [['বাড়ির জঞ্জাল রাখা জায়গায়', 'Among the junk kept at home'], ['বিদ্যালয়ের শ্রেণিকক্ষে', 'In a school classroom'], ['নদীর মাঝখানে', 'In the middle of a river'], ['রাজার বাগানে', 'In the king’s garden']], 0],
            ['চেরাগের দৈত্য দেখা দেয় কখন?', 'When does the genie of the lamp appear?', [['চেরাগ ঘষার পর', 'After the lamp is rubbed'], ['চেরাগ ভাঙার আগে', 'Before the lamp is broken'], ['বৃষ্টি থামার পর', 'After the rain stops'], ['নিশিনাথবাবু ঘুমানোর আগে', 'Before Nishinath Babu falls asleep']], 0],
            ['দৈত্য নিশিনাথবাবুকে কী করতে বলে?', 'What does the genie ask Nishinath Babu to do?', [['নিজের ইচ্ছা জানাতে', 'Tell him what he wishes for'], ['রাজাকে খুঁজে আনতে', 'Bring the king'], ['চেরাগটি বিক্রি করতে', 'Sell the lamp'], ['বিদ্যালয়ে ফিরে যেতে', 'Return to school']], 0],
            ['দৈত্যের প্রস্তাবে নিশিনাথবাবুর প্রতিক্রিয়া কী?', 'How does Nishinath Babu respond to the genie’s offer?', [['তিনি বলেন, তাঁর কোনো জিনিসের প্রয়োজন নেই', 'He says he does not need anything'], ['তিনি সোনার প্রাসাদ চান', 'He asks for a palace of gold'], ['তিনি রাজা হতে চান', 'He asks to become king'], ['তিনি চেরাগটি ভেঙে ফেলেন', 'He breaks the lamp']], 0],
            ['নিশিনাথবাবুর দৃষ্টিশক্তি কেমন ছিল?', 'What was Nishinath Babu’s eyesight like?', [['কম দেখতেন', 'He had poor eyesight'], ['অসাধারণ তীক্ষ্ণ ছিল', 'It was exceptionally sharp'], ['তিনি জন্মান্ধ ছিলেন', 'He had been blind from birth'], ['তিনি রং চিনতে পারতেন না', 'He could not distinguish colors']], 0],
            ['নিশিনাথবাবুকে সাহায্য করা চাঁদা কে ছিলেন?', 'Who was Chanda, who helped Nishinath Babu?', [['তাঁর প্রাক্তন সহকর্মী', 'His former colleague'], ['তাঁর রাজকন্যা', 'His princess'], ['একজন জাদুকর', 'A magician'], ['একজন অপরিচিত রাজা', 'An unknown king']], 0],
            ['নিশিনাথবাবুর চরিত্রে কোন গুণটি বিশেষভাবে প্রকাশ পায়?', 'Which quality is especially shown in Nishinath Babu’s character?', [['নির্লোভ ও মানবিক মন', 'A selfless and humane nature'], ['অন্যের সম্পদ দখলের ইচ্ছা', 'A desire to seize others’ wealth'], ['ক্ষমতার প্রতি লোভ', 'Greed for power'], ['প্রতিশোধপরায়ণতা', 'A desire for revenge']], 0],
            ['গল্পে জাদুর চেরাগের কাহিনি কীভাবে ব্যবহৃত হয়েছে?', 'How is the magic-lamp tale used in the story?', [['আধুনিক জীবনের সঙ্গে রূপকথার মজার মিল ঘটাতে', 'To humorously connect a folk tale with modern life'], ['ইতিহাসের যুদ্ধ বর্ণনা করতে', 'To describe a historical war'], ['গণিতের নিয়ম শেখাতে', 'To teach mathematical rules'], ['ভ্রমণপথের মানচিত্র দিতে', 'To provide a travel map']], 0],
        ],
        3 => [
            ['“আষাঢ়ের এক রাতে” গল্পে সাজেদের বিশেষ নেশা কী?', 'What is Sajed especially fond of in “One Night in Ashar”?', [['মাছ ধরা', 'Fishing'], ['ঘুড়ি ওড়ানো', 'Flying kites'], ['নৌকা বানানো', 'Building boats'], ['গান শেখা', 'Learning songs']], 0],
            ['সাজেদ কাদের সঙ্গে মাছ ধরার পরিকল্পনা করেছিল?', 'Whom did Sajed plan to go fishing with?', [['বিপুল ও বায়েজিদকে', 'Bipul and Bayezid'], ['নিশিনাথবাবু ও চাঁদাকে', 'Nishinath Babu and Chanda'], ['অমল ও দইওয়ালাকে', 'Amal and the dairyman'], ['রাজা ও মালিকে', 'The king and the gardener']], 0],
            ['গল্পের ঘটনাগুলো কোন ঋতুমাসের রাতে ঘটে?', 'During which monsoon month does the story take place?', [['আষাঢ়', 'Ashar'], ['চৈত্র', 'Chaitra'], ['কার্তিক', 'Kartik'], ['মাঘ', 'Magh']], 0],
            ['মৌরিবিলে যাওয়ার জন্য তারা কী ব্যবহার করেছিল?', 'What did they use to travel to the marsh?', [['একটি নৌকা', 'A boat'], ['একটি ট্রেন', 'A train'], ['একটি গরুর গাড়ি', 'A bullock cart'], ['একটি পালকি', 'A palanquin']], 0],
            ['নৌকার মধ্যে লুকিয়ে থাকা ছোটো ছেলেটি কে?', 'Who is the younger boy hiding in the boat?', [['আবু', 'Abu'], ['সাজেদ', 'Sajed'], ['বায়েজিদ', 'Bayezid'], ['বিপুল', 'Bipul']], 0],
            ['আবু গোপনে নৌকায় উঠেছিল কেন?', 'Why had Abu secretly climbed into the boat?', [['ভাইদের সঙ্গে মাছ ধরতে যেতে', 'To go fishing with his brother and friends'], ['ট্রেনে চড়তে', 'To ride a train'], ['বাজারে যেতে', 'To go to the market'], ['বাড়ি ফিরতে', 'To return home']], 0],
            ['রাতে আবহাওয়া কেমন হয়ে উঠেছিল?', 'How did the weather change during the night?', [['বৃষ্টি ও ঝড় শুরু হয়েছিল', 'Rain and a storm began'], ['তুষার পড়েছিল', 'Snow began to fall'], ['প্রচণ্ড গরম পড়েছিল', 'A severe heatwave began'], ['আকাশ একেবারে মেঘহীন ছিল', 'The sky stayed completely clear']], 0],
            ['গল্পে মাছ ধরার জন্য কোন জলাভূমির কথা এসেছে?', 'Which wetland is mentioned as the fishing destination?', [['মৌরিবিল', 'Mouribil'], ['পদ্মাবিল', 'Padmabil'], ['চাঁদপুরবিল', 'Chandpur Bil'], ['শাপলাবিল', 'Shapla Bil']], 0],
            ['গল্পের রাতের পরিবেশে কোন বস্তুটি আলোর কাজে ব্যবহৃত হয়?', 'Which object provides light in the night-time scene?', [['কেরোসিনের বাতি', 'A kerosene lamp'], ['মোমবাতির ঝাড়', 'A candle chandelier'], ['বৈদ্যুতিক টর্চ', 'An electric torch'], ['আগুনের মশাল', 'A burning torch']], 0],
            ['“আষাঢ়ের এক রাতে” গল্পের আবহ কোন বিষয়কে জীবন্ত করে?', 'What does the atmosphere of “One Night in Ashar” bring to life?', [['বর্ষার রাতে মাছ ধরার অভিজ্ঞতা', 'A fishing adventure on a rainy monsoon night'], ['শীতের সকালে পাহাড় ভ্রমণ', 'A mountain trip on a winter morning'], ['শহরের বাজারের ব্যস্ততা', 'The bustle of a city market'], ['রাজপ্রাসাদের উৎসব', 'A festival at the royal palace']], 0],
        ],
        4 => [
            ['“মামার বিয়ের বরযাত্রী” গল্পে লেখক কার সঙ্গে বিয়েবাড়ি যাচ্ছিলেন?', 'Whom was the narrator accompanying to the wedding in “Uncle’s Wedding Procession”?', [['তাঁর মামার সঙ্গে', 'His uncle'], ['তাঁর শিক্ষকের সঙ্গে', 'His teacher'], ['রাজার সঙ্গে', 'The king'], ['একজন জেলের সঙ্গে', 'A fisherman']], 0],
            ['বরযাত্রী বলতে কাদের বোঝায়?', 'Who are meant by the term “borjatri”?', [['বরের সঙ্গে বিয়েতে যাওয়া সঙ্গীরা', 'The people accompanying the groom to a wedding'], ['কনের বিদ্যালয়ের বন্ধুরা', 'The bride’s school friends'], ['বিয়ের রান্নার লোকেরা', 'The wedding cooks'], ['রেলস্টেশনের কর্মীরা', 'The railway-station staff']], 0],
            ['গল্পে বিয়েবাড়ি যাওয়ার জন্য কোন যানবাহন নিয়ে গোলমাল হয়?', 'Which means of transport causes trouble on the way to the wedding?', [['ট্রেন', 'A train'], ['জাহাজ', 'A ship'], ['বিমান', 'An airplane'], ['সাইকেল', 'A bicycle']], 0],
            ['যাত্রার শেষে কোন ভুলটি বিয়ের দিনের হাস্যকর বিপত্তি তৈরি করে?', 'Which mistake creates a comic mishap on the wedding day?', [['স্টেশন ও ট্রেনের নামের গণ্ডগোলে ভুল জায়গায় নেমে যাওয়া', 'Getting off at the wrong place after confusing station and train names'], ['বিয়ের বাড়ি ভুলে যাওয়া', 'Forgetting the wedding house'], ['নৌকার পথ হারানো', 'Losing the boat route'], ['পরীক্ষার তারিখ ভুলে যাওয়া', 'Forgetting the examination date']], 0],
            ['গল্পটির ঘটনাগুলো প্রধানত কোন উপলক্ষকে ঘিরে?', 'Which occasion is at the center of the story?', [['মামার বিয়ে', 'The narrator’s uncle’s wedding'], ['বিদ্যালয়ের বার্ষিক পরীক্ষা', 'The school’s annual examination'], ['রাজ্যের উৎসব', 'A kingdom’s festival'], ['নৌকাবাইচ', 'A boat race']], 0],
            ['মামার বিয়েতে যাওয়ার পরিকল্পনা শুনে লেখক কেন লাফিয়ে উঠেছিলেন?', 'Why does the narrator jump up after hearing the plan to attend his uncle’s wedding?', [['বিয়ের আনন্দে ট্রেনে যাওয়ার সুযোগ পেয়ে', 'With excitement at the chance to travel by train to the wedding'], ['পরীক্ষায় ফেল করার ভয়ে', 'Because he fears failing his exam'], ['নৌকায় মাছ ধরতে যাওয়ার জন্য', 'Because he is going fishing by boat'], ['রাজা তাকে ডাকায়', 'Because the king has summoned him']], 0],
            ['বিয়ের যাত্রার ঘটনাগুলো কী ধরনের কৌতুক তৈরি করে?', 'What kind of humor do the wedding-trip events create?', [['যাত্রাপথের অপ্রত্যাশিত বিপত্তি', 'Unexpected mishaps during the journey'], ['ভূতের ভয়', 'Fear of ghosts'], ['যুদ্ধের উত্তেজনা', 'The tension of a war'], ['পরীক্ষার ফল', 'An examination result']], 0],
            ['গল্পের বর্ণনাকারী কোন ভঙ্গিতে ঘটনাগুলো বলেন?', 'In what manner does the narrator tell the events?', [['হাস্যরসাত্মক ভঙ্গিতে', 'In a humorous manner'], ['বৈজ্ঞানিক প্রতিবেদন হিসেবে', 'As a scientific report'], ['রাজকীয় ফরমান হিসেবে', 'As a royal decree'], ['সংবাদপত্রের বিজ্ঞাপন হিসেবে', 'As a newspaper advertisement']], 0],
            ['গল্পে মামার বিয়েতে যাওয়া দলকে কী বলা হয়?', 'What is the group going to the uncle’s wedding called?', [['বরযাত্রী', 'The groom’s party'], ['শ্রোতাদল', 'An audience'], ['জেলেদল', 'A fishing crew'], ['পর্যটকদল', 'A group of tourists']], 0],
            ['পাঠটি পড়ে কোন দিকটি সবচেয়ে স্পষ্ট হয়?', 'What is most clearly conveyed by the selection?', [['ছোটখাটো যাত্রাবিপত্তিও হাসির গল্প হয়ে উঠতে পারে', 'Small travel mishaps can become a humorous story'], ['সব ভ্রমণেই বিপদ ঘটে', 'Every journey ends in danger'], ['বিয়েতে যাওয়া উচিত নয়', 'People should not attend weddings'], ['ট্রেন কখনো সময়মতো চলে না', 'Trains are never on time']], 0],
        ],
        5 => [
            ['আদুভাই কোন শ্রেণিতে পড়তেন?', 'Which class did Adu Bhai study in?', [['সপ্তম শ্রেণিতে', 'Class Seven'], ['ষষ্ঠ শ্রেণিতে', 'Class Six'], ['অষ্টম শ্রেণিতে', 'Class Eight'], ['দশম শ্রেণিতে', 'Class Ten']], 0],
            ['আদুভাইয়ের বয়সের তুলনায় কোন বিষয়টি অস্বাভাবিক ছিল?', 'What was unusual about Adu Bhai’s age compared with his class?', [['তিনি একই শ্রেণিতে অনেক বছর ছিলেন', 'He had remained in the same class for many years'], ['তিনি সবচেয়ে ছোট ছাত্র ছিলেন', 'He was the youngest student'], ['তিনি বিদ্যালয়ের প্রধান শিক্ষক ছিলেন', 'He was the headteacher'], ['তিনি কখনো বিদ্যালয়ে যাননি', 'He had never attended school']], 0],
            ['আদুভাই কেন প্রমোশন পেতেন না?', 'Why did Adu Bhai not get promoted?', [['পরীক্ষায় পাস করতে পারতেন না', 'He could not pass the examinations'], ['তিনি বিদ্যালয়ে অনুপস্থিত থাকতেন', 'He was absent from school'], ['তিনি পড়তে জানতেন না', 'He could not read'], ['তিনি অন্য বিদ্যালয়ে পড়তেন', 'He studied at another school']], 0],
            ['পরীক্ষার খাতায় আদুভাই কী করতেন?', 'What did Adu Bhai do in his examination scripts?', [['নিজের মতো উত্তর লিখে প্রশ্নও জুড়ে দিতেন', 'He wrote his own answers and even added questions'], ['সব উত্তর ফাঁকা রাখতেন', 'He left every answer blank'], ['শুধু নাম লিখতেন', 'He wrote only his name'], ['অন্যের খাতা নকল করতেন', 'He copied another student’s paper']], 0],
            ['আদুভাইয়ের সহপাঠীদের অনেকে পরে কী হয়েছিলেন?', 'What did many of Adu Bhai’s classmates become later?', [['বিদ্যালয়ের শিক্ষক', 'Schoolteachers'], ['রাজ্যের রাজা', 'Kings'], ['নৌকার মাঝি', 'Boatmen'], ['চিকিৎসক', 'Doctors']], 0],
            ['আদুভাইয়ের কোন আচরণে তাঁর সহপাঠীরা তাঁকে পছন্দ করত?', 'Which trait helped make Adu Bhai popular with his classmates?', [['নিয়মিত উপস্থিতি ও ভালো ব্যবহার', 'Regular attendance and kind behavior'], ['অন্যকে ভয় দেখানো', 'Intimidating others'], ['পরীক্ষায় নকল করা', 'Cheating in exams'], ['খেলাধুলা বন্ধ করা', 'Stopping others from playing']], 0],
            ['আদুভাইয়ের জীবনকাহিনি কোন ধরনের রস সৃষ্টি করে?', 'What kind of humor does Adu Bhai’s story create?', [['পরিস্থিতিনির্ভর কৌতুক', 'Situational humor'], ['ভৌতিক আতঙ্ক', 'Horror'], ['রোমাঞ্চকর যুদ্ধ', 'War adventure'], ['শোকগাথা', 'A tragedy']], 0],
            ['গল্পে প্রমোশন বলতে কী বোঝানো হয়েছে?', 'What does “promotion” mean in the story?', [['এক শ্রেণি থেকে পরের শ্রেণিতে ওঠা', 'Moving from one class to the next'], ['বিদ্যালয় বদলানো', 'Changing schools'], ['পুরস্কার পাওয়া', 'Receiving a prize'], ['চাকরি ছেড়ে দেওয়া', 'Leaving a job']], 0],
            ['আদুভাইয়ের গল্প কোন ধারণাটি তুলে ধরে?', 'Which idea is highlighted by Adu Bhai’s story?', [['বয়স বাড়লেই পড়াশোনায় উন্নতি হয় না', 'Growing older alone does not ensure academic progress'], ['সব ছাত্র একইভাবে শেখে', 'All students learn in the same way'], ['শিক্ষকের দরকার হয় না', 'Teachers are unnecessary'], ['পরীক্ষা কখনো গুরুত্বপূর্ণ নয়', 'Examinations are never important']], 0],
            ['গল্পটির হাস্যরসের প্রধান উৎস কী?', 'What is the main source of humor in the story?', [['একই শ্রেণিতে দীর্ঘদিন থেকেও আদুভাইয়ের স্বভাব', 'Adu Bhai’s habits while remaining in one class for years'], ['একটি হারিয়ে যাওয়া নৌকা', 'A lost boat'], ['রাজার ছদ্মবেশ', 'The king’s disguise'], ['একটি জাদুর গাছ', 'A magic tree']], 0],
        ],
        6 => [
            ['“হলুদ টিয়া সাদা টিয়া” গল্পে মেয়েটির বাবা-মা তাকে কী কাজ দিয়েছিল?', 'What task did the girl’s parents give her in “Yellow Parrot, White Parrot”?', [['ধান শুকানোর সময় পাহারা দিতে', 'Guard the rice while it dried'], ['বাজার থেকে মাছ আনতে', 'Bring fish from the market'], ['রাজাকে চিঠি লিখতে', 'Write a letter to the king'], ['নৌকা চালাতে', 'Row a boat']], 0],
            ['ধানের ওপর কোন পাখিরা বসে তা খেয়ে ফেলেছিল?', 'Which birds landed on the rice and ate it?', [['হলুদ ও সাদা টিয়া', 'Yellow and white parrots'], ['শালিক ও কাক', 'Mynahs and crows'], ['হাঁস ও বক', 'Ducks and egrets'], ['ময়ূর ও ঘুঘু', 'Peacocks and doves']], 0],
            ['মেয়েটির বাবা-মা তাকে কেন বাড়ি থেকে তাড়িয়ে দেয়?', 'Why do the girl’s parents drive her away?', [['সে টিয়াদের ধান খাওয়া আটকাতে পারেনি', 'She could not stop the parrots from eating the rice'], ['সে ধান রোপণ করেনি', 'She refused to plant rice'], ['সে নৌকা হারিয়েছিল', 'She had lost a boat'], ['সে রাজার আদেশ অমান্য করেছিল', 'She disobeyed the king']], 0],
            ['পথে মেয়েটি কার কাছে টিয়াদের দেশের দিকনির্দেশ চায়?', 'Whom does the girl ask for directions to the parrots’ land?', [['রাখাল ও মেষপালকের কাছে', 'A cowherd and a shepherd'], ['রাজার কাছে', 'The king'], ['একজন জেলের কাছে', 'A fisherman'], ['বিদ্যালয়ের শিক্ষকের কাছে', 'A schoolteacher']], 0],
            ['মেয়েটি পথচারীদের সঙ্গে কেমন ব্যবহার করে?', 'How does the girl behave toward the people she meets?', [['বিনয়ের সঙ্গে অনুরোধ করে', 'She asks politely'], ['রাগ করে আদেশ দেয়', 'She angrily gives orders'], ['কারও সঙ্গে কথা বলে না', 'She speaks to no one'], ['তাদের কাছ থেকে জিনিস কেড়ে নেয়', 'She takes things from them']], 0],
            ['টিয়াদের রাজ্যে যাওয়ার পথে মেয়েটি কী চায়?', 'What does the girl ask for on her journey to the parrots’ land?', [['এক মুঠো ভাত ও এক অঞ্জলি পানি', 'A handful of rice and a palmful of water'], ['সোনার মুকুট ও ঘোড়া', 'A golden crown and a horse'], ['একটি নতুন বাড়ি', 'A new house'], ['রাজকীয় পোশাক', 'Royal clothes']], 0],
            ['গল্পের শেষে লোভী পরিবারের কী পরিণতি হয়?', 'What happens to the greedy family at the end of the tale?', [['তারা লোভের কারণে বিপদে পড়ে', 'Their greed brings them trouble'], ['তারা রাজা হয়ে যায়', 'They become rulers'], ['তারা টিয়াদের রাজা হয়', 'They become kings of the parrots'], ['তারা বিদ্যালয় খুলে', 'They open a school']], 0],
            ['গল্পে মেয়েটির কোন গুণটি তাকে সাহায্য করে?', 'Which quality helps the girl in the story?', [['বিনয় ও ধৈর্য', 'Humility and patience'], ['অহংকার ও রাগ', 'Pride and anger'], ['অলসতা', 'Laziness'], ['প্রতিশোধের ইচ্ছা', 'A desire for revenge']], 0],
            ['গল্পের শিরোনামে কোন দুটি রঙের টিয়ার কথা আছে?', 'Which two parrot colors appear in the title?', [['হলুদ ও সাদা', 'Yellow and white'], ['লাল ও নীল', 'Red and blue'], ['সবুজ ও কালো', 'Green and black'], ['ধূসর ও বাদামি', 'Gray and brown']], 0],
            ['রূপকথাটির প্রধান বক্তব্য কোনটি?', 'What is a central message of the folk tale?', [['লোভের পরিণতি ভালো হয় না', 'Greed does not lead to a good outcome'], ['পরিশ্রমের কোনো মূল্য নেই', 'Hard work has no value'], ['অন্যকে সাহায্য করা উচিত নয়', 'People should not help others'], ['প্রকৃতিকে ভয় করতে হয়', 'Nature must be feared']], 0],
        ],
        7 => [
            ['“একটি সুখী গাছের গল্পে” গাছটি কাকে ভালোবাসত?', 'Whom did the tree love in “A Story of a Happy Tree”?', [['একটি ছেলেকে', 'A boy'], ['একজন রাজাকে', 'A king'], ['একজন জেলেকে', 'A fisherman'], ['একজন মালীকে', 'A gardener']], 0],
            ['ছেলেটি ছোটোবেলায় গাছের কাছে কী করত?', 'What did the boy do near the tree when he was young?', [['খেলা করত ও গাছে উঠত', 'He played and climbed the tree'], ['নৌকা বানাত', 'He built boats'], ['ধান শুকাত', 'He dried rice'], ['চিঠি লিখত', 'He wrote letters']], 0],
            ['ছেলেটি বড়ো হওয়ার পর গাছ তাকে প্রথমে কী দেয়?', 'What does the tree first give the boy as he grows older?', [['আপেল', 'Apples'], ['একটি নৌকা', 'A boat'], ['একটি বাড়ি', 'A house'], ['সোনার মুদ্রা', 'Gold coins']], 0],
            ['ছেলেটি গাছের ডাল দিয়ে কী বানায়?', 'What does the boy make from the tree’s branches?', [['একটি বাড়ি', 'A house'], ['একটি চেরাগ', 'A lamp'], ['একটি নৌকা', 'A boat'], ['একটি বিদ্যালয়', 'A school']], 0],
            ['ছেলেটি গাছের কাণ্ড দিয়ে কী বানায়?', 'What does the boy make from the tree’s trunk?', [['একটি নৌকা', 'A boat'], ['একটি বিছানা', 'A bed'], ['একটি ঘুড়ি', 'A kite'], ['একটি সেতু', 'A bridge']], 0],
            ['বৃদ্ধ বয়সে ছেলেটি গাছের কাছে কী চায়?', 'What does the boy ask of the tree in old age?', [['বিশ্রাম নেওয়ার একটি জায়গা', 'A place to rest'], ['একটি নতুন বিদ্যালয়', 'A new school'], ['সোনার মুকুট', 'A golden crown'], ['অনেকগুলো আপেল', 'Many apples']], 0],
            ['গাছটি ছেলেটির কাছ থেকে কী প্রত্যাশা করেছিল?', 'What did the tree expect in return from the boy?', [['কিছুই নয়', 'Nothing'], ['সোনার মুদ্রা', 'Gold coins'], ['একটি বাড়ি', 'A house'], ['একটি পুরস্কার', 'A prize']], 0],
            ['শেষে গাছটির কোন অংশটি ছেলেটিকে বসতে সাহায্য করে?', 'Which part of the tree helps the boy sit at the end?', [['গুঁড়িটি', 'The stump'], ['পাতাগুলো', 'The leaves'], ['ফলগুলো', 'The fruit'], ['শিকড়গুলো', 'The roots']], 0],
            ['গাছটির আচরণে কোন গুণটি ফুটে ওঠে?', 'Which quality is shown through the tree’s actions?', [['নিঃস্বার্থ ভালোবাসা', 'Selfless love'], ['প্রতিশোধ', 'Revenge'], ['অহংকার', 'Pride'], ['উদাসীনতা', 'Indifference']], 0],
            ['গল্পটি পাঠককে কোন সম্পর্ক নিয়ে ভাবায়?', 'What relationship does the story invite readers to reflect on?', [['মানুষ ও প্রকৃতির পারস্পরিক সম্পর্ক', 'The relationship between people and nature'], ['রাজা ও সৈন্যের সম্পর্ক', 'The relationship between a king and soldiers'], ['শিক্ষক ও পরীক্ষার সম্পর্ক', 'The relationship between teachers and exams'], ['মাছ ও নৌকার সম্পর্ক', 'The relationship between fish and boats']], 0],
        ],
        8 => [
            ['“অতিথি” গল্পের অতিথি কে?', 'Who is the guest in “The Guest”?', [['অডিসিয়ুস', 'Odysseus'], ['আলাউদ্দিন', 'Aladdin'], ['নিশিনাথবাবু', 'Nishinath Babu'], ['আদুভাই', 'Adu Bhai']], 0],
            ['অডিসিয়ুসকে কে অতিথি হিসেবে গ্রহণ করেন?', 'Who welcomes Odysseus as a guest?', [['রাজা আলসিনোয়েস', 'King Alcinous'], ['রাজা মিনোস', 'King Minos'], ['রাজা আর্থার', 'King Arthur'], ['রাজা বিক্রমাদিত্য', 'King Vikramaditya']], 0],
            ['অতিথির প্রতি আলসিনোয়েসের আচরণ কেমন ছিল?', 'How does Alcinous treat his guest?', [['সম্মান ও আতিথেয়তার সঙ্গে', 'With respect and hospitality'], ['অবহেলা ও রাগের সঙ্গে', 'With neglect and anger'], ['তাকে বন্দি করে', 'He imprisons him'], ['তাকে রাজ্যছাড়া করে', 'He banishes him']], 0],
            ['অডিসিয়ুসকে রাজা কোথায় বসতে দেন?', 'Where does the king invite Odysseus to sit?', [['রূপার তৈরি আসনে', 'On a silver seat'], ['নৌকার পাটাতনে', 'On a boat deck'], ['মাটির চুলার পাশে', 'Beside a clay stove'], ['রাজদ্বারের বাইরে', 'Outside the palace gate']], 0],
            ['অতিথিকে আপ্যায়নের জন্য রাজা কী ব্যবস্থা করেন?', 'What does the king arrange to welcome the guest?', [['খাবার ও পানীয়ের ব্যবস্থা', 'Food and drink'], ['একটি মাছ ধরার নৌকা', 'A fishing boat'], ['একটি বিদ্যালয়ের আসন', 'A school seat'], ['একটি চেরাগ বিক্রি', 'A lamp sale']], 0],
            ['অডিসিয়ুস কী শোনান?', 'What does Odysseus recount?', [['নিজের ভ্রমণ ও অভিযানের কথা', 'His journeys and adventures'], ['একটি বিয়ের গান', 'A wedding song'], ['মাছ ধরার কৌশল', 'Fishing techniques'], ['গাছ লাগানোর নিয়ম', 'How to plant a tree']], 0],
            ['“অতিথি” গল্পটি কোন প্রাচীন কবির রচনার সঙ্গে যুক্ত?', 'Which ancient poet is associated with “The Guest”?', [['হোমার', 'Homer'], ['শেক্‌সপিয়র', 'Shakespeare'], ['দান্তে', 'Dante'], ['মিল্টন', 'Milton']], 0],
            ['গল্পে অতিথিকে মর্যাদা দেওয়ার প্রথা কী নামে পরিচিত?', 'What is the custom of honoring a guest called?', [['আতিথেয়তা', 'Hospitality'], ['প্রতিযোগিতা', 'Competition'], ['নির্বাসন', 'Exile'], ['বাণিজ্য', 'Trade']], 0],
            ['রাজা অডিসিয়ুসের কাছ থেকে কী জানতে চান?', 'What does the king want to learn from Odysseus?', [['তার পরিচয় ও অভিজ্ঞতার কথা', 'His identity and experiences'], ['তার পরীক্ষার ফল', 'His examination results'], ['তার জমির পরিমাণ', 'The size of his land'], ['তার নৌকার দাম', 'The price of his boat']], 0],
            ['গল্পটির মূল ভাব কোনটি?', 'What is the main idea of the story?', [['অতিথির প্রতি সম্মান ও উদারতা', 'Respect and generosity toward a guest'], ['অন্যকে সন্দেহ করা', 'Suspecting everyone'], ['সম্পদ লুকিয়ে রাখা', 'Hiding wealth'], ['অতিথিকে এড়িয়ে চলা', 'Avoiding guests']], 0],
        ],
        9 => [
            ['“অমল ও দইওয়ালা” নাটিকার রচয়িতা কে?', 'Who wrote the play “Amal and the Dairyman”?', [['রবীন্দ্রনাথ ঠাকুর', 'Rabindranath Tagore'], ['হুমায়ুন আহমেদ', 'Humayun Ahmed'], ['দক্ষিণারঞ্জন মিত্র মজুমদার', 'Dakshinaranjan Mitra Majumder'], ['মুহম্মদ আবদুল হাই', 'Muhammad Abdul Hai']], 0],
            ['অমলকে ঘরের ভেতরে থাকতে হয় কেন?', 'Why must Amal stay inside the house?', [['অসুস্থতার কারণে চিকিৎসকের নির্দেশে', 'Because the doctor orders him to rest due to illness'], ['সে নৌকা বানাচ্ছিল বলে', 'Because he was building a boat'], ['সে পরীক্ষায় ফেল করেছিল বলে', 'Because he failed an exam'], ['সে রাজাকে এড়াচ্ছিল বলে', 'Because he was avoiding the king']], 0],
            ['দইওয়ালা কী বিক্রি করতে আসে?', 'What does the dairyman come to sell?', [['দই', 'Curd'], ['ফুল', 'Flowers'], ['বই', 'Books'], ['মাছ', 'Fish']], 0],
            ['দইওয়ালার সঙ্গে কথা বলে অমল কী পায়?', 'What does Amal gain by speaking with the dairyman?', [['বাইরের জগৎ সম্পর্কে কল্পনার সুযোগ', 'A chance to imagine the world outside'], ['একটি রাজমুকুট', 'A royal crown'], ['একটি নৌকা', 'A boat'], ['একটি বিদ্যালয়ের চাকরি', 'A school job']], 0],
            ['অমল কোন বিষয়টির জন্য আগ্রহী?', 'What is Amal eager for?', [['বাইরে বেরিয়ে পৃথিবী দেখতে', 'To go outside and see the world'], ['রাজা হতে', 'To become king'], ['পরীক্ষা দিতে', 'To take an examination'], ['দইয়ের দোকান খুলতে', 'To open a curd shop']], 0],
            ['অমলের সঙ্গে কারা কথা বলতে আসে?', 'Who comes to speak with Amal?', [['দইওয়ালা ও গ্রামের নানা মানুষ', 'The dairyman and various people from the village'], ['শুধু সৈন্যরা', 'Only soldiers'], ['শুধু বিদ্যালয়ের শিক্ষকরা', 'Only schoolteachers'], ['শুধু জেলেরা', 'Only fishermen']], 0],
            ['নাটিকার শেষে অমলের কাছে কার বার্তা আসে?', 'Whose message arrives for Amal near the end of the play?', [['রাজার', 'The king’s'], ['একজন জেলের', 'A fisherman’s'], ['একজন মালির', 'A gardener’s'], ['বিদ্যালয়ের প্রধান শিক্ষকের', 'The headteacher’s']], 0],
            ['নাটিকায় অমলের ঘর কোন অনুভূতির প্রতীক হয়ে ওঠে?', 'What does Amal’s room come to represent in the play?', [['বন্দিত্ব ও সীমাবদ্ধতা', 'Confinement and limitation'], ['অসীম স্বাধীনতা', 'Unlimited freedom'], ['বাজারের কোলাহল', 'The noise of a market'], ['রাজ্যের উৎসব', 'A kingdom’s festival']], 0],
            ['অমলের স্বপ্ন ও কৌতূহল কোন আকাঙ্ক্ষা প্রকাশ করে?', 'What desire do Amal’s dreams and curiosity express?', [['মুক্তি ও বাইরের জীবনের প্রতি টান', 'A longing for freedom and life outside'], ['সম্পদের প্রতি লোভ', 'Greed for wealth'], ['ক্ষমতা দখলের ইচ্ছা', 'A desire to seize power'], ['অন্যকে শাস্তি দেওয়ার ইচ্ছা', 'A desire to punish others']], 0],
            ['নাটিকাটির প্রধান সুর কেমন?', 'What is the play’s dominant tone?', [['কৌতূহল, কল্পনা ও মমতায় ভরা', 'Filled with curiosity, imagination, and tenderness'], ['যুদ্ধ ও প্রতিশোধে ভরা', 'Filled with war and revenge'], ['বৈজ্ঞানিক যুক্তিতে ভরা', 'Filled with scientific argument'], ['ভ্রমণের বর্ণনায় ভরা', 'Filled with travel description']], 0],
        ],
        10 => [
            ['“বিলাতের প্রকৃতি” কোন ধরনের রচনা?', 'What kind of writing is “Nature in Britain”?', [['ভ্রমণ-কাহিনি', 'A travelogue'], ['নাটিকা', 'A play'], ['রূপকথা', 'A folk tale'], ['জীবনী', 'A biography']], 0],
            ['রচনাটির লেখক কে?', 'Who wrote the selection?', [['মুহম্মদ আবদুল হাই', 'Muhammad Abdul Hai'], ['রবীন্দ্রনাথ ঠাকুর', 'Rabindranath Tagore'], ['হুমায়ুন আহমেদ', 'Humayun Ahmed'], ['দক্ষিণারঞ্জন মিত্র মজুমদার', 'Dakshinaranjan Mitra Majumder']], 0],
            ['“বিলাতে সাড়ে সাত দিন” গ্রন্থের কোন বিষয়টি এখানে বর্ণিত হয়েছে?', 'What aspect of “Seven and a Half Days in Britain” is described here?', [['বিলাতের প্রাকৃতিক দৃশ্য', 'The natural scenery of Britain'], ['রাজপ্রাসাদের যুদ্ধ', 'A war at the royal palace'], ['মাছ ধরার কৌশল', 'Fishing techniques'], ['একটি বিদ্যালয়ের পরীক্ষা', 'A school examination']], 0],
            ['লেখকের বর্ণনায় কোন বিষয়টি বিশেষভাবে চোখে পড়ে?', 'What feature stands out in the writer’s description?', [['প্রকৃতির রং ও ঋতুবৈচিত্র্য', 'The colors of nature and changing seasons'], ['শুধু নগরীর যানজট', 'Only city traffic'], ['শুধু রাজনীতির আলোচনা', 'Only political discussion'], ['কারখানার যন্ত্রপাতি', 'Factory machinery']], 0],
            ['ইংল্যান্ডের প্রকৃতি লেখকের মনে কী অনুভূতি জাগায়?', 'What feeling does the English landscape evoke in the writer?', [['মুগ্ধতা', 'Wonder and admiration'], ['বিরক্তি', 'Annoyance'], ['ভয়', 'Fear'], ['উদাসীনতা', 'Indifference']], 0],
            ['বিলাতের বাগান ও পার্কে কোন দৃশ্যের কথা এসেছে?', 'What can be seen in Britain’s gardens and parks?', [['বিভিন্ন রঙের ফুল ও সবুজ ঘাস', 'Flowers of many colors and green lawns'], ['বরফে ঢাকা মরুভূমি', 'Snow-covered deserts'], ['শুকনো ধানখেত', 'Dry rice fields'], ['শুধু পাথরের দেয়াল', 'Only stone walls']], 0],
            ['রচনাটিতে প্রকৃতির পরিবর্তন কীসের সঙ্গে যুক্ত?', 'What is the changing natural scenery connected with?', [['ঋতুর পরিবর্তন', 'The change of seasons'], ['রাজাদের বংশপরিচয়', 'Royal family histories'], ['বিদ্যালয়ের পরীক্ষার সময়', 'School examination dates'], ['নৌকার যাত্রাপথ', 'Boat routes']], 0],
            ['ভ্রমণ-কাহিনির বর্ণনাকারী কীভাবে দৃশ্য তুলে ধরেন?', 'How does the travel writer present the scenery?', [['নিজের পর্যবেক্ষণ ও অনুভূতি দিয়ে', 'Through personal observation and feeling'], ['গণিতের সূত্র দিয়ে', 'Through mathematical formulas'], ['চরিত্রের সংলাপ দিয়ে', 'Through character dialogue'], ['রাজকীয় আদেশ দিয়ে', 'Through royal orders']], 0],
            ['এই পাঠ পড়ে পাঠক কোন বিষয় সম্পর্কে ধারণা পায়?', 'What does the reader learn about from this selection?', [['বিলাতের প্রাকৃতিক পরিবেশ', 'Britain’s natural environment'], ['প্রাচীন মিশরের রাজনীতি', 'Ancient Egyptian politics'], ['বাংলার মাছের বাজার', 'Bengal’s fish markets'], ['রূপকথার দৈত্য', 'Fairy-tale genies']], 0],
            ['পাঠটির একটি গুরুত্বপূর্ণ মূল্যবোধ কী?', 'What is an important value conveyed by the selection?', [['প্রকৃতির সৌন্দর্যকে উপলব্ধি করা', 'Appreciating the beauty of nature'], ['প্রকৃতিকে অবহেলা করা', 'Neglecting nature'], ['ভ্রমণ এড়িয়ে চলা', 'Avoiding travel'], ['শুধু শহরের জীবনকে গুরুত্ব দেওয়া', 'Valuing only city life']], 0],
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
                $subjectName = $medium === 'bangla' ? 'আনন্দপাঠ' : 'Anandapath';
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
                            'textbook_ref' => 'NCTB 2026 Class 6 Anandapath, Selection '.($chapterIndex + 1).' (original question)',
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
