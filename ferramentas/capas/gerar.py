# Gera as capas 3D do portal com o Blender (pacote bpy 4.5, Python 3.11).
# Uso: python gerar.py palco,vinil 1000 56 pasta_de_saida   (depois converta os PNG para img/<nome>.webp)
import bpy, math, sys, random, time
from mathutils import Vector, Matrix
from math import pi, sin, cos, radians as R
nomes, tam, amostras, saida = sys.argv[1].split(','), int(sys.argv[2]), int(sys.argv[3]), sys.argv[4]

def hexc(h):
    h = h if len(h)==7 else '#'+''.join(x*2 for x in h[1:])
    c=[int(h[i:i+2],16)/255 for i in (1,3,5)]
    return tuple(x/12.92 if x<=.04045 else ((x+.055)/1.055)**2.4 for x in c)+(1,)
def M(cor, r=.22, metal=0, coat=1, trans=0, emi=0, sss=0, ior=1.45, irid=0):
    m=bpy.data.materials.new('m'); m.use_nodes=True; b=m.node_tree.nodes['Principled BSDF']; I=b.inputs
    I['Base Color'].default_value=hexc(cor); I['Roughness'].default_value=r; I['Metallic'].default_value=metal
    I['Coat Weight'].default_value=coat; I['Coat Roughness'].default_value=.05; I['Transmission Weight'].default_value=trans; I['IOR'].default_value=ior
    if irid: I['Thin Film Thickness'].default_value=irid; I['Thin Film IOR'].default_value=1.5
    if emi: I['Emission Color'].default_value=hexc(cor); I['Emission Strength'].default_value=emi
    if sss: I['Subsurface Weight'].default_value=sss; I['Subsurface Radius'].default_value=(.3,.15,.12)
    return m
ouro=lambda:M('#ffcb52',.17,.86,.6); cromo=lambda:M('#e9e4f2',.1,1,0); 
def fim(o,m,sm=True):
    if m: o.data.materials.clear(); o.data.materials.append(m)
    if sm and o.type=='MESH':
        for p in o.data.polygons: p.use_smooth=True
    return o
def pai(o):
    o.parent=G[0]; return o
def esf(x,y,z,r,m,s=(1,1,1),rot=(0,0,0)):
    bpy.ops.mesh.primitive_uv_sphere_add(segments=64,ring_count=32,radius=r,location=(x,y,z),rotation=rot); o=bpy.context.object; o.scale=s; return pai(fim(o,m))
def bev(o,w,seg=6):
    b=o.modifiers.new('b','BEVEL'); b.width=w; b.segments=seg; b.limit_method='ANGLE'; b.angle_limit=R(40)
    o.modifiers.new('w','WEIGHTED_NORMAL'); return o
def cubo(x,y,z,sx,sy,sz,m,w=.1,rot=(0,0,0)):
    bpy.ops.mesh.primitive_cube_add(size=1,location=(x,y,z),rotation=rot); o=bpy.context.object; o.scale=(sx,sy,sz); bpy.ops.object.transform_apply(location=False,rotation=False)
    return pai(bev(fim(o,m),w,8))
def cil(x,y,z,r,h,m,rot=(0,0,0),w=.03,r2=None):
    if r2 is None: bpy.ops.mesh.primitive_cylinder_add(vertices=96,radius=r,depth=h,location=(x,y,z),rotation=rot)
    else: bpy.ops.mesh.primitive_cone_add(vertices=96,radius1=r,radius2=r2,depth=h,location=(x,y,z),rotation=rot)
    return pai(bev(fim(bpy.context.object,m),w,5))
FR=(pi/2,0,0)
def tor(x,y,z,R1,r,m,rot=FR):
    bpy.ops.mesh.primitive_torus_add(major_segments=96,minor_segments=32,major_radius=R1,minor_radius=r,location=(x,y,z),rotation=rot); return pai(fim(bpy.context.object,m))
