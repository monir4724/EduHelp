from common import *
NAME='Page coverage'
CHANGE={}
LABEL={'login':'Login','onboarding':'Onboarding','dashboard':'Dashboard','syllabus':'Syllabus','chapter':'Chapter','attempt':'পরীক্ষা','result':'ফল','mistakes':'ভুল','plan':'Study plan','notifications':'Notification','settings':'Settings'}
def pages(): return re.findall(r'^### `([^`]+)`',FE(),re.M)
ADD=R('Page check',*[(p,'loading, খালি, error, 320px ও keyboard যাচাই', 'P0') for p in [x.split('?')[0] for x in pages()]])
def check():
    miss=[n for n in ['index.html','privacy.html','404.html'] if '`'+n not in FE()]
    return [f'frontend.md-তে {len(pages())}টি page আছে; নেই: {", ".join(miss)}'] if miss else []
