export * from '../../../shared-content/content';
type P={path:string;title:string;description:string;robots:string;og:{image?:string};schemaTypes:string[];html:string};
const mods=import.meta.glob('../../../shared-content/pages/*.json',{eager:true}) as Record<string,{default:P}>;
export const byPath=(p:string)=>Object.values(mods).map(m=>m.default).find(x=>x.path===p);
