# EduHelp — System Architecture

সংস্করণ ০.৬ · ভিত্তি: PRD ১.৪, `system-structure.md` ও `schema.sql`

## ১. মূল নীতি

- ২ জনের টিম, তাই **modular monolith**: এক codebase, এক database, এক deployment।
- Timer, নম্বর, সীমা ও অনুমতি সব **server** ঠিক করে।
- মূল্যায়নে দেরি হলেও পরীক্ষা জমা নেওয়া চলবে।
- শুরুতে শুধু free tier।

## ২. Tech Stack

| স্তর | পছন্দ | কারণ / সতর্কতা |
| --- | --- | --- |
| Front end | HTML, CSS, JavaScript (`fetch`) | Laravel-এর `public/` থেকে, একই domain |
| Back end | Laravel (সর্বশেষ stable) | JSON API, validation (Form Request), Policy |
| Database | Supabase PostgreSQL + Eloquent | session pooler (port 5432) দিয়ে সংযোগ |
| Auth | Student ও Teacher: Google (Socialite); Admin: password; cookie session | Supabase Auth ব্যবহার হবে না |
| Scheduler | `pg_cron` + `pg_net` | প্রতি মিনিটে job route ডাকে |
| Hosting | Render free (Docker) দিয়ে শুরু | ১৫ মিনিট অব্যবহারে ঘুমায়; disk স্থায়ী নয় |
| Email | Resend বা Brevo-র **HTTP API** | Render free-তে SMTP port বন্ধ; দৈনিক সীমা আছে |
| AI | বাইরের AI API | শুধু back end থেকে; key `.env`-এ |
| ছবি | Supabase Storage (private), S3 driver | ছোট করে upload |
| সূত্র | KaTeX + math toolbar | |

**Free plan-এর সীমা**

- Supabase free project এক সপ্তাহ অব্যবহারে pause হতে পারে এবং automatic backup নেই।
- Render free production-এর জন্য নয়; public launch-এর আগে paid hosting দরকার।
- এসব শর্ত বদলায়; শুরুর আগে যাচাই করুন।

## ৩. সামগ্রিক চিত্র

```mermaid
flowchart LR
  B[HTML/CSS/JS: Student / Staff] -->|HTTPS| W[Laravel API]
  W --> M[Domain modules]
  M --> DB[(PostgreSQL)]
  C[pg_cron] -->|secret header| J[Job routes]
  J --> DB
  J --> AI[AI API]
  T[Teacher] -->|cross-check| W
  A[Admin] -->|প্রশ্ন ও setting| W
  M --> FS[(Supabase Storage)]
  J --> E[Email provider]
```

Browser কখনো সরাসরি Supabase-এ যাবে না; সব অনুরোধ Laravel হয়ে যাবে। ছবি দেখার signed link ব্যতিক্রম।

## ৪. পরীক্ষা জমা থেকে ফল

```mermaid
sequenceDiagram
  participant S as Student
  participant API
  participant DB
  participant J as Grade job
  participant AI as AI API
  S->>API: সৃজনশীল অংশ শুরু
  API->>DB: সীমা lock ও reserve, deadline সেট
  loop কয়েক সেকেন্ড পরপর
    S->>API: draft save
  end
  S->>API: submit
  API->>DB: answer lock + grading_jobs (এক transaction)
  API-->>S: "মূল্যায়ন চলছে"
  J->>DB: job নেওয়া (SKIP LOCKED)
  J->>AI: প্রশ্ন, rubric, উত্তর
  AI-->>J: criterion ফল (JSON)
  J->>DB: যাচাই, যোগফল + notification
  S->>API: ফল দেখা
```

### API

পূর্ণ তালিকা `backend.md`-এ।

### Timer

- প্রতি অংশের `deadline_at` server-এ (`attempt_sections`) থাকে; browser শুধু দেখায়।
- Deadline-এর পরের save বাতিল (কয়েক সেকেন্ড network ছাড়)।
- Browser বন্ধ থাকলেও scheduler শেষ draft submit করবে।
- ফাঁকা উত্তরে ০; AI-তে পাঠানো হবে না।

## ৫. দৈনিক সীমা

সৃজনশীল অংশ শুরুর সময়:

১. Transaction-এ student-এর row-তে `lockForUpdate()`।
২. `Asia/Dhaka` তারিখে `reserved + consumed` গোনা।
৩. ৩-এর কম হলে `reserved`; না হলে প্রত্যাখ্যান।
৪. জমা হলে → `consumed`; system ত্রুটিতে জমা না হলে → `released`।

