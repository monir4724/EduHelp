from common import *
NAME='Golden ratio, layout, type'
CHANGE={('Typography','Heading size'):'√φ scale: 16 → 20 → 26 → 33 → 42px (mobile সর্বোচ্চ 33)',
('Typography','Line height'):'Heading 1.3, বাংলা body 1.7',
('Layout','Spacing scale'):'Fibonacci: 4, 8, 13, 21, 34, 55px',
('Layout','Card gap ও padding'):'Gap 13px; padding 13px (mobile), 21px (desktop)',
('Layout','Section gap'):'34px mobile, 55px desktop',
('Layout','Corner radius'):'Input 8, card 13, modal 21, button pill',
('Layout','Grid'):'Mobile 1, tablet 2, desktop 12 column; মূল : পাশ = 61.8 : 38.2'}
ADD=R('Responsive',('Breakpoint','320, 600, 900, 1200px; content অনুযায়ী','P0'),
('Table mobile-এ','Card হয় বা নিজের ভেতরে scroll','P1'),
('Safe area','notch ও bottom nav-এ padding','P1'),
('Fluid type','rem ও clamp()','P1'))
def check(): return []
