<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="description" content="Avniela — UI/UX Designer & Visual Engineer. SMKN 3 Jember. Crafting beautiful digital experiences."/>
<title>AVNIELA · Designer & Visual Engineer</title>

<!-- FONTS: Expressive Display + Refined Body -->
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono&display=swap" rel="stylesheet"/>

<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<style>
/* ═══════════════════════════════════════════════════
   DESIGN TOKENS — Aesthetic + Professional
═══════════════════════════════════════════════════ */
:root {
  /* Core — White/Grey/Charcoal Palette */
  --ivory:     #F8F8F8;
  --white:     #FFFFFF;
  --petal:     #F0F0F0;
  --blush:     #E0E0E0;
  --rose:      #1A1A1A;
  --rose-dark: #000000;
  --mauve:     #444444;
  --deep:      #1A1A1A;
  --dark:      #0C0C0C;
  --gold:      #888888;
  --gold-l:    #AAAAAA;
  --sage:      #4CAF50;

  /* Text — HIGH CONTRAST */
  --t1: #111111;   /* primary, almost black */
  --t2: #333333;   /* secondary — darkened for readability */
  --t3: #555555;   /* tertiary — darkened from #888 */
  --t4: #777777;   /* faint — darkened from #BBB */

  /* Fonts */
  --display: 'Cormorant Garamond', serif;
  --body:    'Plus Jakarta Sans', sans-serif;
  --mono:    'Space Mono', monospace;

  /* Ease */
  --e1: cubic-bezier(0.16, 1, 0.3, 1);
  --e2: cubic-bezier(0.25, 0.46, 0.45, 0.94);
  --spring: cubic-bezier(0.34, 1.56, 0.64, 1);
}

/* ═══════════════════════════════════════════════════
   RESET & BASE
═══════════════════════════════════════════════════ */
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { overflow-x:hidden; }
body {
  background: var(--ivory);
  color: var(--t1);
  font-family: var(--body);
  font-weight: 400;
  overflow-x: hidden;
  cursor: none;
  -webkit-font-smoothing: antialiased;
}
::selection { background: var(--blush); color: var(--deep); }
::-webkit-scrollbar { width: 3px; }
::-webkit-scrollbar-thumb { background: #555; border-radius: 2px; }
a { text-decoration: none; color: inherit; }
img { display: block; width: 100%; }

/* Subtle paper texture */
body::before {
  content:''; position:fixed; inset:0; z-index:9000; pointer-events:none; opacity:.022;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='p'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23p)'/%3E%3C/svg%3E");
  background-size:200px;
}

/* ═══════════════════════════════════════════════════
   CURSOR
═══════════════════════════════════════════════════ */
#cdot {
  position:fixed; top:0; left:0; z-index:9999;
  width:10px; height:10px; background: #555;
  border-radius:50%; pointer-events:none;
  transform:translate(-50%,-50%);
  transition: width .25s var(--spring), height .25s var(--spring), background .3s;
  mix-blend-mode: multiply;
}
#cring {
  position:fixed; top:0; left:0; z-index:9998;
  width:40px; height:40px;
  border: 1.5px solid rgba(180,180,180,.4);
  border-radius:50%; pointer-events:none;
  transform:translate(-50%,-50%);
  will-change:transform;
  transition: width .5s var(--e1), height .5s var(--e1), border-color .3s;
}
body.chov #cring { width:70px; height:70px; border-color:rgba(200,200,200,.8); }
body.chov #cdot  { width:6px; height:6px; background:#888; }
@media(max-width:768px){ #cdot,#cring{display:none} body{cursor:auto} }

/* ═══════════════════════════════════════════════════
   LOADER — CINEMATIC SPLIT-SCREEN  
═══════════════════════════════════════════════════ */
#loader {
  position:fixed; inset:0; z-index:99999;
  display:grid; grid-template-rows:1fr 1fr;
  overflow:hidden;
}

/* Two panels */
.ld-panel-top {
  background:#F2F2F2;
  display:flex; align-items:flex-end; justify-content:flex-start;
  padding:0 clamp(2rem,6vw,5rem) clamp(1.5rem,3vw,2.2rem);
  position:relative; overflow:hidden;
}
.ld-panel-bot {
  background:#E8E8E8;
  display:flex; align-items:flex-start; justify-content:flex-end;
  padding:clamp(1.5rem,3vw,2.2rem) clamp(2rem,6vw,5rem) 0;
  position:relative; overflow:hidden;
}

/* Giant names */
.ld-name-top {
  font-family:var(--display); font-weight:700; font-style:italic;
  font-size:clamp(4.5rem,13vw,11rem);
  letter-spacing:-.04em; line-height:.88; color:#111;
  overflow:hidden; position:relative; z-index:2;
}
.ld-name-top span { display:block; transform:translateY(115%); }
.ld-name-bot {
  font-family:var(--display); font-weight:700; font-style:italic;
  font-size:clamp(4.5rem,13vw,11rem);
  letter-spacing:-.04em; line-height:.88; color:#333;
  overflow:hidden; position:relative; z-index:2; text-align:right;
}
.ld-name-bot span { display:block; transform:translateY(-115%); }

/* Corner labels */
.ld-top-tag {
  position:absolute; top:clamp(1.2rem,3vw,2rem); left:clamp(2rem,6vw,5rem);
  font-family:var(--mono); font-size:.52rem;
  letter-spacing:.32em; text-transform:uppercase;
  color:rgba(0,0,0,.28); z-index:3;
  opacity:0; animation:ld-in .7s ease .25s forwards;
}
.ld-bot-tag {
  position:absolute; bottom:clamp(1.2rem,3vw,2rem); right:clamp(2rem,6vw,5rem);
  font-family:var(--mono); font-size:.52rem;
  letter-spacing:.32em; text-transform:uppercase;
  color:rgba(0,0,0,.25); z-index:3; text-align:right;
  opacity:0; animation:ld-in .7s ease .35s forwards;
}
@keyframes ld-in{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}

/* Center progress bar (the dividing line) */
.ld-progress-wrap {
  position:absolute; top:50%; left:0; right:0;
  transform:translateY(-50%); z-index:100; height:1px;
  pointer-events:none;
}
.ld-progress-track {
  width:100%; height:1px;
  background:rgba(120,120,120,.12); position:relative; overflow:hidden;
}
.ld-fill {
  position:absolute; top:0; left:0; height:100%; width:0%;
  background:linear-gradient(90deg,transparent,#fff,#aaa,#fff,transparent);
  background-size:300% 100%;
  animation:ld-shimmer 2s linear infinite;
  transition:width .09s linear;
}
@keyframes ld-shimmer{0%{background-position:200% center}100%{background-position:-200% center}}

/* Counter pill on dividing line */
.ld-pct-wrap {
  position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
  z-index:102; display:flex; flex-direction:column; align-items:center;
}
.ld-pct {
  font-family:var(--mono); font-size:clamp(.55rem,.75vw,.7rem);
  letter-spacing:.28em; color:rgba(60,60,60,.65);
  text-transform:uppercase; white-space:nowrap;
  background:#F2F2F2; padding:5px 16px;
  border:1px solid rgba(0,0,0,.1);
  border-radius:2px;
}
.ld-status {
  display:none;
}

/* Four corner marks */
.ld-corner {
  position:absolute; width:36px; height:36px; border-style:solid;
}
.ld-corner.tl { top:24px; left:24px; border-width:1px 0 0 1px; border-color:rgba(0,0,0,.12); }
.ld-corner.tr { top:24px; right:24px; border-width:1px 1px 0 0; border-color:rgba(0,0,0,.12); }
.ld-corner.bl { bottom:24px; left:24px; border-width:0 0 1px 1px; border-color:rgba(0,0,0,.1); }
.ld-corner.br { bottom:24px; right:24px; border-width:0 1px 1px 0; border-color:rgba(0,0,0,.1); }

/* Kill old elements */
.ld-bg-txt,.ld-inner,.ld-eyebrow,.ld-name,.ld-sub,.ld-track,.ld-line,.ld-meta { display:none!important; }

@media(max-width:480px){.ld-corner{width:22px;height:22px;top:14px;left:14px}.ld-corner.tr{right:14px}.ld-corner.bl{bottom:14px}.ld-corner.br{right:14px;bottom:14px}}

/* ═══════════════════════════════════════════════════
   NAVIGATION
═══════════════════════════════════════════════════ */
#nav {
  position:fixed; top:0; left:0; right:0; z-index:800;
  padding:28px 56px;
  display:flex; align-items:center; justify-content:space-between;
  transition: background .5s, padding .4s, box-shadow .5s;
}
#nav.sc {
  background: rgba(250,248,245,.92);
  backdrop-filter: blur(20px) saturate(180%);
  -webkit-backdrop-filter: blur(20px) saturate(180%);
  padding:16px 56px;
  box-shadow: 0 1px 0 rgba(0,0,0,.1);
}
.nlogo {
  font-family: var(--display); font-size:1.3rem; font-weight:700;
  letter-spacing:-.01em; color: var(--deep); font-style:italic;
}
.nlogo em { font-style:normal; color:#888; }
.nlinks { display:flex; gap:40px; list-style:none; }
.nlinks a {
  font-family:var(--mono); font-size:.62rem; letter-spacing:.12em; text-transform:uppercase;
  color:var(--t2); position:relative; transition:color .3s;
}
.nlinks a::after {
  content:''; position:absolute; left:0; bottom:-4px;
  width:0; height:2px; background:#222; border-radius:1px;
  transition:width .4s var(--e1);
}
.nlinks a:hover { color:var(--dark); }
.nlinks a:hover::after { width:100%; }
.ncta {
  font-family:var(--mono); font-size:.62rem; letter-spacing:.14em; text-transform:uppercase;
  color:var(--ivory); background:var(--deep);
  border: none; padding:11px 26px; border-radius:100px;
  transition:background .3s, transform .2s, box-shadow .3s;
  box-shadow: 0 4px 20px rgba(59,30,44,.2);
}
.ncta:hover { background:#333; transform:translateY(-1px); box-shadow:0 8px 28px rgba(0,0,0,.25); }
.nham { display:none; flex-direction:column; gap:5px; background:none; border:none; cursor:pointer; padding:4px; }
.nham span { display:block; width:22px; height:2px; background:var(--deep); border-radius:1px; transition:transform .3s,opacity .3s; }
.nham.op span:nth-child(1){ transform:rotate(45deg) translate(5px,5px); }
.nham.op span:nth-child(2){ opacity:0; }
.nham.op span:nth-child(3){ transform:rotate(-45deg) translate(5px,-5px); }

#mmenu {
  position:fixed; inset:0; background:#F4F4F4; z-index:790;
  display:flex; flex-direction:column; align-items:center; justify-content:center; gap:28px;
  transform:translateX(100%); transition:transform .7s var(--e1);
}
#mmenu.op { transform:translateX(0); }
#mmenu a {
  font-family:var(--display); font-size:clamp(2.8rem,9vw,5.5rem);
  font-weight:800; letter-spacing:-.03em;
  color:rgba(0,0,0,.75); transition:color .3s;
}
#mmenu a:hover { color:#555; }

/* ═══════════════════════════════════════════════════
   HERO — REDESIGNED FOR READABILITY + WARMTH
═══════════════════════════════════════════════════ */
#hero {
  min-height: calc(100svh - 52px);
  position: relative;
  overflow: hidden;
  background: #F8F8F6;
  display: grid;
  grid-template-rows: 1fr auto;
}

/* Subtle grid pattern */
#hero::before {
  content:''; position:absolute; inset:0; z-index:0; pointer-events:none;
  background-image:
    linear-gradient(rgba(0,0,0,.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,0,0,.04) 1px, transparent 1px);
  background-size: 48px 48px;
  mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
}

/* ── HERO MAIN CONTENT ── */
.hero-main {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(360px, 46vw);
  gap: 24px;
  align-items: center;
  align-self: start;
  padding: 80px 64px 32px;
  position: relative; z-index: 2;
}

/* ── LEFT COLUMN ── */
.hero-left { display: flex; flex-direction: column; gap: 0; }

.h-eyebrow {
  display: inline-flex; align-items: center; gap: 10px;
  margin-bottom: 18px; opacity: 0;
  background: rgba(0,0,0,.05);
  border: 1px solid rgba(0,0,0,.1);
  border-radius: 100px; padding: 8px 18px;
  width: fit-content;
}
.h-eyebrow-dot {
  width: 7px; height: 7px; border-radius: 50%;
  background: #4CAF50; animation: pulse 2.5s ease-in-out infinite;
  flex-shrink: 0;
}
.h-eyebrow-txt {
  font-family: var(--mono); font-size: .7rem;
  letter-spacing: .16em; text-transform: uppercase; color: #222;
  font-weight: 500;
}

/* HERO NAME — bigger, maximum contrast */
.h-name {
  font-family: var(--display); font-weight: 700; font-style: italic;
  font-size: clamp(4.5rem, 9vw, 9.5rem);
  letter-spacing: -.035em; line-height: .94;
  color: #0F0F0F;
  position: relative; margin-bottom: 0;
}
.h-name .line-wrap {
  overflow: hidden; display: block;
  padding-bottom: .12em; margin-bottom: -.12em;
}
.h-name .rin { display: block; transform: translateY(110%); }
.h-name-accent {
  display: block; font-style: italic; color: #333;
}

