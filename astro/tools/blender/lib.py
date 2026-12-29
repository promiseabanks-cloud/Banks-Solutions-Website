import bpy,math,sys,os
from mathutils import Vector
def reset(w,h,samples=48,bg=(0,0,0),bgs=0.0,transparent=False,look='AgX - Medium High Contrast'):
    bpy.ops.wm.read_factory_settings(use_empty=True)
    s=bpy.context.scene;s.render.engine='CYCLES';c=s.cycles
    c.device='CPU';c.samples=samples;c.use_adaptive_sampling=True;c.adaptive_threshold=0.05
    c.use_denoising=True;c.denoiser='OPENIMAGEDENOISE'
    c.max_bounces=8;c.transmission_bounces=8;c.glossy_bounces=5;c.diffuse_bounces=3;c.caustics_reflective=False;c.caustics_refractive=False
    c.sample_clamp_indirect=4
    s.render.use_persistent_data=True
    s.render.resolution_x=w;s.render.resolution_y=h;s.render.film_transparent=transparent
    s.render.image_settings.file_format='PNG';s.render.image_settings.color_mode='RGBA' if transparent else 'RGB'
    s.view_settings.view_transform='AgX'
    try:s.view_settings.look=look
    except Exception as e:print(e)
    wd=bpy.data.worlds.new('w');s.world=wd;wd.use_nodes=True
    b=wd.node_tree.nodes.get('Background') or wd.node_tree.nodes.new('ShaderNodeBackground')
    b.inputs[0].default_value=(*bg,1);b.inputs[1].default_value=bgs
    return s
def mat(name,color=(.5,.5,.5),rough=.5,metal=0,**k):
    m=bpy.data.materials.new(name);m.use_nodes=True;p=m.node_tree.nodes['Principled BSDF']
    p.inputs['Base Color'].default_value=(*color,1);p.inputs['Roughness'].default_value=rough;p.inputs['Metallic'].default_value=metal
    for a,v in k.items():
        p.inputs[a].default_value=v
    return m
def bump(m,scale=200,strength=.1,detail=6,dist=.01,stretch=None,rough=None):
    nt=m.node_tree;n=nt.nodes;p=n['Principled BSDF'];tc=n.new('ShaderNodeTexCoord');no=n.new('ShaderNodeTexNoise');no.inputs['Scale'].default_value=scale;no.inputs['Detail'].default_value=detail
    v=tc.outputs['Object']
    if stretch:
        mp=n.new('ShaderNodeMapping');mp.inputs['Scale'].default_value=stretch;nt.links.new(v,mp.inputs[0]);v=mp.outputs[0]
    nt.links.new(v,no.inputs['Vector']);b=n.new('ShaderNodeBump');b.inputs['Strength'].default_value=strength;b.inputs['Distance'].default_value=dist
    nt.links.new(no.outputs[0],b.inputs['Height']);nt.links.new(b.outputs[0],p.inputs['Normal'])
    if rough:
        r=n.new('ShaderNodeMapRange');r.inputs[3].default_value=rough[0];r.inputs[4].default_value=rough[1];nt.links.new(no.outputs[0],r.inputs[0]);nt.links.new(r.outputs[0],p.inputs['Roughness'])
    return m
def img_mat(name,path,strength=1.0,crop=None):
    m=bpy.data.materials.new(name);m.use_nodes=True;nt=m.node_tree;n=nt.nodes;p=n['Principled BSDF']
    t=n.new('ShaderNodeTexImage');t.image=bpy.data.images.load(os.path.abspath(path),check_existing=True);t.extension='EXTEND'
    nt.links.new(t.outputs[0],p.inputs['Emission Color']);p.inputs['Emission Strength'].default_value=strength
    p.inputs['Base Color'].default_value=(0,0,0,1);p.inputs['Roughness'].default_value=.12;p.inputs['Specular IOR Level'].default_value=.4
    return m
def area(loc,target,size,power,color=(1,1,1),sy=None,cam=False):
    l=bpy.data.lights.new('a','AREA');l.energy=power;l.color=color;l.size=size
    if sy:l.shape='RECTANGLE';l.size_y=sy
    o=bpy.data.objects.new('a',l);bpy.context.collection.objects.link(o);o.location=loc
    o.rotation_euler=(Vector(target)-Vector(loc)).to_track_quat('-Z','Y').to_euler()
    o.visible_camera=cam;return o