def tubo(pts,r,m,ciclo=False):
    c=bpy.data.curves.new('c','CURVE'); c.dimensions='3D'; c.bevel_depth=r; c.bevel_resolution=8; c.resolution_u=16; c.use_fill_caps=True
    s=c.splines.new('BEZIER'); s.bezier_points.add(len(pts)-1); s.use_cyclic_u=ciclo
    for p,q in zip(s.bezier_points,pts): p.co=q; p.handle_left_type=p.handle_right_type='AUTO'
    o=bpy.data.objects.new('t',c); bpy.context.collection.objects.link(o); o.data.materials.append(m); pai(o)
    if not ciclo:
        for q in (pts[0],pts[-1]): esf(*q,r,m)
    return o
def forma(pts,prof,m,x=0,y=0,z=0,s=1,rot=(0,0,0),b=.08,suave=False):
    """contorno no plano XZ, inflado"""
    c=bpy.data.curves.new('f','CURVE'); c.dimensions='2D'; c.fill_mode='BOTH'; c.extrude=prof; c.bevel_depth=b; c.bevel_resolution=8; c.resolution_u=24
    s_=c.splines.new('BEZIER'); s_.bezier_points.add(len(pts)-1); s_.use_cyclic_u=True
    for p,q in zip(s_.bezier_points,pts): p.co=(q[0],q[1],0); p.handle_left_type=p.handle_right_type='AUTO' if suave else 'VECTOR'
    o=bpy.data.objects.new('f',c); bpy.context.collection.objects.link(o); o.data.materials.append(m)
    o.matrix_basis=Matrix.Translation((x,y,z))@Matrix.Rotation(rot[1],4,'Y')@Matrix.Rotation(rot[2],4,'Z')@Matrix.Rotation(pi/2+rot[0],4,'X')@Matrix.Scale(s,4); return pai(o)
def estrela(x,y,z,s,m,rot=(0,0,0)):
    return forma([((1 if i%2==0 else .52)*sin(i*pi/5),(1 if i%2==0 else .52)*cos(i*pi/5)) for i in range(10)],.1,m,x,y,z,s,rot,.2)
def coracao(x,y,z,s,m,rot=(0,0,0)):
    return forma([(16*sin(t)**3/16,(13*cos(t)-5*cos(2*t)-2*cos(3*t)-cos(4*t))/16) for t in [i*2*pi/40 for i in range(40)]],.12,m,x,y,z,s,rot,.22,True)
def torno(perfil,m,x=0,y=0,z=0):
    me=bpy.data.meshes.new('l'); n=96; v=[];f=[]
    for r,h in perfil: v+= [(r*cos(2*pi*i/n),r*sin(2*pi*i/n),h) for i in range(n)]
    for j in range(len(perfil)-1):
        for i in range(n): f.append((j*n+i,j*n+(i+1)%n,(j+1)*n+(i+1)%n,(j+1)*n+i))
    me.from_pydata(v,[],f); o=bpy.data.objects.new('l',me); bpy.context.collection.objects.link(o); o.location=(x,y,z); return pai(fim(o,m))
def suaviza(p,k=10):
    out=[]
    P=[p[0]]+p+[p[-1]]
    for i in range(1,len(P)-2):
        for j in range(k):
            t=j/k; a,b,c,d=P[i-1],P[i],P[i+1],P[i+2]
            out.append(tuple(.5*((2*b[q])+(-a[q]+c[q])*t+(2*a[q]-5*b[q]+4*c[q]-d[q])*t*t+(-a[q]+3*b[q]-3*c[q]+d[q])*t**3) for q in (0,1)))
    return out+[p[-1]]
def brilho(x,y,z,s,m): # faísca de 4 pontas
    return forma([((1 if i%2==0 else .3)*sin(i*pi/4),(1 if i%2==0 else .3)*cos(i*pi/4)) for i in range(8)],.03,m,x,y,z,s,(0,0,0),.1)
def nota(x,y,z,s,m,rot=0):
    a=G[0]; e=bpy.data.objects.new('n',None); bpy.context.collection.objects.link(e); e.parent=a; G[0]=e
    esf(-.42,0,-.7,.3,m,(1.15,.7,.85)); esf(.52,0,-.55,.3,m,(1.15,.7,.85)); tubo([(-.16,0,-.65),(-.16,0,.6)],.085,m); tubo([(.78,0,-.5),(.78,0,.75)],.085,m); cubo(.31,0,.68,1.1,.2,.32,m,.09,(0,-R(9),0))
    G[0]=a; e.location=(x,y,z); e.scale=(s,)*3; e.rotation_euler=(0,rot,0)

