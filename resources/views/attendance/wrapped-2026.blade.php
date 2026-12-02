<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>My Work Wrapped {{ $wrappedData['year'] }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --gold:#ffc61a;--lime:#d2f801;--pink:#ff2e93;--cyan:#00e5ff;--orange:#ff5c28;--violet:#7c3aed;
  --ink:#fff;--mut:#ffffffc4;--navy:#080b14;
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;background:#030407;color:var(--ink);font-family:"Plus Jakarta Sans",system-ui,sans-serif;overflow:hidden;-webkit-tap-highlight-color:transparent}
#story{position:relative;height:100dvh;width:min(100vw,calc(100dvh*9/16));margin:0 auto;overflow:hidden;background:var(--navy);user-select:none;box-shadow:0 0 80px #000}
@media(min-width:600px){
  #story{height:min(96dvh,900px);width:min(92vw,calc(min(96dvh,900px)*9/16));margin-top:max(0px,calc((100dvh - min(96dvh,900px))/2));border-radius:24px;border:1px solid #ffffff1f}
}

/* Progress bars & mute */
.bars{position:absolute;top:calc(env(safe-area-inset-top,0px) + 12px);left:12px;right:56px;display:flex;gap:4px;z-index:20}
.b{flex:1;height:3.5px;border-radius:3px;background:#ffffff38;overflow:hidden}
.b i{display:block;height:100%;width:0;background:#fff;border-radius:3px}
.b.done i{width:100%}
.b.on i{animation:fill var(--d,6s) linear forwards}
.b.on.man i{width:35%;animation:none}
.paused .b.on i,.paused .splash-layer *{animation-play-state:paused !important}
@keyframes fill{to{width:100%}}
#mute{position:absolute;top:calc(env(safe-area-inset-top,0px) + 4px);right:10px;z-index:22;width:36px;height:36px;border-radius:50%;border:1px solid #ffffff30;background:#00000055;backdrop-filter:blur(6px);color:#fff;font-size:16px;cursor:pointer;display:grid;place-items:center;transition:transform .2s}
#mute:active{transform:scale(.9)}

/* Slide container */
.slide{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:clamp(8px,2vh,14px);padding:58px clamp(16px,5vw,24px) 44px;text-align:center;opacity:0;transform:scale(1.04);transition:opacity .45s ease,transform .55s cubic-bezier(.16,1,.3,1);pointer-events:none;overflow:hidden}
.slide.on{opacity:1;transform:scale(1);pointer-events:auto;z-index:5}
.slide.on>.c-item{animation:popUp .65s cubic-bezier(.2,1.15,.35,1) both;animation-delay:calc(var(--i)*.11s)}
@keyframes popUp{from{opacity:0;transform:translateY(26px) scale(.94)}to{opacity:1;transform:translateY(0) scale(1)}}

/* Kinetic Splash Art Layers (Spotify Wrapped Style) */
.splash-layer{position:absolute;inset:0;pointer-events:none;overflow:hidden;z-index:0}
.slide>.c-item{position:relative;z-index:2}

.px-corner{position:absolute;width:155px;height:155px;opacity:.92}
.px-tl{top:-8px;left:-8px;animation:pxFloat 5s ease-in-out infinite alternate}
.px-br{bottom:-8px;right:-8px;transform:rotate(180deg);animation:pxFloatRev 5.5s ease-in-out infinite alternate}
.px-tr{top:-8px;right:-8px;transform:scaleX(-1);animation:pxFloat 6s ease-in-out infinite alternate}
.px-bl{bottom:-8px;left:-8px;transform:scaleY(-1);animation:pxFloatRev 5s ease-in-out infinite alternate}
@keyframes pxFloat{0%{transform:translate(0,0) scale(1)}100%{transform:translate(6px,8px) scale(1.06)}}
@keyframes pxFloatRev{0%{transform:rotate(180deg) translate(0,0) scale(1)}100%{transform:rotate(180deg) translate(6px,8px) scale(1.06)}}

.squiggle{position:absolute;width:130%;left:-15%;opacity:.35;animation:waveDrift 7s ease-in-out infinite alternate}
@keyframes waveDrift{0%{transform:translateX(-3%) rotate(-2deg)}100%{transform:translateX(3%) rotate(2deg)}}

.starburst{position:absolute;border-radius:50%;pointer-events:none;animation:spinSlow 22s linear infinite}
@keyframes spinSlow{to{transform:rotate(360deg)}}

.orb{position:absolute;border-radius:50%;filter:blur(42px);opacity:.45;animation:orbPulse 6s ease-in-out infinite alternate}
@keyframes orbPulse{0%{transform:scale(.92)}100%{transform:scale(1.12)}}

.confetti-dot{position:absolute;border-radius:3px;animation:confFloat 4.5s ease-in-out infinite alternate}
@keyframes confFloat{0%{transform:translateY(0) rotate(0deg)}100%{transform:translateY(-16px) rotate(140deg)}}

/* Typography */
.pill-tag{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:99px;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;background:#ffffff18;border:1px solid #ffffff30;backdrop-filter:blur(6px)}
h1{font-size:clamp(30px,9.5vw,46px);line-height:1.04;font-weight:800;letter-spacing:-.03em}
h2{font-size:clamp(18px,5.2vw,24px);font-weight:800;letter-spacing:-.01em}
p,.lbl{color:var(--mut);font-size:clamp(13px,3.8vw,14.5px);line-height:1.5;max-width:30ch}
.big-wrap{position:relative;display:inline-grid;place-items:center;margin:4px 0}
.big-echo{position:absolute;font-size:clamp(62px,20vw,96px);font-weight:800;line-height:1;letter-spacing:-.04em;color:transparent;-webkit-text-stroke:1.5px #ffffff28;transform:translate(6px,6px);pointer-events:none}
.big{position:relative;font-size:clamp(60px,19vw,92px);font-weight:800;color:var(--gold);line-height:1;letter-spacing:-.04em;text-shadow:0 8px 30px #0008}
.emo{font-size:clamp(48px,14vw,66px);animation:waveHand 1.8s ease-in-out infinite}
@keyframes waveHand{0%,100%{transform:rotate(0deg)}25%{transform:rotate(14deg)}50%{transform:rotate(-8deg)}75%{transform:rotate(10deg)}}
.gold{color:var(--gold)}
.lime{color:var(--lime)}
.cyan{color:var(--cyan)}
.pink{color:var(--pink)}

.cta{border:0;border-radius:99px;padding:15px 36px;font:800 15px inherit;font-family:inherit;color:#141000;background:linear-gradient(135deg,#ffe159,#ffb400);box-shadow:0 8px 34px #ffc61a66;cursor:pointer;transition:transform .2s,box-shadow .2s;animation:ctaPulse 2.2s ease-in-out infinite}
.cta:hover{transform:translateY(-2px) scale(1.03)}
.cta:active{transform:scale(.96)}
@keyframes ctaPulse{0%,100%{box-shadow:0 8px 30px #ffc61a55}50%{box-shadow:0 10px 44px #ffc61aaa}}
small{color:#ffffff90;font-size:11.5px}

/* Ring */
.ring{width:clamp(146px,42vw,190px);height:clamp(146px,42vw,190px);position:relative;filter:drop-shadow(0 0 24px #ff2e9355)}
.ring svg{width:100%;height:100%;transform:rotate(-90deg)}
.ring circle{fill:none;stroke-width:10}
.ring .v{stroke:url(#ringGrad);stroke-linecap:round;stroke-dasharray:440;stroke-dashoffset:440;transition:stroke-dashoffset 1.6s .3s cubic-bezier(.2,.8,.2,1)}
.on .ring .v{stroke-dashoffset:calc(440*(1 - var(--p)))}
.ring b{position:absolute;inset:0;display:grid;place-items:center;font-size:clamp(34px,10vw,44px);font-weight:800}

.box{background:#0b0f1bcc;backdrop-filter:blur(8px);border:1px solid #ffffff29;border-radius:18px;padding:10px 18px;box-shadow:0 10px 28px #0006}
.box b{display:block;font-size:clamp(22px,6vw,26px);color:var(--gold)}

/* Polaroid cards */
.pol{background:#faf6ec;color:#16130a;padding:8px 8px 11px;border-radius:6px;width:clamp(114px,37vw,148px);transform:rotate(var(--r,-3deg));box-shadow:0 18px 38px #000a;text-align:left;transition:transform .35s cubic-bezier(.2,1.3,.4,1)}
.slide.on .pol{animation:polPop .75s cubic-bezier(.2,1.25,.35,1) both;animation-delay:calc(var(--i)*.11s)}
@keyframes polPop{from{opacity:0;transform:translateY(30px) rotate(0deg) scale(.85)}to{opacity:1;transform:translateY(0) rotate(var(--r,-3deg)) scale(1)}}
.pol.lg{width:clamp(164px,52vw,214px)}
.pol img{width:100%;aspect-ratio:1;object-fit:cover;display:block;background:#222;border-radius:3px}
.pol b{display:block;margin-top:7px;font-size:clamp(10px,2.8vw,11.5px);text-transform:uppercase;letter-spacing:.04em;color:#524b3a}
.pol span{display:block;font-size:clamp(16px,4.8vw,20px);font-weight:800;color:#111}
.pol em{font-style:normal;font-size:clamp(10px,2.8vw,11px);color:#5c5545}
.row{display:flex;gap:clamp(8px,3vw,14px);justify-content:center;align-items:flex-start;position:relative;max-width:100%}
.vs-badge{position:absolute;top:38%;left:50%;transform:translate(-50%,-50%);z-index:4;background:var(--pink);color:#fff;font-weight:800;font-size:12px;padding:6px 10px;border-radius:99px;border:2px solid #fff;box-shadow:0 6px 18px #0008}

/* Duration bars */
.dur{width:100%;max-width:305px;text-align:left;font-size:13px}
.dur span{font-weight:700;color:#fff}
.dur div{margin-top:6px;height:32px;border-radius:10px;background:#ffffff18;border:1px solid #ffffff22;overflow:hidden}
.dur i{display:flex;align-items:center;padding:0 12px;height:100%;width:0;background:linear-gradient(90deg,var(--lime),var(--gold));color:#141000;font-weight:800;font-style:normal;transition:width 1.3s .4s cubic-bezier(.2,.8,.2,1);white-space:nowrap}

/* 3x3 Album Grid */
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:7px;width:100%;max-width:312px;padding:8px;background:#ffffff12;border:1px solid #ffffff24;border-radius:16px;backdrop-filter:blur(6px)}
.grid img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:9px;transform:scale(0);animation:pop .55s cubic-bezier(.2,1.3,.4,1) forwards;animation-delay:calc(var(--k)*.07s + .25s);background:#222}
@keyframes pop{to{transform:scale(1)}}

/* Soundtrack */
.vinyl{width:46px;height:46px;border-radius:50%;background:conic-gradient(#222,#444,#111,#333,#222);border:2px solid var(--gold);display:grid;place-items:center;animation:spinSlow 5s linear infinite;box-shadow:0 0 24px #ffc61a44;flex-shrink:0}
.vinyl::after{content:"";width:12px;height:12px;border-radius:50%;background:var(--gold)}
.trk-list{display:flex;flex-direction:column;gap:6px;width:100%;max-width:320px;max-height:52dvh;overflow-y:auto;padding:2px}
.trk-list::-webkit-scrollbar{display:none}
.trk{display:flex;align-items:center;gap:10px;width:100%;padding:8px 12px;border-radius:12px;background:#0e1220cc;border:1px solid #ffffff1c;text-align:left;font-size:12px;transition:.3s}
.trk.np{background:linear-gradient(135deg,#ffc61a2b,#ff2e9324);border-color:var(--gold);box-shadow:0 6px 20px #0006}
.trk b{display:block;font-size:13px;line-height:1.2}
.trk span{color:var(--mut);font-size:10.5px}
.eq{display:flex;gap:3px;align-items:flex-end;height:16px;margin-left:auto}
.eq i{width:3px;border-radius:2px;background:var(--gold);height:30%;animation:eq .75s ease-in-out infinite alternate;animation-delay:calc(var(--k)*.14s)}
@keyframes eq{to{height:100%}}

/* Final Persona */
.av{width:104px;height:104px;border-radius:50%;border:4px solid var(--gold);object-fit:cover;box-shadow:0 0 42px #ffc61a66}
.quote{border:1px solid #ffc61a55;background:#0a0d18cc;backdrop-filter:blur(8px);border-radius:16px;padding:14px 16px;font-size:14px;line-height:1.5}
.link{background:none;border:0;color:#ffffffb3;font:inherit;font-size:13px;font-weight:600;cursor:pointer;margin-top:4px;text-decoration:none}

@media(max-height:760px){
  .slide{gap:8px;padding:52px 16px 36px}
  .pol{width:clamp(108px,34vw,130px);padding:6px 6px 9px}
  .pol.lg{width:clamp(150px,46vw,182px)}
  .pol span{font-size:16px}
  .av{width:82px;height:82px}
  .cta{padding:12px 28px;font-size:14px}
}
@media(prefers-reduced-motion:reduce){
  .slide,.ring .v,.dur i,.pol{transition:none}
  .slide.on>*,.slide.on .pol,.grid img,.eq i,.px-corner,.squiggle,.starburst,.orb,.confetti-dot,.emo,.cta,.vinyl{animation:none !important;transform:none !important}
  .slide.on .pol{transform:rotate(var(--r,-3deg)) !important}
}
</style>
</head>
<body>
<div id="story">
  <div class="bars" id="bars"></div>
  <button id="mute" aria-label="Suara">♪</button>
</div>
<script>
const D={{ Illuminate\Support\Js::from($wrappedData) }};
const $=s=>document.querySelector(s);
const reducedMotion=window.matchMedia&&window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const hue=[45,210,330,150,265,20,190,300,90];
const ph=i=>"data:image/svg+xml;utf8,"+encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' fill='hsl(${hue[i%9]} 50% 24%)'/><circle cx='50' cy='40' r='17' fill='hsl(${hue[i%9]} 45% 64%)'/><path d='M16 100c4-26 20-34 34-34s30 8 34 34z' fill='hsl(${hue[i%9]} 45% 64%)'/></svg>`);
const pic=(o,i)=>(o&&o.photo)||ph(i);
const T=ts=>new Date(ts).toLocaleTimeString("id-ID",{hour:"2-digit",minute:"2-digit"}).replace(":",".");
const Dt=ts=>new Date(ts).toLocaleDateString("id-ID",{weekday:"long",day:"numeric",month:"long"});
const hm=m=>`${Math.floor(m/60)}j ${m%60}m`;
const nf=n=>n.toLocaleString("id-ID");
const pol=(o,i,label,r,cls="")=>`<figure class="pol ${cls} c-item" style="--r:${r}deg"><img src="${pic(o,i)}" alt="${label}" onerror="this.src='${ph(i)}'"/><b>${label}</b><span>${T(o.ts)}</span><em>${Dt(o.ts)}</em></figure>`;
const minsOfDay=ts=>{const d=new Date(ts);return d.getHours()*60+d.getMinutes()};
const spreadMins=Math.max(0,minsOfDay(D.latest.ts)-minsOfDay(D.earliest.ts));
const maxM=Math.max(D.longest.mins,D.shortest.mins,1);
const nonstop=(D.hours/24).toFixed(0);
const P=D.persona;
const avatarSrc=D.avatar||pic(D.first,0);

/* Spotify Wrapped Stepped Pixel Staircase SVG generator */
const pxCorner=(c1,c2,cls)=>`<svg class="px-corner ${cls}" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
  <rect x="0" y="0" width="22" height="22" fill="${c1}"/><rect x="22" y="0" width="22" height="22" fill="${c2}"/><rect x="44" y="0" width="22" height="22" fill="${c1}"/>
  <rect x="0" y="22" width="22" height="22" fill="${c2}"/><rect x="22" y="22" width="22" height="22" fill="${c1}"/>
  <rect x="0" y="44" width="22" height="22" fill="${c1}"/>
  <rect x="66" y="0" width="14" height="14" fill="${c2}" opacity=".8"/>
  <rect x="0" y="66" width="14" height="14" fill="${c2}" opacity=".8"/>
</svg>`;

const squiggle=(color,top)=>`<svg class="squiggle" style="top:${top}" viewBox="0 0 400 70" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M-10 35 Q 40 5, 90 35 T 190 35 T 290 35 T 390 35 T 490 35" stroke="${color}" stroke-width="10" stroke-linecap="round"/>
</svg>`;

const confettiBits=(colors)=>Array.from({length:12},(_,i)=>{
  const c=colors[i%colors.length],sz=6+(i%4)*3,left=(i*9+5)%92,top=(i*13+8)%86;
  return `<span class="confetti-dot" style="width:${sz}px;height:${sz}px;left:${left}%;top:${top}%;background:${c};animation-delay:${(i*.23).toFixed(2)}s"></span>`;
}).join("");

const S=[
{
  m:"dream",d:0,
  bg:"linear-gradient(155deg,#0f172a 0%,#090a14 55%,#1f1038 100%)",
  splash:`${pxCorner("#d2f801","#ffc61a","px-tl")}${pxCorner("#ff2e93","#00e5ff","px-br")}${squiggle("#ffc61a","16%")}<div class="orb" style="width:220px;height:220px;background:#ffc61a;top:-40px;right:-60px"></div>${confettiBits(["#d2f801","#ffc61a","#ff2e93","#00e5ff"])}`,
  h:`<span class="pill-tag c-item">✨ PSTORE WRAPPED ${D.year}</span>
     <div class="emo c-item">👋</div>
     <h1 class="c-item">HALO,<br><span class="gold">${D.name.toUpperCase()}!</span></h1>
     <p class="c-item">Siap melihat kilas balik performa kerja terverifikasimu di ${D.year}?</p>
     <button class="cta c-item" id="go">LIHAT REKAP</button>
     <small class="c-item">(Nyalakan volume suara)</small>`
},
{
  m:"drive",d:30,
  bg:"linear-gradient(160deg,#062244 0%,#0b1022 60%,#12082b 100%)",
  splash:`${pxCorner("#00e5ff","#2563eb","px-tr")}${pxCorner("#d2f801","#00e5ff","px-bl")}${squiggle("#00e5ff","78%")}<div class="orb" style="width:240px;height:240px;background:#00e5ff;bottom:-60px;left:-70px"></div>${confettiBits(["#00e5ff","#d2f801","#ffc61a"])}`,
  h:`<span class="pill-tag c-item" style="border-color:#00e5ff66;color:#00e5ff">ABSENSI TERVERIFIKASI</span>
     <div class="big-wrap c-item"><span class="big-echo">${D.days}</span><div class="big"><b data-n="${D.days}">0</b></div></div>
     <h2 class="lime c-item" style="letter-spacing:.08em">HARI KERJA</h2>
     <p class="c-item">Total dedikasi waktumu tahun ini</p>
     <h1 class="c-item" style="font-size:38px"><b data-n="${D.hours}" class="cyan">0</b> jam</h1>
     <p class="c-item">Setara <b class="gold">${nonstop} hari</b> nonstop tanpa tidur.</p>`
},
{
  m:"glow",d:30,
  bg:"radial-gradient(95% 70% at 50% 35%,#6d0c35 0%,#1a0618 65%,#09050f 100%)",
  splash:`${pxCorner("#ff2e93","#ffc61a","px-tl")}${pxCorner("#ff5c28","#ff2e93","px-br")}<div class="starburst" style="width:320px;height:320px;border:2px dashed #ffffff1f;top:50%;left:50%;margin:-160px 0 0 -160px"></div>${confettiBits(["#ff2e93","#ffc61a","#ffffff"])}`,
  h:`<span class="pill-tag c-item" style="border-color:#ff2e9366;color:#ff80be">DISIPLIN SCORE</span>
     <h2 class="gold c-item">On-Time Score</h2>
     <div class="ring c-item" style="--p:${D.onTime/100}">
       <svg viewBox="0 0 160 160" width="190" height="190">
         <defs><linearGradient id="ringGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#ffc61a"/><stop offset="100%" stop-color="#ff2e93"/></linearGradient></defs>
         <circle cx="80" cy="80" r="70" stroke="#ffffff22"/><circle class="v" cx="80" cy="80" r="70"/>
       </svg>
       <b>${D.onTime}%</b>
     </div>
     <div class="box c-item"><small>Rekor masuk paling pagi</small><b>${T(D.earliest.ts)}</b><small>${Dt(D.earliest.ts)}</small></div>
     <p class="c-item">Streak tepat waktu terpanjang: <span class="lime" style="font-weight:800">${D.streak} hari</span></p>`
},
{
  m:"dream",d:30,
  bg:"radial-gradient(100% 70% at 50% 25%,#462e06 0%,#140e04 65%,#08090e 100%)",
  splash:`${pxCorner("#ffc61a","#ff5c28","px-tr")}${pxCorner("#d2f801","#ffc61a","px-bl")}${squiggle("#ffc61a","14%")}<div class="orb" style="width:230px;height:230px;background:#ffc61a;top:18%;left:-60px"></div>`,
  h:`<span class="pill-tag c-item" style="border-color:#ffc61a66;color:#ffc61a">HARI PERTAMA</span>
     <h2 class="c-item">Absen pertamamu di ${D.year}</h2>
     ${pol(D.first,0,"Check-in pertama",-4,"lg")}
     <p class="c-item">${Dt(D.first.ts)}. Dari sinilah <b class="gold">${nf(D.days)} hari</b> bermula.</p>`
},
{
  m:"drive",d:30,
  bg:"linear-gradient(155deg,#083344 0%,#0b1020 50%,#3b0764 100%)",
  splash:`${pxCorner("#00e5ff","#d2f801","px-tl")}${pxCorner("#ff2e93","#7c3aed","px-br")}${squiggle("#ff2e93","82%")}${confettiBits(["#00e5ff","#ff2e93","#d2f801"])}`,
  h:`<span class="pill-tag c-item" style="border-color:#00e5ff66;color:#00e5ff">REKOR JAM MASUK</span>
     <h2 class="c-item">Paling pagi vs paling siang</h2>
     <div class="row c-item"><span class="vs-badge">VS</span>${pol(D.earliest,1,"Paling pagi",-5)}${pol(D.latest,2,"Paling siang",4)}</div>
     <p class="c-item">Selisih <b class="lime">${hm(spreadMins)}</b> antara masuk tercepat dan terakhirmu.</p>`
},
{
  m:"drive",d:30,
  bg:"linear-gradient(160deg,#1e1b4b 0%,#0c0a24 60%,#052e16 100%)",
  splash:`${pxCorner("#d2f801","#00e5ff","px-tr")}${pxCorner("#ffc61a","#d2f801","px-bl")}${squiggle("#d2f801","12%")}`,
  h:`<span class="pill-tag c-item" style="border-color:#d2f80166;color:#d2f801">DURASI SHIFT</span>
     <h2 class="c-item">Terpendek &amp; terpanjang</h2>
     <div class="dur c-item"><span>Terpendek · ${Dt(D.shortest.ts)}</span><div><i style="--w:${Math.max(18,D.shortest.mins/maxM*100)}%">${hm(D.shortest.mins)}</i></div></div>
     <div class="dur c-item"><span>Terpanjang · ${Dt(D.longest.ts)}</span><div><i style="--w:100%">${hm(D.longest.mins)}</i></div></div>
     <div class="row c-item" style="margin-top:6px">${pol(D.shortest,3,"Hari terpendek",-3)}${pol(D.longest,4,"Hari terpanjang",3)}</div>`
},
{
  m:"glow",d:30,
  bg:"radial-gradient(95% 65% at 50% 10%,#3b1768 0%,#120a24 65%,#080810 100%)",
  splash:`${pxCorner("#ff2e93","#00e5ff","px-tl")}${pxCorner("#d2f801","#ffc61a","px-br")}${confettiBits(["#ff2e93","#00e5ff","#d2f801","#ffc61a"])}`,
  h:`<span class="pill-tag c-item" style="border-color:#ff2e9366;color:#ff80be">MEMORI ${D.year}</span>
     <h2 class="c-item">Album absenmu</h2>
     <div class="grid c-item">${Array.from({length:9},(_,i)=>`<img style="--k:${i}" src="${D.photos[i]||ph(i)}" alt="Foto absen ${i+1}" onerror="this.src='${ph(i)}'">`).join("")}</div>
     <p class="c-item"><b class="gold">${nf(D.days)}</b> hari terverifikasi sepanjang ${D.year}.</p>`
},
{
  m:"finale",d:30,
  bg:"linear-gradient(160deg,#2e0b44 0%,#0b0714 60%,#1a1200 100%)",
  splash:`${pxCorner("#ffc61a","#ff2e93","px-tr")}${pxCorner("#00e5ff","#7c3aed","px-bl")}${squiggle("#ffc61a","85%")}`,
  h:`<div class="vinyl c-item"></div>
     <h2 class="c-item">Soundtrack kerjamu ${D.year}</h2>
     <div class="trk-list c-item">${(D.slideTracks||[]).map((t,i)=>`<div class="trk" data-s="${i}"><div><b>${t.title}</b><span>${t.artist} · Slide ${i+1}</span></div><div class="eq">${[0,1,2,3].map(j=>`<i style="--k:${j}"></i>`).join("")}</div></div>`).join("")}</div>`
},
{
  m:"finale",d:0,
  bg:"radial-gradient(100% 70% at 50% 22%,#3d2d07 0%,#0d0b08 65%,#05060a 100%)",
  splash:`${pxCorner("#ffc61a","#d2f801","px-tl")}${pxCorner("#ff2e93","#ffc61a","px-br")}<div class="starburst" style="width:360px;height:360px;border:2px dashed #ffc61a2e;top:24%;left:50%;margin:-180px 0 0 -180px"></div>${confettiBits(["#ffc61a","#d2f801","#ff2e93","#00e5ff"])}`,
  h:`<img class="av c-item" id="avi" src="${avatarSrc}" alt="${D.name}" onerror="this.src='${ph(0)}'">
     <span class="pill-tag c-item" style="border-color:#ffc61a88;color:#ffc61a">MY ${D.year} WORK PERSONA</span>
     <h1 class="gold c-item" style="font-size:clamp(28px,9vw,40px)">${P.title}</h1>
     <div class="quote c-item">“${P.quote}”</div>
     <div class="row c-item"><div class="box"><small>Hari valid</small><b>${nf(D.days)}</b></div><div class="box"><small>Jam produktif</small><b>${nf(D.hours)}</b></div></div>
     <button class="cta c-item" id="save">Simpan Gambar</button>
     <button class="link c-item" id="back">Kembali ke Dashboard</button>`
}
];

const st=$("#story"),bars=$("#bars");let cur=-1,mood=null;
S.forEach((s,i)=>{
  const b=document.createElement("div");b.className="b";b.style.setProperty("--d",s.d+"s");b.innerHTML="<i></i>";
  b.firstChild.addEventListener("animationend",()=>{if(cur===i)go(i+1)});bars.appendChild(b);
  const e=document.createElement("section");e.className="slide";e.style.background=s.bg;
  e.innerHTML=`<div class="splash-layer">${s.splash||""}</div>${s.h}`;
  [...e.querySelectorAll(".c-item")].forEach((c,k)=>c.style.setProperty("--i",k));
  st.insertBefore(e,$("#mute"));
});
const slides=[...document.querySelectorAll(".slide")],bs=[...bars.children];
document.querySelectorAll(".dur i").forEach(e=>e.dataset.w=e.style.getPropertyValue("--w"));

function go(i){
  if(i<0)i=0;if(i>=S.length)return;
  cur=i;bs.forEach(b=>b.className="b");void bars.offsetWidth;
  bs.forEach((b,k)=>{b.className="b"+(k<i?" done":k===i?(S[i].d?" on":" on man"):"")});
  slides.forEach((s,k)=>s.classList.toggle("on",k===i));
  slides[i].querySelectorAll(".dur i").forEach(e=>{
    e.style.width=reducedMotion?e.dataset.w:"0";
  });
  if(!reducedMotion){
    requestAnimationFrame(()=>slides[i].querySelectorAll(".dur i").forEach(e=>e.style.width=e.dataset.w));
  }
  setMood(S[i].m,i);count(slides[i]);
  if(D.trackUrl){
    fetch(D.trackUrl,{
      method:"POST",
      headers:{"Content-Type":"application/json","X-CSRF-TOKEN":D.csrfToken,"Accept":"application/json"},
      body:JSON.stringify({slide:i+1,year:D.year}),
      keepalive:true
    }).catch(()=>{});
  }
}

function count(root){
  root.querySelectorAll("[data-n]").forEach(e=>{
    const n=+e.dataset.n;
    if(reducedMotion){e.textContent=nf(n);return}
    const t0=performance.now();
    (function f(t){
      const p=Math.min(1,(t-t0)/1400);
      e.textContent=nf(Math.round(n*(1-Math.pow(1-p,3))));
      if(p<1)requestAnimationFrame(f);
    })(t0);
  });
}

let hold=0,held=false;
st.addEventListener("pointerdown",e=>{if(e.target.closest("button,.trk-list"))return;held=false;hold=setTimeout(()=>{held=true;st.classList.add("paused");if(audioStarted&&!au.paused)au.pause()},220)});
st.addEventListener("pointerup",e=>{clearTimeout(hold);st.classList.remove("paused");if(held&&audioStarted&&on&&au.src&&au.paused)au.play().catch(()=>{});if(e.target.closest("button,.trk-list")||held||cur<1)return;const r=st.getBoundingClientRect();go(e.clientX-r.left<r.width*.3?cur-1:cur+1)});
st.addEventListener("pointercancel",()=>{clearTimeout(hold);st.classList.remove("paused");if(held&&audioStarted&&on&&au.src&&au.paused)au.play().catch(()=>{})});
addEventListener("keydown",e=>{if(cur<1)return;if(e.key==="ArrowRight"||e.key===" ")go(cur+1);if(e.key==="ArrowLeft")go(cur-1)});

/* ---------- Hybrid Audio: Custom MP3 (when src provided) or Web Audio API Synth ---------- */
const MOODS={
  dream:{bpm:78,w:"sine",c:[[57,60,64,67],[53,57,60,64],[48,52,55,59],[55,59,62,65]]},
  drive:{bpm:112,w:"triangle",k:1,c:[[57,60,64],[53,57,60],[48,52,55],[55,59,62]]},
  glow:{bpm:92,w:"sine",c:[[60,64,67,71],[57,60,64,67],[53,57,60,64],[55,59,62,67]]},
  finale:{bpm:104,w:"sawtooth",k:1,c:[[53,57,60,64],[55,59,62,65],[57,60,64,67],[52,56,59,64]]}
};
let ctx,master,lp,tm,step=0,on=true,audioStarted=false,activeReff={start:0,end:9999},activeTrackObj=null,triedFallback=false;
const au=new Audio();
au.addEventListener("timeupdate",()=>{
  if(activeReff.end&&au.currentTime>=activeReff.end){
    au.currentTime=activeReff.start||0;
  }
});
au.addEventListener("error",()=>{
  if(activeTrackObj&&activeTrackObj.fallbackSrc&&!triedFallback){
    triedFallback=true;
    au.src=activeTrackObj.fallbackSrc;
    au.addEventListener("loadedmetadata",()=>{
      try{au.currentTime=Math.min(activeReff.start,Math.max(0,(au.duration||100)-5))}catch(_){}
      if(on)au.play().catch(()=>{});
    },{once:true});
    au.load();
  }
});
const fr=n=>440*Math.pow(2,(n-69)/12);
function note(n,t,d,w,v){
  const o=ctx.createOscillator(),g=ctx.createGain();
  o.type=w;o.frequency.value=fr(n);
  g.gain.setValueAtTime(0,t);g.gain.linearRampToValueAtTime(v,t+.04);
  g.gain.exponentialRampToValueAtTime(.0001,t+d);
  o.connect(g);g.connect(lp);o.start(t);o.stop(t+d+.05);
}
function kick(t){
  const o=ctx.createOscillator(),g=ctx.createGain();
  o.frequency.setValueAtTime(130,t);o.frequency.exponentialRampToValueAtTime(40,t+.12);
  g.gain.setValueAtTime(.28,t);g.gain.exponentialRampToValueAtTime(.0001,t+.18);
  o.connect(g);g.connect(master);o.start(t);o.stop(t+.2);
}
function setMood(m,slideIdx=0){
  document.querySelectorAll(".trk").forEach(t=>t.classList.toggle("np",+t.dataset.s===slideIdx));
  if(!audioStarted)return;
  clearInterval(tm);step=0;
  const stTrack=(D.slideTracks&&D.slideTracks[slideIdx])||null;
  if(stTrack&&stTrack.src){
    activeTrackObj=stTrack;
    triedFallback=false;
    activeReff={start:stTrack.reffStart||0,end:stTrack.reffEnd||9999};
    const targetHref=new URL(stTrack.src,location.href).href;
    if(au.src!==targetHref){
      au.src=stTrack.src;
      au.addEventListener("loadedmetadata",()=>{
        try{au.currentTime=Math.min(activeReff.start,Math.max(0,(au.duration||100)-5))}catch(_){}
        if(on)au.play().catch(()=>{});
      },{once:true});
      au.load();
    }else{
      try{au.currentTime=activeReff.start}catch(_){}
      if(on)au.play().catch(()=>{});
    }
    au.muted=!on;
    return;
  }
  au.pause();
  if(m===mood||!ctx)return;mood=m;
  const c=MOODS[m],e=60/c.bpm/2;
  tm=setInterval(()=>{
    if(!on)return;
    const t=ctx.currentTime+.05,ch=c.c[Math.floor(step/8)%4];
    if(step%8===0)ch.forEach(n=>note(n-12,t,e*8,"sine",.05));
    if(step%4===0)note(ch[0]-24,t,e*3.5,"sine",.13);
    note(ch[step%ch.length]+(step%3===0?24:12),t,e*1.8,c.w,.045);
    if(c.k&&step%4===0)kick(t);
    step++;
  },e*1000);
}
function startAudio(){
  audioStarted=true;
  if(!ctx){
    const AC=window.AudioContext||window.webkitAudioContext;
    if(AC){
      ctx=new AC();master=ctx.createGain();master.gain.value=on?.8:0;
      lp=ctx.createBiquadFilter();lp.type="lowpass";lp.frequency.value=2400;
      lp.connect(master);master.connect(ctx.destination);ctx.resume();
    }
  }
}
$("#mute").onclick=e=>{
  e.stopPropagation();on=!on;e.target.textContent=on?"♪":"×";
  au.muted=!on;
  if(master)master.gain.value=on?.8:0;
};

document.addEventListener("click",e=>{
  if(e.target.id==="go"){startAudio();mood=null;go(1)}
  if(e.target.id==="back")location.href=D.dashboardUrl;
  if(e.target.id==="save")save();
});

async function save(){
  const c=document.createElement("canvas");c.width=1080;c.height=1920;const x=c.getContext("2d");
  const g=x.createLinearGradient(0,0,0,1920);g.addColorStop(0,"#3d2d07");g.addColorStop(.55,"#0d0b08");g.addColorStop(1,"#05060a");x.fillStyle=g;x.fillRect(0,0,1080,1920);
  // Corner pixel splash on canvas
  [[0,0,"#ffc61a","#d2f801"],[880,1720,"#ff2e93","#ffc61a"]].forEach(([ox,oy,c1,c2])=>{
    const s=64;x.fillStyle=c1;x.fillRect(ox,oy,s,s);x.fillRect(ox+s*2,oy,s,s);x.fillRect(ox,oy+s*2,s,s);
    x.fillStyle=c2;x.fillRect(ox+s,oy,s,s);x.fillRect(ox,oy+s,s,s);x.fillRect(ox+s,oy+s,s,s);
  });
  const im=new Image();im.crossOrigin="anonymous";im.src=avatarSrc;await new Promise(r=>{im.onload=im.onerror=r});
  x.save();x.beginPath();x.arc(540,430,200,0,7);x.clip();try{x.drawImage(im,340,230,400,400)}catch(_){}x.restore();
  x.lineWidth=10;x.strokeStyle="#ffc61a";x.beginPath();x.arc(540,430,200,0,7);x.stroke();
  x.textAlign="center";x.fillStyle="#ffc61a";x.font="800 40px 'Plus Jakarta Sans',sans-serif";x.fillText(`MY ${D.year} WORK PERSONA`,540,740);
  x.font="800 88px 'Plus Jakarta Sans',sans-serif";x.fillText(P.title,540,860);
  x.fillStyle="#fff";x.font="600 38px 'Plus Jakarta Sans',sans-serif";
  let line="",y=980;P.quote.split(" ").forEach(w=>{if(x.measureText(line+w).width>820){x.fillText(line,540,y);line="";y+=56}line+=w+" "});x.fillText(line,540,y);
  [[nf(D.days),"Hari valid",300],[nf(D.hours),"Jam produktif",780]].forEach(([v,l,px])=>{x.fillStyle="#ffffff18";x.fillRect(px-190,1280,380,200);x.fillStyle="#ffc61a";x.font="800 80px 'Plus Jakarta Sans',sans-serif";x.fillText(v,px,1390);x.fillStyle="#ffffffb3";x.font="600 32px 'Plus Jakarta Sans',sans-serif";x.fillText(l,px,1445)});
  x.fillStyle="#ffffff80";x.font="600 30px 'Plus Jakarta Sans',sans-serif";x.fillText(`${D.fullName||D.name} · Work Wrapped ${D.year}`,540,1800);
  try{const a=document.createElement("a");a.download=`work-wrapped-${D.year}.png`;a.href=c.toDataURL("image/png");a.click()}catch(_){alert("Foto berasal dari domain lain tanpa izin CORS, jadi gambar tidak bisa disimpan.")}
}
go(0);
</script>
</body>
</html>
