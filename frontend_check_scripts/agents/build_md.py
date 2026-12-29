from common import *
f=FE()
def sub(a,b):
    global f; assert a in f,a; f=f.replace(a,b,1)
sub('# EduHelp — Front End','# EduHelp — Front End v2')
sub('PRD ১.৩','PRD ১.৪')
sub('├─ *.html                 student page','├─ *.html                 student page (+ index, privacy, 404)')
sub('css/{base,student,admin,teacher}.css','css/{tokens,base,components,student,admin,teacher}.css')
sub('আগে থেকে login থাকলে dashboard-এ পাঠানো','আগে থেকে login থাকলে role অনুযায়ী পাঠানো: student → dashboard, teacher → teacher/index')
sub('Admin নম্বর বদলালে ফল ও notification বদলায়','Teacher নম্বর বদলালে ফল ও notification বদলায়')
design='''## ০. Design system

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

'''
sub('## ১. Folder',design+'## ১. Folder')
sub('## ৪. Admin page','''### `index.html` · Landing
Headline, "Gmail দিয়ে শুরু করুন", ৩ ধাপ, আসল screenshot, FAQ। কোনো API লাগে না।

### `privacy.html` ও `404.html`
কী data ও কেন; 404-এ Home-এ ফেরার button।

## ৪. Admin page''')
open('/mnt/user-data/outputs/frontend_v2.md','w').write(f)