def c_palco():
    p=M('#ff2f78'); g=ouro(); c=cromo()
    G[0].rotation_euler=(0,R(24),R(-12))
    esf(0,0,.75,.92,c,(1,1,1.04))
    for i in range(-4,5):
        a=i*R(17); 
        if abs(i)<5: tor(0,0,.75+.95*sin(a),.95*cos(a)+.012,.028,M('#8d86a3',.25,1,0),(0,0,0))
    for i in range(12): tor(0,0,.75,.955,.022,M('#8d86a3',.25,1,0),(pi/2,0,i*pi/12))
    cil(0,0,.62,1.02,.24,g,w=.09)
    cil(0,0,-.28,.72,.36,M('#2a1030',.3),w=.1,r2=.86) ; cil(0,0,-1.35,.36,2.0,p,w=.12,r2=.62)
    cubo(0,-.55,-.85,.2,.16,.42,M('#fff1f6'),.07,(R(-7),0,0)); cil(0,0,-2.3,.33,.14,g)
    G[0]=raiz(); nota(-1.75,-.2,.75,.62,M('#ffd23f'),-.25); estrela(1.75,.2,-.9,.42,M('#5ad7ff'),(0,.3,0)); brilho(-1.45,0,-1.05,.34,M('#fff',emi=.4)); esf(1.95,0,.95,.16,p)
def c_vinil():
    G[0].rotation_euler=(R(-8),R(-10),R(24))
    cubo(-.45,.12,0,2.9,.16,2.9,M('#ff2f78'),.07); coracao(-.62,-.05,-.02,.78,M('#ffc9dc',.2)); 
    cil(.85,.32,.05,1.42,.07,M('#17101f',.18),FR,.02)
    for r in (1.3,1.18,1.06,.94,.82,.7): tor(.85,.285,.05,r,.012,M('#3a2c4d',.15))
    cil(.85,.27,.05,.52,.06,M('#ffd23f'),FR,.02); cil(.85,.23,.05,.08,.06,M('#17101f'),FR,.01)
    G[0]=raiz(); nota(1.75,-.5,1.35,.45,M('#5ad7ff'),.2); estrela(-1.75,-.5,-1.35,.4,ouro(),(0,-.3,0)); brilho(1.7,-.4,-1.4,.3,M('#fff',emi=.4))
def c_radio():
    G[0].rotation_euler=(R(-4),R(-12),R(26)); G[0].scale=(.84,)*3
    a=M('#ffb321'); pr=M('#241433',.35)
    cubo(0,0,-.35,1.7,.8,3.1,a,.28); cubo(0,-.36,-.35,1.42,.2,2.8,pr,.16)
    cubo(0,-.48,.55,1.14,.08,.62,M('#7dffd9',.3,emi=.9),.05)
    for i,h in enumerate((.12,.2,.28,.38,.3)): cubo(-.34+i*.17,-.53,.36+h/2,.1,.04,h,M('#0d4a44',.4),.02)
    for i in range(5):
        for j in range(4): esf(-.42+i*.21,-.47,-.02-j*.2,.058,M('#5b4472',.3))
    cil(-.35,-.5,-1.2,.2,.14,M('#ff2f78'),FR,.05); cil(.35,-.5,-1.2,.2,.14,M('#7c5cff'),FR,.05); 
    cil(-.5,0,1.95,.13,1.7,pr,w=.05,r2=.1); esf(-.5,0,2.85,.16,M('#ff2f78')); cil(.38,0,1.32,.24,.28,M('#ff2f78'),w=.07); cubo(-.92,0,.1,.16,.4,.8,M('#ff2f78'),.07)
    G[0]=raiz()
    for r in (.5,.88,1.26): tubo([(.05+r*cos(t),.4,1.55+r*sin(t)) for t in [R(-28+k*14) for k in range(5)]],.085,M('#fff',emi=.5))
    brilho(-1.75,0,.9,.32,M('#fff',emi=.4)); esf(-1.7,-.2,-1.2,.2,M('#7c5cff')); estrela(1.7,-.3,-1.25,.38,M('#ff2f78'))
