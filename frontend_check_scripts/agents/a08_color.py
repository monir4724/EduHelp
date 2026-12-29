from common import *
NAME='রং ও contrast'
# name: bg, surface, ink, muted, primary, accent
P={'Aqua Study (সুপারিশ)':('#F6F9FA','#FFFFFF','#172A33','#4F646D','#12607A','#85CED1'),
'Indigo Calm':('#F7F7FC','#FFFFFF','#1C1D33','#575A75','#3D45B5','#C9CCF5'),
'Forest Focus':('#F6F9F6','#FFFFFF','#18291F','#506257','#1F6B4A','#BFE3CC'),
'Ocean Navy':('#F5F8FC','#FFFFFF','#14233A','#4D5E76','#1D4E89','#B9D7F5'),
'Plum Soft (আপনার বর্তমান ধারা)':('#F8F6FA','#FFFFFF','#241530','#655573','#5B2C83','#DCCBEA'),
'Teal ও Sun':('#F8FAF9','#FFFFFF','#142A2A','#4B6262','#0B6E69','#F6D77A'),
'Slate ও Coral':('#F7F8FA','#FFFFFF','#202733','#566172','#2F4A6D','#FFC2B0'),
'Aqua Night (dark)':('#0F1A1F','#17252C','#E6F0F2','#9FB4BB','#85CED1','#1F4A55')}
CHANGE={('Color','Brand: Plum #3B1456'):('Brand/Primary: Deep Aqua #12607A','সাদা text'),
('Color','Main action: Lime #D4F25A'):('Main action: #12607A fill','প্রতি screen-এ একটাই; সাদা text'),
('Color','Progress: Jade #0E7C66'):('Progress/Success: #1F7A4D','icon ও লেখা সহ'),
('Color','Quiz: Persimmon #FF7A59'):('Timer সতর্কতা: #8A5A00','শেষ ২ মিনিটে; লেখা সহ'),
('Color','তথ্য: Powder blue #C9DCFF'):('Accent tint: Aqua Splash #85CED1','Pantone 2027; শুধু background, text নয়; dark text'),
('Color','Background ও text'):('Background ও text','#F6F9FA, card #FFFFFF, text #172A33, গৌণ #4F646D')}
ADD=R('Color',('৬০-৩০-১০ অনুপাত','৬০ background, ৩০ surface/neutral, ১০ রং','P0'),
('আরাম যাচাই','বড় অংশে কম saturation; #000/#FFF পাশাপাশি লেখা নয়; ২০ মিনিট পড়ে দেখা','P0'),
('Color-blind test','Grayscale-এও অবস্থা বোঝা যায়','P0'),
('Error রং','#B3261E + icon + লেখা','P0'))
def table():
    out=[]
    for n,(bg,s,ink,mu,pr,ac) in P.items():
        btn='#0F1A1F' if 'dark' in n else '#FFFFFF'
        on_ac=ink
        v=(cr(ink,bg),cr(mu,bg),cr(btn,pr),cr(on_ac,ac))
        out.append((n,(bg,s,ink,mu,pr,ac,btn),v,all(x>=4.5 for x in v)))
    return out
def check():
    bad=[t[0] for t in table() if not t[3]]
    extra={'success':'#1F7A4D','warning':'#8A5A00','error':'#B3261E'}
    bad+=[k for k,c in extra.items() if cr(c,'#F6F9FA')<4.5]
    return ['contrast ব্যর্থ: '+', '.join(bad)] if bad else []
