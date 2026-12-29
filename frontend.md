# EduHelp — Front End v2

ভিত্তি: PRD ১.৪, `system-structure.md`, `system-architecture.md` · সঙ্গী: `backend.md`

HTML, CSS, JavaScript। কোনো framework নেই। এটি **কী বানাতে হবে তার নির্দেশনা**, code নয়।

## ০. Design system

**মূল ভাবনা:** শান্ত পড়ার টেবিল। প্রতি screen-এ একটি প্রধান কাজ। চোখে পড়ার জিনিস একটাই: "আজকের কাজ" ও syllabus অগ্রগতি।

### রং পছন্দের checklist
- [ ] Primary ১টি, accent ১টি; বাকি neutral (অনুপাত ৬০-৩০-১০)
- [ ] বড় জায়গায় হালকা, কম saturation রং; উজ্জ্বল রং ছোট জায়গায়
- [ ] সাধারণ লেখা ৪.৫:১, বড় লেখা ও icon ৩:১
- [ ] বিশুদ্ধ কালোর বদলে গাঢ় নীলচে ink
- [ ] লাল/সবুজ একা অর্থ বহন করে না; icon ও লেখা থাকে
- [ ] Grayscale, কম দামের phone, রোদে ও রাতে পরীক্ষা
- [ ] ৫–১০ জন student-কে ২–৩টি theme দেখিয়ে বাছাই

### tokens.css
```css
:root{
  --bg:#F6F9FA; --surface:#FFFFFF; --ink:#172A33; --muted:#4F646D;
  --primary:#12607A; --accent:#85CED1; --line:#D7E3E7;
  --success:#1F7A4D; --warning:#8A5A00; --error:#B3261E;
  --s1:4px; --s2:8px; --s3:13px; --s4:21px; --s5:34px; --s6:55px;
  --t-body:1rem; --t-h3:1.25rem; --t-h2:1.625rem;
  --t-h1:clamp(1.625rem,1.2rem + 2vw,2.0625rem);
  --r-input:8px; --r-card:13px; --r-modal:21px;
  --font-head:"Anek Bangla",sans-serif; --font-body:"Hind Siliguri",sans-serif;
}
```
`--line` শুধু সাজানোর রেখা; input-এর border-এ `--muted` (৩:১ লাগে)।

### Layout
- Golden ratio শুধু যেখানে কাজে লাগে: desktop-এ মূল : পাশ = 61.8 : 38.2; spacing Fibonacci; type √φ।
- Student mobile: নিচে ৫টি item: Home, Syllabus, ভুল, Plan, Profile।
- Student desktop: বামে sidebar (240px), content সর্বোচ্চ 1200px।

```text
Dashboard (desktop)                     Attempt (mobile)
┌────┬─────────────────┬──────────┐     ┌──────────────────┐
│nav │ আজকের কাজ       │ পরীক্ষা   │     │ প্রশ্ন ৩/১০  ০৬:১২ │
│    │ বিষয় অগ্রগতি    │ আজকের সীমা│     │ প্রশ্ন / উদ্দীপক    │
│    │ সর্বশেষ ফল       │ দুর্বল অংশ │     │ উত্তর · save অবস্থা │
└────┴─────────────────┴──────────┘     │ আগে     পরে/জমা   │
                                        └──────────────────┘
Admin: sidebar + filter bar + table + editor/preview
Teacher: প্রশ্ন ও উত্তর (61.8) | rubric ও নম্বর (38.2)
```
পরীক্ষার screen-এ navigation, streak বা animation থাকবে না।

### Shared component (`core/ui.js` + `components.css`)
Button, Field, Card, Badge (অবস্থা), Progress bar, Table, Modal, Toast, Skeleton, Empty state, Error + retry, Timer, Save indicator।

## ১. Folder

```text
public/
├─ *.html                 student page (+ index, privacy, 404)
├─ admin/*.html           admin page (পরে আলাদা করা সহজ)
├─ teacher/*.html         teacher page
└─ assets/
   ├─ css/{tokens,base,components,student,admin,teacher}.css
   └─ js/
      ├─ core/{api,ui,format,timer}.js     তিন panel-ই ব্যবহার করে
      ├─ student/   page প্রতি একটি file
      ├─ admin/     page প্রতি একটি file
      └─ teacher/   page প্রতি একটি file
```

