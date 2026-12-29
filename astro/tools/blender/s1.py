import sys;sys.path.insert(0,'.')
from lib import *
import bmesh
args=sys.argv[1:];mode=args[0]           # frame spec: "t0,t1.." or "seq"
W=int(args[1]);SPP=int(args[2]);OUT=args[3]
s=reset(W,W,SPP,transparent=True)
S=1/30
def D(x0,cx,cy,r,d=0,rc=3.2,n=40):
    """outline of one half of the B, inset by d. y flipped so the mark reads upright"""
    x0=x0+d;r=r-d;rc=max(.4,rc-d*.6);P=[]
    for i in range(n+1):
        a=-math.pi/2+math.pi*i/n;P.append((cx+r*math.cos(a),cy+r*math.sin(a)))
    for (cxx,cyy,a0) in((x0+rc,cy+r-rc,math.pi/2),(x0+rc,cy-r+rc,math.pi)):
        for i in range(9):
            a=a0+math.pi/2*i/8;P.append((cxx+rc*math.cos(a),cyy+rc*math.sin(a)))
    return [((x-44)*S,(y-0)*S) for x,y in P]
HALF=[(12,51,19,17),(12,55,-20,16)]     # top, bottom (centre y, up = +)
def Dh(i,d=0,**k):return D(*HALF[i],d,**k)
def rrect(cx,cy,w,h,r=1,n=6):
    P=[]
    for sx,sy,a0 in((1,1,0),(-1,1,90),(-1,-1,180),(1,-1,270)):
        for i in range(n+1):
            a=math.radians(a0+90*i/n);P.append(((cx+sx*(w/2-r)+r*math.cos(a)-44)*S,(cy+sy*(h/2-r)+r*math.sin(a))*S))
    return P
def circ(cx,cy,r,n=48):return [((cx+r*math.cos(2*math.pi*i/n)-44)*S,(cy+r*math.sin(2*math.pi*i/n))*S) for i in range(n)]
def inside(i,x,y,d=0):
    x0,cx,cy,r=HALF[i];r-=d
    if abs(y-cy)>r or x<x0+d:return False
    return x<=cx or (x-cx)**2+(y-cy)**2<=r*r
# materials
black=bump(mat('black',(.012,.013,.014),.34,.0,**{'Specular IOR Level':.5}),900,.03)
anod=bump(mat('anod',(.05,.053,.056),.36,1),1400,.05)
alu=bump(mat('alu',(.62,.63,.64),.3,1),60,.05,stretch=(1,60,60),rough=(.22,.38))
steel=bump(mat('steel',(.55,.56,.58),.2,1),40,.03,stretch=(1,50,50),rough=(.14,.28))
brass=bump(mat('brass',(.72,.50,.22),.24,1),300,.03,rough=(.18,.32))
copper=bump(mat('copper',(.78,.36,.2),.27,1),300,.03,rough=(.2,.36))
gold=mat('gold',(.86,.6,.27),.22,1)
ceramic=mat('ceramic',(.02,.045,.048),.42,0,**{'Coat Weight':.3,'Coat Roughness':.2})
chipm=mat('chip',(.015,.016,.018),.12,.6,**{'Coat Weight':1.0,'Coat Roughness':.03})
ruby=mat('ruby',(.55,.02,.04),.08,0,**{'Coat Weight':1.0})
glass=mat('glass',(1,1,1),.0,0,**{'Transmission Weight':1.0,'IOR':1.45})
yellow=mat('yellow',(.95,.40,.004),.24,0,**{'Coat Weight':1.0,'Coat Roughness':.04})
layers=[]
def L(n):
    e=bpy.data.objects.new(n,None);bpy.context.collection.objects.link(e);layers.append(e);return e
T=.15
# 0 base: antenna loops on dark plate
a=L('search')
for i in(0,1):
    shape([Dh(i)],.07,black,.012,parent=a,loc=(0,0,-.03))
    for k in range(6):tube([(x,y,.02) for x,y in Dh(i,3+k*1.9)],.0085,copper,a,True,3)
    r=HALF[i];cyl(.07,.03,((r[1]-44-9)*S,r[2]*S,.02),steel,parent=a)
