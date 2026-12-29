# EduHelp — Back End

Laravel (JSON API) + Supabase PostgreSQL (`schema.sql`) · সঙ্গী: `frontend.md`

এটি **design**, code নয়।

## ১. গঠন

```text
app/Http/Controllers/{Student,Teacher,Admin,Jobs}/
app/Http/{Middleware,Requests,Resources}/
app/Models  app/Policies
app/Modules/{Auth,Curriculum,Content,Syllabus,Exam,Grading,Feedback,Progress,Mistakes,Planner,Notify}
routes/{web,api,teacher,admin,jobs}.php
```

Admin route ও controller আলাদা রাখুন, যাতে পরে আলাদা app করা যায়। `routes/teacher.php`, `admin.php` ও `jobs.php`, `bootstrap/app.php`-এ যুক্ত করতে হবে।

## ২. Login ও অনুমতি

- Role তিনটি: `admin`, `teacher`, `student` (`users.role`)।
- Student ও Teacher: Google (Socialite), guard `web`। Teacher একবার login করলে admin তাকে teacher বানাবেন।
- `/api/teacher/*` শুধু teacher; student-এর route শুধু student। Teacher শুধু উত্তর cross-check ও আপত্তি দেখবেন।
- Admin: শুধু password, আলাদা guard `admin`। সফল হলে `schema.sql`-এর system admin user হিসেবে login।
- `ADMIN_PASSWORD_HASH` থাকবে `.env`-এ। বানাতে: `php artisan tinker` → `Hash::make('আপনার password')`। `.env`-এ hash single quote-এর ভেতরে রাখুন।
- Password code, JavaScript বা Git-এ থাকবে না।
- `/api/admin/*`: শুধু `admin` guard। প্রশ্ন যোগ ও publish শুধু admin করবেন।
- System user disable বা মোছা যাবে না।
- Student route-এ প্রতিটি id-র মালিকানা যাচাই।

## ৩. ব্যবসার নিয়ম

**Attempt তৈরি** (`POST /api/attempts`)

| kind | শর্ত | প্রশ্ন |
| --- | --- | --- |
| official | অধ্যায় Completed | আগে official হয়নি এমন; blueprint অনুযায়ী |
| retry | প্রশ্ন closed নয়, আগের retry < ২ | একই প্রশ্ন, সর্বশেষ দেখা version |
| mastery | ভুল বা অধ্যায় শেষের ২ দিন পরে | একই concept-এর না-দেখা প্রশ্ন |
| practice | যেকোনো সময় | শুধু MCQ; official নম্বরে নয় |

- শুধু `published` version (প্রতি প্রশ্নের সর্বশেষ) এবং active প্রশ্ন ও অধ্যায়।
- যথেষ্ট প্রশ্ন না থাকলে 422 "প্রশ্ন এখনো যথেষ্ট নেই"; অর্ধেক পরীক্ষা নয়।
- শেষ না হওয়া attempt থাকলে নতুন না বানিয়ে সেটি ফেরত।
- Model answer দেখা যাবে: retry ২টি শেষ, বা question closed, বা ৭ দিন পার। দেখালে `question_closures`-এ row।

**দৈনিক সীমা:** transaction-এ user row `lockForUpdate()`, আজকের (Dhaka) `reserved + consumed` গোনা, তারপর reserve।

**AI মূল্যায়ন:** job `FOR UPDATE SKIP LOCKED` দিয়ে নেবে। আটকে থাকা `processing` ১০ মিনিট পরে আবার `pending`। ৫ বার ব্যর্থ → `failed`। AI ছবি পড়তে না পারলে ছবিসহ উত্তর `failed` হয়ে admin-এর কাছে যাবে।

AI-এর কাছে যা চাইবেন:

```json
{"criteria":[{"id":12,"score":0,"evidence":"...","missing":"...","mistake_type":"concept"}],
 "good":"...","improve":"..."}
```

`good` ও `improve` থাকবে `evaluations.raw_response`-এ। যোগ করবে system।

**মূল্যায়নের পরে** (attempt-এর সব উত্তর `graded` হলে; MCQ-only submit, AI job বা override, সব পথে একই service): score → ভুল যোগ/হালনাগাদ → আয়ত্ত (৭০%, ২ দিন পরে) → study plan → notification।

**ভুল:** নতুন → অনুশীলন → সংশোধিত (২টি নতুন প্রশ্ন/অংশে ৭০%+) → আবার হলে পুনরাবৃত্ত।

**Schema-র সঙ্গে Laravel মেলানো**