def c_beisebol():
    G[0].rotation_euler=(0,R(38),0)
    torno(suaviza([(0,-2.3),(.24,-2.28),(.26,-2.14),(.16,-2.0),(.15,-1.0),(.24,0),(.41,1.2),(.45,1.9),(.36,2.2),(0,2.28)]),M('#ffb052',.25),.35,.75,.1); cil(.35,.75,-1.4,.172,1.0,M('#ff2f78',.4),w=.02)
    G[0]=raiz(); G[0].rotation_euler=(R(18),R(-14),R(22)); G[0].location=(-.28,-.35,-.05)
    esf(0,0,0,1.28,M('#fffaf2',.42,coat=.3)); v=M('#ff2342',.35)
    def cos_(t,A=.44): 
        x=cos(t)*(1-A*0)+0; 
        a,b=.75,.25; return Vector((a*cos(t)+b*cos(3*t),a*sin(t)-b*sin(3*t),2*math.sqrt(a*b)*sin(2*t))).normalized()*1.285
    N=84; pts=[cos_(i*2*pi/N) for i in range(N)]; tubo([tuple(p) for p in pts],.014,v,True)
    for i in range(N):
        p=pts[i]; d=(pts[(i+1)%N]-pts[i-1]).normalized(); l=p.normalized().cross(d)
        for s in (1,-1):
            q=(p+l*s*.15+d*.07).normalized()*1.29; tubo([tuple(p*1.004),tuple(q)],.02,v)
    G[0]=raiz(); estrela(-1.8,-.2,1.35,.4,M('#ffd23f'),(0,-.3,0)); brilho(1.75,0,-.2,.32,M('#fff',emi=.4)); esf(1.5,-.3,-1.5,.2,M('#5ad7ff'))
def c_retrato():
    G[0].rotation_euler=(R(-3),R(-5),R(-20)); g=ouro()
    P=[(.95*cos(t),1.3*sin(t)) for t in [i*2*pi/40 for i in range(40)]]
    tubo([(1.12*x,0,1.12*z) for x,z in P],.2,g,True); tubo([(.92*x,-.12,.92*z) for x,z in P],.07,g,True)
    for i in range(20): t=i*2*pi/20; esf(1.12*1.2*.95*cos(t),-.02,1.14*1.16*1.3*sin(t),.13,g)
    o=cil(0,.1,0,1,.1,M('#3b0a3f',.25),FR,.01); o.scale=(1,1.35,1)
    coracao(0,-.22,1.78,.3,M('#ff1f4f'))
    forma([(cos(t),sin(t)) for t in [R(50+i*26) for i in range(11)]]+[(.32+.78*cos(t),.12+.78*sin(t)) for t in [R(310-i*26) for i in range(11)]],.05,M('#ffe9a8',emi=.5),-.05,-.08,.28,.52,(0,0,0),.07,True)
    def morc(x,y,z,s,r=0): forma([(0,.18),(.1,.36),(.16,.16),(.45,.42),(1,.3),(.82,.02),(.6,.08),(.48,-.14),(.26,-.04),(0,-.36),(-.26,-.04),(-.48,-.14),(-.6,.08),(-.82,.02),(-1,.3),(-.45,.42),(-.16,.16),(-.1,.36)],.03,M('#ff1f4f'),x,y,z,s,(0,r,0),.05)
    morc(.12,-.25,-.55,.5,.12)
    G[0]=raiz(); morc(1.75,-.4,1.15,.5,-.3); morc(-1.75,-.3,-.75,.42,.3); brilho(-1.65,0,1.2,.32,M('#fff',emi=.4)); esf(1.65,-.4,-1.25,.2,M('#7c5cff'))