# 1 care: graphite tray with copper fins
a=L('care')
for i in(0,1):
    shape([Dh(i)],.045,anod,.01,parent=a,loc=(0,0,-.05))
    x0,cx,cy,r=HALF[i];y=cy-r+3
    while y<=cy+r-2.9:
        xr=cx+math.sqrt(max(0,(r-2.6)**2-(y-cy)**2))
        box(((xr-x0-3)*S,.017,.1),(((x0+3+xr)/2-44)*S,y*S,.02),copper,.003,parent=a);y+=1.62
# 2 ai: ceramic board, chip, gold traces
a=L('ai')
import random;random.seed(4)
for i in(0,1):
    shape([Dh(i)],.06,ceramic,.012,parent=a,loc=(0,0,-.03))
    x0,cx,cy,r=HALF[i];ccx=x0+ (22 if i==0 else 26);
    w=13 if i==0 else 11
    box((w*1.25*S,w*1.25*S,.03),((ccx-44)*S,cy*S,.012),gold,.006,parent=a)
    box((w*S,w*S,.05),((ccx-44)*S,cy*S,.035),chipm,.008,parent=a)
    n=9
    for side in range(4):
        for k in range(n):
            o=(k-(n-1)/2);u=o*w/n;st=w*.62;far=w*.62+2.6+abs(o)*.55;sp=u*1.75
            dx,dy=[(1,0),(-1,0),(0,1),(0,-1)][side]
            pts=[(st,u),(far,u),(far+abs(sp-u),sp),(60,sp)];P=[]
            q=[]
            for (l,t) in pts:q.append((ccx+(dx*l if dx else t),cy+(dy*l if dy else t)))
            # clip to the outline
            out=[]
            for A,B in zip(q,q[1:]):
                m=40
                for j in range(m+1):
                    x=A[0]+(B[0]-A[0])*j/m;y=A[1]+(B[1]-A[1])*j/m
                    if not inside(i,x,y,2.6):break
                    if not out or math.hypot(out[-1][0]-x,out[-1][1]-y)>.3:out.append((x,y))
                else:continue
                break
            if len(out)>2:
                tube([((x-44)*S,y*S,.003) for x,y in out],.0065,gold,a,False,2)
                x,y=out[-1];cyl(.017,.014,((x-44)*S,y*S,.004),gold,20,0,parent=a)
    for k in range(14):
        x=x0+4+random.random()*(cx-x0+r*.6);y=cy+(random.random()*2-1)*(r-4)
        if inside(i,x,y,4) and (abs(x-ccx)>w*.9 or abs(y-cy)>w*.9):box((1.5*S,.8*S,.035),((x-44)*S,y*S,.015),black if k%2 else alu,.003,parent=a)
# 3 automation: gear train
a=L('auto');gears=[]
def gear(x,y,R,teeth,m,z,h=.05,ph=0,spokes=5):
    add_=.05*0+1.05;P=[]
    for k in range(teeth):
        for f,rr in((-.27,R-add_),(-.17,R+add_*.85),(.17,R+add_*.85),(.27,R-add_)):
            t=2*math.pi*(k+f)/teeth;P.append((rr*math.cos(t)*S,rr*math.sin(t)*S))
    holes=[]
    if R>5:
        for k in range(spokes):
            a0=2*math.pi*k/spokes+.16;a1=2*math.pi*(k+1)/spokes-.16;ri,ro=R*.34,R*.74;H=[]
            for j in range(9):t=a0+(a1-a0)*j/8;H.append((ro*math.cos(t)*S,ro*math.sin(t)*S))
            for j in range(9):t=a1-(a1-a0)*j/8;H.append((ri*math.cos(t)*S,ri*math.sin(t)*S))
            holes.append(H)
    o=shape([P]+holes,h,m,.004,((x-44)*S,y*S,z),parent=a)
    cyl(1.5*S,h+.03,((x-44)*S,y*S,z),steel,40,.004,parent=a);cyl(.75*S,.012,((x-44)*S,y*S,z+h/2+.02),ruby,24,.003,parent=a)
    gears.append((o,teeth,ph));o['ph']=ph;return o
