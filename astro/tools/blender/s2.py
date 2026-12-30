import sys;sys.path.insert(0,'.')
from lib import *
import json
args=sys.argv[1:];mode=args[0];W,H=map(int,args[1].split('x'));SPP=int(args[2]);OUT=args[3]
s=reset(W,H,SPP);s.view_settings.view_transform='Khronos PBR Neutral';s.view_settings.look='None';s.view_settings.exposure=-.42;P=H>W
s.cycles.diffuse_bounces=4
plaster=bump(mat('plaster',(.83,.795,.74),.92),7,.22,9,.03)
stone=bump(mat('stone',(.87,.84,.79),.85),16,.12,8,.02)
brass=bump(mat('brass',(.70,.47,.2),.26,1),260,.03,rough=(.2,.36))
teal=mat('teal',(.006,.045,.05),.5,0,**{'Coat Weight':.3,'Coat Roughness':.25})
yellow=mat('yellow',(.95,.52,.008),.3,0,**{'Coat Weight':1.0,'Coat Roughness':.06})
# room: wall (y=0 plane, facing -y), floor, a return wall on the right
box((40,.4,16),(0,.2,4),plaster,0);box((40,16,.4),(0,-7.8,-3.2),stone,0)
R=.17                                                         # ball radius
# ---- the run: a spline the ball follows. x across, z up, y depth from the wall
def catmull(P,n=60):
    out=[];Q=[2*P[0]-P[1]]+P+[2*P[-1]-P[-2]]
    for i in range(1,len(Q)-2):
        a,b,c,d=Q[i-1:i+3]
        for k in range(n):
            t=k/n;out.append(.5*((2*b)+(c-a)*t+(2*a-5*b+4*c-d)*t*t+(3*b-a-3*c+d)*t**3))
    return out+[P[-1]]
V=Vector
def trough(path,m=stone,w=.27,th=.05,wall=True):
    """half-pipe swept along a path"""
    n=len(path);vs=[];fs=[];prof=[]
    K=14
    for k in range(K+1):
        a=math.pi+math.pi*k/K;prof.append((w*math.cos(a),w*.8*math.sin(a)+w*.35))
    for k in range(K+1):
        a=2*math.pi-math.pi*k/K;prof.append(((w+th)*math.cos(a),(w+th)*.82*math.sin(a)+w*.35))
    M=len(prof)
    for i,p in enumerate(path):
        t=(path[min(n-1,i+1)]-path[max(0,i-1)]).normalized();side=t.cross(V((0,0,1)))
        side=side.normalized() if side.length>1e-4 else V((0,-1,0));up=side.cross(t).normalized()
        for a,b in prof:vs.append(p+side*a+up*b)
    for i in range(n-1):
        for k in range(M):
            k2=(k+1)%M;fs.append((i*M+k,i*M+k2,(i+1)*M+k2,(i+1)*M+k))
    fs.append(tuple(range(M)));fs.append(tuple((n-1)*M+k for k in range(M))[::-1])
    me=bpy.data.meshes.new('tr');me.from_pydata(vs,[],fs);me.validate();o=add('trough',me,m)
    import bmesh
    bm=bmesh.new();bm.from_mesh(me);bmesh.ops.recalc_face_normals(bm,faces=bm.faces);bm.to_mesh(me);bm.free()
    bevel(o,.008,2,50);return o
def pin(p):                                                    # brass bracket back to the wall
    tube([(p.x,p.y,p.z-R-.12),(p.x,.05,p.z-R-.12)],.02,brass);cyl(.055,.03,(p.x,-.015,p.z-R-.12),brass,40,.004,(math.pi/2,0,0))
Y=-.75
# section A: long arc in from the upper left of the sculpture
A=catmull([V((2.0,Y,4.55)),V((3.2,Y,4.28)),V((4.6,Y,4.12)),V((5.9,Y,3.86)),V((6.5,Y-.5,3.72)),V((6.05,Y-1.0,3.58)),V((5.0,Y-1.02,3.42)),V((3.7,Y-1.0,3.22)),V((2.7,Y-.9,3.05))])
# section B: down the stair (three stone treads), handled as hops
stairs=[V((2.15,Y-.85,2.62)),V((1.65,Y-.85,2.2)),V((1.15,Y-.85,1.78))]
# section C: helix around a column
hx,hy=.55,-1.55;hr=.8;C=[]
for k in range(150):
    a=math.radians(70)-2*math.pi*1.62*k/149;C.append(V((hx+hr*math.cos(a)+.0,hy+hr*math.sin(a)*.95,1.32-1.62*k/149)))