`student/`, `admin/` ও `teacher/` একে অন্যের file import করবে না।

## ২. সব page-এর নিয়ম

- সব request `core/api.js` দিয়ে: `credentials: "same-origin"`, `Accept: application/json`, `X-XSRF-TOKEN`।
- প্রথম POST-এর আগে `GET /sanctum/csrf-cookie`।
- Error: 401 → login page; 403 → অনুমতি নেই; 409 → সময় শেষ বা আগে জমা হয়েছে, নতুন অবস্থা আনা; 419 → CSRF আবার এনে একবার retry; 422 → field-এর পাশে বার্তা; 429 → একটু পরে; 500 বা network → "আবার চেষ্টা" button।
- প্রতিটি তালিকায় loading, খালি ও error অবস্থা।
- জমা ও save button চলাকালীন disabled।
- user-এর লেখা `textContent` দিয়ে দেখানো, `innerHTML` দিয়ে নয়।
- Admin-এর বদল দেখাতে data প্রতি page load-এ এবং tab-এ ফিরলে (`visibilitychange`) আবার আনা; `localStorage`-এ curriculum বা নিয়ম রাখা যাবে না।
- তারিখ `Asia/Dhaka`; mobile-first।
- Timer: server-এর `deadline_at - server_now` থেকে গোনা, ফোনের ঘড়ি থেকে নয়।
- Autosave ব্যর্থ হলে লেখা পাতায় থাকবে, "save হয়নি" দেখাবে ও আবার চেষ্টা করবে।

## ৩. Student page

### `login.html` · Login

| কাজ | API |
| --- | --- |
| "Gmail দিয়ে login" button | `GET /auth/google/redirect`<br>`GET /auth/google/callback` |
| আগে থেকে login থাকলে role অনুযায়ী পাঠানো: student → dashboard, teacher → teacher/index | `GET /api/me` |

### `onboarding.html` · Onboarding

| কাজ | API |
| --- | --- |
| নাম, শ্রেণি, মাধ্যম, group, ৪র্থ বিষয়, শিক্ষাবর্ষ | `GET /api/curriculum`<br>`PUT /api/profile` |
| প্রতিষ্ঠান খোঁজা বা নতুন যোগ | `GET /api/schools`<br>`POST /api/schools` |
| two/three exam বেছে তারিখ দেওয়া | `POST /api/exams` |

### `dashboard.html` · Dashboard

| কাজ | API |
| --- | --- |
| মোট ও বিষয়ভিত্তিক অগ্রগতি, সম্পন্ন/বাকি অধ্যায় | `GET /api/dashboard` |
| আসন্ন পরীক্ষা, পিছিয়ে থাকা বিষয়, পরীক্ষার আগে কত বাকি | `GET /api/dashboard` |
| সর্বশেষ ফল ও পরামর্শ, ভুলের ইতিহাস, graph | `GET /api/dashboard` |
| Skill Map ও Learning Journey (P2) | `GET /api/dashboard` |
| আজকের বাকি সৃজনশীল সীমা | `GET /api/dashboard` |
| না-পড়া notification সংখ্যা | `GET /api/notifications` |

### `syllabus.html?exam=` · Syllabus

| কাজ | API |
| --- | --- |
| পরীক্ষার তালিকা ও তারিখ বদলানো | `GET /api/exams`<br>`PUT /api/exams/{id}` |
| পরীক্ষা যোগ | `POST /api/exams` |
| বিষয় ও অধ্যায় নির্বাচন | `GET /api/curriculum`<br>`PUT /api/exams/{id}/chapters` |
| নম্বর বণ্টন দেখা | `GET /api/curriculum` |

### `chapter.html?id=` · Chapter

| কাজ | API |
| --- | --- |
| অধ্যায়ের অবস্থা ও আয়ত্ত আলাদা করে দেখা | `GET /api/chapters/{id}` |
| Not Started / In Progress / Completed বদলানো | `PUT /api/chapters/{id}/progress` |
| "নিজেকে যাচাই করুন" (Completed হলে) | `POST /api/attempts` |
| MCQ অনুশীলন | `POST /api/attempts` |
| আগের চেষ্টার ফল খোলা | `GET /api/chapters/{id}`<br>`GET /api/attempts/{id}/result` |

