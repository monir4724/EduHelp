from common import *
NAME='Auth ও Onboarding'
CHANGE={('Planning','User ঠিক করা'):'Student, Teacher, Admin (PRD ১.৪); parent পরে',
('Account','Sign up'):'Gmail-এ প্রথম login, তারপর onboarding: নাম, শ্রেণি, মাধ্যম, প্রতিষ্ঠান, শিক্ষাবর্ষ; আলাদা password নেই',
('Account','Login'):'"Gmail দিয়ে login" button; role অনুযায়ী student / teacher page-এ যাওয়া',
('Account','Forgot password'):'লাগবে না (student/teacher Google); admin password login-এ 429 ও ভুল password বার্তা'}
ADD=R('Account',('Role redirect','/api/me-এর role দেখে dashboard বা teacher panel','P0'),
('Group ও ৪র্থ বিষয়','৯ম–১২শে বাধ্যতামূলক; ৬ষ্ঠ–৮মে লুকানো','P0'),
('প্রতিষ্ঠান খোঁজা','Search; না পেলে নতুন যোগ','P1'),
('অসম্পূর্ণ profile','onboarding শেষ না হলে অন্য page নয়','P0'),
('Logout ও account delete','Delete দুইবার নিশ্চিত করে','P1'))
def check(): return ['frontend.md-তে login-এর পর শুধু dashboard; teacher কোথায় যাবে লেখা নেই'] if 'আগে থেকে login থাকলে dashboard' in FE() else []
