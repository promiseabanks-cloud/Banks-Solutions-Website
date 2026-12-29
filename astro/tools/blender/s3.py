import sys;sys.path.insert(0,'.')
from lib import *
args=sys.argv[1:];mode=args[0];W,H=map(int,args[1].split('x'));SPP=int(args[2]);OUT=args[3];P=H>W
s=reset(W,H,SPP);s.view_settings.view_transform='AgX';s.cycles.max_bounces=6
s.world.node_tree.nodes['Background'].inputs[0].default_value=(.03,.05,.07,1);s.world.node_tree.nodes['Background'].inputs[1].default_value=.25
conc=bump(mat('conc',(.13,.135,.14),.78),3.2,.13,10,.05,rough=(.55,.9))
# board marks on the concrete
nt=conc.node_tree;n=nt.nodes;p=n['Principled BSDF'];no=n.new('ShaderNodeTexNoise');no.inputs['Scale'].default_value=1.1;no.inputs['Detail'].default_value=9;tc=n.new('ShaderNodeTexCoord');mp=n.new('ShaderNodeMapping');mp.inputs['Scale'].default_value=(1,1,.35);nt.links.new(tc.outputs['Object'],mp.inputs[0]);nt.links.new(mp.outputs[0],no.inputs[0]);r=n.new('ShaderNodeValToRGB');r.color_ramp.elements[0].position=.3;r.color_ramp.elements[1].position=.72;r.color_ramp.elements[0].color=(.055,.058,.062,1);r.color_ramp.elements[1].color=(.2,.205,.21,1);nt.links.new(no.outputs[0],r.inputs[0]);nt.links.new(r.outputs[0],p.inputs['Base Color'])
water=bump(mat('water',(.004,.006,.007),.035,0,**{'Specular IOR Level':.75}),1.5,.10,3,.05,stretch=(1,2.4,1))
blk=mat('blk',(.01,.01,.011),.25,.6)
X=2.7
box((60,120,.1),(X,45,-.05),water,0)
# front wall with a phone-shaped opening
pw,ph=2.5,4.26;zc=.32+ph/2
def rr(w,h,r,cx=0,cy=0):
    Q=[]
    for sx,sy,a0 in((1,1,0),(-1,1,90),(-1,-1,180),(1,-1,270)):
        for i in range(13):
            a=math.radians(a0+90*i/12);Q.append((cx+sx*(w/2-r)+r*math.cos(a),cy+sy*(h/2-r)+r*math.sin(a)))
    return Q
wall=shape([[(-34,-2),(34,-2),(34,16),(-34,16)],rr(pw+.18,ph+.18,.34,0,zc)],.9,conc,0,(X,0,0),(math.pi/2,0,0))
shape([rr(pw+.18,ph+.18,.34),rr(pw,ph,.26)],1.0,blk,.012,(X,0,zc),(math.pi/2,0,0))
def screen(w,h,path,loc,rotz,strength,rad=.06,fade=False):
    Q=rr(w,h,rad);me=bpy.data.meshes.new('s');me.from_pydata([(x,0,y) for x,y in Q],[],[tuple(range(len(Q)))]);uv=me.uv_layers.new()
    im=bpy.data.images.load(os.path.abspath(path),check_existing=True);ia=im.size[0]/im.size[1];sa=w/h
    for lp in me.loops:
        v=me.vertices[lp.vertex_index].co;u=v.x/w+.5;q=v.z/h+.5
        if sa<ia:u=.5+(u-.5)*sa/ia
        else:q=1-(1-q)*ia/sa
        uv.data[lp.index].uv=(u,q)
    m=img_mat('i'+path,path,strength)
    if fade:
        nt=m.node_tree;n=nt.nodes;mix=n.new('ShaderNodeMixShader');tr=n.new('ShaderNodeBsdfTransparent');out=[a for a in n if a.type=='OUTPUT_MATERIAL'][0]
        nt.links.new(tr.outputs[0],mix.inputs[1]);nt.links.new(n['Principled BSDF'].outputs[0],mix.inputs[2]);nt.links.new(mix.outputs[0],out.inputs[0]);mix.inputs[0].default_value=1
        o=add('scr',me,m,loc,(0,0,rotz));return o,mix
    o=add('scr',me,m,loc,(0,0,rotz));return o