# section D: last sweep to the bowl
e=C[-1];D_=catmull([e,e+V((.55,.12,-.06)),V((2.3,-1.35,-.62)),V((3.5,-1.3,-.86)),V((4.35,-1.3,-1.02))],50)[1:]
CD=C+D_
low=V((0,0,-R*.0))
trough([p-V((0,0,R*.72)) for p in A]);trough([p-V((0,0,R*.72)) for p in CD])
for p in (A[40],A[110],A[190]):pin(p)
for i in(300,390):pin(A[min(i,len(A)-1)])
for i,p in enumerate(stairs):box((.52,.95,.16),(p.x,p.y+.18,p.z-R-.08),stone,.02);box((.05,.9,.05),(p.x,p.y+.62,p.z-R-.1),brass,.01)
# column the helix wraps, base plinth, arch the ball rolls through, disc
cyl(.34,5.0,(hx,hy,-.7),stone,96,.02);cyl(.62,.16,(hx,hy,-2.93),stone,96,.02);cyl(.42,.05,(hx,hy,1.82),brass,96,.008)
def arch(x,y,z0,w,h,d,t,m):
    P1=[(-w/2-t,0),(-w/2-t,h)]+[(-(w/2+t)*math.cos(a),h+(w/2+t)*math.sin(a)) for a in [math.pi*k/40 for k in range(1,40)]]+[(w/2+t,h),(w/2+t,0),(w/2,0),(w/2,h)]+[((w/2)*math.cos(a),h+(w/2)*math.sin(a)) for a in [math.pi*k/40 for k in range(1,40)]]+[(-w/2,h),(-w/2,0)]
    return shape([P1],d,m,.012,(x,y,z0),(math.pi/2,0,math.pi/2))
arch(4.6,Y,3.5,.78,.75,.34,.16,teal)
box((.34,1.1,.1),(4.6,Y,3.46),teal,.012)
# rotating disc with notches, on a brass axle, that the ball passes under
wheel=bpy.data.objects.new('w',None);bpy.context.collection.objects.link(wheel);wheel.location=(5.35,-1.0,1.35)
pts=[]
wr=1.18
for k in range(12):
    a0=2*math.pi*k/12
    for j in range(10):a=a0+2*math.pi/12*.66*j/9;pts.append((wr*math.cos(a),wr*math.sin(a)))
    for j in range(8):
        a=a0+2*math.pi/12*(.66+.34*j/7);dd=.17*math.sin(math.pi*j/7);pts.append(((wr-dd)*math.cos(a),(wr-dd)*math.sin(a)))
hole=[(.26*math.cos(2*math.pi*k/60),.26*math.sin(2*math.pi*k/60)) for k in range(60)]
holes=[hole]+[[(.72*math.cos(b)+.17*math.cos(2*math.pi*k/40),.72*math.sin(b)+.17*math.sin(2*math.pi*k/40)) for k in range(40)] for b in [2*math.pi*q/5 for q in range(5)]]
shape([pts]+holes,.13,teal,.012,(0,0,0),(math.pi/2,0,0),wheel);cyl(.27,.2,(0,0,0),brass,80,.01,(math.pi/2,0,0),wheel);cyl(.05,1.2,(5.35,-.5,1.35),brass,40,.0,(math.pi/2,0,0))
# bowl at the end, on a plinth
bx,by,bz=4.72,-1.3,-1.42
box((1.25,1.25,1.42),(bx,by,-2.33),stone,.03)
n=22;prof=[(.0,.0),(.3,.02),(.5,.12),(.6,.3),(.55,.3),(.45,.16),(.28,.07),(0,.05)]
vs=[];fs=[];M=96
for k in range(M):
    a=2*math.pi*k/M
    for r_,z in prof:vs.append((r_*math.cos(a),r_*math.sin(a),z))
q=len(prof)
for k in range(M):
    for j in range(q-1):fs.append((k*q+j,((k+1)%M)*q+j,((k+1)%M)*q+j+1,k*q+j+1))
me=bpy.data.meshes.new('bowl');me.from_pydata(vs,[],fs);b=add('bowl',me,brass,(bx,by,-1.62));
import bmesh
bm=bmesh.new();bm.from_mesh(me);bmesh.ops.remove_doubles(bm,verts=bm.verts,dist=1e-4);bmesh.ops.recalc_face_normals(bm,faces=bm.faces);bm.to_mesh(me);bm.free()
for p in me.polygons:p.use_smooth=True
bm=b.modifiers.new('s','SUBSURF');bm.levels=2;bm.render_levels=2
# ---- ball motion: arc length with hops on the stairs
path=list(A)
def hop(a,b,h,n=26):
    return [V((a.x+(b.x-a.x)*t,a.y+(b.y-a.y)*t,a.z+(b.z-a.z)*t+4*h*t*(1-t))) for t in [k/n for k in range(1,n+1)]]