def c_vila():
    G[0].rotation_euler=(0,R(-7),0)
    j=M('#48dcb0',.12,sss=.15); g=ouro()
    torno(suaviza([(0,-1.75),(.5,-1.74),(.56,-1.62),(.62,-1.3),(1.02,-.4),(1.12,.25),(.86,.85),(.42,1.14),(.36,1.42),(.55,1.72),(.6,1.78),(.5,1.76),(.3,1.45)]),j,-.3)
    tor(-.3,0,1.76,.55,.055,g,(0,0,0)); tor(-.3,0,1.16,.42,.05,g,(0,0,0)); tor(-.3,0,-1.66,.55,.07,g,(0,0,0))
    for k,(h,am) in enumerate(((-.35,.13),(-.6,.13))):
        r=lambda z:1.02+.1*max(0,(z+.4)/.65)-.42*max(0,(-.4-z)/.9)
        pts=[]
        for i in range(60): t=i*2*pi/60; z=h+am*sin(9*t); pts.append((-.3+(r(z)+.03)*cos(t),(r(z)+.03)*sin(t),z))
        tubo(pts,.035,M('#eafff7'),True)
    cil(-.3,-1.1,.32,.3,.1,g,FR,.03); estrela(-.3,-1.2,.32,.14,M('#ff2f78'))
    G[0]=raiz(); G[0].rotation_euler=(R(-8),R(18),R(-25)); G[0].location=(1.05,-.95,-1.0)
    for i in range(8):
        a0=i*pi/4; tubo([(.62*cos(a0+k*pi/20),0,.62*sin(a0+k*pi/20)) for k in range(6)],.235,M('#ff2f55' if i%2 else '#fff6f3'))
    G[0]=raiz(); brilho(1.6,0,1.3,.38,M('#fff',emi=.4)); esf(1.75,-.2,.35,.17,g,(1,.4,1)); esf(-1.85,-.3,-.9,.2,M('#5ad7ff'))
def c_fantasma():
    G[0].rotation_euler=(0,R(-6),R(14))
    b=M('#fdf4ff',.3,sss=.3)
    n=120; me=bpy.data.meshes.new('g'); v=[];f=[]; perf=suaviza([(.02,1.6),(.55,1.5),(.98,1.02),(1.1,.4),(1.1,-.4),(1.18,-1.05),(1.3,-1.5)],8)
    for r,h in perf:
        k=max(0,(.2-h)/1.7)
        v+=[((r+.13*k*sin(7*2*pi*i/n))*cos(2*pi*i/n),(r+.13*k*sin(7*2*pi*i/n))*sin(2*pi*i/n)*.85,h+.16*k*sin(7*2*pi*i/n)) for i in range(n)]
    for q in range(len(perf)-1):
        for i in range(n): f.append((q*n+i,(q+1)*n+i,(q+1)*n+(i+1)%n,q*n+(i+1)%n))
    f.append(tuple(range(n))); me.from_pydata(v,[],f); o=bpy.data.objects.new('g',me); bpy.context.collection.objects.link(o); pai(fim(o,b)); s=o.modifiers.new('s','SOLIDIFY'); s.thickness=.08
    pr=M('#1d1028',.12)
    for x in (-.36,.36): esf(x,-.86,.55,.15,pr,(1,.5,1.35)); esf(x+.05,-.95,.63,.045,M('#fff',emi=1)); esf(x*1.85,-.72,.27,.15,M('#ff8fb5',.4),(1.2,.4,.75))
    tubo([(-.13,-.93,.32),(0,-.95,.24),(.13,-.93,.32)],.032,pr)
    for s in (-1,1): esf(s*1.18,-.35,-.12,.27,b,(1.3,.9,.85),(0,s*R(35),0))
    m=M('#ff2f78'); forma([(-.16,.12),(.16,.12),(.09,-.12),(-.09,-.12)],.05,m,0,-1.0,-.12,1,(0,0,0),.04); forma([(-.08,.1),(.08,.1),(.2,-.75),(0,-1),(-.2,-.75)],.03,m,0,-1.02,-.32,.9,(R(3),0,0),.04)
    G[0]=raiz(); estrela(1.75,-.3,1.25,.42,M('#ffd23f'),(0,.3,0)); brilho(-1.7,0,1.15,.34,M('#fff',emi=.4)); esf(-1.75,-.2,-.6,.18,M('#7c5cff'))