for i in(0,1):shape([Dh(i),Dh(i,2.6)],.13,anod,.008,parent=a);shape([Dh(i,2.4)],.03,black,.0,parent=a,loc=(0,0,-.05))
G=[(24.5,20,9.6,30,brass,1),(41.4,20.6,7.4,23,steel,-1),(55.4,18.2,6.7,21,brass,1),(25,-20.4,9,28,steel,1),(40.6,-19,6.7,21,brass,-1),(55.6,-20.6,8.4,26,brass,1)]
gear_objs=[(gear(x,y,R,t,m,0),t,d) for x,y,R,t,m,d in G]
for x,y in((16.6,31.5),(35.2,31.3),(16.4,8),(47.5,8.2),(16.2,-31.8),(47.2,-31.2),(34.5,-8.6)):cyl(1.15*S,.05,((x-44)*S,y*S,0),steel,28,.006,parent=a)
# 4 web apps: milled aluminium, modular pockets
a=L('apps')
pk=[[(20.5,27,11,12),(20.5,11,11,12),(34,27,11,12),(34,11,11,12)],[(20.5,-12.3,11,10.5),(20.5,-27.3,11,11),(35,-20,13,26)]]
for i in(0,1):
    holes=[rrect(x,y,w,h,1.6) for x,y,w,h in pk[i]]
    x0,cx,cy,r=HALF[i]
    H=[];rr=r-3.6;xs=(43.5 if i==0 else 45.5)-cx;xs=max(-rr*.95,xs)
    a1=math.acos(max(-1,min(1,xs/rr))) if abs(xs)<rr else math.pi/2
    a1=min(a1,math.pi*.5)
    for j in range(25):t=-a1+2*a1*j/24;H.append(((cx+rr*math.cos(t)-44)*S,(cy+rr*math.sin(t))*S))
    H.append(((43.2-44)*S if i==0 else (45.2-44)*S,(cy+rr*math.sin(a1))*S));H.append(((43.2-44)*S if i==0 else (45.2-44)*S,(cy-rr*math.sin(a1))*S))
    shape([Dh(i)]+holes+[H],.13,alu,.009,parent=a)
    for x,y,w,h in pk[i][:]:shape([rrect(x,y,w-.6,h-.6,1.3)],.02,black,0,parent=a,loc=(0,0,-.045))
    for x,y in((x0+2.1,cy+r-2.1),(x0+2.1,cy-r+2.1)):cyl(.9*S,.01,((x-44)*S,y*S,.067),steel,24,.002,parent=a)
# 5 websites: real client sites under glass
a=L('web')
for i,im in((0,os.environ.get('TOP','1904solutions-desktop-poster-v2')),(1,os.environ.get('BOT','kuupsy-desktop-poster-v2'))):
    shape([Dh(i),Dh(i,1.5)],.12,anod,.01,parent=a)
    im_m=img_mat('im%d'%i,f'tex/{im}.png',1.5)
    pts=Dh(i,1.4);me=bpy.data.meshes.new('scr');me.from_pydata([(x,y,0) for x,y in pts],[],[tuple(range(len(pts)))])
    uv=me.uv_layers.new();x0,cx,cy,r=HALF[i];xa,xb=(x0-44)*S,(cx+r-44)*S;ya,yb=(cy-r)*S,(cy+r)*S
    asp=(xb-xa)/(yb-ya);img=1.6
    for lp in me.loops:
        v=me.vertices[lp.vertex_index].co;u=(v.x-xa)/(xb-xa);w=(v.y-ya)/(yb-ya)
        if asp>img:w=1-(1-w)*img/asp
        uv.data[lp.index].uv=(u,w)
    o=add('screen',me,im_m,(0,0,.03),parent=a)
    shape([Dh(i,1.55)],.02,glass,.006,parent=a,loc=(0,0,.05))