- যে table-এ `created_at` ও `updated_at` দুটোই নেই, তার model-এ `$timestamps = false` (শুধু `created_at` থাকলে database নিজেই বসাবে)।
- `bootstrap/app.php`-এ `$middleware->statefulApi()`। `personal_access_tokens` table লাগবে না।
- `users`-এ password column নেই; user login হবে `Auth::guard(...)->login($user)` দিয়ে।
- `User` model-এ `SoftDeletes` (disable); নিজে account মুছলে `forceDelete()`। প্রতি request-এ disabled কি না দেখতে হবে।
- কোনো blueprint row না থাকলে default: ১০ MCQ, ৩ সংক্ষিপ্ত, ১ সৃজনশীল।

**Error format:** `{"message":"...","errors":{}}`।

## ৪. API

### Account

| API | Table | নিয়ম |
| --- | --- | --- |
| `GET /sanctum/csrf-cookie` | sessions | প্রথম POST-এর আগে |
| `GET /auth/google/redirect` | sessions | Google-এ পাঠায় |
| `GET /auth/google/callback` | users, sessions | প্রথমবার হলে student হিসেবে তৈরি; disabled হলে ঢুকতে দেবে না; student-এর profile না থাকলে onboarding-এ, teacher হলে teacher panel-এ |
| `GET /api/me` | users, student_profiles | না থাকলে 401; role ও profile বাকি কি না জানায় |
| `POST /api/logout` | sessions |  |
| `DELETE /api/account` | users | সব নিজের data মুছে যায় (hard delete); Storage-এর ছবিও |

### Student: profile ও syllabus

| API | Table | নিয়ম |
| --- | --- | --- |
| `GET /api/profile` | student_profiles, schools, users |  |
| `PUT /api/profile` | student_profiles, users | ৯ম+ হলে group বাধ্যতামূলক; email reminder on/off এখানেই |
| `GET /api/schools` | schools | নাম দিয়ে খোঁজা; merged বাদ |
| `POST /api/schools` | schools | একই নাম থাকলে সেটিই ফেরত |
| `GET /api/curriculum` | curriculum_versions, subjects, papers, chapters, mark_schemes | profile অনুযায়ী; onboarding-এ ?class=&medium=&stream=; শুধু is_active |
| `GET /api/exams` | student_exams, exam_systems, exam_chapters | school-এর কাঠামোও দেখায় |
| `POST /api/exams` | student_exams, exam_systems | two/three exam; নতুন কাঠামো pending |
| `PUT /api/exams/{id}` | student_exams | নাম, তারিখ |
| `PUT /api/exams/{id}/chapters` | exam_chapters | অধ্যায় নির্বাচন |
| `GET /api/chapters/{id}` | chapters, chapter_progress, attempts, attempt_questions, answers | অবস্থা, আয়ত্ত, আগের ফল |
| `PUT /api/chapters/{id}/progress` | chapter_progress, study_plan_items | status_since ও completed_at server বসাবে |
| `GET /api/dashboard` | chapter_progress, student_exams, exam_chapters, answers, mistakes, study_plan_items, creative_usage, settings, attempts, criteria, criterion_results | অগ্রগতি, আসন্ন পরীক্ষা, পিছিয়ে থাকা বিষয়, graph, skill map, journey, আজকের বাকি সীমা |

### Student: পরীক্ষা ও ফল