def c_trofeu():
    g=ouro(); G[0].rotation_euler=(0,0,R(-10))
    torno(suaviza([(0,-.4),(.3,-.36),(.72,.05),(.98,.7),(1.06,1.35),(1.1,1.42),(1.02,1.42),(.92,.75),(0,.1)]),g); tor(0,0,1.4,1.06,.07,g,(0,0,0))
    for s in (-1,1): tubo([(s*.98,0,1.12),(s*1.5,0,1.15),(s*1.55,0,.6),(s*1.15,0,.18),(s*.68,0,.02)],.1,g)
    torno(suaviza([(.12,-.45),(.2,-.6),(.13,-.85),(.2,-1.05),(.62,-1.18),(.66,-1.26),(0,-1.26)]),g); esf(0,0,-.55,.2,g)
    cil(0,0,-1.5,.82,.46,M('#ff2f78'),w=.1); cil(0,0,-1.86,1.0,.3,M('#4a1066'),w=.1)
    estrela(0,-1.0,.72,.42,M('#fff4c9'),(R(12),0,0)); cubo(0,-.83,-1.5,.62,.06,.22,g,.03)
    G[0]=raiz(); random.seed(4); cs=['#ff2f78','#5ad7ff','#ffd23f','#7c5cff','#fff']
    for i in range(18):
        a=i*2.399; rr=1.5+.55*random.random(); cubo(rr*cos(a),random.uniform(-.6,.6),.55+rr*.85*sin(a),.2,.05,.11,M(cs[i%5]),.02,(random.random()*3,random.random()*3,random.random()*3))
def c_carro():
    G[0].rotation_euler=(R(6),0,R(32)); a=M('#25c4e8'); v=M('#241433',.08); 
    cubo(0,0,-.35,3.1,1.5,.85,a,.34); o=cubo(-.1,0,.42,1.85,1.32,.95,a,.32)
    cubo(-.1,0,.46,1.6,1.36,.52,v,.16); cubo(-.1,0,.46,1.9,1.05,.52,v,.16); cubo(-.1,0,.46,.13,1.4,.6,a,.03)
    for x in (-.95,.95):
        for y in (-.72,.72): cil(x,y,-.78,.42,.32,M('#1b1024',.4),FR,.1); cil(x,y+(-.12 if y<0 else .12),-.78,.23,.16,M('#fff6f3'),FR,.05)
    for y in (-.45,.45): esf(1.52,y,-.22,.19,M('#fff3b8',emi=.9),(.5,1,1)); esf(-1.53,y,-.22,.15,M('#ff2342',emi=.4),(.5,1,1))
    cubo(1.55,0,-.55,.14,1.2,.2,M('#fff6f3'),.06); cubo(-1.55,0,-.55,.14,1.2,.2,M('#fff6f3'),.06); cubo(0,-.76,-.3,2.9,.05,.1,M('#ff2f78'),.02); 
    G[0]=raiz(); random.seed(8); esp=M('#ffffff',.35,sss=.2); bol=M('#ffffff',.0,trans=1,ior=1.12,irid=420,coat=1)
    for i in range(20): a_=random.random()*6.28; esf(-.35+.62*cos(a_)*random.random()**.5,-.1+.4*sin(a_),.98+random.random()*.2,.17+random.random()*.15,esp)
    for x,y,z,r in ((-1.6,-.6,1.2,.42),(1.35,-.5,1.35,.33),(1.75,-.9,.55,.2),(-1.9,-.8,.3,.22),(.5,-.9,1.85,.24),(-.8,-1.3,-1.25,.24),(-.9,-.5,1.85,.16),(1.5,-1.3,-1.1,.17)): esf(x,y,z,r,bol)
def c_claquete():
    G[0].rotation_euler=(R(-5),R(8),R(-22)); p=M('#2a1240',.2); b=M('#fff6f3'); k=M('#ff2f78')
    cubo(0,0,-.45,2.9,.3,1.95,p,.13); 
    def regua(z,rot,px):
        a=G[0]; e=bpy.data.objects.new('e',None); bpy.context.collection.objects.link(e); e.parent=a; e.location=(px,0,z); e.rotation_euler=(0,rot,0); G[0]=e
        cubo(1.45,0,0,2.9,.32,.42,b,.09)
        for i in range(4): forma([(-.14,-.2),(.14,-.2),(.32,.2),(.04,.2)],.02,k,.42+i*.68,-.16,0,1,(0,0,0),.012)
        G[0]=a
    regua(.72,0,-1.45); regua(1.02,-R(20),-1.45); esf(-1.32,-.18,.9,.11,ouro())
    estrela(0,-.24,-.5,.62,ouro()); 
    for i,w in enumerate((.7,.7)): cubo((-1,1)[i]*.98,-.16,-1.12,w,.04,.12,M('#7c5cff'),.03)
    G[0]=raiz(); coracao(1.65,-.6,-1.35,.42,M('#ff2f78'),(0,.3,0)); brilho(1.7,0,.55,.32,M('#fff',emi=.4)); brilho(-1.85,0,-1.35,.24,M('#ffd23f',emi=.4)); esf(-1.65,-.2,1.5,.18,M('#5ad7ff'))