/* Role tag row */
.h-role {
  margin-top: 40px; opacity: 0;
  display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
}
.h-role-item {
  font-family: var(--body); font-weight: 600;
  font-size: clamp(1rem, 1.5vw, 1.15rem);
  color: #333; letter-spacing: .01em;
}
.h-role-sep { width: 5px; height: 5px; border-radius: 50%; background: #BBB; flex-shrink: 0; }

/* Description — stronger contrast */
.h-desc {
  margin-top: 20px; font-size: 1.1rem; color: #2A2A2A;
  line-height: 1.7; max-width: 520px; font-weight: 400;
  opacity: 0; transform: translateY(20px);
}
.h-desc strong { color: #111; font-weight: 700; }

/* ── WORK CATEGORIES — new section ── */
.h-categories {
  margin-top: 20px;
  opacity: 0; transform: translateY(20px);
}
.h-cat-label {
  font-family: var(--mono); font-size: .68rem; letter-spacing: .2em;
  text-transform: uppercase; color: #555; margin-bottom: 8px;
  display: block; font-weight: 600;
}
.h-cat-chips {
  display: flex; flex-wrap: wrap; gap: 10px;
}
.h-chip {
  display: inline-flex; align-items: center; gap: 8px;
  font-family: var(--body); font-size: .9rem; font-weight: 600;
  color: #111; background: #fff;
  border: 1.5px solid #D0D0D0;
  border-radius: 100px; padding: 10px 20px;
  transition: all .3s var(--e1); cursor: pointer;
  text-decoration: none;
}
.h-chip:hover {
  background: #111; color: #fff; border-color: #111;
  transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.12);
}
.h-chip-icon { font-size: .9rem; line-height: 1; }

/* CTA Buttons */
.h-ctas {
  margin-top: 22px; display: flex; align-items: center;
  gap: 14px; flex-wrap: wrap;
  opacity: 0; transform: translateY(20px);
}
.btn-primary {
  font-family: var(--body); font-size: .85rem; letter-spacing: .04em;
  text-transform: uppercase; font-weight: 700;
  background: #111; color: #fff; padding: 16px 36px;
  border-radius: 100px; border: none;
  display: inline-flex; align-items: center; gap: 12px;
  transition: background .3s, transform .25s var(--spring), box-shadow .3s;
  box-shadow: 0 6px 24px rgba(0,0,0,.2); cursor: none;
}
.btn-primary:hover {
  background: #333; transform: translateY(-2px);
  box-shadow: 0 12px 36px rgba(0,0,0,.25);
}
.btn-secondary {
  font-family: var(--body); font-size: .85rem; letter-spacing: .04em;
  text-transform: uppercase; font-weight: 600;
  background: transparent; color: #444;
  padding: 15px 30px; border-radius: 100px;
  border: 1.5px solid #CCCCCC;
  display: inline-flex; align-items: center; gap: 10px;
  transition: border-color .3s, color .3s, transform .25s var(--spring);
  cursor: none;
}
.btn-secondary:hover { border-color: #333; color: #111; transform: translateY(-2px); }

/* ── RIGHT COLUMN — Avatar Card ── */
.hero-right-card {
  position: relative; display: flex; flex-direction: column;
  align-items: center; gap: 20px;
}

/* Direct portrait artwork */
.h-avatar-wrap {
  position: relative; width: 100%; max-width: 860px;
}
.h-avatar {
  width: 100%;
  border-radius: 0; overflow: visible;
  background: transparent;
  box-shadow: none;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}
.h-avatar img {
  width: min(100%, 720px);
  height: auto; max-height: min(880px, calc(100svh - 100px));
  object-fit: contain;
  display: block;
}
/* Placeholder initials if no image */
.h-avatar-placeholder {
  width: 100%; height: 100%;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  background: linear-gradient(135deg, #EAEAE6, #D5D5CF);
  gap: 12px;
}
.h-avatar-initials {
  font-family: var(--display); font-weight: 700; font-style: italic;
  font-size: 5rem; color: #AAAAAA; line-height: 1; letter-spacing: -.04em;
}
.h-avatar-sub {
  font-family: var(--mono); font-size: .55rem; letter-spacing: .2em;
  text-transform: uppercase; color: #BBBBBB;
}
/* Decorative frame corners */
.h-avatar::before {
  content: none;
}

/* Status badge on avatar */
.h-avatar-badge {
  display: none !important;
  position: absolute; bottom: -16px; left: 50%; transform: translateX(-50%);
  background: #111; color: #fff;
  align-items: center; gap: 8px;
  padding: 10px 20px; border-radius: 100px;
  font-family: var(--mono); font-size: .6rem;
  letter-spacing: .14em; text-transform: uppercase;
  white-space: nowrap;
  box-shadow: 0 8px 24px rgba(0,0,0,.2);
  z-index: 3;
}
.h-badge-dot {
  width: 7px; height: 7px; background: #6FCF97;
  border-radius: 50%; animation: pulse 2s ease-in-out infinite; flex-shrink: 0;
}

/* Mini stat chips below avatar */
.h-avatar-stats {
  display: flex; gap: 16px; margin-top: -46px; justify-content: center;
  width: min(100%, 500px);
  position: relative; z-index: 4;
}
.h-astat {
  background: #fff; border: 1.5px solid #E8E8E8;
  border-radius: 16px; padding: 16px 22px; text-align: center;
  flex: 1; max-width: 124px;
  box-shadow: 0 12px 32px rgba(0,0,0,.08);
}
.h-astat-num {
  font-family: var(--display); font-weight: 800;
  font-size: 1.8rem; color: #111; line-height: 1; letter-spacing: -.03em;
}
.h-astat-lbl {
  font-family: var(--mono); font-size: .58rem;
  letter-spacing: .14em; text-transform: uppercase;
  color: #555; margin-top: 4px; font-weight: 600;
}

/* ── HERO BOTTOM BAR ── */
.hero-bottom-bar {
  display: flex; align-items: center; justify-content: space-between;
  margin-top: 0;
  padding: 14px 64px 8px;
  border-top: 1px solid rgba(0,0,0,.07);
  position: relative; z-index: 2;
  flex-wrap: wrap; gap: 16px;
}
.hbb-left {
  display: flex; align-items: center; gap: 20px;
  transform: translateY(4px);
}
.hbb-tag {
  font-family: var(--mono); font-size: .62rem;
  letter-spacing: .18em; text-transform: uppercase; color: #444; font-weight:600;
}
.hbb-sep { width: 1px; height: 18px; background: #DDD; }
.hbb-school {
  font-family: var(--mono); font-size: .58rem;
  letter-spacing: .1em; text-transform: uppercase; color: #555;
  font-weight: 600;
}
.hbb-scroll {
  display: flex; align-items: center; gap: 10px;
}
.h-sline {
  width: 32px; height: 1px;
  background: linear-gradient(90deg, #AAA, transparent);
}
.h-stxt {
  font-family: var(--mono); font-size: .6rem;
  letter-spacing: .2em; text-transform: uppercase; color: #555; font-weight:500;
}

/* Remove old hero right / hero-bg-name / orbs */
.hero-right, .hero-bg-name, .hero-orb-1, .hero-orb-2,
.hero-circle, .h-scroll, .hero-right-info { display: none !important; }

/* Right side info (now hidden, use new card) */
.hero-right-img { display: none; }

@media(max-width:1024px){
  .hero-main {
    grid-template-columns: 1fr;
    padding: 84px 40px 0;
    gap: 28px;
  }
  .hero-right-card { flex-direction: column; align-items: center; gap: 0; max-width: 100%; }
  .h-avatar-wrap { max-width: min(88vw, 640px); flex-shrink: 1; }
  .hero-bottom-bar { margin-top: 0; padding: 14px 40px; }
}
@media(max-width:768px){
  .hero-main { grid-template-columns: 1fr; padding: 78px 24px 0; gap: 20px; }
  .hero-right-card { flex-direction: column; align-items: center; }
  .h-avatar-wrap { max-width: min(96vw, 480px); }
  .h-avatar img { width: min(100%, 480px); max-height: none; }
  .h-avatar-stats { margin-top: -38px; width: min(100%, 360px); gap: 10px; }
  .h-astat { padding: 14px 12px; max-width: none; }
  .h-name { font-size: clamp(3.5rem, 12vw, 5rem); }
  .hero-bottom-bar { margin-top: 4px; padding: 14px 24px; flex-direction: column; align-items: flex-start; gap: 10px; }
  .h-categories { display: none; }
  .h-role { margin-top: 24px; }
  .h-desc { font-size: 1rem; }
  .h-ctas { margin-top: 18px; }
}


/* orbs removed */

/* hero-bottom layout replaced by hero-main grid */

/* hero card / stat / avail styles replaced by new avatar card */

@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.3;transform:scale(.6)}}

/* ═══════════════════════════════════════════════════
   MARQUEE STRIP
═══════════════════════════════════════════════════ */
.mstrip {
  overflow:hidden; position:relative; z-index:2;
  border-top:1px solid rgba(59,30,44,.08);
  border-bottom:1px solid rgba(0,0,0,.07);
  padding:0; background: var(--petal);
}
.mtrack { display:flex; width:max-content; animation:mq 30s linear infinite; }
.mtrack.rv { animation-direction:reverse; animation-duration:35s; }
.mtrack:hover { animation-play-state:paused; }
.mi {
  display:flex; align-items:center; gap:22px; padding:15px 22px;
  white-space:nowrap; font-family:var(--mono); font-size:.68rem;
  letter-spacing:.18em; text-transform:uppercase; color:#444;
  transition:color .3s; font-weight:500;
}
.mi:hover { color:#111; }
.mi .sep { color:#999; font-size:.5rem; }
@keyframes mq{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* ═══════════════════════════════════════════════════
   SECTION COMMON STYLES
═══════════════════════════════════════════════════ */
.stag {
  display:inline-flex; align-items:center; gap:10px;
  font-family:var(--mono); font-size:.68rem; letter-spacing:.22em; text-transform:uppercase;
  color:#555; font-weight:600; margin-bottom:18px;
}
.stag::before { content:'—'; }

/* Section titles — EXPRESSIVE & EDITORIAL */
.sec-title {
  font-family: var(--display); font-weight: 700;
  font-size: clamp(2.8rem, 5.5vw, 5.5rem);
  letter-spacing: -.03em; line-height: 1;
  color: var(--deep);
}
.sec-title em { font-style:italic; color:#555; }
.sec-title span.accent { color:#777; }

/* Reveal utility */
.rbox { overflow:hidden; display:inline-block; }
.rbox.bl { display:block; }
.rin { transform:translateY(108%); will-change:transform; display:block; }
.au  { opacity:0; transform:translateY(40px); }
.al  { opacity:0; transform:translateX(-32px); }
.ar  { opacity:0; transform:translateX(32px); }
.af  { opacity:0; pointer-events:none; }

/* ═══════════════════════════════════════════════════
   ABOUT SECTION
═══════════════════════════════════════════════════ */
/* ═══════════════════════════════════════════════════
   ABOUT SECTION — BENTO ASIMETRIS v2
   Fix: label contrast, layout balance, borderless flow, bigger image
═══════════════════════════════════════════════════ */
#about {
  padding:80px 56px;
  display:grid;
  grid-template-columns:repeat(12,1fr);
  grid-template-rows:auto;
  gap:14px;
  align-items:start;
  position:relative; z-index:2; overflow:hidden;
  background:var(--cream);
}

/* ── CELL BASE — borderless, softer ── */
.ab-cell {
  background:#fff;
  border:none;                        /* FIX 3: hapus border kaku */
  border-radius:20px;
  overflow:hidden;
  position:relative;
  transition:box-shadow .45s var(--e1), transform .45s var(--spring);
  box-shadow:0 2px 16px rgba(0,0,0,.07), 0 0 0 1px rgba(0,0,0,.05); /* lebih tegas */
}
.ab-cell:hover {
  box-shadow:0 20px 60px rgba(0,0,0,.12), 0 0 0 1px rgba(0,0,0,.08);
  transform:translateY(-4px);
}

/* ── GRID PLACEMENT ── */

/* INTRO TITLE — spans full 12 col, title + subtitle side by side */
.ab-title-cell {
  grid-column:1/13; grid-row:1;       /* FIX 2: full width, tidak ada ruang kosong */
  padding:40px 44px 32px;
  background:transparent; border:none; border-radius:0;
  box-shadow:none;
  display:grid;
  grid-template-columns:1fr 1fr;     /* judul kiri, teks intro kanan */
  align-items:end; gap:40px;
}
.ab-title-cell:hover { transform:none; box-shadow:none; }

/* IMAGE — FIX 4: lebih besar, spans 3 rows, lebih dominan */
.ab-img-cell {
  grid-column:1/6; grid-row:2/5;     /* dari 1/5 → 1/6 = lebih lebar */
  background:#EEECEA;
  border-radius:24px; overflow:hidden;
  aspect-ratio:auto; min-height:520px; /* dari 380px → 520px */
}

/* BIO TEXT — right of image, top */
.ab-bio-cell {
  grid-column:6/10; grid-row:2;
  padding:32px 30px;
}

/* SKILLS TAGS — right of image, middle */
.ab-tags-cell {
  grid-column:6/10; grid-row:3;
  padding:28px 30px;
}

/* STAT cell — far right, top */
.ab-stat-cell {
  grid-column:10/13; grid-row:2;
  padding:32px 28px;
  display:flex; flex-direction:column; justify-content:space-between;
}

/* QUOTE — far right, dark, tall */
.ab-quote-cell {
  grid-column:10/13; grid-row:3/5;   /* spans lebih panjang ke bawah */
  padding:32px 28px;
  background:#111;
  display:flex; flex-direction:column; justify-content:space-between;
}
.ab-quote-cell:hover { box-shadow:0 20px 60px rgba(0,0,0,.25); }

/* STRIP — bottom, spans sisa kolom 6-10 row 4 */
.ab-tags-strip-cell {
  grid-column:6/10; grid-row:4;
  padding:22px 28px;
  display:flex; align-items:center; justify-content:space-between;
  flex-wrap:wrap; gap:12px;
  background:transparent; box-shadow:none;
  border:1.5px dashed #DCDCDA; border-radius:24px;
}
.ab-tags-strip-cell:hover { transform:none; box-shadow:none; border-color:#BBBBBA; }

/* ── TITLE BLOCK ── */
/* FIX 1: label contrast — dari .3 opacity ke warna solid readable */
.a-stag {
  font-family:var(--mono); font-size:.66rem; letter-spacing:.22em;
  text-transform:uppercase; color:#555; font-weight:600;
  margin-bottom:16px;
}
.a-head {
  font-family:var(--display); font-weight:800;
  font-size:clamp(2.8rem,4.2vw,4.8rem);
  letter-spacing:-.04em; line-height:1.0;
  color:#111; font-style:italic;
}
.a-head em { font-style:normal; color:#BBBBBB; }

/* Intro text inside title cell (right column) */
.ab-title-intro {
  font-size:1.05rem; color:#333; line-height:1.75;
  padding-bottom:6px;
}
.ab-title-intro strong { color:#111; font-weight:700; }

/* ── IMAGE ── */
.ab-img-cell img {
  width:100%; height:100%; object-fit:cover;
  transition:transform 1.3s var(--e1), filter .6s;
  filter:saturate(.88) brightness(.97);
  display:block;
}
.ab-img-cell:hover img { transform:scale(1.05); filter:saturate(1.05) brightness(1); }

.ab-img-tag {
  position:absolute; bottom:20px; left:20px;
  background:rgba(255,255,255,.92); backdrop-filter:blur(8px);
  border-radius:100px; padding:9px 18px;
  font-family:var(--mono); font-size:.54rem;
  letter-spacing:.14em; text-transform:uppercase; color:#333;
  box-shadow:0 4px 14px rgba(0,0,0,.1);
  transition:background .3s;
}
.ab-img-cell:hover .ab-img-tag { background:#fff; }

/* ── BIO ── */
/* FIX 1: label contrast */
.ab-bio-label {
  font-family:var(--mono); font-size:.62rem; letter-spacing:.2em;
  text-transform:uppercase; color:#444; font-weight:600;
  margin-bottom:14px;
  display:flex; align-items:center; gap:8px;
}
.ab-bio-label::before {
  content:''; width:18px; height:1.5px;
  background:#888; display:inline-block;
}
.a-body {
  font-size:1rem; color:#333; line-height:1.8; font-weight:400;
}
.a-body strong { color:#111; font-weight:700; }
.a-body em { color:#777; font-style:italic; }

/* ── TAGS CELL — redesigned as skill grid ── */
.ab-tags-cell {
  grid-column:6/10; grid-row:3;
  padding: 26px 26px 22px;
  display: flex;
  flex-direction: column;
  gap: 0;
  overflow: hidden;
}

/* Header row */
.sk-cell-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
}
.sk-cell-label {
  font-family: var(--mono); font-size: .58rem;
  letter-spacing: .22em; text-transform: uppercase;
  color: #777; font-weight: 600;
  display: flex; align-items: center; gap: 7px;
}
.sk-cell-label::before {
  content: ''; width: 14px; height: 1.5px;
  background: #AAA; display: inline-block;
}
.sk-cell-count {
  font-family: var(--mono); font-size: .52rem;
  letter-spacing: .14em; text-transform: uppercase;
  color: #BBB;
}

/* 2×2 skill grid */
.sk-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px;
  flex: 1;
}

/* Each skill item */
.sk-item {
  display: flex;
  align-items: center;
  gap: 11px;
  padding: 11px 13px;
  border-radius: 14px;
  background: #F8F8F6;
  border: 1px solid transparent;
  cursor: default;
  transition: background .3s, border-color .3s, transform .35s cubic-bezier(0.34,1.56,0.64,1);
  position: relative;
  overflow: hidden;
}
.sk-item::after {
  content: '';
  position: absolute; inset: 0;
  background: #111;
  transform: translateY(100%);
  transition: transform .4s cubic-bezier(0.25,0.46,0.45,0.94);
  border-radius: 14px;
  z-index: 0;
}
.sk-item:hover::after { transform: translateY(0); }
.sk-item:hover { transform: translateY(-2px); border-color: transparent; }
.sk-item:hover .sk-item-icon,
.sk-item:hover .sk-item-name,
.sk-item:hover .sk-item-sub { color: #fff; position: relative; z-index: 1; }

.sk-item-icon {
  font-size: 1.25rem;
  line-height: 1;
  flex-shrink: 0;
  position: relative; z-index: 1;
  transition: color .3s;
}
.sk-item-text {
  display: flex; flex-direction: column; gap: 1px;
  min-width: 0;
  position: relative; z-index: 1;
}
.sk-item-name {
  font-family: var(--body); font-weight: 700;
  font-size: .82rem; color: #111;
  letter-spacing: -.01em; line-height: 1.1;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  transition: color .3s;
}
.sk-item-sub {
  font-family: var(--mono); font-size: .48rem;
  letter-spacing: .12em; text-transform: uppercase;
  color: #888; line-height: 1;
  transition: color .3s;
}

/* Bottom accent bar */
.sk-item-bar {
  position: absolute; left: 0; bottom: 0;
  height: 2px; width: 0%;
  background: #111;
  border-radius: 0 2px 2px 0;
  transition: width .4s cubic-bezier(0.25,0.46,0.45,0.94);
  z-index: 1;
}
.sk-item:hover .sk-item-bar { width: 0%; }

/* Location pill at bottom — full width */
.sk-location {
  margin-top: 10px;
  display: flex; align-items: center; justify-content: space-between;
  padding: 8px 13px;
  border-radius: 100px;
  background: #F0F0EE;
  border: 1px solid #E4E4E2;
}
.sk-location-left {
  display: flex; align-items: center; gap: 7px;
  font-family: var(--mono); font-size: .54rem;
  letter-spacing: .13em; text-transform: uppercase;
  color: #555; font-weight: 600;
}
.sk-location-dot {
  width: 6px; height: 6px; border-radius: 50%;
  background: #22C55E;
  box-shadow: 0 0 0 2px rgba(34,197,94,.2);
  animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot {
  0%,100% { box-shadow: 0 0 0 2px rgba(34,197,94,.2); }
  50%      { box-shadow: 0 0 0 5px rgba(34,197,94,.08); }
}
.sk-location-right {
  font-family: var(--mono); font-size: .5rem;
  letter-spacing: .1em; color: #AAA;
}

/* hide old pill styles — no longer used in tags cell */
.ab-tags-cell .a-tags, .ab-tags-cell .a-tag,
.ab-tags-cell .ab-tags-label { display: none; }


/* ── STAT CELL ── */
.ab-stat-big {
  font-family:var(--display); font-weight:800; font-style:italic;
  font-size:4.5rem; letter-spacing:-.05em; color:#111; line-height:1;
}
.ab-stat-lbl {
  font-family:var(--mono); font-size:.58rem; letter-spacing:.2em;
  text-transform:uppercase; color:#555; font-weight:600;
  margin-top:6px;
}
.ab-stat-divider {
  width:100%; height:1px; background:#EBEBEB; margin:20px 0;
}
.ab-mini-stats { display:flex; gap:24px; }
.ab-mini-stat-val {
  font-family:var(--display); font-weight:800;
  font-size:1.8rem; color:#111; letter-spacing:-.03em; line-height:1;
}
.ab-mini-stat-lbl {
  font-family:var(--mono); font-size:.52rem; letter-spacing:.16em;
  text-transform:uppercase; color:#555; font-weight:600;
  margin-top:4px;
}

/* ── QUOTE CELL (dark) ── */
.ab-quote-mark {
  font-family:var(--display); font-size:4.5rem; line-height:.8;
  color:rgba(255,255,255,.12); font-weight:800; margin-bottom:12px;
}
.ab-quote-text {
  font-family:var(--display); font-weight:700; font-size:1.05rem;
  line-height:1.6; color:rgba(255,255,255,.9);
  letter-spacing:-.01em; flex:1;
}
.ab-quote-cite {
  font-family:var(--mono); font-size:.5rem; letter-spacing:.16em;
  text-transform:uppercase; color:rgba(255,255,255,.4);
  margin-top:20px; display:block;
}

/* ── AVAILABILITY STRIP ── */
.ab-strip-item {
  display:flex; align-items:center; gap:10px;
  font-family:var(--mono); font-size:.6rem;
  letter-spacing:.14em; text-transform:uppercase; color:#444; font-weight:600;
}
.ab-strip-dot {
  width:7px; height:7px; border-radius:50%; background:#22CC77; flex-shrink:0;
  box-shadow:0 0 0 3px rgba(34,204,119,.18);
  animation:pulse-dot 2s infinite;
}
@keyframes pulse-dot {
  0%,100%{ box-shadow:0 0 0 3px rgba(34,204,119,.18); }
  50%{ box-shadow:0 0 0 7px rgba(34,204,119,.05); }
}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  #about { grid-template-columns:repeat(6,1fr); gap:12px; padding:80px 32px; }
  .ab-title-cell { grid-column:1/7; grid-row:1; grid-template-columns:1fr; gap:16px; }
  .ab-img-cell   { grid-column:1/4; grid-row:2/5; min-height:420px; }
  .ab-bio-cell   { grid-column:4/7; grid-row:2; }
  .ab-tags-cell  { grid-column:4/7; grid-row:3; }
  .ab-stat-cell  { grid-column:4/7; grid-row:4; }
  .ab-quote-cell { grid-column:1/4; grid-row:5/7; }
  .ab-tags-strip-cell { grid-column:4/7; grid-row:5; }
}
@media(max-width:768px){
  #about { grid-template-columns:1fr 1fr; padding:64px 20px; gap:10px; }
  .ab-title-cell { grid-column:1/3; grid-row:1; padding:28px 20px 20px; grid-template-columns:1fr; gap:12px; }
  .ab-img-cell   { grid-column:1/3; grid-row:2; min-height:300px; }
  .ab-bio-cell   { grid-column:1/3; grid-row:3; }
  .ab-tags-cell  { grid-column:1/3; grid-row:4; }
  .ab-stat-cell  { grid-column:1/2; grid-row:5; }
  .ab-quote-cell { grid-column:2/3; grid-row:5/7; }
  .ab-tags-strip-cell { grid-column:1/2; grid-row:6; }
  .a-head { font-size:2.6rem; }
}

/* ═══════════════════════════════════════════════════
   SKILLS SECTION — REVISED: Compact, airy, no bars
═══════════════════════════════════════════════════ */
#skills {
  padding:80px 56px;
  background: #F0F0F0;
  position:relative; z-index:2; overflow:hidden;
}
#skills .sec-title { color:var(--deep); }
#skills .sec-title em { color:#555; }
#skills .stag { color:#555; font-weight:600; }

.sk-bg {
  position:absolute; inset:0; pointer-events:none;
  background: radial-gradient(ellipse at 80% 50%, rgba(100,100,100,.06) 0%, transparent 60%);
}

.sk-head { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:48px; }
.sk-sub { font-size:.95rem; color:#444; line-height:1.8; max-width:280px; text-align:right; font-weight:500; }

/* ── NEW LAYOUT: two-column split ──
   Left: discipline list (6 items, full text, airy)
   Right: tool cloud + stat strip
*/
.sk-grid {
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:1px;
  background:rgba(0,0,0,.1);
  border-radius:20px;
  overflow:hidden;
  box-shadow:0 4px 24px rgba(0,0,0,.08), 0 0 0 1px rgba(0,0,0,.06);
}

/* Left column = discipline rows */
.sk-disciplines {
  background:#fff;
  display:flex; flex-direction:column;
}
.sk-row {
  display:flex; align-items:center; gap:18px;
  padding:22px 28px;
  border-bottom:1px solid rgba(0,0,0,.06);
  transition:background .3s var(--e1);
  cursor:default;
}
.sk-row:last-child { border-bottom:none; }
.sk-row:hover { background:#F8F8F8; }
.sk-row-num {
  font-family:var(--mono); font-size:.58rem;
  letter-spacing:.18em; color:#777;
  width:24px; flex-shrink:0; font-weight:600;
}
.sk-row-icon { font-size:1.35rem; flex-shrink:0; width:32px; text-align:center; }
.sk-row-body { flex:1; min-width:0; }
.sk-row-title {
  font-family:var(--body); font-weight:700;
  font-size:.98rem; color:#111; letter-spacing:-.01em;
  margin-bottom:3px;
}
.sk-row-tools {
  font-family:var(--mono); font-size:.6rem;
  letter-spacing:.1em; color:#555;
  text-transform:uppercase; font-weight:500;
}
.sk-row-lvl {
  display:flex; align-items:center; gap:3px; flex-shrink:0;
}
.sk-lvl-pip {
  width:6px; height:6px; border-radius:50%;
  background:rgba(0,0,0,.12);
  transition:background .3s;
}
.sk-lvl-pip.on { background:#222; }
.sk-row:hover .sk-lvl-pip.on { background:#000; }

/* Right column = two stacked cells */
.sk-right {
  display:flex; flex-direction:column; background:#F8F8F8;
}

/* Top-right: tool cloud */
.sk-tools-cell {
  padding:28px;
  border-bottom:1px solid rgba(0,0,0,.08);
  flex:1;
}
.sk-tools-label {
  font-family:var(--mono); font-size:.62rem;
  letter-spacing:.22em; text-transform:uppercase;
  color:#444; margin-bottom:16px; font-weight:600;
}
.sk-cloud {
  display:flex; flex-wrap:wrap; gap:7px;
}
.sk-chip {
  font-family:var(--mono); font-size:.62rem;
  letter-spacing:.1em; text-transform:uppercase;
  color:#222;
  background:rgba(255,255,255,.95);
  border:1px solid rgba(0,0,0,.15);
  border-radius:100px; padding:7px 16px;
  transition:all .3s var(--e1); cursor:default;
  font-weight:500;
}
.sk-chip:hover { background:#111; color:#fff; border-color:#111; transform:translateY(-2px); }

/* Bottom-right: stat strip */
.sk-stats-cell {
  padding:28px;
  display:flex; gap:0;
}
.sk-stat {
  flex:1; text-align:center;
  padding:0 12px;
  border-right:1px solid rgba(0,0,0,.08);
}
.sk-stat:last-child { border-right:none; }
.sk-stat-num {
  font-family:var(--display); font-weight:800;
  font-size:clamp(2rem,3vw,2.8rem);
  color:#111; line-height:1; letter-spacing:-.04em;
}
.sk-stat-lbl {
  font-family:var(--mono); font-size:.58rem;
  letter-spacing:.16em; text-transform:uppercase;
  color:#555; margin-top:6px; font-weight:600;
}

/* legacy .skc kept for JS tilt hook, visually inert */
.skc { display:none; }
.sk-bw, .sk-b, .sk-pct, .sk-tools, .sk-tool, .sk-icon, .sk-ctitle, .sk-csub { display:none; }

/* ═══════════════════════════════════════════════════
   WORKS SECTION — BENTO GRID ASIMETRIS
═══════════════════════════════════════════════════ */
#works { padding:80px 56px; position:relative; z-index:2; background:#F8F8F6; }
.wk-head { display:grid; grid-template-columns:auto 1fr; gap:60px; align-items:end; margin-bottom:48px; }
.wk-intro { font-size:.98rem; color:#333; line-height:1.85; max-width:300px; align-self:end; font-weight:500; }

/* ── BENTO GRID: 12-column base, asymmetric rows ── */
.wk-grid {
  display:grid;
  grid-template-columns: repeat(12, 1fr);
  grid-auto-rows: 64px;
  gap:14px;
}

/* ── CARD BASE ── */
.wc {
  position:relative; overflow:hidden; cursor:none;
  border-radius:20px;
  transition:transform .5s var(--e1), box-shadow .55s var(--e1), outline-color .3s;
  outline:1.5px solid rgba(0,0,0,.08);
  box-shadow:0 2px 16px rgba(0,0,0,.08);
  will-change:transform;
}
.wc:hover {
  transform:translateY(-6px) scale(1.012);
  box-shadow:0 28px 70px rgba(0,0,0,.18);
  outline-color:rgba(255,255,255,.2);
  z-index:10;
}

/* ── BENTO SPANS (12-col × auto-rows of 64px) ── */
/* Card 1 — large feature, left, tall */
.wc:nth-child(1) { grid-column: 1 / 8;  grid-row: 1 / 7;  }
/* Card 2 — right top, portrait */
.wc:nth-child(2) { grid-column: 8 / 13; grid-row: 1 / 5;  }
/* Card 3 — right bottom, short wide */
.wc:nth-child(3) { grid-column: 8 / 13; grid-row: 5 / 7;  }
/* Card 4 — bottom left, medium */
.wc:nth-child(4) { grid-column: 1 / 6;  grid-row: 7 / 10; }
/* Card 5 — bottom center, medium */
.wc:nth-child(5) { grid-column: 6 / 10; grid-row: 7 / 10; }
/* Card 6 — bottom right, tall skinny → becomes card info box */
.wc:nth-child(6) { grid-column:10 / 13; grid-row: 7 / 10; }

/* ── PREVIEW FILL — covers the whole card ── */
.wi {
  position:absolute; inset:0;
  overflow:hidden;
}
.wi-bg {
  width:100%; height:100%;
  display:flex; align-items:center; justify-content:center;
  transition:transform 1.1s var(--e1), filter .6s;
  filter:saturate(.9) brightness(.97);
}
.wc:hover .wi-bg { transform:scale(1.06); filter:saturate(1.1) brightness(1); }

/* ── REAL-LOOKING UI MOCKUP INSIDE EACH CARD ── */
/* Dashboard chrome */
.wm-dash {
  width:85%; max-width:440px;
  background:rgba(255,255,255,.10); backdrop-filter:blur(4px);
  border:1px solid rgba(255,255,255,.18);
  border-radius:14px; padding:16px; box-shadow:0 20px 60px rgba(0,0,0,.25);
  transition:transform .6s var(--e1);
}
.wc:hover .wm-dash { transform:translateY(-8px) rotate(-1deg); }
.wm-topbar {
  display:flex; align-items:center; gap:8px; margin-bottom:12px;
  padding-bottom:10px; border-bottom:1px solid rgba(255,255,255,.1);
}
.wm-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
.wm-title-bar { flex:1; height:6px; border-radius:3px; background:rgba(255,255,255,.25); }
.wm-stat-row { display:flex; gap:8px; margin-bottom:10px; }
.wm-stat {
  flex:1; background:rgba(255,255,255,.08);
  border:1px solid rgba(255,255,255,.1);
  border-radius:8px; padding:10px 10px 8px;
}
.wm-stat-val {
  font-family:var(--display); font-weight:800;
  font-size:1.4rem; color:rgba(255,255,255,.9);
  line-height:1; letter-spacing:-.03em;
}
.wm-stat-lbl {
  font-family:var(--mono); font-size:.4rem;
  letter-spacing:.14em; text-transform:uppercase;
  color:rgba(255,255,255,.35); margin-top:4px;
}
.wm-bar-group { display:flex; flex-direction:column; gap:5px; }
.wm-bar { height:5px; border-radius:3px; background:rgba(255,255,255,.2); overflow:hidden; }
.wm-bar-fill { height:100%; border-radius:3px; background:rgba(255,255,255,.6); }

/* Brand card mockup */
.wm-brand {
  display:flex; flex-direction:column; align-items:center; gap:12px;
  transition:transform .6s var(--e1);
}
.wc:hover .wm-brand { transform:scale(1.04); }
.wm-logo-mark {
  width:72px; height:72px; border-radius:20px;
  background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25);
  display:flex; align-items:center; justify-content:center;
  font-family:var(--display); font-weight:800; font-style:italic;
  font-size:1.8rem; color:rgba(255,255,255,.85); letter-spacing:-.04em;
}
.wm-type-row {
  display:flex; flex-direction:column; gap:5px; width:100%;
}
.wm-type-bar { height:5px; border-radius:3px; background:rgba(255,255,255,.2); }
.wm-type-bar:nth-child(1){ width:70%; }
.wm-type-bar:nth-child(2){ width:50%; }
.wm-pal-row { display:flex; gap:6px; }
.wm-pal-swatch {
  width:26px; height:26px; border-radius:8px;
  box-shadow:0 4px 10px rgba(0,0,0,.2);
}

/* Mobile phone mockup */
.wm-phone {
  width:60px; height:108px;
  background:rgba(255,255,255,.12); border:1.5px solid rgba(255,255,255,.22);
  border-radius:14px; padding:6px;
  display:flex; flex-direction:column; gap:4px;
  box-shadow:0 14px 40px rgba(0,0,0,.25);
  transition:transform .6s var(--e1);
}
.wc:hover .wm-phone { transform:translateY(-6px) rotate(2deg); }
.wm-phone-notch {
  width:20px; height:4px; background:rgba(255,255,255,.2);
  border-radius:2px; align-self:center; margin-bottom:2px;
}
.wm-phone-screen { flex:1; background:rgba(255,255,255,.08); border-radius:8px; padding:5px; display:flex; flex-direction:column; gap:3px; }
.wm-ps-bar { height:3px; border-radius:2px; background:rgba(255,255,255,.25); }
.wm-ps-bar.s { width:60%; }
.wm-ps-card { flex:1; background:rgba(255,255,255,.12); border-radius:4px; }

/* E-commerce grid mockup */
.wm-shop {
  display:grid; grid-template-columns:1fr 1fr; gap:6px;
  width:80%; max-width:200px;
  transition:transform .6s var(--e1);
}
.wc:hover .wm-shop { transform:translateY(-6px); }
.wm-shop-card {
  background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.15);
  border-radius:8px; padding:8px;
  display:flex; flex-direction:column; gap:4px;
}
.wm-shop-thumb { height:28px; background:rgba(255,255,255,.15); border-radius:4px; margin-bottom:2px; }
.wm-shop-line { height:3px; border-radius:2px; background:rgba(255,255,255,.2); }
.wm-shop-line.s { width:70%; }
.wm-shop-price { height:3px; border-radius:2px; background:rgba(255,255,255,.4); width:50%; }

/* Design system token grid */
.wm-tokens {
  display:grid; grid-template-columns:repeat(3,1fr); gap:5px;
  width:80%; max-width:180px;
  transition:transform .6s var(--e1);
}
.wc:hover .wm-tokens { transform:scale(1.05); }
.wm-token {
  background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.15);
  border-radius:6px; padding:6px;
  display:flex; flex-direction:column; gap:3px; align-items:center;
}
.wm-token-swatch { width:100%; height:16px; border-radius:3px; }
.wm-token-lbl { font-family:var(--mono); font-size:.34rem; letter-spacing:.1em; color:rgba(255,255,255,.35); text-transform:uppercase; }

/* Info / stat card — for card 6 */
.wm-info {
  width:90%; display:flex; flex-direction:column; gap:10px;
  transition:transform .5s var(--e1);
}
.wc:hover .wm-info { transform:translateY(-4px); }
.wm-info-stat {
  background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.18);
  border-radius:10px; padding:12px;
  font-family:var(--display);
}
.wm-info-val { font-weight:800; font-size:1.6rem; color:#fff; line-height:1; letter-spacing:-.03em; }
.wm-info-lbl { font-family:var(--mono); font-size:.48rem; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.6); margin-top:4px; font-weight:500; }

/* ── OVERLAY INFO ── */
.wo {
  position:absolute; inset:0;
  background:linear-gradient(to top, rgba(0,0,0,.88) 0%, rgba(0,0,0,.25) 50%, transparent 100%);
  display:flex; flex-direction:column; justify-content:flex-end;
  padding:22px 22px 20px;
  opacity:0; transition:opacity .5s var(--e1);
  border-radius:20px;
}
.wc:hover .wo { opacity:1; }

/* Top-right index tag — always visible */
.wc-index {
  position:absolute; top:16px; right:16px;
  font-family:var(--mono); font-size:.46rem; letter-spacing:.2em;
  text-transform:uppercase; color:rgba(255,255,255,.45);
  background:rgba(0,0,0,.25); backdrop-filter:blur(4px);
  padding:5px 12px; border-radius:100px;
  border:1px solid rgba(255,255,255,.12);
  transition:background .3s;
}
.wc:hover .wc-index { background:rgba(0,0,0,.5); color:rgba(255,255,255,.85); }

.wcat {
  font-family:var(--mono); font-size:.56rem; letter-spacing:.2em; text-transform:uppercase;
  color:rgba(220,220,220,.9); margin-bottom:5px;
  transform:translateY(6px); opacity:0;
  transition:opacity .4s .05s, transform .5s .05s var(--e1);
  font-weight:500;
}
.wc:hover .wcat { opacity:1; transform:translateY(0); }

.wtitle {
  font-family:var(--display); font-weight:800;
  font-size:clamp(1rem,1.8vw,1.65rem); letter-spacing:-.03em;
  color:#fff; line-height:1.1;
  transform:translateY(10px); transition:transform .5s var(--e1);
}
.wc:hover .wtitle { transform:translateY(0); }

.wmeta {
  display:flex; justify-content:space-between; align-items:center;
  margin-top:10px;
  transform:translateY(8px); opacity:0;
  transition:opacity .4s .1s, transform .5s .1s var(--e1);
}
.wc:hover .wmeta { opacity:1; transform:translateY(0); }
.wyr { font-family:var(--mono); font-size:.56rem; letter-spacing:.14em; color:rgba(255,255,255,.6); font-weight:500; }
.warr {
  width:32px; height:32px;
  border:1.5px solid rgba(255,255,255,.3); border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  color:rgba(255,255,255,.7); transition:background .3s, border-color .3s, transform .35s var(--spring);
}
.wc:hover .warr { background:#fff; border-color:#fff; color:#000; transform:rotate(45deg); }
.warr svg { width:11px; height:11px; }

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .wk-grid {
    grid-template-columns:repeat(6,1fr);
    grid-auto-rows:56px;
  }
  .wc:nth-child(1){ grid-column:1/4; grid-row:1/6; }
  .wc:nth-child(2){ grid-column:4/7; grid-row:1/4; }
  .wc:nth-child(3){ grid-column:4/7; grid-row:4/6; }
  .wc:nth-child(4){ grid-column:1/3; grid-row:6/9; }
  .wc:nth-child(5){ grid-column:3/5; grid-row:6/9; }
  .wc:nth-child(6){ grid-column:5/7; grid-row:6/9; }
}
@media(max-width:640px){
  #works { padding:80px 20px; }
  .wk-head { grid-template-columns:1fr; gap:16px; }
  .wk-grid {
    grid-template-columns:1fr 1fr;
    grid-auto-rows:120px;
  }
  .wc:nth-child(1){ grid-column:1/3; grid-row:1/3; }
  .wc:nth-child(2){ grid-column:1/2; grid-row:3/5; }
  .wc:nth-child(3){ grid-column:2/3; grid-row:3/4; }
  .wc:nth-child(4){ grid-column:2/3; grid-row:4/5; }
  .wc:nth-child(5){ grid-column:1/2; grid-row:5/6; }
  .wc:nth-child(6){ grid-column:2/3; grid-row:5/6; }
}

/* ═══════════════════════════════════════════════════
   PHILOSOPHY / QUOTE
═══════════════════════════════════════════════════ */
#phil {
  padding:80px 56px;
  background: #EBEBEB;
  text-align:center; position:relative; overflow:hidden; z-index:2;
}
.ph-deco {
  position:absolute; font-family:var(--display); font-weight:800;
  font-size:25vw; color:rgba(0,0,0,.03);
  pointer-events:none; user-select:none;
  top:50%; left:50%; transform:translate(-50%,-50%);
  letter-spacing:-.05em; white-space:nowrap;
}
.ph-tag { font-family:var(--mono); font-size:.65rem; letter-spacing:.25em; text-transform:uppercase; color:#555; margin-bottom:24px; font-weight:600; }
.ph-q {
  font-family: var(--display); font-weight: 700;
  font-size: clamp(2rem,3.8vw,3.8rem);
  letter-spacing:-.03em; line-height:1.25; font-style:italic;
  color:#111; max-width:900px; margin:0 auto; position:relative; z-index:2;
}
.ph-q em { font-style:normal; color:#666; }
.ph-au { margin-top:32px; font-family:var(--mono); font-size:.65rem; letter-spacing:.25em; text-transform:uppercase; color:#555; position:relative; z-index:2; font-weight:600; }

/* ═══════════════════════════════════════════════════
   PROCESS SECTION — VISUAL CASE STUDY
   2-column inner layout: left=text, right=visual (large)
═══════════════════════════════════════════════════ */
#process {
  padding:80px 56px;
  position:relative; z-index:2;
  background:#F7F7F5;
}
#process .stag { color:#555; font-weight:600; }

.pr-ttl {
  font-family:var(--display); font-weight:700;
  font-size:clamp(2.5rem,5vw,5rem); letter-spacing:-.03em;
  color:#111; margin-bottom:64px; font-style:italic;
}
.pr-ttl em { font-style:normal; color:#AAAAAA; }

/* ── OUTER GRID: 2 cards per row ── */
.pr-casestudy {
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
}

/* ── CARD SHELL ── */
.prs {
  background:#fff;
  border:1.5px solid #DEDEDE;
  border-radius:20px;
  padding:0;
  position:relative;
  transition:box-shadow .45s var(--e1), border-color .4s, transform .4s var(--spring);
  cursor:default;
  overflow:hidden;
  display:flex;
  flex-direction:column;
  box-shadow:0 2px 12px rgba(0,0,0,.06);
}
.prs:hover {
  box-shadow: 0 24px 64px rgba(0,0,0,.1);
  border-color:#C8C8C8;
  transform:translateY(-5px);
}

/* Accent top bar */
.prs::before {
  content:''; position:absolute; top:0; left:0; right:0; height:3px; z-index:2;
  background:linear-gradient(90deg,#111,rgba(0,0,0,.08));
  transform:scaleX(0); transform-origin:left;
  transition:transform .55s var(--e1);
  border-radius:24px 24px 0 0;
}
.prs:hover::before { transform:scaleX(1); }

/* ── INNER 2-COL LAYOUT ── */
.prs-inner {
  display:grid;
  grid-template-columns:1fr 1.1fr;
  flex:1;
  min-height:260px;
}

/* Left column — text */
.prs-text {
  padding:32px 28px 28px;
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  border-right:1.5px solid #F0F0EE;
}

/* Right column — visual panel */
.prs-visual {
  background:#F7F7F5;
  padding:24px 20px;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:stretch;
  gap:12px;
  min-height:260px;
  position:relative;
}

/* Step badge (number + label in pill) */
.prs-badge {
  display:inline-flex; align-items:center; gap:8px;
  font-family:var(--mono); font-size:.56rem;
  letter-spacing:.18em; text-transform:uppercase;
  color:#444; background:#EFEFED;
  border:1px solid #DDDCDB; border-radius:100px;
  padding:7px 15px; width:fit-content;
  margin-bottom:14px;
  transition:background .3s, color .3s;
  font-weight:600;
}
.prs:hover .prs-badge { background:#111; color:#fff; border-color:#111; }
.prs-badge-num {
  font-family:var(--display); font-weight:700; font-style:italic;
  font-size:.8rem; color:inherit; letter-spacing:-.01em; line-height:1;
}

/* Title */
.prs-t {
  font-family:var(--body); font-weight:700;
  font-size:1.1rem; letter-spacing:-.01em;
  color:#111; margin-bottom:10px; line-height:1.25;
}

/* Description — more compact, vertical */
.prs-b {
  font-size:.9rem; color:#444; line-height:1.75;
  flex:1; margin-bottom:16px; font-weight:400;
}
.prs:hover .prs-b { color:#444; }

/* Tag chips */
.prs-tags {
  display:flex; flex-wrap:wrap; gap:5px; margin-top:auto;
}
.prs-tag {
  font-family:var(--mono); font-size:.54rem;
  letter-spacing:.1em; text-transform:uppercase;
  color:#444; background:#EEEEED;
  border:1px solid #DDDCDB; border-radius:100px;
  padding:6px 13px; transition:all .3s; cursor:default;
  font-weight:500;
}
.prs:hover .prs-tag { background:#111; color:#fff; border-color:#111; }

/* Annotation leader line (inside visual panel) */
.prs-leader {
  display:flex; align-items:center; gap:6px;
}
.prs-leader-dot {
  width:7px; height:7px; border:1.5px solid #C8C8C8;
  border-radius:50%; flex-shrink:0;
  transition:border-color .3s, background .3s;
}
.prs:hover .prs-leader-dot { background:#333; border-color:#333; }
.prs-leader-line {
  flex:1; height:1px; border-top:1px dashed #DCDCDC;
}
.prs-leader-txt {
  font-family:var(--mono); font-size:.52rem;
  letter-spacing:.12em; text-transform:uppercase; color:#888;
  white-space:nowrap; font-weight:500;
}

/* ── PALETTE SWATCHES — large ── */
.prs-palette {
  display:flex; gap:8px; align-items:flex-end;
}
.prs-swatch {
  flex:1; border-radius:12px;
  box-shadow:0 4px 12px rgba(0,0,0,.1);
  transition:transform .35s var(--spring), flex .35s var(--e1);
  position:relative;
}
.prs-swatch::after {
  content:attr(data-hex);
  position:absolute; bottom:-18px; left:50%; transform:translateX(-50%);
  font-family:var(--mono); font-size:.38rem; letter-spacing:.08em;
  color:#BBBBBB; white-space:nowrap;
}
.prs:hover .prs-swatch { transform:translateY(-6px); }
.prs:hover .prs-swatch:nth-child(1){ transition-delay:.00s; }
.prs:hover .prs-swatch:nth-child(2){ transform:translateY(-10px); transition-delay:.05s; }
.prs:hover .prs-swatch:nth-child(3){ transform:translateY(-8px);  transition-delay:.10s; }
.prs:hover .prs-swatch:nth-child(4){ transform:translateY(-6px);  transition-delay:.15s; }
.prs:hover .prs-swatch:nth-child(5){ transform:translateY(-4px);  transition-delay:.20s; }

/* ── WIREFRAME MOCKUP — large ── */
.prs-wireframe {
  background:#fff;
  border:1.5px solid #E8E8E4;
  border-radius:14px;
  padding:16px;
  flex:1;
}
.prs-wf-bar {
  height:8px; border-radius:4px; background:#E8E8E4; margin-bottom:8px;
  transition:background .4s;
}
.prs-wf-bar.dark { background:#D0CCC8; }
.prs-wf-bar.accent { background:#111; width:40%; }
.prs:hover .prs-wf-bar { background:#DDDAD6; }
.prs:hover .prs-wf-bar.dark { background:#BBBAB6; }
.prs:hover .prs-wf-bar.accent { background:#000; }
.prs-wf-row {
  display:flex; gap:8px; margin-bottom:8px; align-items:center;
}
.prs-wf-dot {
  width:10px; height:10px; border-radius:50%;
  background:#E0E0DC; flex-shrink:0;
  transition:background .4s;
}
.prs-wf-dot.on { background:#333; }
.prs:hover .prs-wf-dot.on { background:#000; }
.prs-wf-rect {
  height:10px; border-radius:4px; background:#EEECEA; flex:1;
  transition:background .4s;
}
.prs-wf-rect.filled { background:#D4D2CE; }
.prs:hover .prs-wf-rect.filled { background:#BBBAB6; }
/* Fake button inside wireframe */
.prs-wf-btn {
  display:inline-block; background:#111; border-radius:100px;
  padding:7px 16px; margin-top:8px;
  font-family:var(--mono); font-size:.44rem; letter-spacing:.14em;
  text-transform:uppercase; color:#fff;
  transition:background .3s;
}
.prs:hover .prs-wf-btn { background:#333; }

/* ── COMPONENT SHOWCASE — large ── */
.prs-components {
  display:flex; flex-direction:column; gap:10px; flex:1;
}
.prs-comp-row {
  display:flex; gap:8px; align-items:center; flex-wrap:wrap;
}
.prs-comp-btn-primary {
  background:#111; border-radius:100px; padding:10px 18px;
  font-family:var(--mono); font-size:.5rem; letter-spacing:.12em;
  text-transform:uppercase; color:#fff; transition:background .3s;
}
.prs:hover .prs-comp-btn-primary { background:#333; }
.prs-comp-btn-secondary {
  border:1.5px solid #CCC; border-radius:100px; padding:9px 16px;
  font-family:var(--mono); font-size:.5rem; letter-spacing:.12em;
  text-transform:uppercase; color:#555; transition:all .3s;
}
.prs:hover .prs-comp-btn-secondary { border-color:#555; color:#111; }
.prs-comp-input {
  background:#F4F4F2; border:1.5px solid #E4E4E2; border-radius:8px;
  padding:10px 14px; width:100%;
  font-family:var(--mono); font-size:.5rem; letter-spacing:.1em; color:#AAA;
  transition:border-color .3s, background .3s;
}
.prs:hover .prs-comp-input { border-color:#CCC; background:#EEEEEC; }
.prs-comp-palette-row {
  display:flex; gap:6px; align-items:center;
}
.prs-comp-swatch {
  width:36px; height:36px; border-radius:10px;
  box-shadow:0 3px 8px rgba(0,0,0,.12);
  transition:transform .3s var(--spring);
}
.prs:hover .prs-comp-swatch:nth-child(1){ transform:scale(1.1); }
.prs:hover .prs-comp-swatch:nth-child(2){ transform:scale(1.15) translateY(-3px); transition-delay:.04s; }
.prs:hover .prs-comp-swatch:nth-child(3){ transform:scale(1.1); transition-delay:.08s; }

/* ── DELIVER WIDGET GRID — large ── */
.prs-deliver-grid {
  display:grid; grid-template-columns:1fr 1fr; gap:8px; flex:1;
}
.prs-dw {
  background:#fff; border:1.5px solid #E8E8E8; border-radius:12px;
  padding:14px 16px;
  display:flex; flex-direction:column; justify-content:space-between;
  transition:border-color .3s, box-shadow .3s;
}
.prs:hover .prs-dw { border-color:#D0D0D0; box-shadow:0 4px 12px rgba(0,0,0,.06); }
.prs-dw-label {
  font-family:var(--mono); font-size:.52rem;
  letter-spacing:.14em; text-transform:uppercase; color:#666; margin-bottom:6px; font-weight:600;
}
.prs-dw-val {
  font-family:var(--display); font-weight:800;
  font-size:1.8rem; color:#111; line-height:1; letter-spacing:-.03em;
}
.prs-dw-sub {
  font-family:var(--mono); font-size:.48rem;
  letter-spacing:.1em; text-transform:uppercase; color:#888; margin-top:4px; font-weight:500;
}
/* Checklist widget */
.prs-dw.full { grid-column:span 2; }
.prs-check-row {
  display:flex; align-items:center; gap:8px; margin-bottom:6px;
}
.prs-check-row:last-child { margin-bottom:0; }
.prs-check-box {
  width:14px; height:14px; border-radius:4px;
  background:#111; flex-shrink:0;
  display:flex; align-items:center; justify-content:center;
}
.prs-check-box::after { content:'✓'; color:#fff; font-size:.5rem; }
.prs-check-txt {
  font-family:var(--mono); font-size:.54rem;
  letter-spacing:.1em; text-transform:uppercase; color:#333; font-weight:500;
}

/* ── WIDE bottom card — full width ── */
.prs.wide {
  grid-column: span 2;
}
.prs.wide .prs-inner {
  grid-template-columns: 0.8fr 1.2fr;
  min-height:280px;
}

/* RESPONSIVE */
@media(max-width:1024px){
  .pr-casestudy { grid-template-columns:1fr; }
  .prs.wide { grid-column:span 1; }
}
@media(max-width:768px){
  .prs-inner { grid-template-columns:1fr; }
  .prs-visual { min-height:180px; border-top:1.5px solid #F0F0EE; }
  .prs-text { border-right:none; }
  #process { padding:80px 24px; }
}

/* ═══════════════════════════════════════════════════
   CONTACT SECTION
═══════════════════════════════════════════════════ */
#contact {
  padding:90px 56px 80px;
  background: #F4F4F4;
  position:relative; overflow:hidden; z-index:2;
}
.ct-bg {
  position:absolute; bottom:-80px; right:-40px;
  font-family:var(--display); font-weight:800; font-size:20vw;
  color:rgba(0,0,0,.03); pointer-events:none; user-select:none; line-height:1;
  letter-spacing:-.05em;
}
.ct-orb {
  position:absolute; width:500px; height:500px;
  background:radial-gradient(ellipse, rgba(0,0,0,.03) 0%, transparent 70%);
  border-radius:50%; top:-20%; left:-15%; pointer-events:none; z-index:0;
}

.ct-grid { display:grid; grid-template-columns:1fr 1fr; gap:80px; align-items:start; position:relative; z-index:2; }
.ct-head {
  font-family:var(--display); font-weight:700;
  font-size:clamp(2.8rem,5.5vw,6rem); letter-spacing:-.03em; line-height:.92;
  color:#111; margin-bottom:24px; font-style:italic;
}
.ct-head em { font-style:normal; color:#888; }
.ct-sub { font-size:1rem; color:#444; line-height:1.9; max-width:360px; margin-bottom:44px; font-weight:500; }

.ct-email {
  font-family:var(--display); font-weight:800;
  font-size:clamp(1.1rem,2vw,1.8rem); letter-spacing:-.03em;
  color:#111; position:relative; display:inline-block; transition:color .3s;
}
.ct-email::after { content:''; position:absolute; left:0; bottom:-4px; width:0; height:2px; background:#555; transition:width .5s var(--e1); }
.ct-email:hover { color:#555; }
.ct-email:hover::after { width:100%; }

.ct-socs { display:flex; gap:12px; margin-top:40px; }
.socb {
  width:44px; height:44px;
  border:1.5px solid rgba(0,0,0,.15); border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  color:rgba(0,0,0,.35); background:transparent;
  transition:all .3s var(--e1);
}
.socb:hover { border-color:rgba(0,0,0,.5); color:#111; transform:translateY(-3px) rotate(5deg); background:rgba(0,0,0,.06); }
.socb svg { width:16px; height:16px; }

/* FORM */
.cform { display:flex; flex-direction:column; gap:20px; }
.fg { display:flex; flex-direction:column; gap:8px; }
.flbl { font-family:var(--mono); font-size:.62rem; letter-spacing:.2em; text-transform:uppercase; color:#444; font-weight:600; }
.fi, .fta {
  background:rgba(255,255,255,.8);
  border:1.5px solid rgba(0,0,0,.1);
  color:#111; font-family:var(--body); font-size:.92rem; font-weight:400;
  padding:14px 18px; outline:none; resize:none;
  border-radius:12px;
  transition:border-color .3s, background .3s, box-shadow .3s;
}
.fi:focus, .fta:focus {
  border-color:rgba(0,0,0,.35);
  background:rgba(255,255,255,1);
  box-shadow:0 0 0 3px rgba(0,0,0,.05);
}
.fta { min-height:120px; }
.fi::placeholder, .fta::placeholder { color:rgba(0,0,0,.25); }

.fbtn {
  display:inline-flex; align-items:center; justify-content:space-between; gap:12px;
  padding:18px 32px; background:#111; color:#fff;
  font-family:var(--mono); font-size:.65rem; font-weight:400;
  letter-spacing:.15em; text-transform:uppercase;
  border:none; cursor:pointer; border-radius:12px;
  width:100%; position:relative; overflow:hidden;
  transition:background .4s, transform .2s var(--spring), box-shadow .4s;
  box-shadow:0 8px 32px rgba(0,0,0,.15);
}
.fbtn::before {
  content:''; position:absolute; inset:0;
  background:#333;
  transform:scaleX(0); transform-origin:right;
  transition:transform .4s var(--e1);
}
.fbtn:hover::before { transform:scaleX(1); transform-origin:left; }
.fbtn:hover { transform:translateY(-2px); box-shadow:0 14px 48px rgba(0,0,0,.2); }
.fbtn span, .fbtn svg { position:relative; z-index:1; }
#fsuccess { display:none; margin-top:14px; font-family:var(--mono); font-size:.65rem; letter-spacing:.1em; color:var(--sage); text-transform:uppercase; }

/* ═══════════════════════════════════════════════════
   FOOTER
═══════════════════════════════════════════════════ */
footer {
  background:#EBEBEB;
  border-top:1px solid rgba(0,0,0,.08);
  padding:32px 56px;
  display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;
}
.flogo { font-family:var(--display); font-weight:700; font-size:1.2rem; letter-spacing:-.01em; color:#111; font-style:italic; }
.flogo em { font-style:normal; color:#888; }
.fcopy { font-family:var(--mono); font-size:.6rem; letter-spacing:.14em; color:#555; text-align:center; font-weight:500; }
.fright { font-family:var(--mono); font-size:.6rem; letter-spacing:.14em; color:#555; text-align:right; font-weight:500; }
.fright span { color:#222; font-weight:700; }

/* ═══════════════════════════════════════════════════
   FIXED AVAILABLE BADGE
═══════════════════════════════════════════════════ */
.avail {
  position:fixed; bottom:28px; right:28px; z-index:700;
  display:flex; align-items:center; gap:10px;
  background:rgba(255,255,255,.9);
  border:1px solid rgba(0,0,0,.1);
  padding:10px 20px 10px 14px;
  backdrop-filter:blur(12px);
  border-radius:100px;
  box-shadow:0 8px 32px rgba(0,0,0,.1);
  transition:border-color .3s, transform .3s var(--spring);
}
.avail:hover { border-color:rgba(0,0,0,.25); transform:translateY(-2px); }
.av-dot { width:7px; height:7px; background:var(--sage); border-radius:50%; flex-shrink:0; animation:pulse 2s ease-in-out infinite; }
.av-txt { font-family:var(--mono); font-size:.62rem; letter-spacing:.12em; text-transform:uppercase; color:#333; white-space:nowrap; font-weight:600; }

/* ═══════════════════════════════════════════════════
   INTERACTIVE: COUNTER NUMBERS
═══════════════════════════════════════════════════ */
.count-num { display:inline-block; }

/* ═══════════════════════════════════════════════════
   TYPEWRITER CURSOR
═══════════════════════════════════════════════════ */
.typewriter-cursor {
  display:inline-block; width:3px; height:1em;
  background:var(--rose); margin-left:3px; vertical-align:text-bottom;
  animation:tw-blink .8s ease-in-out infinite;
}
@keyframes tw-blink { 0%,100%{opacity:1} 50%{opacity:0} }

/* ═══════════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════════ */
@media(max-width:1024px){
  .hero-bottom { grid-template-columns: 1fr; gap:24px; padding:0 40px 60px; }
  .hero-right-info { flex-direction:row; align-items:center; justify-content:flex-start; }
  .hri-sep { width:40px; height:1px; }
  /* Skills: stack cols */
  .sk-grid { grid-template-columns:1fr; }
  /* Works: 2 cols at tablet */
  .wk-grid { grid-template-columns:1fr 1fr; }
  .wk-grid .wc:last-child { grid-column:1 / span 2; }
  .wk-grid .wc:last-child .wi { aspect-ratio:21/9; }
  .pr-steps{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:768px){
  #nav{padding:18px 24px}
  #nav.sc{padding:12px 24px}
  .nlinks,.ncta{display:none}
  .nham{display:flex}
  .hero-bottom{padding:0 24px 56px; grid-template-columns:1fr;}
  .hero-right-info{display:none}
  #about{padding:80px 24px;gap:10px}
  .a-head{font-size:2.8rem}
  #skills,#works,#process,#contact{padding-left:24px;padding-right:24px}
  .sk-head{flex-direction:column;align-items:flex-start;gap:16px}
  .sk-sub{text-align:left}
  .sk-grid{grid-template-columns:1fr}
  .sk-right{border-top:1px solid rgba(0,0,0,.08)}
  .wk-head{grid-template-columns:1fr;gap:16px}
  .wk-grid{grid-template-columns:1fr}
  .wk-grid .wc:last-child { grid-column:1; }
  .wk-grid .wc:last-child .wi { aspect-ratio:16/10; }
  .pr-steps{grid-template-columns:1fr}
  .ct-grid{grid-template-columns:1fr;gap:48px}
  footer{flex-direction:column;text-align:center;padding:24px}
  .fright{text-align:center}
  .avail{bottom:20px;right:20px}
  .h-ctas{flex-direction:column;align-items:flex-start}
  .hero-card-1,.hero-card-2,.hero-avail{display:none}
  .ld-corner{display:none}
  /* Process dark section labels */
  #process .pr-ttl { color:#fff; }
}
@media(max-width:480px){
  .hero-bottom{padding:0 20px 48px;}
  #about,#skills,#works,#process,#contact{padding-left:20px;padding-right:20px}
  footer{padding:20px}
  .sk-stats-cell { flex-direction:column; gap:16px; }
  .sk-stat { border-right:none; border-bottom:1px solid rgba(0,0,0,.08); padding-bottom:16px; }
  .sk-stat:last-child { border-bottom:none; }
}
/* LAYOUT EXTRAS */
.wk-head { display:grid; grid-template-columns:auto 1fr; gap:48px; align-items:end; margin-bottom:36px; }
.pr-ttl { font-family:var(--display); font-weight:700; font-size:clamp(2.2rem,4.5vw,4.5rem); letter-spacing:-.03em; color:#111; margin-bottom:48px; font-style:italic; }
.pr-ttl em { font-style:normal; color:#999; }
.ab-quote-cite { font-family:var(--mono); font-size:.56rem; letter-spacing:.16em; text-transform:uppercase; color:rgba(255,255,255,.65); margin-top:20px; display:block; }
.nlinks a { font-family:var(--mono); font-size:.66rem; letter-spacing:.12em; text-transform:uppercase; color:#333; position:relative; transition:color .3s; font-weight:500; }
#about { background:#FAFAFA; }
.pr-casestudy { gap:16px; }
.h-avatar-stats { display:flex; gap:12px; margin-top:-44px; justify-content:center; width:min(100%,500px); position:relative; z-index:4; }
.ab-stat-divider { width:100%; height:1px; background:#DDDDDD; margin:18px 0; }
.prs-visual { background:#F4F4F2; }
#process .pr-ttl { color:#111; }
.ct-head em { font-style:normal; color:#666; }
.h-role { margin-top:30px; }
.sec-title em { color:#444; }
.ab-title-cell { padding:36px 44px 28px; }
.sk-head { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:36px; }
</style>
</head>
<body>

<!-- CURSOR -->
<div id="cdot"></div>
<div id="cring"></div>

<!-- AVAILABLE BADGE -->
<a href="#contact" class="avail">
  <span class="av-dot"></span>
  <span class="av-txt">Available for work</span>
</a>

<!-- LOADER — Cinematic Split Screen -->
<div id="loader">
  <!-- Top half: light panel -->
  <div class="ld-panel-top">
    <div class="ld-top-tag">UI/UX · Visual Engineering · 2025</div>
    <div class="ld-name-top"><span id="ldw-top">AVNIELA</span></div>
  </div>
  <!-- Bottom half: dark panel -->
  <div class="ld-panel-bot">
    <div class="ld-bot-tag">SMKN 3 Jember &nbsp;·&nbsp; Jember, Indonesia</div>
    <div class="ld-name-bot"><span id="ldw-bot">AVNIELA</span></div>
  </div>
  <!-- Corners -->
  <div class="ld-corner tl"></div>
  <div class="ld-corner tr"></div>
  <div class="ld-corner bl"></div>
  <div class="ld-corner br"></div>
  <!-- Center divider with progress -->
  <div class="ld-progress-wrap">
    <div class="ld-progress-track"><div class="ld-fill" id="ldb"></div></div>
  </div>
  <div class="ld-pct-wrap">
    <span class="ld-pct" id="ldp">000</span>
  </div>
</div>

<!-- NAV -->
<nav id="nav">
  <a href="#" class="nlogo">Avn<em>·</em>iela</a>
  <ul class="nlinks">
    <li><a href="#about">About</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#works">Works</a></li>
    <li><a href="#process">Process</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <a href="#contact" class="ncta">Hire Me</a>
  <button class="nham" id="hamb" aria-label="Menu"><span></span><span></span><span></span></button>
</nav>

<!-- MOBILE MENU -->
<div id="mmenu">
  <a href="#about"   onclick="closeMob()">About</a>
  <a href="#skills"  onclick="closeMob()">Skills</a>
  <a href="#works"   onclick="closeMob()">Works</a>
  <a href="#process" onclick="closeMob()">Process</a>
  <a href="#contact" onclick="closeMob()">Contact</a>
</div>

<!-- ════════════════════
     HERO
════════════════════ -->
<section id="hero">

  <!-- MAIN GRID: Left copy + Right avatar card -->
  <div class="hero-main">

    <!-- ── LEFT COLUMN ── -->
    <div class="hero-left">

      <!-- Status pill -->
      <div class="h-eyebrow af" id="he">
        <span class="h-eyebrow-dot"></span>
        <span class="h-eyebrow-txt">UI/UX Designer · Jember, Indonesia · Open to Work</span>
      </div>

      <!-- Name -->
      <h1 class="h-name">
        <span class="line-wrap"><span class="rin" id="n1">AVNIELA</span></span>
        <span class="line-wrap"><span class="rin h-name-accent" id="n2">Designer.</span></span>
      </h1>

      <!-- Role row -->
      <div class="h-role af" id="hr">
        <span class="h-role-item">UI/UX Design</span>
        <span class="h-role-sep"></span>
        <span class="h-role-item">Frontend Dev</span>
        <span class="h-role-sep"></span>
        <span class="h-role-item" id="tw-role">Visual Analyst</span>
      </div>

      <!-- Description -->
      <p class="h-desc au" id="hd">
        Siswa <strong>Software Engineering SMKN 3 Jember</strong> yang percaya desain luar biasa bukan soal nama institusi — tapi seberapa keras kamu berlatih dan seberapa dalam kamu mencintai karyamu.
      </p>

      <!-- Work Categories -->
      <div class="h-categories au" id="hcats">
        <span class="h-cat-label">Kategori Karya</span>
        <div class="h-cat-chips">
          <a href="#works" class="h-chip"><span class="h-chip-icon">🎨</span>UI/UX Design</a>
          <a href="#works" class="h-chip"><span class="h-chip-icon">⚡</span>Frontend Dev</a>
          <a href="#works" class="h-chip"><span class="h-chip-icon">🎯</span>Brand Identity</a>
          <a href="#works" class="h-chip"><span class="h-chip-icon">📱</span>Mobile App</a>
          <a href="#works" class="h-chip"><span class="h-chip-icon">✅</span>QA Testing</a>
        </div>
      </div>

      <!-- CTAs -->
      <div class="h-ctas au" id="hctas">
        <a href="#works" class="btn-primary">
          <span>Lihat Karya</span>
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 13L13 1M13 1H4M13 1V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </a>
        <a href="#contact" class="btn-secondary">
          <span>Hubungi Saya</span>
          <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 10L10 2M10 2H4M10 2V8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
        </a>
      </div>
    </div>

    <!-- ── RIGHT COLUMN — Avatar Card ── -->
    <div class="hero-right-card af" id="hav">
      <div class="h-avatar-wrap">
        <div class="h-avatar">
          <!-- Placeholder avatar — ganti dengan foto kamu: <img src="foto-kamu.jpg" alt="Avniela"> -->
          <img src="avniela-cover.png" alt="Arsiran wajah Avniela" loading="eager" fetchpriority="high"/>
        </div>
        <!-- Status badge -->
        <div class="h-avatar-badge">
          <span class="h-badge-dot"></span>
          Available for Work
        </div>
      </div>

      <!-- Mini stats -->
      <div class="h-avatar-stats af" id="hc1">
        <div class="h-astat">
          <div class="h-astat-num"><span class="hc-num" data-count="15">15</span>+</div>
          <div class="h-astat-lbl">Projects</div>
        </div>
        <div class="h-astat">
          <div class="h-astat-num"><span class="hc-num" data-count="3">3</span>+</div>
          <div class="h-astat-lbl">Years Exp</div>
        </div>
        <div class="h-astat">
          <div class="h-astat-num">100%</div>
          <div class="h-astat-lbl">Passion</div>
        </div>
      </div>
    </div>

  </div><!-- /hero-main -->

  <!-- BOTTOM BAR -->
  <div class="hero-bottom-bar">
    <div class="hbb-left">
      <span class="hbb-tag">©&nbsp;2025 Avniela</span>
      <span class="hbb-sep"></span>
      <span class="hbb-school">SMKN 3 Jember · Software Engineering</span>
    </div>
    <div class="hbb-scroll">
      <div class="h-sline"></div>
      <span class="h-stxt">Scroll ke bawah</span>
    </div>
  </div>

</section>

<!-- MARQUEE 1 -->
<div class="mstrip">
  <div class="mtrack">
    <span class="mi">UI/UX Design<span class="sep">✦</span></span>
    <span class="mi">Figma Expert<span class="sep">✦</span></span>
    <span class="mi">Frontend Dev<span class="sep">✦</span></span>
    <span class="mi">Visual Analysis<span class="sep">✦</span></span>
    <span class="mi">Brand Identity<span class="sep">✦</span></span>
    <span class="mi">Quality Assurance<span class="sep">✦</span></span>
    <span class="mi">Motion Design<span class="sep">✦</span></span>
    <span class="mi">Prototyping<span class="sep">✦</span></span>
    <!-- repeat -->
    <span class="mi">UI/UX Design<span class="sep">✦</span></span>
    <span class="mi">Figma Expert<span class="sep">✦</span></span>
    <span class="mi">Frontend Dev<span class="sep">✦</span></span>
    <span class="mi">Visual Analysis<span class="sep">✦</span></span>
    <span class="mi">Brand Identity<span class="sep">✦</span></span>
    <span class="mi">Quality Assurance<span class="sep">✦</span></span>
    <span class="mi">Motion Design<span class="sep">✦</span></span>
    <span class="mi">Prototyping<span class="sep">✦</span></span>
  </div>
</div>

<!-- ════════════════════
     ABOUT
════════════════════ -->
<section id="about">

  <!-- ① TITLE full width — judul kiri, intro kanan -->
  <div class="ab-cell ab-title-cell al">
    <div>
      <div class="a-stag">01 — Tentang Saya</div>
      <h2 class="a-head">Desainer muda<br/><em>dengan ambisi</em><br/>yang besar.</h2>
    </div>
    <p class="ab-title-intro">Halo! Aku <strong>Avniela</strong> — siswa Software Engineering SMKN 3 Jember yang percaya desain luar biasa bukan soal nama institusi, tapi seberapa keras kamu berlatih dan seberapa dalam kamu mencintai karyamu.</p>
  </div>

  <!-- ② IMAGE — kiri, sangat dominan -->
  <div class="ab-cell ab-img-cell al">
    <img src="https://images.unsplash.com/photo-1635776062127-d379bfcba9f8?w=800&auto=format&fit=crop&q=80" alt="Creative workspace"/>
    <div class="ab-img-tag">✦ SMKN 3 Jember</div>
  </div>

  <!-- ③ BIO — tengah atas -->
  <div class="ab-cell ab-bio-cell au">
    <div class="ab-bio-label">Halo, aku Avniela</div>
    <p class="a-body">Siswa <strong>Software Engineering di SMKN 3 Jember</strong>. Mungkin nama sekolahku terdengar biasa — tapi passion-ku untuk desain dan teknologi sama sekali <em>tidak biasa</em>.</p>
    <p class="a-body" style="margin-top:12px">Aku bisa duduk berjam-jam di depan layar bukan karena terpaksa, tapi karena <strong>mencintai setiap piksel yang kubuat</strong>. Desain bukan soal estetika saja — ini soal bagaimana pengalaman membuat orang <em>merasa</em>.</p>
  </div>

  <!-- ④ TAGS — tengah bawah (SKILL GRID) -->
  <div class="ab-cell ab-tags-cell au">
    <div class="sk-cell-header">
      <span class="sk-cell-label">Bidang Keahlian</span>
      <span class="sk-cell-count">4 Core Skills</span>
    </div>
    <div class="sk-grid">
      <div class="sk-item">
        <span class="sk-item-icon">🎨</span>
        <div class="sk-item-text">
          <span class="sk-item-name">UI/UX Design</span>
          <span class="sk-item-sub">Figma · Adobe XD</span>
        </div>
        <div class="sk-item-bar"></div>
      </div>
      <div class="sk-item">
        <span class="sk-item-icon">⚡</span>
        <div class="sk-item-text">
          <span class="sk-item-name">Frontend Dev</span>
          <span class="sk-item-sub">HTML · CSS · JS</span>
        </div>
        <div class="sk-item-bar"></div>
      </div>
      <div class="sk-item">
        <span class="sk-item-icon">🔍</span>
        <div class="sk-item-text">
          <span class="sk-item-name">Visual Analysis</span>
          <span class="sk-item-sub">Audit · Research</span>
        </div>
        <div class="sk-item-bar"></div>
      </div>
      <div class="sk-item">
        <span class="sk-item-icon">✅</span>
        <div class="sk-item-text">
          <span class="sk-item-name">Quality Assurance</span>
          <span class="sk-item-sub">Testing · Review</span>
        </div>
        <div class="sk-item-bar"></div>
      </div>
    </div>
    <div class="sk-location">
      <div class="sk-location-left">
        <span class="sk-location-dot"></span>
        Jember, East Java, ID
      </div>
      <span class="sk-location-right">Open to Remote</span>
    </div>
  </div>

  <!-- ⑤ STAT — kanan atas -->
  <div class="ab-cell ab-stat-cell au">
    <div>
      <div class="ab-stat-big" data-count="15">0</div>
      <div class="ab-stat-lbl">Proyek Selesai</div>
    </div>
    <div class="ab-stat-divider"></div>
    <div class="ab-mini-stats">
      <div>
        <div class="ab-mini-stat-val">2+</div>
        <div class="ab-mini-stat-lbl">Tahun Belajar</div>
      </div>
      <div>
        <div class="ab-mini-stat-val">100%</div>
        <div class="ab-mini-stat-lbl">Passion</div>
      </div>
    </div>
  </div>

  <!-- ⑥ QUOTE — kanan bawah, gelap, tinggi -->
  <div class="ab-cell ab-quote-cell au">
    <div class="ab-quote-mark">"</div>
    <div class="ab-quote-text">Talent wins games, but passion and relentless practice wins everything — termasuk hati para klien.</div>
    <span class="ab-quote-cite">— Filosofi desainku</span>
  </div>

  <!-- ⑦ AVAILABILITY strip — bawah tengah -->
  <div class="ab-cell ab-tags-strip-cell al">
    <div class="ab-strip-item">
      <div class="ab-strip-dot"></div>
      <span>Tersedia untuk freelance &amp; kolaborasi</span>
    </div>
    <div class="ab-strip-item">
      <span>📍 Jember, East Java, ID</span>
    </div>
  </div>

</section>

<!-- MARQUEE 2 -->
<div class="mstrip">
  <div class="mtrack rv">
    <span class="mi">HTML &amp; CSS<span class="sep">🌸</span></span>
    <span class="mi">JavaScript<span class="sep">🌸</span></span>
    <span class="mi">Adobe XD<span class="sep">🌸</span></span>
    <span class="mi">Photoshop<span class="sep">🌸</span></span>
    <span class="mi">Responsive Design<span class="sep">🌸</span></span>
    <span class="mi">Design Systems<span class="sep">🌸</span></span>
    <span class="mi">Wireframing<span class="sep">🌸</span></span>
    <span class="mi">User Research<span class="sep">🌸</span></span>
    <!-- repeat -->
    <span class="mi">HTML &amp; CSS<span class="sep">🌸</span></span>
    <span class="mi">JavaScript<span class="sep">🌸</span></span>
    <span class="mi">Adobe XD<span class="sep">🌸</span></span>
    <span class="mi">Photoshop<span class="sep">🌸</span></span>
    <span class="mi">Responsive Design<span class="sep">🌸</span></span>
    <span class="mi">Design Systems<span class="sep">🌸</span></span>
    <span class="mi">Wireframing<span class="sep">🌸</span></span>
    <span class="mi">User Research<span class="sep">🌸</span></span>
  </div>
</div>

<!-- ════════════════════
     SKILLS
════════════════════ -->
<section id="skills">
  <div class="sk-bg"></div>
  <div class="sk-head">
    <div>
      <div class="stag">02 — Keahlian</div>
      <h2 class="sec-title">My <em>Skills</em> &amp;<br/>Expertise.</h2>
    </div>
    <p class="sk-sub">Setiap skill dibangun dengan praktik nyata, bukan sekadar teori di kelas.</p>
  </div>

  <div class="sk-grid">
    <!-- LEFT: Discipline rows -->
    <div class="sk-disciplines">
      <div class="sk-row">
        <span class="sk-row-num">01</span>
        <span class="sk-row-icon">🎨</span>
        <div class="sk-row-body">
          <div class="sk-row-title">UI/UX Design</div>
          <div class="sk-row-tools">Figma · Adobe XD · Prototyping</div>
        </div>
        <div class="sk-row-lvl">
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span>
        </div>
      </div>
      <div class="sk-row">
        <span class="sk-row-num">02</span>
        <span class="sk-row-icon">⚡</span>
        <div class="sk-row-body">
          <div class="sk-row-title">Frontend Development</div>
          <div class="sk-row-tools">HTML · CSS · JavaScript · PHP · Tailwind</div>
        </div>
        <div class="sk-row-lvl">
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip"></span>
        </div>
      </div>
      <div class="sk-row">
        <span class="sk-row-num">03</span>
        <span class="sk-row-icon">🔍</span>
        <div class="sk-row-body">
          <div class="sk-row-title">Visual Analysis</div>
          <div class="sk-row-tools">Heatmaps · A/B Testing · User Research</div>
        </div>
        <div class="sk-row-lvl">
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip"></span>
        </div>
      </div>
      <div class="sk-row">
        <span class="sk-row-num">04</span>
        <span class="sk-row-icon">✅</span>
        <div class="sk-row-body">
          <div class="sk-row-title">Quality Assurance</div>
          <div class="sk-row-tools">Manual Testing · Bug Tracking</div>
        </div>
        <div class="sk-row-lvl">
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip"></span>
        </div>
      </div>
      <div class="sk-row">
        <span class="sk-row-num">05</span>
        <span class="sk-row-icon">🎯</span>
        <div class="sk-row-body">
          <div class="sk-row-title">Brand Identity</div>
          <div class="sk-row-tools">Illustrator · Photoshop · Canva</div>
        </div>
        <div class="sk-row-lvl">
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip"></span>
        </div>
      </div>
      <div class="sk-row">
        <span class="sk-row-num">06</span>
        <span class="sk-row-icon">🌟</span>
        <div class="sk-row-body">
          <div class="sk-row-title">Soft Skills</div>
          <div class="sk-row-tools">Communication · Teamwork · Problem Solving</div>
        </div>
        <div class="sk-row-lvl">
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span><span class="sk-lvl-pip on"></span>
          <span class="sk-lvl-pip on"></span>
        </div>
      </div>
    </div>

    <!-- RIGHT: tool cloud + stats -->
    <div class="sk-right">
      <!-- Tool cloud -->
      <div class="sk-tools-cell">
        <div class="sk-tools-label">Tools &amp; Technologies</div>
        <div class="sk-cloud">
          <span class="sk-chip">Figma</span>
          <span class="sk-chip">Adobe XD</span>
          <span class="sk-chip">Photoshop</span>
          <span class="sk-chip">Illustrator</span>
          <span class="sk-chip">HTML5</span>
          <span class="sk-chip">CSS3</span>
          <span class="sk-chip">JavaScript</span>
          <span class="sk-chip">PHP</span>
          <span class="sk-chip">Tailwind CSS</span>
          <span class="sk-chip">Bootstrap</span>
          <span class="sk-chip">MySQL</span>
          <span class="sk-chip">Git</span>
          <span class="sk-chip">Canva</span>
          <span class="sk-chip">Notion</span>
          <span class="sk-chip">Trello</span>
        </div>
      </div>
      <!-- Stats strip -->
      <div class="sk-stats-cell">
        <div class="sk-stat">
          <div class="sk-stat-num"><span class="count-num" data-count="15">0</span>+</div>
          <div class="sk-stat-lbl">Projects</div>
        </div>
        <div class="sk-stat">
          <div class="sk-stat-num"><span class="count-num" data-count="3">0</span>+</div>
          <div class="sk-stat-lbl">Years Exp</div>
        </div>
        <div class="sk-stat">
          <div class="sk-stat-num"><span class="count-num" data-count="100">0</span>%</div>
          <div class="sk-stat-lbl">Passion</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════
     WORKS
════════════════════ -->
<section id="works">
  <div class="wk-head">
    <div>
      <div class="stag af">03 — Karya Pilihan</div>
      <h2 class="sec-title">Selected<br/><em>Works.</em></h2>
    </div>
    <p class="wk-intro au">Setiap proyek adalah pernyataan. Setiap piksel punya alasannya.</p>
  </div>

  <div class="wk-grid">
    <!-- Project 1 -->
    <div class="wc">
      <div class="wi">
        <div class="wi-bg" style="background:linear-gradient(135deg,#1a1a1a,#2a2a2a,#404040)">
          <div class="wc-num">01</div>
        </div>
      </div>
      <div class="wo">
        <div class="wcat">UI/UX Design · 2024</div>
        <div class="wtitle">Lumina<br/>Dashboard</div>
        <div class="wmeta">
          <span class="wyr">Analytics Platform</span>
          <div class="warr"><svg viewBox="0 0 12 12" fill="none"><path d="M2 10L10 2M10 2H4M10 2V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
      </div>
    </div>

    <!-- Project 2 -->
    <div class="wc">
      <div class="wi">
        <div class="wi-bg" style="background:linear-gradient(135deg,#111,#444)">
          <div class="wc-num">02</div>
        </div>
      </div>
      <div class="wo">
        <div class="wcat">Brand Identity · 2024</div>
        <div class="wtitle">Atlas Brand<br/>System</div>
        <div class="wmeta">
          <span class="wyr">Visual Identity</span>
          <div class="warr"><svg viewBox="0 0 12 12" fill="none"><path d="M2 10L10 2M10 2H4M10 2V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
      </div>
    </div>

    <!-- Project 3 -->
    <div class="wc">
      <div class="wi">
        <div class="wi-bg" style="background:linear-gradient(135deg,#181818,#383838)">
          <div class="wc-num">03</div>
        </div>
      </div>
      <div class="wo">
        <div class="wcat">Mobile App · 2025</div>
        <div class="wtitle">Senja<br/>App UI</div>
        <div class="wmeta">
          <span class="wyr">Journaling App</span>
          <div class="warr"><svg viewBox="0 0 12 12" fill="none"><path d="M2 10L10 2M10 2H4M10 2V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
      </div>
    </div>

    <!-- Project 4 -->
    <div class="wc">
      <div class="wi">
        <div class="wi-bg" style="background:linear-gradient(135deg,#141414,#333)">
          <div class="wc-num">04</div>
        </div>
      </div>
      <div class="wo">
        <div class="wcat">Frontend Dev · 2025</div>
        <div class="wtitle">Nexus<br/>E-Commerce</div>
        <div class="wmeta">
          <span class="wyr">Full Stack Web</span>
          <div class="warr"><svg viewBox="0 0 12 12" fill="none"><path d="M2 10L10 2M10 2H4M10 2V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
      </div>
    </div>

    <!-- Project 5 — bonus to fill 3rd col nicely -->
    <div class="wc" style="grid-column:2 / span 2">
      <div class="wi" style="aspect-ratio:21/9">
        <div class="wi-bg" style="background:linear-gradient(135deg,#0a0a0a,#2a2020,#1a1a2a)">
          <div class="wc-num">05</div>
        </div>
      </div>
      <div class="wo">
        <div class="wcat">Visual Engineering · 2025</div>
        <div class="wtitle">Serenity — Design System</div>
        <div class="wmeta">
          <span class="wyr">Component Library</span>
          <div class="warr"><svg viewBox="0 0 12 12" fill="none"><path d="M2 10L10 2M10 2H4M10 2V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════
     PHILOSOPHY
════════════════════ -->
<section id="phil">
  <div class="ph-deco">DESIGN</div>
  <p class="ph-tag au">04 — Filosofi</p>
  <h2 class="ph-q au">
    "Desain adalah <em>kecerdasan</em> yang dibuat tampak indah. Code adalah <em>puisi</em> yang dibuat fungsional."
  </h2>
  <p class="ph-au au">— Avniela · SMKN 3 Jember · Software Engineering</p>
</section>

<!-- ════════════════════
     PROCESS — Visual Case Study / Breakdown
════════════════════ -->
<section id="process">
  <div class="stag af">05 — Proses Kerja</div>
  <h2 class="pr-ttl">
    <span class="rbox bl"><span class="rin">Bagaimana Aku</span></span>
    <span class="rbox bl"><span class="rin"><em>Bekerja.</em></span></span>
  </h2>

  <div class="pr-casestudy">

    <!-- ══ CARD 1: Discover & Research ══ -->
    <div class="prs">
      <div class="prs-inner">
        <!-- LEFT: Text -->
        <div class="prs-text">
          <div>
            <div class="prs-badge"><span class="prs-badge-num">01</span>Research</div>
            <div class="prs-t">Discover &amp; Research</div>
            <div class="prs-b">Memahami masalah pengguna secara mendalam, menganalisis kompetitor, dan mendefinisikan tujuan proyek sebelum menyentuh tools.</div>
          </div>
          <div class="prs-tags">
            <span class="prs-tag">User Interview</span>
            <span class="prs-tag">Competitor Analysis</span>
            <span class="prs-tag">Empathy Map</span>
          </div>
        </div>
        <!-- RIGHT: Visual — large color palette (mood board) -->
        <div class="prs-visual">
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">User Mood Board</span>
          </div>
          <!-- Tall swatches -->
          <div style="display:flex;gap:8px;flex:1;min-height:140px;padding:4px 0 20px">
            <div class="prs-swatch" style="background:#E8E3DC;height:auto;" data-hex="#E8E3DC"></div>
            <div class="prs-swatch" style="background:#C8BFB4;height:auto;" data-hex="#C8BFB4"></div>
            <div class="prs-swatch" style="background:#8E8278;height:auto;" data-hex="#8E8278"></div>
            <div class="prs-swatch" style="background:#3D3530;height:auto;" data-hex="#3D3530"></div>
            <div class="prs-swatch" style="background:#141210;height:auto;" data-hex="#141210"></div>
          </div>
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">5-token color system</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ══ CARD 2: Ideate & Wireframe ══ -->
    <div class="prs">
      <div class="prs-inner">
        <!-- LEFT: Text -->
        <div class="prs-text">
          <div>
            <div class="prs-badge"><span class="prs-badge-num">02</span>Ideation</div>
            <div class="prs-t">Ideate &amp; Wireframe</div>
            <div class="prs-b">Menghasilkan banyak ide, sketsa wireframe cepat, dan memilih solusi terbaik melalui iterasi yang terstruktur sebelum masuk visual.</div>
          </div>
          <div class="prs-tags">
            <span class="prs-tag">Crazy 8s</span>
            <span class="prs-tag">Info Architecture</span>
            <span class="prs-tag">Lo-fi Wireframe</span>
          </div>
        </div>
        <!-- RIGHT: Visual — large wireframe mockup -->
        <div class="prs-visual">
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">Lo-fi Wireframe</span>
          </div>
          <div class="prs-wireframe" style="flex:1;margin:8px 0">
            <!-- Nav bar -->
            <div style="display:flex;gap:6px;align-items:center;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid #F0F0EE">
              <div style="width:16px;height:16px;border-radius:4px;background:#E0E0DC"></div>
              <div class="prs-wf-bar" style="width:35%;margin-bottom:0;height:6px"></div>
              <div style="flex:1"></div>
              <div class="prs-wf-bar" style="width:16%;margin-bottom:0;height:6px"></div>
              <div class="prs-wf-bar" style="width:16%;margin-bottom:0;height:6px"></div>
            </div>
            <!-- Hero block -->
            <div class="prs-wf-bar accent" style="height:10px;width:55%;margin-bottom:8px"></div>
            <div class="prs-wf-bar dark" style="height:6px;width:80%;margin-bottom:4px"></div>
            <div class="prs-wf-bar" style="height:6px;width:65%;margin-bottom:14px"></div>
            <!-- Content rows -->
            <div class="prs-wf-row">
              <div class="prs-wf-dot on"></div>
              <div class="prs-wf-rect filled"></div>
              <div class="prs-wf-rect" style="flex:.6"></div>
            </div>
            <div class="prs-wf-row">
              <div class="prs-wf-dot"></div>
              <div class="prs-wf-rect" style="flex:.7"></div>
              <div class="prs-wf-rect filled"></div>
            </div>
            <div class="prs-wf-row">
              <div class="prs-wf-dot on"></div>
              <div class="prs-wf-rect filled"></div>
              <div class="prs-wf-rect" style="flex:.5"></div>
            </div>
            <div class="prs-wf-btn">CTA Button</div>
          </div>
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">Lo-fi → Hi-fi iteration</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ══ CARD 3: Design & Prototype ══ -->
    <div class="prs">
      <div class="prs-inner">
        <!-- LEFT: Text -->
        <div class="prs-text">
          <div>
            <div class="prs-badge"><span class="prs-badge-num">03</span>Design</div>
            <div class="prs-t">Design &amp; Prototype</div>
            <div class="prs-b">Membangun high-fidelity design di Figma dengan design system konsisten, lalu prototype interaktif untuk user testing.</div>
          </div>
          <div class="prs-tags">
            <span class="prs-tag">Figma</span>
            <span class="prs-tag">Design Tokens</span>
            <span class="prs-tag">Auto Layout</span>
            <span class="prs-tag">Interactive Proto</span>
          </div>
        </div>
        <!-- RIGHT: Visual — component showcase -->
        <div class="prs-visual">
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">Component Library</span>
          </div>
          <div class="prs-components" style="margin:8px 0">
            <!-- Button row -->
            <div class="prs-comp-row">
              <div class="prs-comp-btn-primary">Primary</div>
              <div class="prs-comp-btn-secondary">Secondary</div>
            </div>
            <!-- Input field -->
            <div class="prs-comp-input">placeholder text...</div>
            <!-- Color swatches row -->
            <div class="prs-comp-row">
              <div class="prs-comp-palette-row">
                <div class="prs-comp-swatch" style="background:#111"></div>
                <div class="prs-comp-swatch" style="background:#555"></div>
                <div class="prs-comp-swatch" style="background:#AAAAAA"></div>
                <div class="prs-comp-swatch" style="background:#E8E8E8;border:1px solid #DDD"></div>
              </div>
              <div style="flex:1;margin-left:10px">
                <div style="font-family:var(--mono);font-size:.44rem;letter-spacing:.1em;text-transform:uppercase;color:#CCC">Design System</div>
                <div style="font-family:var(--mono);font-size:.44rem;letter-spacing:.1em;color:#AAA;margin-top:2px">4-token palette</div>
              </div>
            </div>
          </div>
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">Design → Handoff</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ══ CARD 4: Test & Deliver ══ -->
    <div class="prs">
      <div class="prs-inner">
        <!-- LEFT: Text -->
        <div class="prs-text">
          <div>
            <div class="prs-badge"><span class="prs-badge-num">04</span>Deliver</div>
            <div class="prs-t">Test &amp; Deliver</div>
            <div class="prs-b">User testing, pengumpulan feedback, revisi menyeluruh, dan penyerahan deliverable yang sempurna sesuai brief klien.</div>
          </div>
          <div class="prs-tags">
            <span class="prs-tag">Usability Test</span>
            <span class="prs-tag">Feedback Loop</span>
            <span class="prs-tag">Handoff Pack</span>
          </div>
        </div>
        <!-- RIGHT: Visual — deliver widget grid -->
        <div class="prs-visual" style="padding:20px 16px">
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">Project Metrics</span>
          </div>
          <div class="prs-deliver-grid" style="flex:1;margin:10px 0">
            <div class="prs-dw">
              <div class="prs-dw-label">Iterations</div>
              <div class="prs-dw-val">12×</div>
              <div class="prs-dw-sub">avg per project</div>
            </div>
            <div class="prs-dw">
              <div class="prs-dw-label">Satisfaction</div>
              <div class="prs-dw-val">100%</div>
              <div class="prs-dw-sub">client rating</div>
            </div>
            <div class="prs-dw full">
              <div class="prs-dw-label" style="margin-bottom:10px">Deliverable Checklist</div>
              <div class="prs-check-row"><div class="prs-check-box"></div><span class="prs-check-txt">Design Files (Figma)</span></div>
              <div class="prs-check-row"><div class="prs-check-box"></div><span class="prs-check-txt">Interactive Prototype</span></div>
              <div class="prs-check-row"><div class="prs-check-box"></div><span class="prs-check-txt">Handoff Specs + Assets</span></div>
            </div>
          </div>
          <div class="prs-leader">
            <div class="prs-leader-dot"></div>
            <div class="prs-leader-line"></div>
            <span class="prs-leader-txt">Ready to ship ✦</span>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /pr-casestudy -->
</section>

<!-- ════════════════════
     CONTACT
════════════════════ -->
<section id="contact">
  <div class="ct-bg">LET'S TALK</div>
  <div class="ct-orb"></div>
  <div class="ct-grid">
    <div>
      <div class="stag af">06 — Contact</div>
      <h2 class="ct-head">
        <span class="rbox bl"><span class="rin">Mari Buat</span></span>
        <span class="rbox bl"><span class="rin"><em>Sesuatu</em></span></span>
        <span class="rbox bl"><span class="rin">yang Luar Biasa.</span></span>
      </h2>
      <p class="ct-sub au">Punya proyek menarik? Ingin berkolaborasi? Atau sekadar ingin ngobrol tentang desain? Aku selalu siap!</p>
      <a href="mailto:avniela@smkn3jember.sch.id" class="ct-email au">avniela@smkn3jember.sch.id</a>
      <div class="ct-socs au">
        <!-- Instagram -->
        <a href="#" class="socb" title="Instagram">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/>
          </svg>
        </a>
        <!-- LinkedIn -->
        <a href="#" class="socb" title="LinkedIn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>
          </svg>
        </a>
        <!-- Behance -->
        <a href="#" class="socb" title="Behance">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M3 7h6a3 3 0 010 6H3V7z"/><path d="M3 13h7a3.5 3.5 0 010 7H3v-7z"/><line x1="15" y1="7" x2="21" y2="7"/><path d="M21 12c0-2.76-1.34-5-3-5s-3 2.24-3 5h6z"/>
          </svg>
        </a>
        <!-- GitHub -->
        <a href="#" class="socb" title="GitHub">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M12 2C6.48 2 2 6.48 2 12c0 4.42 2.87 8.17 6.84 9.49.5.09.68-.22.68-.48v-1.69c-2.78.6-3.37-1.34-3.37-1.34-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.09-.65.35-1.08.63-1.33-2.22-.25-4.55-1.11-4.55-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.64 0 0 .84-.27 2.75 1.02A9.56 9.56 0 0112 7c.85 0 1.71.11 2.51.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.37.2 2.39.1 2.64.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.69-4.57 4.93.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10.01 10.01 0 0022 12c0-5.52-4.48-10-10-10z"/>
          </svg>
        </a>
      </div>
    </div>

    <!-- Form -->
    <form class="cform" onsubmit="handleForm(event)">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="fg">
          <label class="flbl" for="fn">Nama Kamu</label>
          <input class="fi" type="text" id="fn" placeholder="Siapa namamu?" required/>
        </div>
        <div class="fg">
          <label class="flbl" for="fe">Email</label>
          <input class="fi" type="email" id="fe" placeholder="email@kamu.com" required/>
        </div>
      </div>
      <div class="fg">
        <label class="flbl" for="fp">Jenis Proyek</label>
        <input class="fi" type="text" id="fp" placeholder="UI/UX, Branding, Frontend..."/>
      </div>
      <div class="fg">
        <label class="flbl" for="fm">Pesan</label>
        <textarea class="fta" id="fm" placeholder="Ceritakan proyek atau ideamu..." required></textarea>
      </div>
      <button type="submit" class="fbtn">
        <span>Kirim Pesan</span>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2 14L14 2M14 2H5M14 2V11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
      <div id="fsuccess">✓ Pesan terkirim! Aku akan menghubungimu segera.</div>
    </form>
  </div>
</section>

<footer>
  <div class="flogo">Avn<em>·</em>iela</div>
  <div class="fcopy">© 2025 Avniela · Designed &amp; Built with ♥ in Jember</div>
  <div class="fright">SMKN 3 Jember · <span>Software Engineering</span></div>
</footer>

<!-- ════════════════════════════════════════
     JAVASCRIPT
════════════════════════════════════════ -->
<script>
/* ── Safety net ── */
if(typeof gsap==='undefined'){
  document.getElementById('loader').style.display='none';
  document.body.style.overflow='';
  document.querySelectorAll('.au,.al,.ar,.af,.asc').forEach(e=>{e.style.opacity=1;e.style.transform='none'});
  document.querySelectorAll('.rin').forEach(e=>{e.style.transform='none'});
  throw new Error('GSAP not loaded');
}
gsap.registerPlugin(ScrollTrigger);

/* ════ CURSOR ════ */
const cdot=document.getElementById('cdot');
const cring=document.getElementById('cring');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{
  mx=e.clientX; my=e.clientY;
  gsap.to(cdot,{x:mx,y:my,duration:.08,ease:'none'});
});
(function lr(){rx+=(mx-rx)*.1;ry+=(my-ry)*.1;gsap.set(cring,{x:rx,y:ry});requestAnimationFrame(lr);})();
document.querySelectorAll('a,button,.skc,.wc,.prs,.a-tag,.socb,.hero-card,.btn-primary,.btn-secondary').forEach(el=>{
  el.addEventListener('mouseenter',()=>document.body.classList.add('chov'));
  el.addEventListener('mouseleave',()=>document.body.classList.remove('chov'));
});

/* ════ NAV ════ */
const nav=document.getElementById('nav');
window.addEventListener('scroll',()=>nav.classList.toggle('sc',window.scrollY>80),{passive:true});

/* ════ HAMBURGER ════ */
const hamb=document.getElementById('hamb');
const mmenu=document.getElementById('mmenu');
let mop=false;
hamb.addEventListener('click',()=>{
  mop=!mop; hamb.classList.toggle('op',mop);
  mmenu.classList.toggle('op',mop);
  document.body.style.overflow=mop?'hidden':'';
});
function closeMob(){mop=false;hamb.classList.remove('op');mmenu.classList.remove('op');document.body.style.overflow='';}

/* ════ SMOOTH SCROLL ════ */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{
    const t=document.querySelector(a.getAttribute('href'));
    if(!t)return; e.preventDefault();
    const y=t.getBoundingClientRect().top+window.scrollY-72;
    window.scrollTo({top:y,behavior:'smooth'});
    if(mop)closeMob();
  });
});

/* ════ LOADER — Cinematic Split Screen ════ */
document.body.style.overflow='hidden';
const ldwTop = document.getElementById('ldw-top');
const ldwBot = document.getElementById('ldw-bot');
const ldb    = document.getElementById('ldb');
const ldp    = document.getElementById('ldp');

let pct = 0;
const pctInt = setInterval(()=>{
  pct = Math.min(pct + Math.random()*4 + 1.2, 99);
  const p = Math.floor(pct);
  if(ldp) ldp.textContent = String(p).padStart(3,'0');
  if(ldb) ldb.style.width = p + '%';
  if(pct >= 99) clearInterval(pctInt);
}, 100);

const ldTL = gsap.timeline({ onComplete: startSite });
ldTL
  // Reveal the two name halves simultaneously
  .to(ldwTop, { y:'0%', duration:1.1, ease:'expo.out', delay:.3 })
  .to(ldwBot, { y:'0%', duration:1.1, ease:'expo.out' }, '<')
  // Fill progress bar to 100%
  .to(ldb,    { width:'100%', duration:1.6, ease:'expo.out' }, '-=.7')
  .call(()=>{ clearInterval(pctInt); if(ldp) ldp.textContent='100'; })
  // Pause a beat, then split the panels away
  .to('.ld-panel-top', { yPercent:-100, duration:.85, ease:'expo.inOut', delay:.5 })
  .to('.ld-panel-bot', { yPercent:100,  duration:.85, ease:'expo.inOut' }, '<')
  .to('.ld-progress-wrap,.ld-pct-wrap,.ld-corner', { opacity:0, duration:.3 }, '<')
  .set('#loader', { display:'none' });

/* ════ MAIN SITE ════ */
function startSite(){
  document.body.style.overflow='';

  /* Hero name letter reveal */
  gsap.to([document.getElementById('n1'),document.getElementById('n2')],{
    y:'0%',duration:1.3,stagger:.12,ease:'expo.out',delay:.05
  });
  gsap.to('#he',  {opacity:1,duration:1,delay:.4,ease:'power3.out'});
  gsap.to('#hr',  {opacity:1,duration:1,delay:.6,ease:'power3.out'});
  gsap.to('#hd',  {opacity:1,y:0,duration:1,delay:.65,ease:'power3.out'});
  gsap.to('#hcats',{opacity:1,y:0,duration:1,delay:.75,ease:'power3.out'});
  gsap.to('#hctas',{opacity:1,y:0,duration:1,delay:.85,ease:'power3.out'});
  gsap.from('#nav',{y:-28,opacity:0,duration:.8,delay:.3,ease:'power3.out'});

  /* Avatar card and stats animate in */
  gsap.to(['#hav','#hc1'],{
    opacity:1, y:0, duration:1, stagger:.15, delay:.9, ease:'power3.out',
  });

  /* Counter animation on stat chips */
  setTimeout(()=>{
    animateCounters('#hc1 .hc-num');
  }, 1200);

  /* Scroll reveals */
  function sr(sel,vars){
    document.querySelectorAll(sel).forEach(el=>{
      if(el.closest('#hero'))return;
      gsap.to(el,{...vars,scrollTrigger:{trigger:el,start:'top 88%',toggleActions:'play none none none'}});
    });
  }
  sr('.af', {opacity:1,duration:1,ease:'power3.out'});
  sr('.au', {opacity:1,y:0,duration:1,ease:'power3.out'});
  sr('.al', {opacity:1,x:0,duration:1.1,ease:'expo.out'});
  sr('.ar', {opacity:1,x:0,duration:1.1,ease:'expo.out'});

  /* Section .rin reveals */
  document.querySelectorAll('section:not(#hero) .rin').forEach(el=>{
    gsap.to(el,{y:'0%',duration:1.15,ease:'expo.out',
      scrollTrigger:{trigger:el,start:'top 90%',toggleActions:'play none none none'}
    });
  });

  /* Skill rows stagger */
  gsap.from('.sk-row',{opacity:0,x:-24,stagger:.06,duration:.8,ease:'power3.out',
    scrollTrigger:{trigger:'.sk-disciplines',start:'top 85%'}
  });
  gsap.from('.sk-chip',{opacity:0,y:12,scale:.92,stagger:.04,duration:.6,ease:'power2.out',
    scrollTrigger:{trigger:'.sk-tools-cell',start:'top 85%'}
  });
  gsap.from('.sk-stat',{opacity:0,y:20,stagger:.1,duration:.7,ease:'power3.out',
    scrollTrigger:{trigger:'.sk-stats-cell',start:'top 88%'}
  });
  gsap.from('.wc',{opacity:0,y:44,stagger:.09,duration:1,ease:'power3.out',
    scrollTrigger:{trigger:'.wk-grid',start:'top 85%'}
  });
  gsap.from('.prs',{opacity:0,y:28,stagger:.1,duration:.9,ease:'power3.out',
    scrollTrigger:{trigger:'.pr-casestudy',start:'top 85%'}
  });

  /* Parallax on about image */
  gsap.to('.ab-img-cell img',{yPercent:-8,ease:'none',
    scrollTrigger:{trigger:'#about',start:'top bottom',end:'bottom top',scrub:1}
  });

  /* Counter animations on scroll for skills stats */
  ScrollTrigger.create({
    trigger:'.sk-stats-cell', start:'top 88%', once:true,
    onEnter:()=>{
      document.querySelectorAll('.count-num').forEach(el=>animateCounter(el));
    }
  });

  /* About stat counter */
  ScrollTrigger.create({
    trigger:'#about', start:'top 80%', once:true,
    onEnter:()=>animateCounter(document.querySelector('.ab-stat-big'))
  });
}

/* ════ COUNTER ANIMATION ════ */
function animateCounter(el){
  if(!el)return;
  const target=parseInt(el.dataset.count)||0;
  el.textContent='0'; // reset before animating
  const duration=1600;
  const start=performance.now();
  const update=now=>{
    const p=Math.min((now-start)/duration,1);
    const ease=1-(1-p)*(1-p)*(1-p);
    el.textContent=Math.round(ease*target);
    if(p<1)requestAnimationFrame(update);
  };
  requestAnimationFrame(update);
}
function animateCounters(sel){
  document.querySelectorAll(sel).forEach(el=>animateCounter(el));
}

/* ════ TYPEWRITER EFFECT ════ */
const twEl=document.getElementById('tw-role');
if(twEl){
  const words=['Visual Analyst','QA Engineer','Brand Designer','Problem Solver'];
  let wi=0,ci=0,deleting=false;
  const cursor=document.createElement('span');
  cursor.className='typewriter-cursor';
  twEl.parentNode.insertBefore(cursor,twEl.nextSibling);

  function typeIt(){
    const w=words[wi];
    twEl.textContent=deleting?w.slice(0,ci--):w.slice(0,ci++);
    if(!deleting&&ci>w.length){deleting=true;setTimeout(typeIt,1500);return;}
    if(deleting&&ci<0){deleting=false;wi=(wi+1)%words.length;ci=0;}
    setTimeout(typeIt,deleting?65:110);
  }
  setTimeout(typeIt,2000);
}

/* ════ TILT EFFECT ON SKILL CARDS ════ */
document.querySelectorAll('[data-tilt]').forEach(card=>{
  card.addEventListener('mousemove',e=>{
    const r=card.getBoundingClientRect();
    const x=((e.clientX-r.left)/r.width-.5)*2;
    const y=((e.clientY-r.top)/r.height-.5)*2;
    gsap.to(card,{
      rotateX:-y*6, rotateY:x*6, scale:1.02,
      duration:.5, ease:'power2.out',
      transformPerspective:600
    });
  });
  card.addEventListener('mouseleave',()=>{
    gsap.to(card,{rotateX:0,rotateY:0,scale:1,duration:.7,ease:'elastic.out(1,.5)',transformPerspective:600});
  });
});

/* ════ MAGNETIC BUTTONS ════ */
document.querySelectorAll('.btn-primary,.btn-secondary,.ncta,.fbtn').forEach(btn=>{
  btn.addEventListener('mousemove',e=>{
    const r=btn.getBoundingClientRect();
    const x=(e.clientX-r.left-r.width/2)*.35;
    const y=(e.clientY-r.top-r.height/2)*.35;
    gsap.to(btn,{x,y,duration:.5,ease:'power2.out'});
  });
  btn.addEventListener('mouseleave',()=>{
    gsap.to(btn,{x:0,y:0,duration:.8,ease:'elastic.out(1,.5)'});
  });
});

/* ════ FORM ════ */
function handleForm(e){
  e.preventDefault();
  const btn=e.target.querySelector('.fbtn');
  const suc=document.getElementById('fsuccess');
  const span=btn.querySelector('span');
  span.textContent='Mengirim...';
  btn.style.pointerEvents='none';
  setTimeout(()=>{
    span.textContent='Terkirim ✓';
    btn.style.background='var(--sage)';
    suc.style.display='block';
    e.target.reset();
    setTimeout(()=>{
      span.textContent='Kirim Pesan';
      btn.style.background=''; btn.style.pointerEvents='';
      suc.style.display='none';
    },3500);
  },1400);
}
</script>
</body>
</html>