| API | Table | নিয়ম |
| --- | --- | --- |
| `POST /api/attempts` | attempts, attempt_sections, attempt_questions, questions, question_versions, parts, test_blueprints, question_closures, chapter_progress | body: chapter_id, kind, question_id (retry), concept_id (mastery); নিচের নিয়ম দেখুন |
| `GET /api/attempts/{id}` | attempts, attempt_sections, attempt_questions, answers, parts, mcq_options | draft ও বাকি সময়; server_now সহ; শুরু না হওয়া অংশের প্রশ্ন ও সঠিক উত্তর নয়; ছবির signed link |
| `POST /api/attempts/{id}/sections/{section}/start` | attempt_sections, creative_usage, settings | deadline বসায়; creative হলে সীমা lock ও reserve |
| `PUT /api/attempts/{id}/answers/{part}` | answers, attempt_sections | deadline পার হলে 409 |
| `POST /api/answers/{id}/images` | answer_images | JPG/PNG, ৩টি, প্রতিটি ২ MB; draft অবস্থায় |
| `DELETE /api/images/{id}` | answer_images | draft অবস্থায় |
| `POST /api/attempts/{id}/sections/{section}/submit` | attempt_sections, attempts, answers, creative_usage, grading_jobs, evaluations, mistakes, chapter_progress, notifications, study_plan_items | idempotent; MCQ সঙ্গে সঙ্গে, লিখিত queue-তে; ফাঁকা = ০ |
| `POST /api/attempts/{id}/submit` | attempts, attempt_sections, answers, grading_jobs | বাকি সব অংশ বন্ধ করে; idempotent |
| `GET /api/attempts/{id}/result` | attempts, answers, evaluations, criterion_results, appeals, question_closures, parts, criteria | নিজের attempt-ই; বাকি থাকলে "আংশিক"; model answer শুধু অনুমতি হলে |
| `POST /api/questions/{id}/close` | question_closures, parts | "retry বাদ দিয়ে উত্তর দেখব" |
| `POST /api/answers/{id}/appeal` | appeals, answers | ৭ দিনের মধ্যে, ১ বার |
| `GET /api/mistakes` | mistakes, concepts, chapters | অবস্থা অনুযায়ী filter |
| `GET /api/plan` | study_plan_items |  |
| `PUT /api/plan/{id}` | study_plan_items | শেষ / বাকি |
| `GET /api/notifications` | notifications | না-পড়া সংখ্যা সহ |
| `PUT /api/notifications/{id}/read` | notifications |  |

### Admin

| API | Table | নিয়ম |
| --- | --- | --- |
| `POST /api/admin/login` | users, sessions, audit_logs | password .env-এর hash-এর সঙ্গে মেলায়; মিনিটে ৫ বার |
| `POST /api/admin/logout` | sessions |  |
| `GET /api/admin/me` | users |  |
| `GET /api/admin/stats` | users, attempts, grading_jobs, question_versions |  |
| `GET /api/admin/curriculum` | curriculum_versions, subjects, papers, chapters, concepts | inactive সহ |
| `POST /api/admin/curriculum/{type}` | curriculum_versions, subjects, papers, chapters, concepts, audit_logs | type = version/subject/paper/chapter/concept |
| `PUT /api/admin/curriculum/{type}/{id}` | curriculum_versions, subjects, papers, chapters, concepts, audit_logs | সম্পাদনা ও active/inactive; delete নেই |
| `GET /api/admin/questions` | questions, question_versions, chapters | filter: অধ্যায়, ধরন, status |
| `GET /api/admin/questions/{id}` | questions, question_versions, parts, criteria, mcq_options | সব version |
| `POST /api/admin/questions` | questions, question_versions, parts, criteria, mcq_options, audit_logs | draft তৈরি |
| `PUT /api/admin/versions/{id}` | question_versions, parts, criteria, mcq_options, audit_logs | শুধু draft |
| `POST /api/admin/questions/{id}/versions` | question_versions, parts, criteria, mcq_options, audit_logs | published প্রশ্ন বদলাতে নতুন draft copy |
| `POST /api/admin/versions/{id}/publish` | question_versions, parts, criteria, mcq_options, audit_logs | MCQ-তে ঠিক ১টি সঠিক; লিখিতে criteria যোগফল = marks; concept আবশ্যিক |
| `PUT /api/admin/questions/{id}/active` | questions, audit_logs | প্রশ্ন চালু / বন্ধ |
| `GET /api/admin/rules` | test_blueprints, mark_schemes, settings |  |
| `PUT /api/admin/blueprints/{subject}` | test_blueprints, audit_logs | প্রশ্নের সংখ্যা ও সময় |
| `PUT /api/admin/mark-schemes/{subject}` | mark_schemes, audit_logs |  |
| `PUT /api/admin/settings` | settings, audit_logs | দৈনিক সীমা |
| `GET /api/admin/evaluations` | grading_jobs, evaluations, criterion_results, answers | pending / failed / graded; শিক্ষার্থীর নাম ছাড়া |
| `POST /api/admin/answers/{id}/regrade` | grading_jobs, audit_logs | শুধু failed |
| `GET /api/admin/schools` | schools, exam_systems |  |
| `POST /api/admin/schools/{id}/merge` | schools, student_profiles, exam_systems, audit_logs |  |
| `PUT /api/admin/exam-systems/{id}/verify` | exam_systems, audit_logs |  |
| `GET /api/admin/users` | users, student_profiles |  |
| `PUT /api/admin/users/{id}` | users, audit_logs | student ↔ teacher বদলানো; disable = deleted_at |
| `GET /api/admin/logs` | audit_logs |  |

### Teacher

