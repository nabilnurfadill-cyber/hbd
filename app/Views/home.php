<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Happy Birthday Mas Marco!</title>
<meta name="claude:search" content="An interactive birthday celebration page with LEGO style pixel art inside iPhone and MacBook mockups, a music island, team wishes and a story slideshow.">
<meta name="csrf" content="<?= csrf_hash() ?>">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--blue:#2b63d9;--yellow:#ffd21f;--red:#d9101f;--ink:#17214a;--fg:var(--ink);--line:#17214a22;--glass:#ffffffd9;--sp:cubic-bezier(.34,1.45,.5,1)}
*{box-sizing:border-box;margin:0}[hidden]{display:none!important}
body{font:500 16px/1.5 -apple-system,BlinkMacSystemFont,'SF Pro Display','SF Pro Text',Inter,'Segoe UI',sans-serif;color:var(--ink);background:linear-gradient(100deg,#8fb4f2,#e9eefc 30%,#cdb4f4 58%,#f3a8d6 76%,#ffc24a) fixed;overflow-x:hidden;padding:env(safe-area-inset-top,0px) 0 env(safe-area-inset-bottom,0px)}
button,input,textarea{font:inherit;color:inherit}button{cursor:pointer;border:0;border-radius:12px;padding:10px 18px;font-weight:700;background:#fff;box-shadow:0 4px 0 #17214a33;transition:transform .25s var(--sp)}button:active{transform:translateY(3px)}.p{background:var(--red);color:#fff}
input,textarea{width:100%;border:2px solid var(--line);background:#fff;border-radius:12px;padding:10px 12px}:focus-visible{outline:3px solid #000;outline-offset:2px}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:center}.g{background:var(--glass);border-radius:22px;box-shadow:0 18px 40px #17214a30}
#isle{position:fixed;top:calc(env(safe-area-inset-top,0px) + 10px);left:50%;transform:translateX(-50%);z-index:30;background:#000;color:#fff;border-radius:28px;width:190px;max-height:40px;overflow:hidden;transition:all .5s var(--sp)}#isle.open{width:min(330px,94vw);max-height:170px}
#isle>button{width:100%;background:none;border:0;height:40px;font-size:13px}#isle .row{padding:4px 12px 16px}#isle .row button{background:#222;border:0;font-size:13px}
.ov{position:fixed;inset:0;z-index:40;display:grid;place-items:center;padding:16px;background:rgba(10,8,25,.45);backdrop-filter:blur(14px);opacity:0;visibility:hidden;transition:.35s;overflow:auto}.ov.on{opacity:1;visibility:visible}.ov>div{width:min(600px,100%);padding:24px;text-align:center;transform:scale(.88) translateY(20px);transition:.5s var(--sp)}.ov.on>div{transform:none}
#names{display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:10px;margin:16px 0}#names button{padding:12px 4px;font-size:14px}#names i{display:grid;place-items:center;width:42px;height:42px;margin:0 auto 6px;border-radius:50%;background:hsl(var(--h) 70% 45%);color:#fff;font-style:normal}#names .sel{outline:3px solid #0a84ff}
#wr{z-index:50;background:#000;padding:0}#story{width:min(440px,100%);height:100%;padding:0;position:relative;display:flex;flex-direction:column;color:#fff;transition:background .6s,transform .5s}#bars{display:flex;gap:4px;padding:calc(env(safe-area-inset-top,0px) + 12px) 12px}#bars b{flex:1;height:4px;background:#fff5;border-radius:4px;overflow:hidden}#bars i{display:block;height:100%;background:#fff;width:0}
#slide{flex:1;display:flex;flex-direction:column;justify-content:center;padding:28px;font-size:1.2rem;overflow:auto;animation:in .6s var(--sp)}#slide strong{font-size:clamp(2.6rem,11vw,4rem);line-height:1;letter-spacing:-.04em;margin-bottom:16px}#slide img{max-width:100%;max-height:240px;object-fit:contain;margin-top:16px}@keyframes in{from{opacity:0;transform:translateY(40px) scale(.94)}}
#nav{display:flex;gap:8px;padding:12px;justify-content:center}#nav button{color:#fff;background:#0005}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
.hero{display:grid;grid-template-columns:1fr 320px 1fr;gap:28px;align-items:center;max-width:1180px;margin:auto;padding:86px 20px 40px}
h1{font-weight:700;font-size:clamp(2.6rem,5.4vw,4.6rem);line-height:.98;letter-spacing:-.035em;margin-bottom:18px}.hero .row{justify-content:flex-start;margin-top:22px}
.phone{width:300px;margin:auto;background:#0b0b10;border-radius:52px;padding:10px;box-shadow:0 40px 60px -20px #17214a80,inset 0 0 0 2px #666;transform:rotate(-2deg)}
.screen{background:linear-gradient(#2b63d9,#6f9cf0 55%,#fff 55%);border-radius:43px;overflow:hidden;padding:10px 12px 14px}.notch{width:92px;height:26px;background:#000;border-radius:20px;margin:0 auto 12px}
.hi{color:#fff;font-size:20px;font-weight:700}.gift{display:flex;align-items:flex-end;background:linear-gradient(120deg,#f4efff,#ffd9ee);border-radius:20px;padding:12px 8px 0 14px;margin:10px 0;font-size:19px;line-height:1.15;font-weight:700}.gift img{height:150px;image-rendering:pixelated}.gift p{align-self:center;flex:1}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:7px}.cards button{padding:6px;font-size:12px;height:112px;display:flex;flex-direction:column;justify-content:space-between;align-items:center}.cards img,.cards svg{max-width:100%;height:68px;object-fit:contain}
#wrap{width:100%;background:var(--yellow);margin:12px 0}.tabs{display:flex;justify-content:space-around;border-top:2px solid var(--line);padding-top:8px}.tabs button{box-shadow:none;font-size:13px;padding:6px}
.art{text-align:center;position:relative}.art>svg{width:min(270px,80%);filter:drop-shadow(0 22px 16px #17214a55)}.tag{display:inline-block;background:#ffffff70;border:1px solid #fff;border-radius:30px;padding:7px 18px;margin:8px}
.mac{max-width:920px;margin:30px auto;padding:0 14px}.lid{position:relative;background:#0b0b10;border-radius:22px 22px 0 0;padding:14px 14px 18px;border:2px solid #777}.lid:before{content:"";position:absolute;top:0;left:50%;width:130px;height:20px;margin-left:-65px;background:#0b0b10;border-radius:0 0 12px 12px;z-index:1}
.deck{height:18px;margin:0 -12px;background:linear-gradient(#e4e6ec,#8b8f9b);border-radius:0 0 40px 40px;box-shadow:0 24px 30px -12px #17214a90}
#stage{background:linear-gradient(#7fb2ff,#cfe4ff);display:flex;align-items:flex-end;justify-content:center;padding:36px 8px 0;overflow:hidden}#stage img{image-rendering:pixelated;min-width:0}#marco{height:clamp(190px,40vw,390px)}#car{width:58%}
.plate{height:46px;background:#2f9e44 radial-gradient(circle at 50% 40%,#6fd07f 0 9px,#1f7a33 10px 11px,transparent 12px) 0 0/34px 30px}
#rpg{font:600 1.05rem -apple-system,BlinkMacSystemFont,'SF Pro Display','SF Pro Text',Inter,'Segoe UI',sans-serif;background:var(--ink);color:#fff;padding:14px 18px;min-height:74px;cursor:pointer}
.feed{max-width:920px;margin:50px auto;padding:0 14px}#wall{columns:3 240px;column-gap:16px;margin-top:14px}.w{break-inside:avoid;margin-bottom:16px;padding:18px;overflow-wrap:anywhere;white-space:pre-wrap}.w img{width:100%;border-radius:12px;margin-top:8px}
#form{max-width:560px;margin:30px auto;padding:20px}#form>*{margin-bottom:10px}
#toast{position:fixed;right:14px;bottom:14px;width:min(300px,80vw);z-index:20;transform:translateX(120%);visibility:hidden;transition:.6s var(--sp)}#toast.on{transform:none;visibility:visible}#toast img{max-height:130px;object-fit:cover}
footer{text-align:center;padding:30px}footer img{height:26px;filter:brightness(0);vertical-align:middle;margin-left:8px}
@media(max-width:980px){.hero{grid-template-columns:1fr;text-align:center}.hero .row{justify-content:center}}

body{padding-bottom:96px}.win.closed,.win.min{display:none!important}
.tb{display:flex;align-items:center;gap:8px;padding:10px 12px;position:relative;z-index:2}.tb button{width:15px;height:15px;padding:0;border-radius:50%;box-shadow:none;font:700 12px/15px -apple-system,BlinkMacSystemFont,'SF Pro Display','SF Pro Text',Inter,'Segoe UI',sans-serif;color:#0009}.tb .close{background:#ff5f57}.tb .min{background:#febc2e}.tb .max{background:#28c840}.tb span{flex:1;text-align:center;font-weight:700;font-size:14px;margin-right:61px}.lid .tb{color:#fff;padding:12px 2px 8px}.lid:before{display:none}
.win.max{position:fixed;inset:10px 10px 96px;max-width:none;width:auto;margin:0;z-index:25;overflow:auto}.mac.max{background:#0b0b10;border-radius:22px;padding:0}.mac.max .deck{display:none}
#form{padding:0;overflow:hidden;max-width:600px}#form.max{max-width:none}#form>*{margin:0}#form .tb,#feed .tb{background:#ffffffb0;border-bottom:1px solid var(--line)}.line{padding:10px 18px;border-bottom:1px solid var(--line)}
#form textarea{border:0;border-radius:0;resize:none;padding:16px 18px}#prev-img{display:block;max-height:140px;margin:0 18px 12px;border-radius:12px}.bar{display:flex;align-items:center;gap:12px;padding:12px 18px;border-top:1px solid var(--line);flex-wrap:wrap}.att{cursor:pointer;background:#eef1f9;border-radius:10px;padding:8px 14px;position:relative}.att input{position:absolute;inset:0;opacity:0;cursor:pointer}.att:focus-within{outline:3px solid #000}#count{margin-left:auto}#note:not(:empty){padding:0 18px 12px}
.feed{padding:0 0 4px;overflow:hidden}#wall{padding:16px 16px 0;margin:0}
.screen{min-height:590px;display:flex;flex-direction:column}#pd{background:#fff;border-radius:22px;padding:18px;text-align:center;flex:1;margin-bottom:10px}#pd img{max-width:100%;height:300px;object-fit:contain;image-rendering:pixelated}#pd button{margin-top:40px}.tabs{margin-top:auto;background:#fff;border-radius:16px}.tabs button:disabled{opacity:.35}.screen:after{content:"";display:block;width:110px;height:5px;border-radius:5px;background:#17214a;margin:8px auto 0}
button#cake{background:none;box-shadow:none;width:min(270px,80%);padding:0;display:block;margin:auto}#cake svg{width:100%;filter:drop-shadow(0 22px 16px #17214a55)}
.conf{position:fixed;top:-12px;width:14px;height:10px;z-index:60;pointer-events:none;border-radius:2px}
#dock{position:fixed;left:50%;bottom:calc(env(safe-area-inset-bottom,0px) + 10px);transform:translateX(-50%);z-index:30;display:flex;gap:6px;align-items:flex-end;background:#ffffff80;border:1px solid #fff;backdrop-filter:blur(20px);border-radius:24px;padding:8px;box-shadow:0 14px 34px #17214a40;max-width:calc(100vw - 12px)}
#dock button{position:relative;width:54px;height:54px;min-width:0;padding:9px;border-radius:14px;transform-origin:bottom}#dock button:hover,#dock button:focus-visible{transform:scale(1.3) translateY(-4px);margin:0 6px}#dock button:hover:after,#dock button:focus-visible:after{content:attr(data-n);position:absolute;bottom:110%;left:50%;transform:translateX(-50%);background:#17214a;color:#fff;font-size:10px;white-space:nowrap;border-radius:6px;padding:2px 7px}
@media(max-width:520px){#dock{gap:3px;padding:5px}#dock button{width:44px;height:44px;padding:7px}}
#toast{bottom:96px}

.conf{display:none}#fx{position:fixed;inset:0;width:100vw;height:100vh;z-index:60;pointer-events:none}
#login{background:linear-gradient(160deg,#1d3f9e,#7a4cc2 55%,#e8749f);color:#fff;text-align:center;transition:none}#login>div{width:min(760px,100%);padding:10px}body:has(#login.on){overflow:hidden}
#clock{font-size:clamp(3.5rem,12vw,6rem);font-weight:700;line-height:1}#names{grid-template-columns:repeat(auto-fill,minmax(100px,1fr));margin:20px 0}#names button{background:#ffffff1f;color:#fff;box-shadow:none}#names button:hover{background:#ffffff40}#names i{width:56px;height:56px;font-size:22px;border:3px solid #fff}#pw{max-width:230px;color:var(--ink)}#guest{margin-top:8px;background:none;color:#fff;box-shadow:none;text-decoration:underline}
#slide>*{flex-shrink:0}#slide{justify-content:safe center;text-align:left}#slide strong{animation:in .7s var(--sp);overflow-wrap:anywhere}#slide ul{list-style:none;padding:0;margin-top:18px;display:flex;flex-wrap:wrap;gap:8px}#slide li{background:#fff;color:var(--ink);border-radius:12px;padding:8px 14px;font-weight:700;animation:in .5s var(--sp) both}
.shots{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:18px}#slide .shots img{margin:0;max-height:250px;animation:in .6s var(--sp) both}#slide .shots img:not(:only-child){width:45%;max-height:150px;object-fit:cover;border:5px solid #fff;rotate:-3deg}#slide .shots img:nth-child(even){rotate:3deg}
#toast{max-height:45vh;overflow:hidden}

.rv{transition:opacity .6s,translate .7s var(--sp),scale .7s var(--sp)}.rv.out{opacity:0;translate:0 56px;scale:.93}
.page{background:linear-gradient(160deg,#1d3f9e,#7a4cc2 55%,#e8749f);color:#fff;text-align:center}#bye h2{font-size:2.4rem}#bye p{margin:10px 0 22px}#bye button:not(.p){color:var(--ink)}
.page.on>div>*{animation:in .6s var(--sp) both}.page.on>div>:nth-child(2){animation-delay:.08s}.page.on>div>:nth-child(3){animation-delay:.16s}.page.on #names button{animation:in .5s var(--sp) both}#names button:nth-child(3n+2){animation-delay:.07s!important}#names button:nth-child(3n){animation-delay:.14s!important}
#login.leave{opacity:0;scale:1.12;transition:.42s}
main,#dock{transition:opacity .38s,filter .38s}.leaving main,.leaving #dock{opacity:0;filter:blur(12px)}
#auth{position:fixed;right:12px;top:calc(env(safe-area-inset-top,0px) + 10px);z-index:28;padding:8px 16px}
.cards button:hover,.w:hover{translate:0 -6px}.cards button,.w{transition:translate .3s var(--sp),transform .3s}#ph:not([hidden]),#pd:not([hidden]){animation:in .45s var(--sp)}

h1{font-weight:800;letter-spacing:-.045em}h2,h3,b,#slide strong{font-weight:700}body{-webkit-font-smoothing:antialiased}

#dash{max-width:600px;margin:30px auto;overflow:hidden;scroll-margin-top:70px}#dash .tb{border-bottom:1px solid var(--line)}#sum{padding:14px 18px;font-weight:700}#who-list{list-style:none;padding:0 18px 14px}#who-list li{display:flex;justify-content:space-between;padding:8px 0;border-top:1px solid var(--line)}#who-list b{color:#a3121c}#who-list .ok b{color:#12702c}
</style></head><body>
<div id="isle"><button id="it" aria-expanded="false">♪ Lo-fi ulang tahun</button><div class="row"><button id="play">Putar</button><button id="mute">Bisukan</button><button id="loop">Ulang: nyala</button></div></div>
<main>
<section class="hero">
<div><h1 id="title"></h1><p id="sub"></p><div class="row"><button class="p" id="write">Tulis ucapan</button><button id="edit" hidden>Kelola halaman</button></div></div>
<div class="phone"><div class="screen"><div class="notch"></div><div id="ph"><p class="hi" id="hi"></p>
<div class="gift"><p>Kado digital buat Mas Marco</p><img src="img/marco.webp" alt=""></div>
<div class="cards"><button data-s="Marco, the birthday boy"><img src="img/marco.webp" alt="">Marco</button><button data-s="Kendaraan resmi menuju level berikutnya"><img src="img/car.webp" alt="">Ride</button><button data-s="Kue brick sudah siap. Make a wish!"><span id="mini"></span>Kue</button></div>
<button id="wrap">Play Marco’s Birthday Wrapped</button></div><div id="pd" hidden></div><div class="tabs"><button id="back" disabled>‹ Kembali</button><button id="home">⌂ Home</button><button id="who">Masuk</button></div></div></div>
<div class="art"><span class="tag">Edisi ulang tahun</span><button id="cake" aria-label="Tiup lilin kue"></button><p id="wish-hint">Klik kue buat tiup lilin</p><span class="tag">For Mas Marco</span></div>
</section>
<section class="mac win" data-title="Panggung Mas Marco" id="mac"><div class="lid"><div id="stage"><img id="marco" src="img/marco.webp" alt="Marco versi pixel art"><!-- REPLACE CAR PIXEL ART HERE --><img id="car" src="img/car.webp" alt="Mobil merah pixel art"></div><div class="plate"></div><div id="rpg" role="button" tabindex="0"></div></div><div class="deck"></div></section>
<form id="form" class="g win" data-title="Pesan baru" hidden><div class="line">Kepada: <b>Mas Marco</b></div><div class="line" id="hello"></div>
<textarea name="body" aria-label="Ucapan" rows="5" maxlength="400" required placeholder="Tulis ucapan buat Mas Marco"></textarea><img id="prev-img" alt="Pratinjau foto" hidden>
<div class="bar"><label class="att">Lampirkan foto<input type="file" name="photo" accept="image/png,image/jpeg,image/webp"></label><small id="count">0/400</small><button class="p">Kirim ucapan</button></div><p id="note" role="status"></p></form>
<section class="win g" id="dash" data-title="Dasbor Admin, Nabil" hidden><p id="sum"></p><ul id="who-list"></ul></section>
<section class="feed win g" data-title="Ucapan dari tim" id="feed" hidden><div id="wall"></div></section>
</main>
<!-- REPLACE PINTUKREATIF LOGO HERE -->
<footer>powered by<img src="img/logo.png" alt="pintukreatif"></footer>
<nav id="dock" aria-label="Dock"></nav>
<div id="toast" class="g w" aria-hidden="true"></div>
<div class="ov page" id="login"><div><p id="clock"></p><h2>Siapa yang mau ngucapin?</h2><div id="names"></div><form id="lf" class="row"><input id="pw" type="password" aria-label="Password" placeholder="Password" autocomplete="current-password"><button class="p">Masuk</button></form><p id="err" role="alert"></p><button id="guest">Lihat sebagai tamu</button></div></div>
<div class="ov" id="adm"><div class="g"><h2 style="margin:0 0 12px">Kelola halaman</h2><input id="et" aria-label="Judul"><textarea id="es" aria-label="Subjudul" rows="2"></textarea><textarea id="er" aria-label="Pesan game, satu per baris" rows="5"></textarea><div class="row" style="margin-top:10px"><button class="p" id="save">Simpan</button><button id="reset">Reset semua data</button><button id="close">Tutup</button></div></div></div>
<div class="ov" id="wr"><div id="story"><div id="bars"></div><div id="slide"></div><div id="nav"><button id="prev">Sebelumnya</button><button id="pause">Jeda</button><button id="next">Lanjut</button><button id="x">Tutup</button></div></div></div>

<button id="auth">Masuk</button>
<div class="ov page" id="bye"><div><h2>Sampai ketemu lagi!</h2><p>Kamu sudah keluar. Ucapanmu tetap tersimpan buat Mas Marco.</p><div class="row"><button class="p" id="again">Masuk lagi</button><button id="peek">Lihat sebagai tamu</button></div></div></div>
<audio id="au" loop></audio>
<script>
const AUDIO_URL='';// REPLACE LOFI AUDIO URL HERE
const $=id=>document.getElementById(id), members=<?= json_encode($members) ?>;
/*API*/
async function api(path,data){const r=await fetch('<?= site_url('api') ?>/'+path,data?{method:'POST',body:data,headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf]').content,'X-Requested-With':'XMLHttpRequest'}}:{cache:'no-store'});const j=await r.json().catch(()=>({}));if(!r.ok)throw Error(j.error||'Gagal terhubung. Muat ulang halaman.');return j}
function goLogin(){location.href='<?= site_url('login') ?>'}
function goHome(){$('login').classList.add('leave');setTimeout(()=>location.href='<?= site_url('/') ?>'+(me?'':'?tamu=1'),420)}
const LOGIN_PAGE=<?= json_encode($login ?? false) ?>;
const BYE_PAGE=<?= json_encode($bye ?? false) ?>;
function goBye(){location.href='<?= site_url('logout') ?>'}
/*ENDAPI*/
const DEF={title:'Happy Birthday Mas Marco!',sub:'Satu halaman dari kita semua buat Marco Putra. Sehat terus, rezeki lancar, dan makin keren.',rpg:'LEVEL UP! Mas Marco reached a new milestone!\n+999 Happiness & Success\nMas Marco, tahun ini makin bersinar!'};
let cfg=DEF,wishes=[],me=null,sel=null,last='';
const el=(t,x)=>{const e=document.createElement(t);if(x)e.textContent=x;return e},fd=o=>{const f=new FormData();for(const k in o)f.append(k,o[k]);return f},show=(i,on)=>{$(i).classList.toggle('on',on);if(i==='login'||i==='bye')document.querySelectorAll('main,#dock,#isle').forEach(e=>e.inert=on)},jump=i=>{if($(i).matches('.closed,.min'))$(i).animate([{opacity:0,transform:'translateY(60px) scale(.85)'},{opacity:1,transform:'none'}],{duration:450,easing:'cubic-bezier(.34,1.45,.5,1)'});$(i).classList.remove('closed','min');$(i).scrollIntoView({behavior:'smooth'})};
function card(w,box){box.append(el('b',w.name),el('div',w.body));if(w.photo){const i=el('img');i.src=w.photo;i.alt='Foto dari '+w.name;box.append(i)}}
function render(){$('title').textContent=cfg.title;$('sub').textContent=cfg.sub;$('hi').textContent='Hi, '+(me==='Nabil'?'Nabil (Admin)':me||'Tamu');$('who').textContent=$('auth').textContent=me?'Keluar':'Masuk';$('edit').hidden=me!=='Nabil';$('form').hidden=!me;$('hello').textContent='Dari: '+me;$('dash').hidden=me!=='Nabil';if(me==='Nabil'){const t=members.filter(n=>n!=='Nabil'),done=t.filter(n=>wishes.some(w=>w.name===n));$('sum').textContent=wishes.length+' ucapan masuk. '+done.length+' dari '+t.length+' anggota sudah ngucapin.';$('who-list').replaceChildren(...t.map(n=>{const k=wishes.filter(w=>w.name===n).length,l=el('li');l.append(el('span',n),el('b',k?'Sudah ('+k+')':'Belum'));l.className=k?'ok':'';return l}))}$('feed').hidden=$('dg').hidden=!wishes.length;pop();
$('wall').replaceChildren(...wishes.map(w=>{const d=el('article');d.className='g w';card(w,d);if(me==='Nabil'||me===w.name){const b=el('button','Hapus');b.onclick=()=>{if(b.textContent==='Hapus')return b.textContent='Yakin hapus?';d.animate([{},{opacity:0,transform:'scale(.7) rotate(-4deg)'}],{duration:320,fill:'forwards'}).onfinish=async()=>{if(!await send('delete',{id:w.id}))d.getAnimations().forEach(a=>a.cancel())}};d.append(b)}return d}))}
// real time: ambil data tiap 3 detik, gambar ulang hanya kalau berubah
async function sync(){try{const s=await api('state'),k=JSON.stringify(s);if(k===last)return;last=k;me=s.me;wishes=s.wishes;cfg={...DEF,...s.cfg};render()}catch(e){}}
async function send(p,o){try{await api(p,fd(o||{}));await sync();return true}catch(e){alertBox(e.message);return false}}
function alertBox(m){$('note').textContent=m;$('err').textContent=m}
members.forEach((n,i)=>{const b=el('button');b.type='button';const a=el('i',n.split(' ').pop()[0]);a.style.setProperty('--h',i*47);b.append(a,n==='Nabil'?'Nabil (Admin)':n);b.onclick=()=>{sel=n;[...$('names').children].forEach(c=>c.classList.toggle('sel',c===b));$('pw').focus()};$('names').append(b)});
$('lf').onsubmit=async e=>{e.preventDefault();if(!sel)return alertBox('Pilih namamu dulu.');if(await send('login',{name:sel,password:$('pw').value})){$('pw').value='';alertBox('');goHome()}};
$('guest').onclick=()=>goHome();$('who').onclick=async()=>{if(!me)return goLogin();document.body.classList.add('leaving');await new Promise(r=>setTimeout(r,380));await send('logout');document.body.classList.remove('leaving');goBye()};$('write').onclick=()=>me?jump('form'):goLogin();

$('form').onsubmit=async e=>{e.preventDefault();const f=e.target,b=f.querySelector('.p');b.disabled=true;alertBox('Mengirim...');try{await api('wish',new FormData(f));f.reset();alertBox('Ucapan terkirim.');await sync()}catch(x){alertBox(x.message)}b.disabled=false};
let ti=0,shown='';function pop(next){const t=$('toast');if(!wishes.length){shown='';return t.classList.remove('on')}if(next)ti++;const w=wishes[ti%wishes.length],k=JSON.stringify(w);t.classList.add('on');if(k===shown)return;shown=k;t.replaceChildren();card(w,t);t.animate([{opacity:0,transform:'translateY(24px) scale(.94)'},{opacity:1,transform:'none'}],{duration:500,easing:'cubic-bezier(.34,1.45,.5,1)'})}
setInterval(()=>pop(true),5000);
let ri=0;const rpg=()=>{const l=cfg.rpg.split('\n').filter(Boolean);$('rpg').textContent='▶ '+(l[ri++%l.length]||'');$('rpg').animate([{opacity:0,translate:'-24px 0'},{opacity:1,translate:'0 0'}],350)};$('rpg').onclick=rpg;setInterval(rpg,4500);
// pixel art brick: satu huruf = satu brick dengan stud
const C={r:'#d9101f',y:'#ffd21f',b:'#2b63d9',w:'#fff',o:'#ff8a1f',p:'#ec6fc0',g:'#2f9e44'};
const CAKE=['...y...y...','...o...o...','...b...b...','..wwwwwww..','..wpwwpww..','..ppppppp..','.rrrrrrrrr.','.wwwwwwwww.','.bbybbybbb.','ggggggggggg'];
const art=m=>'<svg viewBox="0 -3 '+m[0].length*20+' '+(m.length*20+3)+'" width="100%" height="100%">'+m.flatMap((r,y)=>[...r].map((c,x)=>C[c]?`<g fill="${C[c]}" stroke="#17214a" stroke-width="1"><rect x="${x*20+5}" y="${y*20-3}" width="10" height="4"/><rect x="${x*20}" y="${y*20}" width="20" height="20" rx="2"/><circle cx="${x*20+10}" cy="${y*20+10}" r="5" stroke-opacity=".35"/></g>`:'')).join('')+'</svg>';
$('cake').innerHTML=$('mini').innerHTML=art(CAKE);$('cake').firstChild.removeAttribute('height');
const cv=el('canvas'),cx=cv.getContext('2d');cv.id='fx';document.body.append(cv);let bits=[],raf=0,prev=0;
function confetti(){if(matchMedia('(prefers-reduced-motion:reduce)').matches)return;const W=innerWidth,H=innerHeight,d=devicePixelRatio||1;cv.width=W*d;cv.height=H*d;cx.setTransform(d,0,0,d,0,0);
const cols=['#ff3b4e','#ffd21f','#3b82f6','#22c55e','#ff8a1f','#ec6fc0','#a78bfa','#f5d76e'],r=(a,b)=>a+Math.random()*(b-a),up=Math.sqrt(H/800);
for(let i=0;i<320;i++){const side=i%2,a=r(48,82)*Math.PI/180,v=r(9,30)*up,s=i%9===0?2:i%5===0?1:0;bits.push({x:side?W+10:-10,y:H*.92,vx:Math.cos(a)*v*(side?-1:1)*Math.max(.55,W/1100),vy:-Math.sin(a)*v,w:s===2?r(3,5):r(7,12),h:s===2?r(22,38):r(5,9),s,c:cols[i%8],rot:r(0,6.3),vr:r(-.18,.18),f:r(0,6.3),vf:r(.09,.28),fall:r(1.6,3.6)})}
if(!raf){prev=performance.now();raf=requestAnimationFrame(tick)}}
function tick(now){const k=Math.min(3,(now-prev)/16.7);prev=now;cx.clearRect(0,0,innerWidth,innerHeight);
for(const p of bits){p.vx*=.972**k;p.vy=p.vy<0?p.vy*.965**k+.32*k:Math.min(p.fall,p.vy+.12*k);p.f+=p.vf*k;p.rot+=p.vr*k;p.x+=(p.vx+Math.sin(p.f*.6)*1.1)*k;p.y+=p.vy*k;
const t=Math.cos(p.f);cx.save();cx.translate(p.x,p.y);cx.rotate(p.rot);cx.scale(1,Math.abs(t)<.08?.08:t);cx.fillStyle=cx.strokeStyle=p.c;cx.filter='none';
if(p.s===1){cx.beginPath();cx.arc(0,0,p.w/2,0,6.3);cx.fill()}else if(p.s===2){cx.lineWidth=p.w;cx.beginPath();cx.moveTo(0,-p.h/2);cx.bezierCurveTo(9*Math.sin(p.f),-p.h/6,-9*Math.sin(p.f),p.h/6,0,p.h/2);cx.stroke()}else cx.fillRect(-p.w/2,-p.h/2,p.w,p.h);
if(t<0){cx.globalAlpha=.3;cx.fillStyle='#000';if(p.s===0)cx.fillRect(-p.w/2,-p.h/2,p.w,p.h)}cx.restore()}
bits=bits.filter(p=>p.y<innerHeight+50);raf=bits.length?requestAnimationFrame(tick):0}
let lit=true;function blow(){lit=!lit;$('cake').innerHTML=art(lit?CAKE:CAKE.map((r,i)=>i<2?'...........':r));$('cake').firstChild.removeAttribute('height');$('wish-hint').textContent=lit?'Klik kue buat tiup lilin':'Semoga semua harapan Mas Marco terkabul. Klik lagi buat nyalain.';if(!lit)confetti()}
$('cake').onclick=blow;
const PAGES={Marco:['Marco Putra','Birthday boy hari ini. Level baru sudah terbuka.','img/marco.webp'],Ride:['Ride','Kendaraan resmi menuju level berikutnya.','img/car.webp'],Kue:['Kue brick','Make a wish, lalu tiup lilinnya.']};
function home(){$('pd').hidden=true;$('ph').hidden=false;$('back').disabled=true}
document.querySelectorAll('.cards button').forEach(b=>b.onclick=()=>{const k=b.textContent.trim(),p=PAGES[k],d=$('pd');d.replaceChildren(el('h3',p[0]),el('p',p[1]));if(p[2]){const i=el('img');i.src=b.querySelector('img').src;i.alt=p[0];d.append(i)}else{const x=el('button','Tiup lilin');x.className='p';x.onclick=blow;d.append(x)}$('ph').hidden=true;d.hidden=false;$('back').disabled=false});
$('back').onclick=$('home').onclick=home;
// tombol jendela ala macOS: tutup, minimize, maximize
document.querySelectorAll('.win').forEach(w=>{const bar=el('div');bar.className='tb';[['close','×','Tutup'],['min','−','Minimize'],['max','+','Perbesar']].forEach(([k,s,n])=>{const b=el('button',s);b.type='button';b.className=k;b.setAttribute('aria-label',n+' jendela');b.onclick=()=>{if(k==='max')return w.classList.toggle('max');w.classList.remove('max');w.animate([{},{transform:k==='close'?'scale(.8)':'translateY(60vh) scale(.1)',opacity:0}],{duration:360,easing:'ease-in'}).onfinish=()=>w.classList.add(k==='close'?'closed':'min')};bar.append(b)});bar.append(el('span',w.dataset.title));(w.querySelector('.lid')||w).prepend(bar)});
addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.max').forEach(w=>w.classList.remove('max'))});
// Dock
const need=f=>()=>me?f():goLogin();
[['Home',['..r..','.rrr.','rrrrr','.yyy.','.y.y.'],()=>{home();scrollTo({top:0,behavior:'smooth'})}],
['Tulis ucapan',['bbbbb','bwwwb','bbbbb','..bb.','...b.'],need(()=>jump('form'))],
['Panggung',['bbbbb','bwwwb','bwwwb','bbbbb','ooooo'],()=>jump('mac')],
['Galeri ucapan',['ppppp','pwwyp','pwwwp','pgggp','ppppp'],()=>jump('feed'),'dg'],
['Birthday Wrapped',['g....','ggg..','ggggg','ggg..','g....'],()=>$('wrap').click()],
['Musik',['..rrr','..r.r','..r.r','rrrrr','rr.rr'],()=>$('play').click()],
['Confetti',['r.y.b','.....','g.p.o','.....','y.b.r'],confetti]].forEach(([n,m,f,id])=>{const b=el('button');b.innerHTML=art(m);b.dataset.n=n;b.setAttribute('aria-label',n);if(id){b.id=id;b.hidden=!wishes.length}b.onclick=f;$('dock').append(b)});
const pf=$('form');pf.addEventListener('input',()=>$('count').textContent=pf.body.value.length+'/400');
pf.photo.onchange=()=>{const f=pf.photo.files[0],i=$('prev-img');i.hidden=!f;if(f)i.src=URL.createObjectURL(f)};
pf.addEventListener('reset',()=>{$('prev-img').hidden=true;$('count').textContent='0/400'});
// Musik: Happy Birthday (melodi domain publik) versi synth lo-fi
let ac,gain,timer,playing=false,muted=false,loop=true;
const N=[[392,.75],[392,.25],[440,1],[392,1],[523,1],[494,2],[392,.75],[392,.25],[440,1],[392,1],[587,1],[523,2],[392,.75],[392,.25],[784,1],[659,1],[523,1],[494,1],[440,2],[698,.75],[698,.25],[659,1],[523,1],[587,1],[523,3]];
function tone(f,t,d,v,type){const o=ac.createOscillator(),g=ac.createGain();o.type=type;o.frequency.value=f;g.gain.setValueAtTime(0,t);g.gain.linearRampToValueAtTime(v,t+.04);g.gain.exponentialRampToValueAtTime(.001,t+d);o.connect(g).connect(gain);o.start(t);o.stop(t+d)}
function song(){let t=ac.currentTime+.1;const s=t;N.forEach(([f,b])=>{tone(f,t,b*.7,.25,'triangle');tone(f/4,t,b*.7,.18,'sine');t+=b*.7});timer=setTimeout(()=>loop?song():setPlay(false),(t-s+1)*1000)}
async function setPlay(on){playing=on;$('play').textContent=on?'Jeda':'Putar';const a=$('au');if(AUDIO_URL){a.src||(a.src=AUDIO_URL);on?a.play():a.pause();return}
if(on){if(!ac){ac=new AudioContext();const lp=ac.createBiquadFilter();lp.frequency.value=1800;gain=ac.createGain();gain.gain.value=muted?0:1;gain.connect(lp).connect(ac.destination);song()}else{await ac.resume();if(!timer)song()}}else if(ac){clearTimeout(timer);timer=0;ac.close();ac=null}}
$('it').onclick=()=>$('it').setAttribute('aria-expanded',$('isle').classList.toggle('open'));$('play').onclick=()=>setPlay(!playing);
$('mute').onclick=()=>{muted=!muted;$('au').muted=muted;if(gain)gain.gain.value=muted?0:1;$('mute').textContent=muted?'Bunyikan':'Bisukan'};
$('loop').onclick=()=>{loop=!loop;$('au').loop=loop;$('loop').textContent='Ulang: '+(loop?'nyala':'mati')};
// Birthday Wrapped
let S=[],si=0,wt;const BG=['#5b1fd1','#d90f2b','#0b7a5c','#c2410c','#1d4ed8','#a21c72'];
let anim,paused=false;
function go(i){if(i>=S.length)return stop();si=Math.max(0,i);clearTimeout(wt);paused=false;$('pause').textContent='Jeda';const s=S[si],box=$('slide');box.replaceChildren(el('strong',s.t),el('div',s.x||''));if(s.list){const u=el('ul');s.list.forEach((v,n)=>{const l=el('li',v);l.style.animationDelay=n*.12+'s';u.append(l)});box.append(u)}if(s.imgs){const r=el('div');r.className='shots';s.imgs.forEach((src,n)=>{const m=el('img');m.src=src;m.alt='';m.style.animationDelay=.2+n*.15+'s';r.append(m)});box.append(r)}
box.style.animation='none';box.offsetWidth;box.style.animation='';$('story').style.background=`radial-gradient(circle at ${si%2?85:15}% 18%,#ffffff55,transparent 45%),${BG[si%BG.length]}`;
const ms=s.ms||6000;$('bars').replaceChildren(...S.map((_,k)=>{const b=el('b'),f=el('i');b.append(f);if(k<si)f.style.width='100%';if(k===si)anim=f.animate([{width:0},{width:'100%'}],{duration:ms,fill:'forwards'});return b}));anim.onfinish=()=>{if(si<S.length-1)go(si+1)};if(s.party)confetti()}
function stop(){anim&&anim.cancel();show('wr',false)}
$('wrap').onclick=()=>{const hi=[...wishes].sort((a,b)=>!!b.img-!!a.img).slice(0,3);S=[['Marco Putra’s Year in Review','Setahun penuh cerita. Kita rekap bareng.',$('marco').src],['100%','Legendary Leadership. Sumbernya: tim sendiri.'],[String(wishes.length),'ucapan masuk buat Mas Marco.'],['+999','Happiness & Success menuju level berikutnya.',$('car').src],...hi.map(w=>[w.by,w.text,w.img]),['Happy Birthday Mas Marco!','Dari kita semua. Sehat dan sukses selalu.',$('marco').src]];show('wr',true);go(0);if(!playing)setPlay(true)};
$('next').onclick=()=>go(si+1);$('prev').onclick=()=>go(si-1);$('x').onclick=stop;$('slide').onclick=e=>go(si+(e.offsetX<e.currentTarget.clientWidth/3?-1:1));
addEventListener('keydown',e=>{if(!$('wr').classList.contains('on'))return;if(e.key==='Escape')stop();if(e.key==='ArrowRight')go(si+1);if(e.key==='ArrowLeft')go(si-1)});

$('wrap').onclick=()=>{const m=$('marco').src,car=$('car').src,team=members.filter(n=>n!=='Nabil'),photos=wishes.filter(w=>w.photo).map(w=>w.photo),first=wishes[wishes.length-1];
S=[{t:'Mas Marco, ini tahunmu',x:'Marco Putra’s Year in Review. Pasang headphone dulu.',imgs:[m]},
{t:'Sebelum mulai',x:'Tarik napas. Senyum dikit. Hari ini semuanya tentang kamu.',ms:4500},
{t:'100%',x:'Legendary Leadership. Diukur pakai rasa sayang tim, bukan spreadsheet.'},
{t:'Peranmu tahun ini',x:'Versi kami:',list:['Tempat nanya saat buntu','Penenang saat deadline','Orang yang bikin tim jalan terus','Inspirasi buat kita semua']},
{t:team.length+' orang',x:'berdiri di belakangmu. Ini mereka:',list:team,ms:7500},
{t:'Kendaraan resmi',x:'Merah, ngebut, siap bawa ke level berikutnya.',imgs:[car]},
{t:'Naik level',x:'Bertambah satu tahun, bertambah keren.',list:['Sabar level maksimal','Ide nggak habis-habis','Tetap santai, tetap gaya'],party:true},
{t:'+999',x:'Happiness & Success masuk ke akunmu.'},
...(wishes.length?[{t:String(wishes.length),x:'ucapan sudah mendarat buatmu.'},{t:'Paling gercep',x:first.name+' jadi yang pertama ngucapin.'},...wishes.slice().reverse().map(w=>({t:w.name,x:w.body,imgs:w.photo?[w.photo]:null,ms:7500}))]:[]),
...(photos.length>1?[{t:'Album tim',x:'Momen yang dikirim buat kamu.',imgs:photos.slice(0,6),ms:8000}]:[]),
{t:'Doa kami',x:'Semoga tahun barumu penuh:',list:['Badan sehat','Rezeki lancar','Proyek mulus','Hati tenang']},
{t:'Terima kasih',x:'Sudah jadi pemimpin yang bikin kami betah dan berkembang.'},
{t:'Happy Birthday Mas Marco!',x:'Dari kita semua. Sekarang waktunya tiup lilin.',imgs:[m],party:true,ms:9000}];
show('wr',true);go(0);if(!playing)setPlay(true)};
$('pause').onclick=()=>{paused=!paused;paused?anim.pause():anim.play();$('pause').textContent=paused?'Lanjutkan':'Jeda'};
$('edit').onclick=()=>{$('et').value=cfg.title;$('es').value=cfg.sub;$('er').value=cfg.rpg;show('adm',true)};$('close').onclick=()=>show('adm',false);
$('save').onclick=async()=>{if(await send('settings',{title:$('et').value,sub:$('es').value,rpg:$('er').value}))show('adm',false)};
$('reset').onclick=async e=>{const b=e.target;if(b.textContent!=='Yakin reset?')return b.textContent='Yakin reset?';b.textContent='Reset semua data';if(await send('reset'))show('adm',false)};
const tick2=()=>{const d=new Date();$('clock').textContent=d.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'})};tick2();setInterval(tick2,10000);
$('auth').onclick=()=>$('who').click();$('again').onclick=()=>goLogin();$('peek').onclick=()=>{show('bye',false);goHome()};
// muncul saat masuk layar, hilang halus saat keluar layar
const io=new IntersectionObserver(es=>es.forEach(e=>e.target.classList.toggle('out',!e.isIntersecting)),{rootMargin:'-4% 0px'});
document.querySelectorAll('.hero>*,.mac,#form,#feed,footer').forEach((e,i)=>{e.classList.add('rv','out');e.style.transitionDelay=(i<3?i*.14:0)+'s';io.observe(e)});
addEventListener('pageshow',e=>{if(e.persisted)location.reload()});
render();if(LOGIN_PAGE)show('login',true);if(BYE_PAGE)show('bye',true);sync().then(rpg);setInterval(sync,3000);
</script></body></html>
