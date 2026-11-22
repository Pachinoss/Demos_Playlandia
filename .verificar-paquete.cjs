const assert=require('node:assert/strict');
const {chromium}=require('./PlaylandiaCafe2/node_modules/playwright');
(async()=>{
 const base='http://localhost/Proyectos/demos/verificacion-paquete-7f83a2';
 const browser=await chromium.launch({headless:true,channel:'chrome'});
 const page=await browser.newPage();const errors=[];page.on('pageerror',e=>errors.push(e.message));
 let count=0;
 const check=async(path,status=200)=>{const r=await page.request.get(base+path);assert.equal(r.status(),status,path);count++;return r};
 for(const width of [1440,390]){
  await page.setViewportSize({width,height:950});
  assert.equal((await page.goto(base+'/')).status(),200);
  assert.equal(await page.locator('.card').count(),2);
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);
  assert.equal(await page.locator('img').evaluateAll(imgs=>imgs.every(i=>i.complete&&i.naturalWidth)),true);
 }
 for(const demo of ['PlaylandiaCafe','PlaylandiaCafe2']){
  for(const route of ['/','/salud','/basico','/profesional','/basico/familia','/profesional/familia','/profesional/mesas'])await check('/'+demo+route);
  const state=JSON.parse(require('node:fs').readFileSync('./verificacion-paquete-7f83a2/'+demo+'/storage/data/profesional.json','utf8')); await check('/'+demo+'/profesional/carta?qr='+encodeURIComponent(state.mesas.find(m=>m.qr).qr)); await check('/'+demo+'/profesional/carta?qr=invalido',404);
  for(const route of ['/config/aplicacion.php','/config/local.php','/data/basico.json','/storage/data/basico.json','/iniciar.php','/.htaccess'])await check('/'+demo+route,403);
  for(const route of ['/','/basico','/profesional']){
   await page.goto(base+'/'+demo+route,{waitUntil:'networkidle'});
   for(const url of await page.evaluate(()=>[...document.querySelectorAll('img[src],link[rel="stylesheet"][href],script[src]')].map(el=>el.src||el.href))){
    const response=await page.request.get(url);assert.equal(response.status(),200,url);count++;
   }
  }
 }
 for(const path of ['/PUBLICAR.txt','/VERIFICACION.txt','/.htaccess','/archivo.zip'])await check(path,403);
 assert.deepEqual(errors,[]);
 console.log(JSON.stringify({ok:true,httpChecks:count,viewports:[1440,390],javascriptErrors:errors}));
 await browser.close();
})().catch(e=>{console.error(e);process.exit(1)});

