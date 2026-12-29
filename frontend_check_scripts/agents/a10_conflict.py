from common import *
NAME='PRD-এর সাথে অমিল'
NOTE={('Profile','Settings'):'API/PRD-তে শুধু profile ও email on/off; theme, ভাষা পরে',
('Profile','নিজের data'):'Delete API আছে; export API নেই',
('Reminder','Reminder control'):'PRD: সময় ঠিক সন্ধ্যা ৬টা; শুধু email on/off',
('Exam setup','Exam system বাছাই'):'PRD: ২ বা ৩ পরীক্ষা; custom হলো প্রস্তাব',
('Syllabus','Add, edit, delete'):'পরীক্ষা delete করার API frontend.md-তে নেই',
('Syllabus','Drag করে সাজানো'):'PRD-তে নেই; P2',
('অতিরিক্ত প্রস্তাব','UI ভাষা'):'PRD-তে UI ভাষা বদল নেই; P2',
('অতিরিক্ত প্রস্তাব','Dark mode'):'P2; রং তৈরি আছে (Aqua Night)',
('Reminder','ভুল'):''}
CHANGE={('Reminder','Reminder control'):'Email reminder on/off'}
ADD=R('Reminder',('সময়ের নিয়ম','পরীক্ষার ৩০/১৫/৭/১ দিন আগে, ৭ দিন In Progress, ১৫ দিনে <৫০%','P1'))
def check():
    k={(r[1],r[2]) for r in rows()[1:]}
    return [f'CSV-তে "{x}" বিষয়ে কোনো row নেই' for x in ['Admin','Teacher','দৈনিক'] if not any(x in ' '.join(r[1:4]) for r in rows())]
