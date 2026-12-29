// Copies the shared, optimised media into this project's public folder (kept out of git).
import fs from 'node:fs';
const src=new URL('../../shared-content/media/',import.meta.url),dst=new URL('../public/media/',import.meta.url);
fs.rmSync(dst,{recursive:true,force:true});fs.cpSync(src,dst,{recursive:true});
console.log('media synced',fs.readdirSync(dst).length);
