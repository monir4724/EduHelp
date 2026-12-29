from common import *
NAME='ফল, retry, ভুল'
CHANGE={('AI Assessment','AI label ও আপত্তি'):'"AI মূল্যায়ন" label; ফলের ৭ দিনের মধ্যে প্রতি উত্তরে ১ বার আপত্তি'}
ADD=R('AI Assessment',('আংশিক নম্বর','লিখিত ফল আসার আগে MCQ নম্বর "আংশিক"','P0'),
('Official বনাম practice','প্রথম চেষ্টা official; retry সর্বোচ্চ ২, আলাদা দেখানো','P0'),
('Model answer','retry শেষ/বাদ বা ৭ দিন পরে; দেখলে retry বন্ধ — আগে সতর্ক করা','P0'),
('আপত্তির অবস্থা','জমা, দেখা হচ্ছে, নিষ্পত্তি; আগের ও নতুন নম্বর','P1'),
('Mastery check','অধ্যায় শেষের অন্তত ২ দিন পরে; ৭০% = আয়ত্ত; না হলে কবে খুলবে','P1'))
def check(): return []
