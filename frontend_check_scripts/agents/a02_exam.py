from common import *
NAME='পরীক্ষার screen'
CHANGE={('AI Assessment','প্রশ্নের screen'):'MCQ/সংক্ষিপ্ত: এক screen-এ এক প্রশ্ন ও প্রশ্ন-নম্বর grid; সৃজনশীল: উদ্দীপক + ক খ গ ঘ'}
ADD=R('AI Assessment',('অংশভিত্তিক timer','MCQ ১০ মি., সংক্ষিপ্ত ৯ মি., সৃজনশীল প্রতিটি ২০ মি.; server সময় থেকে','P0'),
('অংশ শুরুর নিশ্চিতকরণ','সময় ও দৈনিক সীমা জানিয়ে "শুরু করুন"','P0'),
('সময় শেষ','Auto submit; বার্তা দেখানো','P0'),
('Save অবস্থা','"save হচ্ছে / হয়েছে / হয়নি"; ২ সেকেন্ড থামলে save','P0'),
('দৈনিক সীমা','আজ বাকি কত; শেষ হলে শুধু MCQ অনুশীলন','P0'),
('দুই tab / 409','নতুন অবস্থা এনে বার্তা','P0'),
('ছবি যোগ','সর্বোচ্চ ৩টি, প্রতিটি ২ MB; preview ও মুছা; upload progress','P1'),
('সূত্র toolbar','KaTeX; ক খ গ ঘ প্রতিটি box-এ','P1'),
('Mobile keyboard','Timer ও submit button keyboard-এ ঢাকবে না','P0'))
def check(): return []
