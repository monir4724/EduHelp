from common import *
NAME='Teacher panel'
CHANGE={}
ADD=R('Teacher panel',('Review queue','নতুন, আপত্তি আছে, দেখা শেষ; filter','P1'),
('Split view','বামে প্রশ্ন ও উত্তর/ছবি, ডানে rubric ও AI নম্বর (mobile-এ tab)','P0'),
('Override','criterion অনুযায়ী ০/১; কারণ বাধ্যতামূলক; আগের নম্বর দেখা যায়','P0'),
('আপত্তি নিষ্পত্তি','কারণসহ গ্রহণ/বাতিল','P1'),
('পরের উত্তর','জমা দিলে পরেরটি; keyboard shortcut','P2'),
('Teacher logout','সব teacher page-এ','P0'))
def check(): return ['frontend.md-এর শেষ test-এ "Admin নম্বর বদলালে" আছে; PRD অনুযায়ী উত্তরের নম্বর সংশোধন করেন Teacher'] if 'Admin নম্বর বদলালে' in FE() else []
