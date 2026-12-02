<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>My Work Wrapped {{ $wrappedData['year'] }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--gold:#ffc61a;--ink:#fff;--mut:#ffffffb3;--navy:#0a0f1a}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;background:#000;color:var(--ink);font-family:"Plus Jakarta Sans",system-ui,sans-serif;overflow:hidden;-webkit-tap-highlight-color:transparent}
#story{position:relative;height:100dvh;width:min(100vw,calc(100dvh*9/16));margin:0 auto;overflow:hidden;background:var(--navy);user-select:none}
.bars{position:absolute;top:calc(env(safe-area-inset-top,0px) + 10px);left:12px;right:56px;display:flex;gap:4px;z-index:5}
.b{flex:1;height:3px;border-radius:2px;background:#ffffff40;overflow:hidden}
.b i{display:block;height:100%;width:0;background:#fff}
.b.done i{width:100%}
.b.on i{animation:fill var(--d,6s) linear forwards}
.b.on.man i{width:35%;animation:none}
.paused .b.on i{animation-play-state:paused}
@keyframes fill{to{width:100%}}
#mute{position:absolute;top:calc(env(safe-area-inset-top,0px) + 2px);right:10px;z-index:6;width:34px;height:34px;border-radius:50%;border:0;background:#ffffff22;color:#fff;font-size:16px;cursor:pointer}
.slide{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;padding:70px 26px 60px;text-align:center;opacity:0;transition:opacity .5s;pointer-events:none}
.slide.on{opacity:1;pointer-events:auto}
.slide.on>*{animation:up .6s both;animation-delay:calc(var(--i)*.13s)}
@keyframes up{from{opacity:0;transform:translateY(18px)}}
h1{font-size:clamp(34px,11vw,48px);line-height:1.05;font-weight:800;letter-spacing:-.02em}
h2{font-size:clamp(18px,5.4vw,22px);font-weight:600}
p,.lbl{color:var(--mut);font-size:15px;line-height:1.5;max-width:30ch}
.big{font-size:84px;font-weight:800;color:var(--gold);line-height:1;letter-spacing:-.03em}
.emo{font-size:64px}
.gold{color:var(--gold)}
.cta{border:0;border-radius:99px;padding:15px 34px;font:800 15px inherit;font-family:inherit;color:#1a1200;background:linear-gradient(#ffd54a,#ffb400);box-shadow:0 0 34px #ffc61a66;cursor:pointer}
small{color:#ffffff80;font-size:11px}
.ring{width:190px;height:190px;position:relative}
.ring svg{transform:rotate(-90deg)}
.ring circle{fill:none;stroke-width:9}
.ring .v{stroke:var(--gold);stroke-linecap:round;stroke-dasharray:440;stroke-dashoffset:440;transition:stroke-dashoffset 1.6s .3s cubic-bezier(.2,.8,.2,1)}
.on .ring .v{stroke-dashoffset:calc(440*(1 - var(--p)))}
.ring b{position:absolute;inset:0;display:grid;place-items:center;font-size:44px;font-weight:800}
.box{background:#ffffff14;border:1px solid #ffffff1f;border-radius:16px;padding:12px 22px}
.box b{display:block;font-size:26px;color:var(--gold)}
.pol{background:#f6f1e4;color:#1a1608;padding:9px 9px 12px;border-radius:4px;width:150px;transform:rotate(var(--r,-3deg));box-shadow:0 14px 34px #0009;text-align:left}
.pol.lg{width:210px}
.pol img{width:100%;aspect-ratio:1;object-fit:cover;display:block;background:#222}
.pol b{display:block;margin-top:8px;font-size:12px}
.pol span{display:block;font-size:19px;font-weight:800}
.pol em{font-style:normal;font-size:11px;opacity:.65}
.row{display:flex;gap:16px;justify-content:center;align-items:flex-start}
.dur{width:100%;max-width:300px;text-align:left;font-size:13px}
.dur div{margin-top:5px;height:30px;border-radius:8px;background:#ffffff14;overflow:hidden}
.dur i{display:flex;align-items:center;padding:0 10px;height:100%;width:0;background:var(--gold);color:#1a1200;font-weight:800;font-style:normal;transition:width 1.3s .4s cubic-bezier(.2,.8,.2,1);white-space:nowrap}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;width:100%;max-width:310px}
.grid img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;transform:scale(0);animation:pop .5s forwards;animation-delay:calc(var(--k)*.07s + .3s);background:#222}
@keyframes pop{to{transform:scale(1)}}
.trk{display:flex;align-items:center;gap:12px;width:100%;max-width:310px;padding:10px 14px;border-radius:14px;background:#ffffff10;text-align:left;font-size:13px;transition:.3s}
.trk.np{background:#ffc61a26;outline:1px solid var(--gold)}
.trk b{display:block;font-size:14px}
.trk span{color:var(--mut);font-size:11px}
.eq{display:flex;gap:2px;align-items:flex-end;height:18px;margin-left:auto}
.eq i{width:3px;background:var(--gold);height:30%;animation:eq .9s ease-in-out infinite alternate;animation-delay:calc(var(--k)*.15s)}
@keyframes eq{to{height:100%}}
.av{width:104px;height:104px;border-radius:50%;border:4px solid var(--gold);object-fit:cover;box-shadow:0 0 40px #ffc61a55}
.quote{border:1px solid #ffc61a55;background:#ffc61a14;border-radius:14px;padding:14px 16px;font-size:14px;line-height:1.5}
.link{background:none;border:0;color:#ffffff99;font:inherit;font-size:13px;cursor:pointer;margin-top:4px;text-decoration:none}
@media(prefers-reduced-motion:reduce){
  .slide,.ring .v,.dur i{transition:none}
  .slide.on>*,.grid img,.eq i{animation:none;transform:none}
}
</style>
</head>
<body>
<div id="story"><div class="bars" id="bars"></div><button id="mute" aria-label="Suara">♪</button></div>
<script>
const D={{ Illuminate\Support\Js::from($wrappedData) }};
const $=s=>document.querySelector(s);
const reducedMotion=window.matchMedia&&window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const hue=[45,210,330,150,265,20,190,300,90];
const ph=i=>"data:image/svg+xml;utf8,"+encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' fill='hsl(${hue[i%9]} 45% 26%)'/><circle cx='50' cy='40' r='17' fill='hsl(${hue[i%9]} 40% 62%)'/><path d='M16 100c4-26 20-34 34-34s30 8 34 34z' fill='hsl(${hue[i%9]} 40% 62%)'/></svg>`);
const pic=(o,i)=>(o&&o.photo)||ph(i);
const T=ts=>new Date(ts).toLocaleTimeString("id-ID",{hour:"2-digit",minute:"2-digit"}).replace(":",".");
const Dt=ts=>new Date(ts).toLocaleDateString("id-ID",{weekday:"long",day:"numeric",month:"long"});
const hm=m=>`${Math.floor(m/60)}j ${m%60}m`;
const nf=n=>n.toLocaleString("id-ID");
const pol=(o,i,label,r,cls="")=>`<figure class="pol ${cls}" style="--r:${r}deg"><img src="${pic(o,i)}" alt="${label}" onerror="this.src='${ph(i)}'"/><b>${label}</b><span>${T(o.ts)}</span><em>${Dt(o.ts)}</em></figure>`;
const minsOfDay=ts=>{const d=new Date(ts);return d.getHours()*60+d.getMinutes()};
const spreadMins=Math.max(0,minsOfDay(D.latest.ts)-minsOfDay(D.earliest.ts));
const maxM=Math.max(D.longest.mins,D.shortest.mins,1);
const nonstop=(D.hours/24).toFixed(0);
const P=D.persona;
const avatarSrc=D.avatar||pic(D.first,0);

const S=[
{m:"dream",d:0,bg:"radial-gradient(120% 80% at 50% 0%,#1d3f66,#0a0f1a 70%)",h:`<div class="emo">👋</div><h1>HALO,<br>${D.name.toUpperCase()}!</h1><p>Siap melihat rekap performa kerja terverifikasimu di ${D.year}?</p><button class="cta" id="go">LIHAT REKAP</button><small>(Nyalakan volume suara)</small>`},
{m:"drive",d:6,bg:"linear-gradient(#16294a,#0b1426)",h:`<h2>Absensi terverifikasi</h2><div class="big"><b data-n="${D.days}">0</b></div><h2 class="gold">HARI KERJA</h2><p>Total dedikasi waktu</p><h1 style="font-size:34px"><b data-n="${D.hours}">0</b> jam</h1><p>Setara ${nonstop} hari nonstop tanpa tidur.</p>`},
{m:"glow",d:6,bg:"radial-gradient(90% 60% at 50% 40%,#5a0d0d,#150404 80%)",h:`<h2 class="gold">On-Time Score</h2><div class="ring" style="--p:${D.onTime/100}"><svg viewBox="0 0 160 160" width="190" height="190"><circle cx="80" cy="80" r="70" stroke="#ffffff22"/><circle class="v" cx="80" cy="80" r="70"/></svg><b>${D.onTime}%</b></div><p>Tingkat kedisiplinanmu.</p><div class="box"><small>Rekor masuk pagi</small><b>${T(D.earliest.ts)}</b><small>${Dt(D.earliest.ts)}</small></div><p>Streak tepat waktu terpanjang: <span class="gold">${D.streak} hari</span></p>`},
{m:"dream",d:6,bg:"radial-gradient(100% 70% at 50% 30%,#3a2a08,#0b0905 75%)",h:`<h2>Absen pertamamu di ${D.year}</h2>${pol(D.first,0,"Check-in pertama",-4,"lg")}<p>${Dt(D.first.ts)}. Dari sinilah ${nf(D.days)} hari bermula.</p>`},
{m:"drive",d:7,bg:"linear-gradient(160deg,#0c2d3a,#0a0f1a 60%,#2a1030)",h:`<h2>Paling pagi vs paling siang</h2><div class="row">${pol(D.earliest,1,"Paling pagi",-5)}${pol(D.latest,2,"Paling siang",4)}</div><p>Selisih ${hm(spreadMins)} antara masuk tercepat dan terakhirmu.</p>`},
{m:"drive",d:7,bg:"linear-gradient(#1a1a3a,#0a0a18)",h:`<h2>Durasi kerja terpendek &amp; terpanjang</h2><div class="dur"><span>Terpendek · ${Dt(D.shortest.ts)}</span><div><i style="--w:${Math.max(18,D.shortest.mins/maxM*100)}%">${hm(D.shortest.mins)}</i></div></div><div class="dur"><span>Terpanjang · ${Dt(D.longest.ts)}</span><div><i style="--w:100%">${hm(D.longest.mins)}</i></div></div><div class="row" style="margin-top:8px">${pol(D.shortest,3,"Hari terpendek",-3)}${pol(D.longest,4,"Hari terpanjang",3)}</div>`},
{m:"glow",d:6,bg:"radial-gradient(90% 60% at 50% 0%,#2b1d52,#090a14 75%)",h:`<h2>Album absenmu</h2><div class="grid">${Array.from({length:9},(_,i)=>`<img style="--k:${i}" src="${D.photos[i]||ph(i)}" alt="Foto absen ${i+1}" onerror="this.src='${ph(i)}'">`).join("")}</div><p><b class="gold">${nf(D.days)}</b> hari terverifikasi sepanjang ${D.year}.</p>`},
{m:"finale",d:8,bg:"linear-gradient(#2a0f3a,#0a0612)",h:`<h2>Soundtrack kerjamu ${D.year}</h2>${Object.entries(D.tracks).map(([k,t],i)=>`<div class="trk" data-m="${k}"><div><b>${t.title}</b><span>${["Awal hari","Jam sibuk","Momen tepat waktu","Penutup tahun"][i]}</span></div><div class="eq">${[0,1,2,3].map(j=>`<i style="--k:${j}"></i>`).join("")}</div></div>`).join("")}<p>Musik berganti mengikuti ceritamu.</p>`},
{m:"finale",d:0,bg:"radial-gradient(100% 70% at 50% 25%,#2e2306,#07090f 70%)",h:`<img class="av" id="avi" src="${avatarSrc}" alt="${D.name}" onerror="this.src='${ph(0)}'"><small class="gold" style="font-size:13px;font-weight:800">MY ${D.year} WORK PERSONA</small><h1 class="gold">${P.title}</h1><div class="quote">“${P.quote}”</div><div class="row"><div class="box"><small>Hari valid</small><b>${nf(D.days)}</b></div><div class="box"><small>Jam produktif</small><b>${nf(D.hours)}</b></div></div><button class="cta" id="save">Simpan Gambar</button><button class="link" id="back">Kembali ke Dashboard</button>`}
];

const st=$("#story"),bars=$("#bars");let cur=-1,mood=null;
S.forEach((s,i)=>{
  const b=document.createElement("div");b.className="b";b.style.setProperty("--d",s.d+"s");b.innerHTML="<i></i>";
  b.firstChild.addEventListener("animationend",()=>{if(cur===i)go(i+1)});bars.appendChild(b);
  const e=document.createElement("section");e.className="slide";e.style.background=s.bg;e.innerHTML=s.h;
  [...e.children].forEach((c,k)=>c.style.setProperty("--i",k));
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
  setMood(S[i].m);count(slides[i]);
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
st.addEventListener("pointerdown",e=>{if(e.target.closest("button"))return;held=false;hold=setTimeout(()=>{held=true;st.classList.add("paused")},220)});
st.addEventListener("pointerup",e=>{clearTimeout(hold);st.classList.remove("paused");if(e.target.closest("button")||held||cur<1)return;const r=st.getBoundingClientRect();go(e.clientX-r.left<r.width*.3?cur-1:cur+1)});
addEventListener("keydown",e=>{if(cur<1)return;if(e.key==="ArrowRight"||e.key===" ")go(cur+1);if(e.key==="ArrowLeft")go(cur-1)});

/* ---------- Web Audio API (100% copyright-free synthesized soundtrack) ---------- */
const MOODS={
  dream:{bpm:78,w:"sine",c:[[57,60,64,67],[53,57,60,64],[48,52,55,59],[55,59,62,65]]},
  drive:{bpm:112,w:"triangle",k:1,c:[[57,60,64],[53,57,60],[48,52,55],[55,59,62]]},
  glow:{bpm:92,w:"sine",c:[[60,64,67,71],[57,60,64,67],[53,57,60,64],[55,59,62,67]]},
  finale:{bpm:104,w:"sawtooth",k:1,c:[[53,57,60,64],[55,59,62,65],[57,60,64,67],[52,56,59,64]]}
};
let ctx,master,lp,tm,step=0,on=true;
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
function setMood(m){
  document.querySelectorAll(".trk").forEach(t=>t.classList.toggle("np",t.dataset.m===m));
  if(!ctx||m===mood)return;mood=m;clearInterval(tm);step=0;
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
  if(ctx)return;
  const AC=window.AudioContext||window.webkitAudioContext;
  if(!AC)return;
  ctx=new AC();master=ctx.createGain();master.gain.value=on?.8:0;
  lp=ctx.createBiquadFilter();lp.type="lowpass";lp.frequency.value=2400;
  lp.connect(master);master.connect(ctx.destination);ctx.resume();
}
$("#mute").onclick=e=>{
  e.stopPropagation();on=!on;e.target.textContent=on?"♪":"×";
  if(master)master.gain.value=on?.8:0;
};

document.addEventListener("click",e=>{
  if(e.target.id==="go"){startAudio();mood=null;go(1)}
  if(e.target.id==="back")location.href=D.dashboardUrl;
  if(e.target.id==="save")save();
});

async function save(){
  const c=document.createElement("canvas");c.width=1080;c.height=1920;const x=c.getContext("2d");
  const g=x.createLinearGradient(0,0,0,1920);g.addColorStop(0,"#2e2306");g.addColorStop(1,"#07090f");x.fillStyle=g;x.fillRect(0,0,1080,1920);
  const im=new Image();im.crossOrigin="anonymous";im.src=avatarSrc;await new Promise(r=>{im.onload=im.onerror=r});
  x.save();x.beginPath();x.arc(540,430,200,0,7);x.clip();try{x.drawImage(im,340,230,400,400)}catch(_){}x.restore();
  x.lineWidth=10;x.strokeStyle="#ffc61a";x.beginPath();x.arc(540,430,200,0,7);x.stroke();
  x.textAlign="center";x.fillStyle="#ffc61a";x.font="800 42px 'Plus Jakarta Sans',sans-serif";x.fillText(`MY ${D.year} WORK PERSONA`,540,740);
  x.font="800 92px 'Plus Jakarta Sans',sans-serif";x.fillText(P.title,540,860);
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