| API | Table | নিয়ম |
| --- | --- | --- |
| `GET /api/teacher/evaluations` | evaluations, criterion_results, answers, parts, criteria, answer_images | AI-এর মূল্যায়ন করা উত্তর; শিক্ষার্থীর নাম ছাড়া |
| `POST /api/teacher/answers/{id}/override` | evaluations, criterion_results, answers, mistakes, notifications, audit_logs | কারণ আবশ্যিক; নতুন evaluation row |
| `GET /api/teacher/appeals` | appeals, answers, evaluations |  |
| `PUT /api/teacher/appeals/{id}` | appeals, answers, notifications, audit_logs | accepted হলে override-সহ |

### Scheduler

| API | Table | নিয়ম |
| --- | --- | --- |
| `POST /api/jobs/autosubmit` | attempts, attempt_sections, answers, grading_jobs, creative_usage | প্রতি মিনিটে |
| `POST /api/jobs/grade` | grading_jobs, answers, evaluations, criterion_results, mistakes, attempts, chapter_progress, notifications, study_plan_items | প্রতি মিনিটে; অল্প কয়েকটি করে AI call |
| `POST /api/jobs/remind` | student_exams, exam_chapters, chapter_progress, notifications, users, student_profiles, study_plan_items, cache, cache_locks | ১৮:০০ Dhaka; email-ও পাঠায় |

## ৫. Admin-এর বদল কখন user দেখবে

| Admin-এর কাজ | লেখে | User পড়ে | কখন |
| --- | --- | --- | --- |
| Curriculum যোগ/সম্পাদনা/বন্ধ | `POST /api/admin/curriculum/{type}`<br>`PUT /api/admin/curriculum/{type}/{id}` | `GET /api/curriculum`<br>`GET /api/chapters/{id}` | page load / tab-এ ফিরলে |
| প্রশ্ন publish | `POST /api/admin/versions/{id}/publish` | `POST /api/attempts` | পরের নতুন attempt |
| প্রশ্ন বন্ধ | `PUT /api/admin/questions/{id}/active` | `POST /api/attempts` | পরের নতুন attempt |
| সংখ্যা ও সময় | `PUT /api/admin/blueprints/{subject}` | `POST /api/attempts` | পরের নতুন attempt |
| নম্বর বণ্টন | `PUT /api/admin/mark-schemes/{subject}` | `GET /api/curriculum` | page load |
| দৈনিক সীমা | `PUT /api/admin/settings` | `GET /api/dashboard`<br>`POST /api/attempts/{id}/sections/{section}/start` | সঙ্গে সঙ্গে পরের request |
| Teacher-এর নম্বর সংশোধন | `POST /api/teacher/answers/{id}/override` | `GET /api/attempts/{id}/result`<br>`GET /api/notifications`<br>`GET /api/mistakes` | পরের load; notification যায় |
| Teacher-এর আপত্তি নিষ্পত্তি | `PUT /api/teacher/appeals/{id}` | `GET /api/attempts/{id}/result`<br>`GET /api/notifications` | পরের load |
| school merge / verify | `POST /api/admin/schools/{id}/merge`<br>`PUT /api/admin/exam-systems/{id}/verify` | `GET /api/profile`<br>`GET /api/exams` | page load |
| teacher বানানো / disable | `PUT /api/admin/users/{id}` | `GET /api/me` | পরের request-এ |

**ইচ্ছাকৃত ব্যতিক্রম:** চলমান ও পুরোনো attempt আগের version, সময় ও নম্বরেই থাকবে। API response-এ cache রাখা যাবে না (`Cache-Control: no-store`)।

## ৬. `.env`

```text
DB_CONNECTION=pgsql
DB_URL=            # Supabase session pooler string
DB_SSLMODE=require
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
GOOGLE_CLIENT_ID=  GOOGLE_CLIENT_SECRET=  GOOGLE_REDIRECT_URI=
ADMIN_PASSWORD_HASH=
JOB_SECRET=
AI_API_URL=  AI_API_KEY=  AI_MODEL=
SUPABASE_S3_ENDPOINT=  SUPABASE_S3_KEY=  SUPABASE_S3_SECRET=  SUPABASE_S3_BUCKET=
MAIL_API_KEY=
```

প্রতিটি line-এ একটি করে variable লিখবেন।

## ৭. Test

সীমা (দুই request একসঙ্গে), deadline-এর পরে save, দুইবার submit, অন্যের attempt খোলা, সঠিক উত্তর response-এ না থাকা, AI নকল করে grading, publish-এর শর্ত, admin guard।
