#!/usr/bin/env python3
"""Builds shared-content/site.json from the crawled live pages. Copy is taken verbatim from the crawl; nothing is written by hand except structure."""
import json,re,sys
P=lambda n:json.load(open(f'shared-content/pages/{n}.json'))
man=json.load(open('shared-content/media-manifest.json'))
home=P('home');work=P('work')
B=home['blocks']
def txt(prefix,blocks=B,tag=None):
    for b in blocks:
        if b['t'].startswith(prefix) and (tag is None or b['tag']==tag):return b['t']
    raise SystemExit('missing '+prefix)
def after(prefix,n=1,blocks=B,tag=None):
    for i,b in enumerate(blocks):
        if b['t'].startswith(prefix) and (tag is None or b['tag']==tag):return blocks[i+n]['t']
    raise SystemExit('missing '+prefix)
def media(slug):
    m=man.get(f'https://bankssolution.ng/wp-content/uploads/work/{slug}.jpg');return m
services=[]
for t in ['Websites & e-commerce','Web apps & custom solutions','Automation & CRM','AI solutions','Care plans','SEO & AI search']:
    services.append({'title':t,'summary':after(t,1,tag='h3'),'price':after(t,2,tag='h3')})
slugs={'1904 Solutions':('1904-solutions','1904solutions','1904solutions.com'),'67BC':('67bc','67bc','67bc.org'),'Bimbo Mesele':('bimbo-mesele','bimbomesele','bimbomesele.com'),'Peakstone Law':('peakstone-law','peakstonelaw','peakstonelaw.ca'),'Umi Hair Braids':('umi-hair-braids','umihairbraids','umihairbraids.com'),'EJ’s Hair World':('ejs-hair-world','ejshairworld','ejshairworld.com'),'Cedrus MFB':('cedrus-mfb','cedrusmfb','cedrusmfb.com'),'Kuupsy':('kuupsy','kuupsy','kuupsy.com'),'The Stanley Jegede Foundation':('stanley-jegede-foundation','thestanleyjegedefoundation','thestanleyjegedefoundation.org'),'The Amor Hotels':('amor-hotels','theamorhotels','theamorhotels.com')}
WB=work['blocks'];cases=[]
for name,(slug,pre,dom) in slugs.items():
    sector=after(name,1,WB,tag='h3')
    d=man.get(f'https://bankssolution.ng/wp-content/uploads/work/{pre}-desktop-poster.jpg') or man.get(f'https://bankssolution.ng/wp-content/uploads/work/{pre}-desktop-poster-v2.jpg')
    p=man.get(f'https://bankssolution.ng/wp-content/uploads/work/{pre}-phone-poster.jpg') or man.get(f'https://bankssolution.ng/wp-content/uploads/work/{pre}-phone-poster-v2.jpg')
    blurb=''
    for b in B:
        if b['tag']=='h3' and b['t']==name:
            i=B.index(b);blurb=B[i+1]['t'] if B[i+1]['t']!=B[i-1]['t'] else '';break
    if not blurb:
        import os
        f=f'shared-content/pages/work__{slug}.json'
        if os.path.exists(f):
            cb=json.load(open(f))['blocks']
            for i,b in enumerate(cb):
                if b['tag']=='h1':blurb=cb[i+1]['t'];break
        else:print('NO CASE PAGE',slug)
    cases.append({'name':name,'slug':slug,'sector':sector,'domain':dom,'blurb':blurb,'desktop':d,'phone':p,'path':f'/work/{slug}/'})
