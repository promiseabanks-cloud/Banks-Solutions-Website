# Museum wall: one client site per frame, sunlit plaster (Gen 02 exhibition)
import sys;sys.path.insert(0,'.')
from lib import *
W,H=map(int,sys.argv[1].split('x'));SPP=int(sys.argv[2]);OUT=sys.argv[3];items=sys.argv[4:]
s=reset(W,H,SPP);s.view_settings.view_transform='Khronos PBR Neutral';s.view_settings.look='None';s.view_settings.exposure=-.42
plaster=bump(mat('plaster',(.83,.795,.74),.92),7,.22,9,.03);stone=bump(mat('stone',(.87,.84,.79),.85),16,.12,8,.02)
teal=mat('teal',(.006,.045,.05),.45,0,**{'Coat Weight':.3,'Coat Roughness':.25});brass=bump(mat('brass',(.70,.47,.2),.26,1),260,.03,rough=(.2,.36))
box((40,.4,16),(0,.2,4),plaster,0);box((40,16,.4),(0,-7.8,-2.0),stone,0)
sun=bpy.data.lights.new('sun','SUN');sun.energy=5.2;sun.angle=math.radians(1.3);sun.color=(1,.925,.83);so=bpy.data.objects.new('sun',sun);bpy.context.collection.objects.link(so)
w=s.world.node_tree.nodes['Background'];w.inputs[0].default_value=(.93,.95,1,1);w.inputs[1].default_value=.62
gob=bpy.data.objects.new('g',None);bpy.context.collection.objects.link(gob);blk=mat('blk',(0,0,0),1)
def bar(x,z,wd,h):
    o=box((wd,.05,h),(x,0,z),blk,0,parent=gob);o.visible_camera=False;o.visible_diffuse=False;o.visible_glossy=False
bar(-14,0,20,40);bar(14,0,20,40);bar(0,14,8,20);bar(0,-14,8,20);bar(0,0,.16,8);bar(0,1.4,8,.14);bar(0,-1.2,8,.14)
def printm(path):
    m=bpy.data.materials.new('p');m.use_nodes=True;nt=m.node_tree;p=nt.nodes['Principled BSDF'];t=nt.nodes.new('ShaderNodeTexImage');t.image=bpy.data.images.load(os.path.abspath(path));t.extension='EXTEND'
    nt.links.new(t.outputs[0],p.inputs['Base Color']);nt.links.new(t.outputs[0],p.inputs['Emission Color']);p.inputs['Emission Strength'].default_value=.32;p.inputs['Roughness'].default_value=.38;return m
def pic(w_,h_,x,z,path,fr,y=-.16):
    o=[box((w_+.16,.14,h_+.16),(x,y+.06,z),fr,.012)]
    me=bpy.data.meshes.new('pic');me.from_pydata([(-w_/2,0,-h_/2),(w_/2,0,-h_/2),(w_/2,0,h_/2),(-w_/2,0,h_/2)],[],[(0,1,2,3)]);uv=me.uv_layers.new()
    im=bpy.data.images.load(os.path.abspath(path));ia=im.size[0]/im.size[1];sa=w_/h_;v0=max(0,1-ia/sa);u0=max(0,(1-sa/ia)/2)
    for i,c in enumerate(((u0,v0),(1-u0,v0),(1-u0,1),(u0,1))):uv.data[i].uv=c
    o.append(add('pic',me,printm(path),(x,y-.012,z)));return o
cam=camera((0,-10,1),(0,0,1),50)
for k,it in enumerate(items):
    name,d,p=it.split(',');dirn=1 if k%2==0 else -1
    objs=pic(4.8,3.0,-.55,1.25,f'tex/{d}.png',teal)
    ph=Image=None
    im=bpy.data.images.load(os.path.abspath(f'tex/{p}.png'));ar=im.size[1]/im.size[0];hh=min(2.5,1.25*ar)
    objs+=pic(1.25,hh,2.75,1.25+1.5-hh/2,f'tex/{p}.png',brass)
    dv=Vector((.55*dirn,1,-.55)).normalized();so.rotation_euler=dv.to_track_quat('-Z','Y').to_euler();gob.location=Vector((.35,-1,1.5))-dv*11
    aim(cam,(-1.4*dirn+.4,-11.2,1.7),(.35,0,1.12));render(os.path.abspath(f'{OUT}_{name}.png'))
    for o in objs:bpy.data.objects.remove(o)
