"""Turns Blender output into web assets. Usage: assets.py <render dir> [--fill]  (--fill copies the poster over anything not rendered yet)"""
import sys,os,shutil
from PIL import Image
R=sys.argv[1];FILL='--fill' in sys.argv;A=os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
G1,G2,G3=[f'{A}/{d}/public' for d in('generation-01-future-of-business','generation-02-quiet-revolution','generation-03-beyond-the-screen')]
CASES='1904-solutions 67bc bimbo-mesele peakstone-law umi-hair-braids ejs-hair-world cedrus-mfb kuupsy stanley-jegede-foundation amor-hotels'.split()
def put(src,dst,w=None,q=80,trim=False,fill=None):
    s=f'{R}/{src}.png'
    if not os.path.exists(s):
        if not(FILL and fill):return False
        s=f'{R}/{fill}.png'
        if not os.path.exists(s):return False
    im=Image.open(s)
    if im.mode=='RGBA' and trim:
        b=im.getchannel('A').point(lambda v:255 if v>6 else 0).getbbox();im=im.crop(b)
    if w and im.width!=w:im=im.resize((w,round(im.height*w/im.width)),Image.LANCZOS)
    os.makedirs(os.path.dirname(dst),exist_ok=True);im.save(dst,'WEBP',quality=q,method=6,alpha_quality=80);return True
def seq(d,n,dst,w,q):
    return sum(put(f'{d}/{i:03d}',f'{dst}/{i:02d}.webp',w,q) for i in range(n))
only=[a for a in sys.argv[2:] if a[0]!='-'] or['1','2','3']
miss=[]
def need(ok,n):
    if not ok:miss.append(n)
if '1' in only:
    need(seq('q1',60,f'{G1}/film',900,62)==60,'q1');seq('q1',60,f'{G1}/film/m',560,55)
    need(put('hero1_0',f'{G1}/film/poster.webp',1500,84,fill='s1_0'),'hero1');put('hero1_0',f'{G1}/film/poster-800.webp',800,80,fill='s1_0')
    need(put('q1/059',f'{G1}/film/open.webp',1000,80,fill='s1_1'),'open')
    for l in 'web apps auto ai care search'.split():need(put(f'still/g1_{l}',f'{G1}/layers/{l}.webp',900,82,fill='s1_.45'),l)
    for c in CASES:need(put(f'still/g1c_{c}',f'{G1}/cases/{c}.webp',900,82,fill='s1_0'),c)
if '2' in only:
    need(seq('q2',60,f'{G2}/film',1280,56)==60,'q2');need(seq('q2p',40,f'{G2}/film/m',640,54)==40,'q2p')
    need(put('hero2_0',f'{G2}/film/poster.webp',1920,80,fill='s2_0'),'hero2');put('q2p/000',f'{G2}/film/poster-m.webp',640,80,fill='s2p_0')
    for l in 'arch stairs helix wheel bowl wide'.split():need(put(f'still/g2_{l}',f'{G2}/stills/{l}.webp',1600,80,fill='s2_.5'),l)
    for c in CASES:need(put(f'still/g2w_{c}',f'{G2}/wall/{c}.webp',1400,80,fill='s2_.45'),c)
if '3' in only:
    need(seq('q3',56,f'{G3}/film',1280,56)==56,'q3');need(seq('q3p',40,f'{G3}/film/m',640,54)==40,'q3p')
    need(put('hero3_0',f'{G3}/film/poster.webp',1920,80,fill='s3_0'),'hero3');put('q3p/000',f'{G3}/film/poster-m.webp',640,80,fill='s3_0')
    for l in 'hall left right low light'.split():need(put(f'still/g3_{l}',f'{G3}/stills/{l}.webp',1600,80,fill='s3_.5'),l)
    for c in CASES:need(put(f'still/g3c_{c}_0',f'{G3}/portal/{c}.webp',1280,80,fill='s3_0'),c)
print('missing:',miss or 'none')