দুই tab থেকে একসঙ্গে শুরু করলেও সীমা পার হবে না।

## ৬. মূল্যায়ন

- MCQ: admin-এর দেওয়া সঠিক option-এর সঙ্গে সঙ্গে মিলিয়ে নম্বর।
- সংক্ষিপ্ত ও সৃজনশীল: `grading_jobs`-এ জমা; job AI API call করবে।
- AI-এর JSON যাচাই হবে (সব criterion আছে, মান ০ বা ১); ভুল হলে আবার চেষ্টা। যোগ করবে system।
- ৫ বার ব্যর্থ হলে `failed`; admin আবার চালাতে পারবেন।
- Code-এ `Grader` interface থাকবে, যাতে AI provider বদলানো যায়।
- Teacher cross-check: সংশোধন করলে নতুন `evaluations` row হবে, আগেরটা থাকবে।
- ফল আসার আগে MCQ নম্বর "আংশিক" দেখানো হবে।

## ৭. Laravel ও Supabase

- `.env`-এ Dashboard-এর session pooler connection string, `sslmode=require`। Transaction pooler (6543) নিলে prepared statement বন্ধ করতে হবে।
- প্রথমবার `schema.sql` Supabase SQL Editor-এ চালান। এরপরের বদল Laravel migration দিয়ে; default migration-গুলো মুছে দিন, কারণ `users`, `sessions`, `cache` আগেই আছে।
- `.env`-এ `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`।
- Job route-এ `X-Job-Secret` header যাচাই, CSRF ছাড়া। Render জাগতে সময় নেয়, তাই `pg_net`-এর timeout বাড়াতে হবে।
- আলাদা queue worker নেই; email `notifications` table-এ জমবে, `grade`, `remind` ও `autosubmit` job অল্প করে পাঠাবে।

## ৮. Security ও গোপনীয়তা

- সব route-এ middleware ও Policy দিয়ে role ও মালিকানা যাচাই।
- Supabase-এর Data API বন্ধ রাখা; সঙ্গে সব table-এ RLS চালু, কোনো policy ছাড়া। Laravel table-এর owner role দিয়ে যুক্ত হয়, তাই অনুমতি যাচাই Laravel-এর দায়িত্ব।
- Cookie auth-এ CSRF token; user-এর লেখা দেখাতে `textContent` (XSS ঠেকাতে)।
- MCQ key ও মডেল উত্তর অনুমতির আগে browser-এ যাবে না।
- ছবি private storage-এ; অল্প সময়ের signed link দিয়ে দেখা।
- Account ও data মোছার ব্যবস্থা।
- Login ও save-এ rate limit; secret শুধু environment variable-এ।

## ৯. Reminder

- প্রতিদিন ১৮:০০ Asia/Dhaka (১২:০০ UTC) job।
- কখন: পরীক্ষার ৩০, ১৫, ৭ ও ১ দিন আগে; অধ্যায় ৭ দিন In Progress; পরীক্ষার ১৫ দিনের মধ্যে অগ্রগতি ৫০%-এর নিচে।
- শিক্ষার্থী email reminder বন্ধ করতে পারবে।
- `dedupe_key = user + type + target + date` unique।
- মূল্যায়ন শেষের notification সঙ্গে সঙ্গে।
- Email সীমা শেষ হলে in-app থাকবে; পরীক্ষার reminder অগ্রাধিকার পাবে।

## ১০. Non-functional লক্ষ্য

| বিষয় | লক্ষ্য |
| --- | --- |
| Page load | সাধারণ mobile network-এ ৩ সেকেন্ড |
| Device | mobile-first |
| Pilot আকার | ২০–৩০ account; দিনে active ~১০ |
| Backup | প্রতিদিন নিজে `pg_dump` (যেমন GitHub Actions দিয়ে, গোপন private জায়গায়); restore একবার পরীক্ষা |
| Monitoring | error log, queue দৈর্ঘ্য, ব্যর্থ AI মূল্যায়ন |

## ১১. Deployment ও Testing

- Environment: `local` → `preview` → `production`; নতুন migration CI-তে।
- Unit ও Feature (Pest/PHPUnit): সীমা, timer, অগ্রগতি, নম্বর যোগ।
- Integration: grading job (AI নকল করে), দুইবার submit, ছবি upload।
- E2E: Google login থেকে প্রথম ফল।

## ১২. পরে বড় হলে

বেশি শিক্ষার্থী → আলাদা worker process → cache → school-ভিত্তিক বিভাজন।