# guide rods
rods=[]
for x,y in((16.4,8.2),(16.4,-31.5),(16.4,31.5),(46,-8.6)):
    o=cyl(.55*S,1,((x-44)*S,y*S,0),steel,20,0);rods.append(o)
dot=ball(6.5*S,((83-44)*S,-1*S,0),yellow)
root=bpy.data.objects.new('root',None);bpy.context.collection.objects.link(root)
for o in layers+rods+[dot]:o.parent=root
# studio
area((-2.5,-4.5,6),(0,0,0),3.2,520,(1,.985,.96),2)
area((-3.2,5.2,5.2),(0,0,0),.5,150,(1,1,1),5)
area((5.5,2.2,1.2),(0,0,.0),1.4,380,(.93,.97,1),6)
area((-5.5,1.0,.6),(0,0,.0),1.0,330,(.95,.98,1),6)
area((1.5,-7,.4),(0,0,-.2),5,170,(1,.98,.95),1.0)
area((0,6.5,2.6),(0,0,0),7,240,(.96,.98,1),.7)
s.world.node_tree.nodes['Background'].inputs[1].default_value=.0
cam=camera((0,-10,8),(0,0,0),85)
def pose(t):
    e=seg(t,.08,.92)
    gap=.155+e*.5
    for i,o in enumerate(layers):o.location=(0,0,(i-2.5)*gap)
    for o in rods:o.scale=(1,1,5*gap+.02 if e>.02 else .3)
    # the dot (one enquiry) climbs past every layer
    c=seg(t,.12,.95);dot.location=((83-44)*S+.12*math.sin(math.pi*c),-1*S,(-2.5+5*c)*gap if c>0 else -2.5*gap*0)
    z0=0;dot.location.z=(1-e)*0+e*((-2.5+5*c)*gap)
    root.rotation_euler=(0,0,math.radians(-14-26*ease(t)))
    for o,n,d in gear_objs:o.rotation_euler=(0,0,d*(t*5.2*24/n)+(math.pi/n if d<0 else 0))
    el=math.radians(60-33*ease(min(1,t*1.12)));dist=9.0+3.0*e
    aim(cam,(dist*math.cos(el)*math.sin(math.radians(6)),-dist*math.cos(el)*math.cos(math.radians(6)),dist*math.sin(el)),(.22-.1*e,0,-.02))
def project():
    from bpy_extras.object_utils import world_to_camera_view as w
    bpy.context.view_layer.update();r={}
    for o in layers+[dot]:
        r[o.name]=[[round(c,4) for c in w(s,cam,o.matrix_world@Vector(p))[:2]] for p in((.95,.6,0),(-1.05,0,0),(1.0,-.65,0))]
    return r
if __name__=='__main__':
    if mode=='layers':
        pose(1)
        for i,o in enumerate(layers):
            for q in layers:
                for c in q.children:c.hide_render=(q is not o)
            for q in rods+[dot]:q.hide_render=True
            o.location=(0,0,0);root.rotation_euler=(0,0,math.radians(-28))
            el=math.radians(36);aim(cam,(0,-8.6*math.cos(el),8.6*math.sin(el)),(.02,0,-.06))
            render(os.path.abspath(f'{OUT}_{o.name}.png'))
    elif mode=='case':
        pose(0);root.rotation_euler=(0,0,math.radians(-18));dot.hide_render=False
        el=math.radians(50);aim(cam,(0,-9.2*math.cos(el),9.2*math.sin(el)),(.22,0,0));render(os.path.abspath(OUT+'.png'))
    elif mode=='seq':
        N=int(args[4]);a,b,step=int(args[5]),int(args[6]),1
        fr=range(a,b)
        for i in fr:
            p=f'{OUT}/{i:03d}.png'
            if os.path.exists(p):continue
            pose(i/(N-1));render(os.path.abspath(p))
        if a==0:
            import json;pose(1);json.dump(project(),open(OUT+'/points.json','w'))
    else:
        for t in mode.split(','):pose(float(t));render(os.path.abspath(f'{OUT}_{t}.png'))