def c_tv():
    G[0].rotation_euler=(R(-4),0,R(22)); a=M('#7c5cff'); 
    cubo(0,0,-.1,3.1,1.4,2.35,a,.42); cubo(-.32,-.66,-.1,2.1,.2,1.85,M('#fff6f3'),.32); cubo(-.32,-.76,-.1,1.86,.08,1.6,M('#1c0b2e',.08),.26)
    for i,(h,c) in enumerate(((.45,'#5ad7ff'),(.75,'#ffd23f'),(.6,'#7dffd9'),(1.15,'#ff2f78'))): cubo(-.95+i*.42,-.86,-.72+h/2,.29,.14,h,M(c,emi=.35),.06)
    cil(1.15,-.74,.5,.2,.2,M('#ffd23f'),FR,.05); cil(1.15,-.74,-.02,.2,.2,M('#ff2f78'),FR,.05)
    for i in range(3): cubo(1.15,-.71,-.48-i*.17,.42,.06,.08,M('#4b2fc0'),.03)
    for s in (-1,1): tubo([(0,0,1.0),(s*.8,0,2.05)],.05,cromo()); esf(s*.8,0,2.05,.14,M('#ff2f78')); cil(s*.95,0,-1.45,.13,.5,M('#ffd23f'),(0,-s*R(12),0),.04)
    esf(0,0,1.08,.3,M('#4b2fc0'),(1,1,.5))
    G[0]=raiz(); brilho(1.85,0,1.35,.34,M('#fff',emi=.4)); estrela(-1.85,-.3,1.2,.38,M('#ffd23f'),(0,-.3,0)); esf(1.75,-.5,-1.55,.18,M('#5ad7ff'))
def bastao(cor,c2,forma_):
    cil(0,0,-1.2,.26,1.7,M('#fff6f3'),w=.08); cil(0,0,-.3,.4,.24,M(cor),w=.08,r2=.5); cil(0,0,-2.02,.29,.14,M(cor),w=.05); cil(0,-.26,-.85,.09,.06,M(cor),FR,.02)
    esf(0,0,.62,.86,M('#ffffff',.02,trans=1,ior=1.15,coat=1,irid=380)); forma_(0,0,.6,.46,M(c2,emi=.9)); tor(0,0,-.1,.42,.05,ouro(),(0,0,0))
def c_show():
    G[0].location=(-.72,.2,.15); G[0].rotation_euler=(0,R(-17),0); bastao('#ff2f78','#ff2f78',coracao)
    G[0]=raiz(); G[0].location=(.85,-.4,-.05); G[0].rotation_euler=(0,R(18),0); bastao('#7c5cff','#ffd23f',estrela)
    G[0]=raiz(); brilho(-1.95,0,-.5,.32,M('#fff',emi=.4)); brilho(.05,0,1.75,.26,M('#fff',emi=.4)); esf(1.95,-.3,-.75,.17,M('#5ad7ff')); esf(-.1,-.6,-1.75,.15,M('#ffd23f'))
def c_fones():
    G[0].rotation_euler=(R(-8),R(10),R(24)); a=M('#ff2f78'); 
    tubo([(1.3*cos(t),0,.1+1.45*sin(t)) for t in [R(180-i*22.5) for i in range(9)]],.17,M('#fff6f3')); tubo([(1.12*cos(t),0,.1+1.26*sin(t)) for t in [R(150-i*20) for i in range(7)]],.12,a)
    for s in (-1,1): cil(s*1.32,0,-.35,.68,.42,a,(0,pi/2,0),.16); cil(s*1.02,0,-.35,.6,.34,M('#3a1450',.5),(0,pi/2,0),.15); cil(s*1.56,0,-.35,.4,.1,ouro(),(0,pi/2,0),.04)
    G[0]=raiz(); coracao(0,.1,-.4,.62,M('#7c5cff')); nota(1.75,-.4,1.4,.45,M('#ffd23f'),.2); brilho(-1.8,0,1.2,.32,M('#fff',emi=.4)); esf(-1.6,-.3,-1.55,.18,M('#5ad7ff'))