cur=A[-1];st=[V((p.x,p.y,p.z)) for p in stairs]
for p in st:path+=hop(cur,p,.16);cur=p
path+=hop(cur,CD[0],.12);path+=CD[1:];path+=hop(CD[-1],V((bx,by,-1.62+.07+R)),.08)
acc=[0]
for a,b_ in zip(path,path[1:]):acc.append(acc[-1]+(b_-a).length)
def at(u):
    d=max(0,min(1,u))*acc[-1];lo,hi=0,len(acc)-1
    while hi-lo>1:
        m=(lo+hi)//2
        if acc[m]<=d:lo=m
        else:hi=m
    f=(d-acc[lo])/max(1e-6,acc[hi]-acc[lo]);return path[lo].lerp(path[hi],f)
bl=ball(R,(0,0,0),yellow)
# ---- light: low sun through an unseen window (four panes), soft sky fill
sun=bpy.data.lights.new('sun','SUN');sun.energy=5.2;sun.angle=math.radians(1.1);sun.color=(1,.925,.83);so=bpy.data.objects.new('sun',sun);bpy.context.collection.objects.link(so)
w=s.world.node_tree.nodes['Background'];w.inputs[0].default_value=(.93,.95,1,1);w.inputs[1].default_value=.62
gob=bpy.data.objects.new('g',None);bpy.context.collection.objects.link(gob)
blk=mat('blk',(0,0,0),1)
def bar(x,z,wd,h):
    o=box((wd,.05,h),(x,0,z),blk,0,parent=gob);o.visible_camera=False;o.visible_diffuse=False;o.visible_glossy=False;return o
# window opening 7.2 x 7.6 with mullions, surrounded by blockers
bar(-17,0,20,40);bar(17,0,20,40);bar(0,14.6,14,20);bar(0,-14.2,14,20);bar(-2.4,0,.2,9);bar(2.4,0,.2,9);bar(0,1.5,14,.18);bar(0,-1.5,14,.18)
cam=camera((0,-10,1),(0,0,1),50)
def pose(t):
    u=.15+.85*t;bl.location=at(u);p=bl.location
    wheel.rotation_euler=(0,-t*1.9,0)
    d=V((.62-.10*t,1,-.50-.05*t)).normalized();so.rotation_euler=d.to_track_quat('-Z','Y').to_euler()
    c=V((1.7-1.3*t,-1,1.3));gob.location=c-d*11;gob.rotation_euler=(0,0,0)
    if P:
        g=seg(t,0,.14);x=3.35*(1-g)+(.55*p.x+1.5)*g;z=(1.35)*(1-g)+(.8*p.z+.3)*g
        aim(cam,(x-1.0,-14.6+4.4*g,z+.5),(x,0,z));cam.data.lens=50
    else:
        g=seg(t,.0,.16);out=seg(t,.86,1)
        fx=.55*(1-g)+(p.x*.62+.55)*g;fz=1.22*(1-g)+(p.z*.82+.22)*g
        fx=fx*(1-out)+2.2*out;fz=fz*(1-out)+(-.35)*out
        dist=17.2-7.6*g+3.2*out
        aim(cam,(fx-1.6+1.8*t,-dist,fz+1.9-.3*g),(fx,-.4,fz));cam.data.lens=50
if __name__=='__main__':
    if mode=='still':
        VW={'arch':((3.6,-6.2,4.9),(4.75,-.8,3.9),50,.10),'stairs':((.9,-7.2,3.6),(1.5,-.8,2.15),50,.36),'helix':((-.6,-6.6,2.0),(.7,-1.5,.35),50,.52),'wheel':((4.2,-7.6,2.2),(5.3,-1,1.35),50,.2),'bowl':((4.6,-6.4,.0),(5.55,-1.3,-1.2),50,1),'wide':((-.8,-19,3.2),(2.2,-.4,1.0),50,.3)}
        for k in args[4].split(','):
            a,b,l,t=VW[k];pose(t);aim(cam,a,b);cam.data.lens=l;render(os.path.abspath(f'{OUT}_{k}.png'))
    elif mode=='seq':
        N,a,b=map(int,args[4:7])
        for i in range(a,b):
            p=f'{OUT}/{i:03d}.png'
            if os.path.exists(p):continue
            pose(i/(N-1));render(os.path.abspath(p))
    else:
        for t in mode.split(','):pose(float(t));render(os.path.abspath(f'{OUT}_{t}.png'))
