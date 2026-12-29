import site from '../../../shared-content/site.json';
type Page={path:string;url:string;title:string;description:string;canonical:string;robots:string;og:{title?:string;image?:string};schemaTypes:string[];blocks:{tag:string;t:string;href?:string}[];forms:unknown[];imgs:string[];links:string[];html:string};
const mods=import.meta.glob('../../../shared-content/pages/*.json',{eager:true}) as Record<string,{default:Page}>;
export const pages:Page[]=Object.values(mods).map(m=>m.default);
export const byPath=(p:string)=>pages.find(x=>x.path===p);
export {site};
export type Site=typeof site;
export const money=(s:string)=>s;
export const mediaUrl=(m:{file:string}|undefined|null)=>m?`/media/${m.file}`:'';
