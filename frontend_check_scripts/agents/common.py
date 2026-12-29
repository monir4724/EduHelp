import csv, glob, re
U='/mnt/user-data/uploads/'
def read(p): return open(glob.glob(U+p)[0],encoding='utf-8-sig').read()
PRD=lambda: read('*PRD*'); FE=lambda: read('frontend.md'); ST=lambda: read('system-structure.md'); AR=lambda: read('system-architecture.md')
def rows(): return list(csv.reader(read('*.csv').splitlines()))
def R(sec,*items): return [(sec,i,c,p) for i,c,p in items]
def lum(h):
    v=[int(h[i:i+2],16)/255 for i in (1,3,5)]
    v=[x/12.92 if x<=0.04045 else ((x+0.055)/1.055)**2.4 for x in v]
    return .2126*v[0]+.7152*v[1]+.0722*v[2]
def cr(a,b):
    x,y=sorted([lum(a),lum(b)],reverse=True); return (x+.05)/(y+.05)
