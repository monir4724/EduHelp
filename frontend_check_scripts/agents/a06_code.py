from common import *
NAME='API, security, error'
CHANGE={('Security','Role অনুযায়ী access'):'UI-তে লুকানো যথেষ্ট নয়; server check; student/teacher/admin JS আলাদা'}
ADD=R('Front-end code',('API wrapper','core/api.js: same-origin cookie, Accept JSON, X-XSRF-TOKEN, আগে csrf-cookie','P0'),
('Error code','401 login, 403, 409, 419 একবার retry, 422 field-এ, 429, 500/network','P0'),
('XSS','user-এর লেখা textContent দিয়ে; innerHTML নয়','P0'),
('localStorage','curriculum বা নিয়ম রাখা যাবে না','P0'),
('তাজা data','page load ও visibilitychange-এ আবার আনা','P1'),
('তারিখ','Asia/Dhaka; বাংলা তারিখ-সংখ্যার format এক জায়গায় (format.js)','P0'),
('MCQ key','অনুমতির আগে browser-এ আসে না (Network tab-এ যাচাই)','P0'),
('Folder','core/, student/, admin/, teacher/; পরস্পর import নয়','P0'),
('Design token','tokens.css-এ রং, spacing, type; page-এ hex নয়','P0'))
def check():
    f=FE(); p=re.search(r'PRD ([০-৯.]+)',f).group(1)
    return [f'frontend.md বলছে PRD {p}, কিন্তু PRD এখন ১.৪'] if p!='১.৪' else []
