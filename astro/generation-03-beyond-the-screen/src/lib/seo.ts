import {site,byPath} from './content';
const ORIGIN='https://bankssolution.ng';
export const orgLd={'@context':'https://schema.org','@type':'ProfessionalService',name:site.brand.name,legalName:site.brand.legal,url:ORIGIN+'/',email:site.brand.email,areaServed:'NG',address:[{'@type':'PostalAddress',addressLocality:'Lagos',addressCountry:'NG'},{'@type':'PostalAddress',addressLocality:'Ilorin',addressCountry:'NG'}]};
export function ldFor(path:string){
  const p=byPath(path);const g:any[]=[orgLd,{'@context':'https://schema.org','@type':'WebSite',name:site.brand.name,url:ORIGIN+'/'}];
  if(p&&path!=='/'){g.push({'@context':'https://schema.org','@type':p.schemaTypes.includes('Article')||/^\/[a-z0-9-]+\/$/.test(path)&&p.html.includes('<time')?'Article':'WebPage',name:p.title,description:p.description,url:ORIGIN+path});
    const parts=path.split('/').filter(Boolean);g.push({'@context':'https://schema.org','@type':'BreadcrumbList',itemListElement:[{'@type':'ListItem',position:1,name:'Home',item:ORIGIN+'/'},...parts.map((s,i)=>({'@type':'ListItem',position:i+2,name:s.replace(/-/g,' '),item:ORIGIN+'/'+parts.slice(0,i+1).join('/')+'/'}))]})}
  if(path==='/')g.push({'@context':'https://schema.org','@type':'FAQPage',mainEntity:site.faqs.map(f=>({'@type':'Question',name:f.q,acceptedAnswer:{'@type':'Answer',text:f.a}}))});
  return g;
}
