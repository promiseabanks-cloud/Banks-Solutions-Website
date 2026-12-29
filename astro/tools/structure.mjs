// Turns each crawled page into typed sections (hero, items, prices, facts, quotes, faq, chat, gallery, article, cta).
// Copy is kept verbatim; only decorative mock-up text is set aside. Output: shared-content/structured.json
import fs from 'node:fs';import {load} from 'cheerio';
const dir=new URL('../shared-content/pages/',import.meta.url);
const T=s=>s.replace(/\s+/g,' ').replace(/ ([.,;:!?])/g,'$1').trim();
const cf=h=>{const k=parseInt(h.slice(0,2),16);let o='';for(let i=2;i<h.length;i+=2)o+=String.fromCharCode(parseInt(h.slice(i,i+2),16)^k);return o};
const out={};const low=[];
for(const f of fs.readdirSync(dir).sort()){
  const d=JSON.parse(fs.readFileSync(new URL(f,dir)));const $=load(d.html,null,false);
  $('a[href*="email-protection#"]').each((_,a)=>{const m=cf($(a).attr('href').split('#')[1]);$(a).attr('href','mailto:'+m);const addr=m.split('?')[0];const t=$(a).text();if(/email.protected/.test(t))$(a).find('span').filter((_,s)=>/email.protected/.test($(s).text())&&!$(s).children('span').length).text(addr)});
  $('video,script,style,iframe,form').remove();
  const inner=el=>{const c=$(el).clone();c.find('span,i').each((_,s)=>{const t=$(s).text();$(s).replaceWith(t?' '+$(s).html()+' ':'')});return T((c.html()||'').replace(/&nbsp;/g,' '))};
  const text=el=>{const c=$(el).clone();c.find('span,b,strong,em,i,br,small').each((_,s)=>{$(s).before(' ');$(s).after(' ')});return T(c.text())};
  const head=el=>T($(el).text());
  const linkOf=a=>({label:head(a)||text(a),href:$(a).attr('href')||''});
  const img=e=>({src:$(e).attr('src'),alt:$(e).attr('alt')||'',w:+$(e).attr('width')||0,h:+$(e).attr('height')||0});
  const price=s=>/₦|enquiry/i.test(s)&&s.length<40;
  function item(el,h){ // el contains exactly one h3
    const it={title:head(h)};const body=[],list=[],meta=[],links=[],asides=[];let seen=false;
    const go=n=>{for(const c of $(n).contents().toArray()){
      if(c.type==='text'){const t=T(c.data||'');if(t)(seen?asides:meta).push(t);continue}
      if(c.type!=='tag')continue;const g=c.name;
      if(c===h){seen=true;continue}
      if(g==='p'){const t=text(c);if(!t)continue;if(!it.price&&price(t))it.price=t;else(seen?body:meta).push(seen?inner(c):t);$(c).find('a').length;continue}
      if(g==='ul'||g==='ol'){$(c).children('li').each((_,l)=>{const t=inner(l);if(text(l))list.push(t)});continue}
      if(g==='a'){if($(c).find(h).length){it.href=$(c).attr('href');go(c)}else if(text(c))links.push(linkOf(c));continue}
      if(g==='img'){(it.images??=[]).push(img(c));continue}
      if(g==='dl'){$(c).children().each((_,x)=>{const k=text($(x).find('dt')),v=text($(x).find('dd'));if(v)list.push(`<b>${k}</b> ${v}`)});continue}
      if(['span','b','strong','em','small','i','time'].includes(g)){const t=text(c);if(t)(seen?asides:meta).push(t);continue}
      go(c)}};
    if(el!==h)go(el);
    if(body.length)it.body=body;if(list.length)it.list=list;const m=meta.filter(x=>!/^\d{1,2}$/.test(x));if(m.length)it.meta=m.join(' · ');if(links.length)it.links=links;if(asides.length)it.aside=asides;return it}
  function section(sec){
    const s={};const id=$(sec).attr('id');if(id)s.id=id;const intro=[],pre=[],links=[],plain=[],items=[],facts=[],quotes=[],faq=[],images=[],aside=[],chat=[],tables=[],examples=[];let group='';
    const go=n=>{for(const c of $(n).contents().toArray()){
      if(c.type==='text'){const t=T(c.data||'');if(t)aside.push(t);continue}
      if(c.type!=='tag')continue;const g=c.name;const q=$(c);
      const h3=q.find('h3,h4').toArray();
      if(g==='h1'){s.h1=head(c);continue}
      if(g==='h2'){if(!s.h2){s.h2=head(c)}else{items.push({title:head(c)});group=''}continue}
      if(g==='details'){faq.push({q:T(q.find('summary').text()),a:q.children().not('summary').toArray().map(x=>$(x).find('p,li').toArray().map(y=>inner(y)).join('</p><p>')).join('')});continue}
      if(q.is('figure')&&q.find('blockquote').length||g==='blockquote'){const fc=q.find('figcaption');quotes.push({quote:T(q.find('blockquote').addBack('blockquote').first().text()),by:text(fc.find('strong').first())||text(fc),note:text(fc.find('span').last())});continue}
      if(g==='table'){tables.push(T($.html(c)));continue}
      if(g==='dl'){q.children().each((_,x)=>{const k=text($(x).find('dt')),v=T($(x).find('dd').text()),vh=inner($(x).find('dd'));if(v)facts.push({k,v:/<a /.test(vh)?vh:v})});continue}
      if(g==='img'){images.push(img(c));continue}
      if(g==='h3'||g==='h4'){items.push(item(c,c));items.at(-1).group=group;continue}
      if(h3.length===1&&!q.find('h2,h1').length&&(['li','article','a'].includes(g)||q.children().toArray().some(x=>x===h3[0]||$(x).find(h3[0]).length)&&!q.children('ul,ol').find('h3').length)){
        const it=item(c,h3[0]);if(g==='a')it.href=q.attr('href');if(group)it.group=group;items.push(it);continue}
      if(g==='p'){const t=text(c);if(!t||/^\d+ of \d+/.test(t))continue;const h=inner(c);
        {const st=q.children('strong').first();if(st.length&&q.contents().toArray().filter(x=>x.type!=='text'||T(x.data||''))[0]===st[0]&&t.length<110&&items.length){const c6=q.clone();c6.find('strong').first().remove();examples.push({t:T(st.text()),d:T(c6.text())});continue}}
        if(!s.h1&&!s.h2&&!intro.length&&t.length<60)pre.push(h);
        else if(items.length||(h3.length===0&&s.h2&&$(c).parent().find('h3').length>1&&t.length<60)){group=t;(items.length&&t.length>60)?(s.after??=[]).push(h):0}
        else intro.push(h);continue}
      if((g==='ul'||g==='ol')&&!h3.length){
        const lis=q.children('li').toArray();
        const isChat=lis.filter(l=>/^(Client|Visitor|Assistant|Customer|Banks Solutions|You|Guest):/.test(T($(l).text()))).length>1;
        if(isChat){lis.forEach(l=>{const t=T($(l).text());const m=t.match(/^([^:]+):\s*(.*)$/);if(m)chat.push({who:m[1],text:m[2]})});continue}
        lis.forEach(l=>{const L=$(l);const a=L.children('a').first();const t=text(l);if(!t)return;
          if(L.find('img').length&&!a.length){const im=img(L.find('img')[0]);const b=T(L.find('p b,figcaption b,b').first().text());const c4=L.clone();c4.find('b').first().remove();images.push({...im,title:b||undefined,caption:text(c4)||undefined});return}
          if(a.length&&a.children('span').length){const sp=a.children('span').toArray().filter(x=>text(x));const bt=T(a.find('b').first().text());const c2=sp.length>1?$(sp.at(-1)).clone():null;let rest=sp.slice(1,-1).map(x=>{const c5=$(x).clone();c5.find('b').remove();return text(c5)}).filter(Boolean);if(c2)c2.find('b').remove();const bd=c2?T(c2.text()):'';
            items.push({title:text($(sp[0])),body:bd?[bd]:undefined,meta:[bt,...rest].filter(Boolean).join(' · ')||undefined,href:a.attr('href'),images:L.find('img').length?L.find('img').toArray().map(img):undefined});return}
          const st=L.find('strong').first();
          if(st.length&&t.length>T(st.text()).length+12&&s.h1){const c3=L.clone();c3.find('strong').first().remove();examples.push({t:T(st.text()),d:T(c3.text())});return}
          if(st.length&&s.h1){const c3=L.clone();c3.find('strong').first().remove();facts.push({v:T(st.text()),k:text(c3)});return}
          if(st.length&&t.length>T(st.text()).length+12){const c3=L.clone();c3.find('strong').first().remove();items.push({title:T(st.text()),body:[T(c3.text())]});return}
          if(a.length&&T(a.text())===T(L.text()))links.push({...linkOf(a[0]),item:1});else plain.push(inner(l))});continue}
      if(g==='a'){if(text(c))links.push(linkOf(c));if(q.find('img').length)images.push(...q.find('img').toArray().map(img));continue}
      if(['span','b','strong','em','small','i','time','svg'].includes(g)){if(q.find('img').length){images.push(...q.find('img').toArray().map(img))}const t=text(c);if(t)aside.push(t);continue}
      go(c)}};
    go(sec);
    Object.assign(s,Object.fromEntries(Object.entries({pre,intro,links,plain,items,facts,quotes,faq,images,aside,chat,tables,examples}).filter(([,v])=>v.length)));
    if(s.items)s.items=s.items.map(i=>Object.fromEntries(Object.entries(i).filter(([,v])=>v&&v.length!==0)));
    s.kind=s.h1?'hero':s.faq?'faq':s.quotes?'quotes':(s.items?.some(i=>i.price)?'prices':s.items?.length&&$(sec).find('ol h3').length>1?'steps':s.items?.length?'items':s.facts?'facts':s.chat?'chat':s.images&&!s.intro?'gallery':!s.h2&&s.intro?'statement':s.h2&&s.links&&s.links.length<3?'cta':s.links?'index':s.plain?'list':s.intro?'text':'aside');
    return s}
  const page={path:d.path,title:d.title,sections:[]};
  const art=$('article').filter((_,a)=>$(a).find('header h1').length).first();
  if(art.length&&!d.path.startsWith('/glossary/')){
    const hd=art.children('header');const m=hd.find('ul li').toArray().map(l=>text(l));const im=hd.find('img').first();
    let body=hd.nextAll().first();while(body.children().length===1&&body.children('div').length)body=body.children('div').first();
    // the prose column is the child holding most of the paragraphs
    const col=body.children('div').toArray().sort((a,b)=>$(b).find('p').length-$(a).find('p').length)[0];const isCol=body.children('p').length<2&&col;const src=$(isCol?col:body).clone();
    src.find('nav,aside').remove();const afaq=art.find('details').toArray().map(x=>({q:T($(x).find('summary').text()),a:$(x).find('div p,div li').toArray().map(y=>inner(y)).join('</p><p>')}));src.find('section').filter((_,x)=>$(x).find('details').length).remove();const first=src.find('img').first();if(im.length&&first.attr('src')===im.attr('src')){const pr=first.parent();first.remove();if(!pr.text().trim()&&pr.is('p,figure,div')&&pr[0]!==src[0])pr.remove()}
    src.find('div').each((_,x)=>{if(!$(x).children().length&&!$(x).text().trim())$(x).remove()});src.find('p').each((_,x)=>{if(!$(x).text().trim()&&!$(x).find('img').length)$(x).remove()});
    const toc=src.find('h2').toArray().map((h,i)=>{if(!$(h).attr('id'))$(h).attr('id','s'+(i+1));return{id:$(h).attr('id'),label:T($(h).text())}});
    page.article={h1:head(hd.find('h1')),lede:hd.find('p').toArray().map(p=>text(p)).filter(Boolean),meta:m,image:im.length?img(im[0]):null,toc,faq:afaq,html:T(src.html())};
    art.nextAll('section').each((_,x)=>{page.sections.push(section(x))});if(!page.sections.length)$('section').each((_,x)=>{if(!art.find(x).length)page.sections.push(section(x))});
  }else{
    const top=$('section').toArray().filter(x=>!$(x).parents('section').length);
    if(d.path.startsWith('/glossary/')&&d.path!=='/glossary/'){const h=$('article header');page.term={h1:head(h.find('h1')),kind:text(h.find('p').first()),def:text(h.find('p').last()),why:head($('article h2').first()),body:$('article > div p').toArray().map(p=>inner(p))}}
    for(const x of top)page.sections.push(section(x));
  }
  // coverage: how many source words survive into the structure
  const words=s=>new Set((s.toLowerCase().replace(/<[^>]+>/g,' ').match(/[\p{L}\d₦]{3,}/gu)||[]));
  const src=words($.root().text().replace(/([a-z.])([A-Z][a-z]+ )/g,'$1 $2')),got=words(JSON.stringify(page));let miss=[...src].filter(w=>!got.has(w));
  page.coverage=+(1-miss.length/Math.max(1,src.size)).toFixed(3);if(page.coverage<.97)low.push([d.path,page.coverage,miss.slice(0,12).join(' ')]);
  out[d.path]=page;
}
fs.writeFileSync(new URL('../shared-content/structured.json',import.meta.url),JSON.stringify(out));
console.log(Object.keys(out).length,'pages; low coverage:',low.length);low.forEach(l=>console.log(...l));
const k={};for(const p of Object.values(out))for(const s of p.sections)k[s.kind]=(k[s.kind]||0)+1;console.log(k);