def add(me_name,data,m=None,loc=(0,0,0),rot=(0,0,0),parent=None):
    o=bpy.data.objects.new(me_name,data);bpy.context.collection.objects.link(o);o.location=loc;o.rotation_euler=rot
    if m:data.materials.append(m)
    if parent:o.parent=parent
    return o
def bevel(o,w=.01,seg=3,ang=35):
    b=o.modifiers.new('b','BEVEL');b.width=w;b.segments=seg;b.limit_method='ANGLE';b.angle_limit=math.radians(ang);b.harden_normals=False
    for p in getattr(o.data,'polygons',[]):p.use_smooth=True
    return o
def box(size,loc,m,bev=.01,rot=(0,0,0),parent=None):
    x,y,z=[a/2 for a in size]
    v=[(-x,-y,-z),(x,-y,-z),(x,y,-z),(-x,y,-z),(-x,-y,z),(x,-y,z),(x,y,z),(-x,y,z)]
    f=[(3,2,1,0),(4,5,6,7),(0,1,5,4),(1,2,6,5),(2,3,7,6),(3,0,4,7)]
    me=bpy.data.meshes.new('box');me.from_pydata(v,[],f);o=add('box',me,m,loc,rot,parent)
    if bev:bevel(o,bev)
    return o
def cyl(r,h,loc,m,seg=96,bev=.005,rot=(0,0,0),parent=None,r2=None):
    import bmesh
    bm=bmesh.new();bmesh.ops.create_cone(bm,cap_ends=True,segments=seg,radius1=r,radius2=r if r2 is None else r2,depth=h);me=bpy.data.meshes.new('c');bm.to_mesh(me);bm.free()
    o=add('cyl',me,m,loc,rot,parent)
    for p in me.polygons:p.use_smooth=True
    if bev:bevel(o,bev,2,40)
    return o
def ball(r,loc,m,parent=None):
    import bmesh
    bm=bmesh.new();bmesh.ops.create_uvsphere(bm,u_segments=96,v_segments=48,radius=r);me=bpy.data.meshes.new('s');bm.to_mesh(me);bm.free()
    for p in me.polygons:p.use_smooth=True
    return add('ball',me,m,loc,(0,0,0),parent)
def shape(outlines,depth,m,bev=0,loc=(0,0,0),rot=(0,0,0),parent=None,res=24):
    """filled extruded 2D shape; outlines: list of point lists (holes ok)"""
    cu=bpy.data.curves.new('sh','CURVE');cu.dimensions='2D';cu.fill_mode='BOTH';cu.extrude=depth/2-bev;cu.bevel_depth=bev;cu.bevel_resolution=3
    for pts in outlines:
        sp=cu.splines.new('POLY');sp.points.add(len(pts)-1)
        for i,p in enumerate(pts):sp.points[i].co=(p[0],p[1],0,1)
        sp.use_cyclic_u=True
    return add('shape',cu,m,loc,rot,parent)
def tube(pts,r,m,parent=None,cyclic=False,res=6,nurbs=False):
    cu=bpy.data.curves.new('t','CURVE');cu.dimensions='3D';cu.bevel_depth=r;cu.bevel_resolution=res;cu.use_fill_caps=True
    sp=cu.splines.new('NURBS' if nurbs else 'POLY');sp.points.add(len(pts)-1)
    for i,p in enumerate(pts):sp.points[i].co=(*p,1)
    sp.use_cyclic_u=cyclic
    if nurbs:sp.use_endpoint_u=True;sp.order_u=4;cu.resolution_u=12
    return add('tube',cu,m,parent=parent)
def camera(loc,target,lens=50,dof=None,f=2.8):
    c=bpy.data.cameras.new('c');c.lens=lens;o=bpy.data.objects.new('c',c);bpy.context.collection.objects.link(o);aim(o,loc,target)
    bpy.context.scene.camera=o
    if dof:c.dof.use_dof=True;c.dof.focus_distance=dof;c.dof.aperture_fstop=f
    return o
def aim(o,loc,target,roll=0):
    o.location=loc;q=(Vector(target)-Vector(loc)).to_track_quat('-Z','Y');o.rotation_euler=q.to_euler()
    if roll:o.rotation_euler.rotate_axis('Z',roll)
def render(path):
    s=bpy.context.scene;s.render.filepath=path;bpy.ops.render.render(write_still=True)
def ease(t):t=max(0,min(1,t));return t*t*t*(t*(t*6-15)+10)
def seg(t,a,b):return ease((t-a)/(b-a))
