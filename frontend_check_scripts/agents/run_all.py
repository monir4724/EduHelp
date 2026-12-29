import csv, importlib, glob
from concurrent.futures import ThreadPoolExecutor
from common import *
mods=[importlib.import_module(f[:-3]) for f in sorted(glob.glob('a[01]*.py'))]
with ThreadPoolExecutor(10) as ex: found=list(ex.map(lambda m:m.check(),mods))
data=rows(); head,body=data[0],data[1:]
keys={(r[1],r[2]) for r in body}
for m in mods:
    for k,v in m.CHANGE.items():
        assert k in keys,(m.NAME,k)
        r=next(r for r in body if (r[1],r[2])==k)
        if isinstance(v,tuple): r[2],r[3]=v
        else: r[3]=v
        r[4]='[আপডেট]'
    for k,n in getattr(m,'NOTE',{}).items():
        for r in body:
            if (r[1],r[2])==k or (k==('Color',r[2])): r[4]=(r[4]+' '+n).strip()
added=0
for m in mods:
    for sec,i,c,p in m.ADD:
        row=['FALSE',sec,i,c,f'[নতুন {p}]','','','']
        idx=[n for n,r in enumerate(body) if r[1]==sec]
        body.insert(idx[-1]+1 if idx else len(body),row); added+=1
head[7]=f'0 / {len(body)}'
with open('/mnt/user-data/outputs/EduHelp_frontend_checklist_v2.csv','w',encoding='utf-8-sig',newline='') as f:
    csv.writer(f).writerows([head]+body)
for m,x in zip(mods,found): print(m.NAME,len(m.ADD),len(m.CHANGE),x)
print('total',len(body),'added',added,'updated',sum('[আপডেট]' in r[4] for r in body))
for n,c,v,ok in importlib.import_module('a08_color').table(): print(n,c,[round(x,1) for x in v],ok)