portal,mix=screen(pw,ph,'tex/%s.png'%os.environ.get('PHONE','kuupsy-phone-poster-v2'),(X,-.30,zc),0,2.1,.26,True)
# the hall
names=['bimbomesele-desktop-poster','1904solutions-desktop-poster-v2','ejshairworld-desktop-poster','peakstonelaw-desktop-poster','umihairbraids-desktop-poster','thestanleyjegedefoundation-desktop-poster','kuupsy-desktop-poster-v2','67bc-desktop-poster','theamorhotels-desktop-poster','cedrusmfb-desktop-poster']
sw,sh=5.6,3.5
for i,nm in enumerate(names):
    side=-1 if i%2==0 else 1;row=i//2;y=7.2+row*6.6+(0 if side<0 else 2.4);x=X+side*4.7;rz=-side*math.radians(38)
    rz=side*math.radians(-52) if False else -side*math.radians(-40)*-1
    o=screen(sw,sh,f'tex/{nm}.png',(x,y,.55+sh/2),-side*math.radians(42),1.55,.05)
    q=V=Vector((math.sin(-side*math.radians(42))*-1,math.cos(-side*math.radians(42)),0))
    b=box((sw+.1,.16,sh+.1),(x+q.x*.1,y+q.y*.1,.55+sh/2),blk,.02,(0,0,-side*math.radians(42)))
    box((.09,.12,.6),(x+q.x*.12,y+q.y*.12,.25),blk,.01,(0,0,-side*math.radians(42)))
for k in range(7):
    for side in(-1,1):
        box((.8,.8,15),(X+side*9.2,3.4+k*6.6,6),conc,.03)
        area((X+side*7.7,3.4+k*6.6,9),(X+side*9.0,3.4+k*6.6,0),.5,150,(.86,.93,1),1.4)
box((.4,70,16),(X-12.5,34,7),conc,0);box((.4,70,16),(X+12.5,34,7),conc,0);box((26,70,.4),(X,34,11),conc,0)
# daylight at the far end
YE=43
em=bpy.data.materials.new('day');em.use_nodes=True;pb=em.node_tree.nodes['Principled BSDF'];pb.inputs['Base Color'].default_value=(0,0,0,1);pb.inputs['Emission Color'].default_value=(1,.985,.95,1);pb.inputs['Emission Strength'].default_value=7
shape([[(-13,-1),(13,-1),(13,12),(-13,12)],[(-2.1,0),(2.1,0),(2.1,7.4),(-2.1,7.4)]],.5,conc,0,(X,YE,0),(math.pi/2,0,0))
box((14,.05,14),(X,YE+1.0,5),em,0)
# grazing light on the front wall
area((X-7,-1.3,11.5),(X-6.4,0,0),7,2600,(.80,.90,1),.5);area((X+8.0,-1.4,11.5),(X+7,0,0),5,900,(.80,.90,1),.5)
cam=camera((0,-10,1.7),(0,0,2),35)
def pose(t):
    a=seg(t,0,.40);b=max(0,(t-.30)/.70);
    # one continuous dolly: ease in, constant, ease out into the light
    L=[(-11.2,0),( -.9,.38),(YE+.6,1.0)]
    if t<.38:u=t/.38;u=u*u*(1.6-.6*u);y=-11.2+(10.3)*u
    else:
        u=(t-.38)/.62;v0=10.3*(2*1.6-3*.6)/.38*.62;D=YE+1.5;y=-.9+v0*u+(D-v0)*(u**1.7)
    cx0=-1.0 if not P else X-.0
    k=seg(t,.02,.34);x=cx0+(X-cx0)*k
    tx=(X-2.9 if not P else X)*(1-k)+X*k;z=1.75+.25*k
    aim(cam,(x,y,z),(tx+ (X-tx)*k,y+12,(2.25 if not P else 1.35)*(1-k)+2.15*k));cam.data.lens=32 if not P else 30
    mix.inputs[0].default_value=1-seg(t,.19,.35)
if __name__=='__main__':
    if mode=='still':
        # quiet views of the hall for inner pages
        V={'hall':((X,1.5,2.3),(X,20,2.2),26),'left':((X+1.5,11,1.9),(X-6,19,2.0),30),'right':((X-1.6,16,1.7),(X+6,25,2.1),30),'low':((X-.4,6,.75),(X+.6,24,2.6),24),'light':((X,31,2.0),(X,43,2.9),30)}
        for k in args[4].split(','):
            a,b,l=V[k];mix.inputs[0].default_value=0;aim(cam,a,b);cam.data.lens=l;render(os.path.abspath(f'{OUT}_{k}.png'))
    elif mode=='seq':
        N,a,b=map(int,args[4:7])
        for i in range(a,b):
            p=f'{OUT}/{i:03d}.png'
            if os.path.exists(p):continue
            pose(i/(N-1));render(os.path.abspath(p))
    else:
        for t in mode.split(','):pose(float(t));render(os.path.abspath(f'{OUT}_{t}.png'))