### `attempt.html?id=` · পরীক্ষা

| কাজ | API |
| --- | --- |
| প্রশ্ন load, refresh-এর পরে ফিরে আসা | `GET /api/attempts/{id}` |
| অংশ শুরু ও countdown | `POST /api/attempts/{id}/sections/{section}/start` |
| সীমা শেষ হলে বার্তা | `POST /api/attempts/{id}/sections/{section}/start` |
| MCQ বাছাই ও লিখিত উত্তর autosave (২ সেকেন্ড থামলে) | `PUT /api/attempts/{id}/answers/{part}` |
| ক, খ, গ, ঘ আলাদা box; সূত্র toolbar (KaTeX) | `PUT /api/attempts/{id}/answers/{part}` |
| ছবি যোগ ও মুছা | `POST /api/answers/{id}/images`<br>`DELETE /api/images/{id}` |
| অংশ জমা ও পুরো পরীক্ষা জমা (নিশ্চিত করার বার্তা সহ) | `POST /api/attempts/{id}/sections/{section}/submit`<br>`POST /api/attempts/{id}/submit` |
| সময় শেষ হলে auto submit | `POST /api/attempts/{id}/sections/{section}/submit` |

### `result.html?id=` · ফল

| কাজ | API |
| --- | --- |
| নম্বর, "মূল্যায়ন চলছে" হলে প্রতি ১০ সেকেন্ডে আবার আনা | `GET /api/attempts/{id}/result` |
| criterion ফল, সঠিক দিক, বাদ পড়া ধারণা, উন্নতির উপায় | `GET /api/attempts/{id}/result` |
| retry (সর্বোচ্চ ২) | `POST /api/attempts` |
| retry বাদ দিয়ে model answer দেখা | `POST /api/questions/{id}/close`<br>`GET /api/attempts/{id}/result` |
| আপত্তি জানানো ও তার অবস্থা | `POST /api/answers/{id}/appeal`<br>`GET /api/attempts/{id}/result` |

### `mistakes.html` · ভুল

| কাজ | API |
| --- | --- |
| ভুলের তালিকা ও অবস্থা | `GET /api/mistakes` |
| retry ও mastery check শুরু | `POST /api/attempts` |

### `plan.html` · Study plan

| কাজ | API |
| --- | --- |
| plan দেখা ও "শেষ" চিহ্ন | `GET /api/plan`<br>`PUT /api/plan/{id}` |

### `notifications.html` · Notification

| কাজ | API |
| --- | --- |
| তালিকা; click করলে পড়া হয়ে সংশ্লিষ্ট page | `GET /api/notifications`<br>`PUT /api/notifications/{id}/read` |

### `settings.html` · Settings

| কাজ | API |
| --- | --- |
| profile সম্পাদনা, email reminder on/off | `GET /api/profile`<br>`PUT /api/profile`<br>`GET /api/schools` |
| logout | `POST /api/logout` |
| account মুছে ফেলা (দুইবার নিশ্চিত) | `DELETE /api/account` |

### `index.html` · Landing
Headline, "Gmail দিয়ে শুরু করুন", ৩ ধাপ, আসল screenshot, FAQ। কোনো API লাগে না।

### `privacy.html` ও `404.html`
কী data ও কেন; 404-এ Home-এ ফেরার button।

## ৪. Admin page

### `admin/login.html` · Admin login

| কাজ | API |
| --- | --- |
| password দিয়ে ঢোকা | `POST /api/admin/login` |
| logout (সব admin page-এ) | `POST /api/admin/logout` |
| session যাচাই | `GET /api/admin/me` |

### `admin/index.html` · Overview

| কাজ | API |
| --- | --- |
| user, attempt, অপেক্ষমাণ ও ব্যর্থ মূল্যায়ন, draft প্রশ্ন | `GET /api/admin/stats` |

### `admin/curriculum.html` · Curriculum