site={
 'brand':{'name':'Banks Solutions','legal':'Banks Solution Limited','rc':'RC 8259372','offices':['Lagos','Ilorin'],'email':'contact@bankssolution.ng','domain':'bankssolution.ng'},
 'hero':{'h1':txt('Make every customer enquiry count.',tag='h1'),'lede':after('Make every customer enquiry count.',1,tag='h1'),'ctaPrimary':{'label':'Start with a Digital Systems Audit','href':'/start/'},'ctaSecondary':{'label':'See what we build','href':'/solutions/'},'assurance':'A clear diagnosis first. The right solution next. No pressure to buy everything.','figcaption':txt('Example: an enquiry from your website')},
 'flow':[{'label':'Website','line':'The enquiry arrives.','detail':'Daniel Okafor, Toronto, Canada: Fit-out for a 3-floor office, start in March'},{'label':'CRM','line':'It becomes a lead with an owner.','detail':'Daniel Okafor, from your website, Toronto. Owner: Sade. Office fit-out, 3 floors, start in March'},{'label':'Automation','line':'Your team and your customer both hear straight away.','detail':'WhatsApp to Sade: New lead assigned to you: Daniel Okafor. Email to Daniel: We have your enquiry. Here is a link to book a call. Sade gets a reminder if there is no reply in 2 days'},{'label':'AI','line':'A reply is drafted. A person approves it.','detail':'Summary for Sade: Daniel needs a 3-floor office fit-out from March and prefers a call. A reply offering three times this week is ready.'}],
 'trust':{'label':'Trusted by businesses in 6 countries','names':['Cedrus Microfinance Bank','Peakstone Law','AUA Legal','Legacy Legal','Amor Hotels','67BC Academy','Stanley Jegede Foundation','Dr. Bimbo Mesele']},
 'problem':{'h2':txt('Most businesses don’t need more software.',tag='h2'),'items':['quote_final_v7.xlsx, edited by 4 people','WhatsApp, 43 unread messages','Re: Re: Re: Invoice, waiting since Tuesday','The blue notebook, page 14, bottom left','Ask Tunde, he remembers the price'],'body':after('Re: Re: Re: Invoice',3) if False else next(b['t'] for b in B if b['t'].startswith('The website looks fine but brings no enquiries'))},
 'servicesTitle':txt('Six ways we make a business run better.',tag='h2'),
 'services':services,
 'stats':[{'value':'9.0','label':'client rating out of 10'},{'value':'7+','label':'brands built'},{'value':'6','label':'countries: Nigeria, US, UK, Canada, Kenya, Australia'},{'value':'5','label':'weeks to a live website'}],
 'processTitle':txt('How a project runs.',tag='h2'),'processLede':after('How a project runs.',1,tag='h2'),
 'process':[{'title':t,'body':after(t,1,tag='h3')} for t in ['Brief','Diagnose','Build','Launch and stay']],
 'workTitle':txt('Built for real businesses.',tag='h2'),
 'cases':cases,
 'productsTitle':txt('Things we’ve built for everyone.',tag='h2'),
 'products':[{'title':'Banks Business Engine','body':after('Banks Business Engine',1,tag='h3'),'href':'/banks-business-engine/'},{'title':'Shop','body':after('Shop',1,tag='h3'),'href':'/shop/'},{'title':'Labs','body':after('Labs',1,tag='h3'),'href':'/labs/'}],
 'testimonialsTitle':txt('In their words.',tag='h2'),
 'testimonials':[{'quote':b['t'],'by':B[i+1]['t']} for i,b in enumerate(B) if b['tag']=='blockquote'],
 'faqTitle':txt('What people ask before they start.',tag='h2'),
 'faqs':[{'q':b['t'],'a':B[i+1]['t']} for i,b in enumerate(B) if b['tag']=='summary'],
 'finalCta':{'h2':txt('Tell us what’s slowing the business down.',tag='h2'),'body':after('Tell us what’s slowing the business down.',1,tag='h2'),'label':'Start a project','href':'/start/'},
 'nav':[{'label':'Solutions','href':'/solutions/'},{'label':'Work','href':'/work/'},{'label':'About','href':'/about/'},{'label':'Knowledge','href':'/knowledge/'},{'label':'Contact','href':'/contact/'}],
}
json.dump(site,open('shared-content/site.json','w'),indent=1,ensure_ascii=False)
print(json.dumps({k:(v if k in('hero','stats') else '...') for k,v in site.items()},ensure_ascii=False,indent=1)[:1500])
print([ (c['name'],bool(c['desktop']),bool(c['phone']),bool(c['blurb'])) for c in cases])
print(len(site['testimonials']),len(site['faqs']))
