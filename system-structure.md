# EduHelp — System Structure

সংস্করণ ০.৬ · ভিত্তি: PRD ১.৪ · database: `schema.sql` · সঙ্গী ফাইল: `system-architecture.md`

এই ফাইলে আছে **কী কী বানাতে হবে** (module, screen, data, folder)। **কীভাবে চলবে** তা architecture ফাইলে।

## ০. চূড়ান্ত নিয়ম

লিখিত উত্তর **AI মূল্যায়ন করবে**; MCQ-র সঠিক উত্তর admin panel থেকে দেওয়া থাকবে। Teacher তা cross-check করবেন। নিচের নিয়মগুলো PRD ১.৪-এর সঙ্গে মেলানো।

| # | বিষয় | নিয়ম |
| --- | --- | --- |
| R1 | MVP পরিসর | ৯ম–১০ম, বাংলা মাধ্যম, ২টি বিষয়, প্রতিটির ৩টি অধ্যায় |
| R2 | অধ্যায় পরীক্ষা | ১০ MCQ + ৩ সংক্ষিপ্ত + ১ সৃজনশীল (admin বদলাতে পারবে) |
| R3 | Timer | MCQ অংশে মোট ১০ মিনিট, সংক্ষিপ্ত অংশে ৯ মিনিট, সৃজনশীলে প্রশ্নপ্রতি ২০ মিনিট |
| R4 | দৈনিক সীমা | দিনে ৩টি সৃজনশীল; শুরু করলেই গোনা হবে, system ত্রুটিতে ফেরত। সীমা শেষে শুধু MCQ অনুশীলন |
| R5 | সংক্ষিপ্ত প্রশ্ন | শুধু অধ্যায় পরীক্ষা, retry বা mastery check-এর অংশ; আলাদা অসীম জমা নেই |
| R6 | আয়ত্ত | অধ্যায় শেষ করার অন্তত ২ দিন পরে নতুন প্রশ্নে ৭০% বা বেশি |
| R7 | ভুল "সংশোধিত" | একই concept-এর অন্তত ২টি নতুন প্রশ্ন বা অংশে ৭০% বা বেশি |
| R8 | অগ্রগতি কম | পরীক্ষার ১৫ দিনের মধ্যে বিষয়ের অগ্রগতি ৫০%-এর নিচে |
| R9 | পিছিয়ে থাকা বিষয় | সেই পরীক্ষার বিষয়গুলোর মধ্যে অগ্রগতি সবচেয়ে কম |
| R10 | Notification | সময়ভিত্তিক reminder সন্ধ্যা ৬টায়; মূল্যায়ন শেষের খবর সঙ্গে সঙ্গে |
| R11 | AI ব্যর্থ হলে | আবার চেষ্টা; ৫ বার ব্যর্থ হলে admin-এর তালিকায় |
| R12 | আপত্তি | ফল পাওয়ার ৭ দিনের মধ্যে, প্রতি উত্তরে ১ বার; teacher নিষ্পত্তি করবেন |
| R13 | ছবি ও হাতের লেখা | গণিত ও চিত্রের উত্তরে সর্বোচ্চ ৩টি ছবি, প্রতিটি ২ MB (P1) |
| R14 | Account | Student: Gmail দিয়ে login; Admin: password (MVP) |
| R15 | মডেল উত্তর | retry শেষ হলে, শিক্ষার্থী retry বাদ দিলে, বা ৭ দিন পরে; দেখানোর পরে ঐ প্রশ্নে retry বন্ধ |

## ১. Module

| Module | দায়িত্ব | অগ্রাধিকার |
| --- | --- | --- |
| `auth` | Google login, role | P0 |
| `profile` | শ্রেণি, মাধ্যম, গ্রুপ, ৪র্থ বিষয়, শিক্ষাবর্ষ | P0 |
| `curriculum` | version → শ্রেণি → বিষয় → পত্র → অধ্যায় → concept | P0 |
| `content` | প্রশ্ন, rubric, Draft → Published | P0 |
| `exam` | attempt, timer, autosave, submit | P0 |
| `grading` | MCQ scoring, AI API call ও queue | P0 |
| `feedback` | criterion ফল, আপত্তি, নম্বর সংশোধন | P0 |
| `syllabus` | school কাঠামো, পরীক্ষার তারিখ, অধ্যায় নির্বাচন | P1 |
| `progress` | অগ্রগতি %, graph, dashboard | P1 |
| `mistakes` | ভুল, retry, mastery check | P1 |
| `planner` | নিয়মভিত্তিক study plan | P1 |
| `notify` | in-app, email (ফল তৈরির in-app খবর P0) | P1 |
| `skillmap` | Learning Skill Map, Journey | P2 |

P0 = প্রথম ডেমো, P1 = MVP, P2 = পরে।

## ২. ভূমিকা ও অনুমতি