| কাজ | API |
| --- | --- |
| version, বিষয়, পত্র, অধ্যায়, concept দেখা | `GET /api/admin/curriculum` |
| যোগ | `POST /api/admin/curriculum/{type}` |
| সম্পাদনা, চালু/বন্ধ | `PUT /api/admin/curriculum/{type}/{id}` |

### `admin/content.html` · Question Bank

| কাজ | API |
| --- | --- |
| তালিকা ও filter | `GET /api/admin/questions`<br>`GET /api/admin/questions/{id}` |
| MCQ: option ও সঠিক উত্তর বাছা | `POST /api/admin/questions`<br>`PUT /api/admin/versions/{id}` |
| সংক্ষিপ্ত/সৃজনশীল/লিখন: উদ্দীপক, পাঠ্য অংশ, অংশ, নম্বর, criteria, মূল পয়েন্ট, model answer, concept | `POST /api/admin/questions`<br>`PUT /api/admin/versions/{id}` |
| published প্রশ্ন সম্পাদনা (নতুন version) | `POST /api/admin/questions/{id}/versions`<br>`PUT /api/admin/versions/{id}` |
| publish করা | `POST /api/admin/versions/{id}/publish` |
| প্রশ্ন চালু/বন্ধ | `PUT /api/admin/questions/{id}/active` |

### `admin/rules.html` · নিয়ম

| কাজ | API |
| --- | --- |
| প্রশ্নের সংখ্যা ও সময় | `GET /api/admin/rules`<br>`PUT /api/admin/blueprints/{subject}` |
| নম্বর বণ্টন | `PUT /api/admin/mark-schemes/{subject}` |
| দৈনিক সীমা | `PUT /api/admin/settings` |

### `admin/ai-results.html` · AI ফল

| কাজ | API |
| --- | --- |
| অপেক্ষমাণ, ব্যর্থ, সম্পন্ন তালিকা | `GET /api/admin/evaluations` |
| ব্যর্থটি আবার চালানো | `POST /api/admin/answers/{id}/regrade` |

### `admin/schools.html` · School

| কাজ | API |
| --- | --- |
| duplicate একত্র করা, কাঠামো verify | `GET /api/admin/schools`<br>`POST /api/admin/schools/{id}/merge`<br>`PUT /api/admin/exam-systems/{id}/verify` |

### `admin/users.html` · User

| কাজ | API |
| --- | --- |
| তালিকা, কাউকে teacher বানানো, disable/enable | `GET /api/admin/users`<br>`PUT /api/admin/users/{id}` |

### `admin/logs.html` · Log

| কাজ | API |
| --- | --- |
| কে কী বদলেছে | `GET /api/admin/logs` |

## ৫. Teacher page

### `teacher/index.html` · AI উত্তর cross-check

| কাজ | API |
| --- | --- |
| উত্তর, rubric, AI-এর নম্বর ও ছবি দেখা | `GET /api/teacher/evaluations` |
| ঠিক না হলে কারণ লিখে নম্বর সংশোধন | `POST /api/teacher/answers/{id}/override` |
| logout | `POST /api/logout` |

### `teacher/appeals.html` · আপত্তি

| কাজ | API |
| --- | --- |
| শিক্ষার্থীর আপত্তি দেখা ও নিষ্পত্তি | `GET /api/teacher/appeals`<br>`PUT /api/teacher/appeals/{id}` |

## ৬. শেষ করার আগে পরীক্ষা

- [ ] Gmail login → onboarding → অধ্যায় Completed → পরীক্ষা → ফল।
- [ ] পরীক্ষার মাঝে refresh: উত্তর ও সময় ঠিক থাকে।
- [ ] দুই tab থেকে ৪র্থ সৃজনশীল শুরু করা যায় না।
- [ ] Admin প্রশ্ন publish করলে নতুন পরীক্ষায় আসে; বন্ধ করলে আসে না।
- [ ] Admin সীমা ৩ থেকে ২ করলে dashboard-এ ২ দেখায়।
- [ ] Teacher নম্বর বদলালে ফল ও notification বদলায়।
- [ ] এক browser-এ student ও admin দুটোই login রাখা যায়।
- [ ] Student account দিয়ে `/api/admin/*` বা `/api/teacher/*` খুললে 401/403।
- [ ] Admin কাউকে teacher বানালে সে login করে teacher panel পায়।
