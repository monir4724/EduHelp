from common import *
NAME='Admin panel'
CHANGE={}
ADD=R('Admin panel',('Admin login','Password; 401/419/429 অবস্থা','P0'),
('Layout','বামে sidebar, উপরে search; table-first; ছোট screen-এ drawer','P0'),
('Overview','user, attempt, অপেক্ষমাণ ও ব্যর্থ মূল্যায়ন, draft প্রশ্ন; প্রতিটি click করা যায়','P1'),
('Curriculum tree','version → শ্রেণি → বিষয় → পত্র → অধ্যায় → concept; চালু/বন্ধ','P0'),
('Question editor','ধরনভেদে field; concept tag; student preview','P0'),
('Publish যাচাই','MCQ সঠিক উত্তর, criteria, নম্বর যোগফল না মিললে publish বন্ধ','P0'),
('Version','Published সম্পাদনা = নতুন version; badge ও নিশ্চিতকরণ','P0'),
('Table','Filter, pagination, loading/empty/error; filter URL-এ থাকে','P0'),
('নিয়ম ও সীমা','প্রশ্নসংখ্যা, সময়, নম্বর বণ্টন, দৈনিক সীমা','P1'),
('ব্যর্থ AI','কারণ ও "আবার চালান"','P0'),
('School ও user','duplicate merge (নিশ্চিত), verify, teacher বানানো, disable','P1'),
('Audit log','কে, কী, কখন; filter','P1'))
def check(): return []