| কাজ | Student | Teacher | Admin |
| --- | --- | --- | --- |
| Published content দেখা | ✔ | — | ✔ |
| নিজের attempt ও ফল | ✔ | — | — |
| প্রশ্ন যোগ ও publish | — | — | ✔ |
| উত্তর cross-check, নম্বর সংশোধন, আপত্তি | — | ✔ | — |
| User, school, সীমা, setting, ব্যর্থ AI আবার চালানো | — | — | ✔ |

## ৩. Screen

পূর্ণ তালিকা ও প্রতিটি page-এর কাজ `frontend.md`-এ। Student page `public/`-এ, admin page `public/admin/`-এ, teacher page `public/teacher/`-এ।

## ৪. Data Model

```mermaid
erDiagram
  USERS ||--o| STUDENT_PROFILES : has
  SCHOOLS ||--o{ EXAM_SYSTEMS : defines
  CHAPTERS ||--o{ QUESTIONS : contains
  QUESTIONS ||--|{ QUESTION_VERSIONS : versioned
  QUESTION_VERSIONS ||--|{ PARTS : has
  PARTS ||--|{ CRITERIA : rubric
  USERS ||--o{ ATTEMPTS : takes
  CHAPTERS ||--o{ ATTEMPTS : for
  ATTEMPTS ||--|{ ATTEMPT_SECTIONS : timed
  ATTEMPTS ||--|{ ATTEMPT_QUESTIONS : includes
  ATTEMPTS ||--|{ ANSWERS : has
  QUESTION_VERSIONS ||--o{ ANSWERS : answered
  ANSWERS ||--o{ EVALUATIONS : graded
  EVALUATIONS ||--|{ CRITERION_RESULTS : details
  ANSWERS ||--o| APPEALS : disputed
  USERS ||--o{ MISTAKES : makes
```

সম্পূর্ণ column, সম্পর্ক ও constraint `schema.sql`-এ।

| গ্রুপ | Table |
| --- | --- |
| Account | `users` (`role`), `sessions`, `cache`, `cache_locks` |
| Curriculum | `curriculum_versions`, `subjects`, `papers`, `chapters`, `concepts` |
| Profile ও পরীক্ষা পরিকল্পনা | `schools`, `student_profiles`, `exam_systems`, `student_exams`, `exam_chapters`, `chapter_progress` |
| Content | `questions`, `question_versions`, `parts`, `criteria`, `mcq_options` |
| নিয়ম | `test_blueprints`, `mark_schemes`, `settings` |
| Attempt | `attempts`, `attempt_sections`, `attempt_questions`, `answers`, `answer_images`, `creative_usage`, `question_closures` |
| মূল্যায়ন | `grading_jobs`, `evaluations`, `criterion_results`, `appeals` |
| অন্যান্য | `mistakes`, `study_plan_items`, `notifications`, `audit_logs` |

**অপরিবর্তনীয় নিয়ম**

- Publish হওয়া question version বদলায় না; সম্পাদনা মানে নতুন version।
- `answers` সবসময় নির্দিষ্ট version-এর সঙ্গে যুক্ত।
- নম্বর সংশোধন হলে আগের নম্বর ও কারণ থেকে যাবে।
- প্রতি student + question-এ একটিই official উত্তর; retry সর্বোচ্চ ২।
- `answers`-এ (`attempt_id`, `part_id`) unique।
- MCQ অনুশীলন (`practice`) official নম্বর ও graph-এ যাবে না।

## ৫. অবস্থা (State)

```text
Content:  draft → published
Answer:   draft → submitted → queued → grading → graded → finalized
                     └→ graded (MCQ বা ফাঁকা)
                                    grading → queued (আবার চেষ্টা) → failed
                                              graded → appealed → finalized
Mistake:  new → practicing → resolved → repeated → practicing
Chapter:  not_started ⇄ in_progress ⇄ completed
```

## ৬. Folder Structure (Laravel)

```text
eduhelp/
├─ app/
│  ├─ Http/{Controllers/Api,Controllers/Jobs,Middleware,Requests}/
│  ├─ Models/
│  ├─ Policies/
│  ├─ Modules/        Auth, Profile, Curriculum, Content, Syllabus, Exam,
│  │                  Grading, Feedback, Progress, Mistakes, Planner, Notify
│  └─ Support/        DhakaTime, Logger
├─ database/{migrations,seeders,factories}/
├─ public/            student page, admin/, teacher/
│  └─ assets/{css,js,img}/
├─ routes/{api,web}.php
├─ tests/{Unit,Feature,e2e}/
└─ docs/
```

## ৭. কাজের ক্রম

১. Auth, profile, curriculum seed
২. Content ও rubric
৩. Exam, autosave, AI মূল্যায়ন, feedback
৪. Syllabus, progress, mistakes
৫. Plan, reminder, skill map