def c_boombox():
    G[0].rotation_euler=(R(-5),0,R(-20)); a=M('#ff2f78'); pr=M('#1f0f2e',.25); G[0].scale=(.93,)*3
    cubo(0,0,-.3,4.1,.95,2.0,a,.36); cubo(0,-.42,.32,1.1,.14,.5,M('#1c0b2e',.08),.08)
    for i in range(7): h=(.12,.24,.34,.2,.3,.16,.26)[i]; cubo(-.39+i*.13,-.51,.14+h/2,.08,.03,h,M('#7dffd9',emi=.9),.015)
    for s in (-1,1):
        x=s*1.25; cil(x,-.44,-.35,.74,.16,M('#fff6f3'),FR,.06); cil(x,-.5,-.35,.62,.16,pr,FR,.05); tor(x,-.58,-.35,.42,.07,M('#4a2a68',.3)); esf(x,-.56,-.35,.24,ouro(),(1,.55,1))
    cil(0,-.5,-.55,.34,.2,M('#ffd23f'),FR,.06); forma([(-.1,.15),(-.1,-.15),(.16,0)],.02,pr,0,-.62,-.55,1,(0,0,0),.02)
    for i,c in enumerate(('#5ad7ff','#7dffd9','#fff6f3','#7c5cff','#ffd23f')): cubo(-.8+i*.4,0,.76,.28,.5,.18,M(c),.05)
    tubo([(-1.6,0,.6),(-1.55,0,1.25),(-1.1,0,1.5),(0,0,1.55),(1.1,0,1.5),(1.55,0,1.25),(1.6,0,.6)],.12,M('#fff6f3')); tubo([(1.7,.25,.6),(2.15,.25,2.0)],.035,cromo()); esf(2.15,.25,2.0,.09,M('#ffd23f'))
    G[0]=raiz()

def raiz():
    e=bpy.data.objects.new('raiz',None); bpy.context.collection.objects.link(e); return e
def luz(loc,cor,w,tam_):
    l=bpy.data.lights.new('l','AREA'); l.energy=w; l.color=hexc(cor)[:3]; l.size=tam_; o=bpy.data.objects.new('l',l); bpy.context.collection.objects.link(o); o.location=loc; o.rotation_euler=(-Vector(loc)).to_track_quat('-Z','Y').to_euler()
for nome in nomes:
    t0=time.time(); bpy.ops.wm.read_factory_settings(use_empty=True); G=[None]; G[0]=raiz(); globals()['G']=G
    globals()['c_'+nome]()
    sc=bpy.context.scene; cam=bpy.data.cameras.new('c'); cam.lens=85; co=bpy.data.objects.new('c',cam); bpy.context.collection.objects.link(co); alvo=Vector((0,0,0)); co.location=(0,-12.4,1.5); co.rotation_euler=(alvo-co.location).to_track_quat('-Z','Y').to_euler(); sc.camera=co
    luz((-4,-5,6),'#fff4ee',620,4); luz((5,-4,1),'#ffd6e8',210,3); luz((5,3.5,4),'#ff4f9a',620,3); luz((-5.5,3,1),'#6d7bff',620,3); luz((0,-7,-4),'#ffc2dc',90,4)
    w=bpy.data.worlds.new('w'); sc.world=w; w.use_nodes=True; w.node_tree.nodes['Background'].inputs[0].default_value=(.75,.62,.85,1); w.node_tree.nodes['Background'].inputs[1].default_value=.62
    sc.render.engine='CYCLES'; sc.cycles.device='CPU'; sc.cycles.samples=amostras; sc.cycles.use_denoising=True; sc.cycles.max_bounces=8; sc.cycles.caustics_refractive=False; sc.cycles.caustics_reflective=False
    sc.render.film_transparent=True; sc.cycles.film_transparent_glass=True; sc.view_settings.view_transform='Khronos PBR Neutral'; sc.render.resolution_x=sc.render.resolution_y=tam; sc.render.image_settings.color_mode='RGBA'
    sc.render.filepath=f'{saida}/{nome}.png'; bpy.ops.render.render(write_still=True); print('FEITO',nome,round(time.time()-t0,1),flush=True)
