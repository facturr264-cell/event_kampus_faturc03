<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NeuraCampus | Berita & Event Kampus</title>
  <meta name="description" content="Portal berita dan event kampus seputar pemrograman dan kecerdasan buatan.">
 
  <!-- Bootstrap 5 (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
 
  <style>
    :root {
      --bg: #090d24;
      --surface: #121842;
      --line: rgba(130, 150, 255, .22);
      --cyan: #3ee6ff;
      --violet: #9a7bff;
      --amber: #ffbe55;
      --text: #e9edff;
      --muted: #a4aed6;
      --bs-body-bg: var(--bg);
      --bs-body-color: var(--text);
      --bs-body-font-family: 'IBM Plex Sans', system-ui, sans-serif;
      --bs-secondary-color: var(--muted);
    }
    html { scroll-padding-top: 76px; }
    h1, h2, h3, h4, h5, .brand { font-family: 'Chakra Petch', system-ui, sans-serif; }
    h2 { font-size: clamp(1.7rem, 3.5vw, 2.5rem); font-weight: 700; }
    a { color: var(--cyan); }
    section { padding: 5rem 0; }
    :focus-visible { outline: 2px solid var(--amber); outline-offset: 3px; }
 
    /* Navbar */
    .navbar { background: rgba(9, 13, 36, .82); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); }
    .brand { font-weight: 700; font-size: 1.3rem; }
    .navbar-toggler { min-width: 48px; min-height: 44px; }
    .brand .ic { color: var(--cyan); width: 1.35em; height: 1.35em; }
 
    /* Ikon & gambar SVG */
    .ic { width: 1.15em; height: 1.15em; flex-shrink: 0; vertical-align: -.2em; }
    .hero-art { display: block; width: 100%; height: auto; max-width: 600px; margin: auto; }
    .hero-art .trace { stroke-dasharray: 10 6; animation: flow 1.6s linear infinite; }
    @keyframes flow { to { stroke-dashoffset: -32; } }
 
    /* Tombol */
    .btn { border-radius: 6px; font-weight: 600; padding: .6rem 1.15rem; min-height: 44px;
           display: inline-flex; align-items: center; justify-content: center; gap: .5rem; transition: transform .15s, box-shadow .2s, background-color .2s; }
    .btn:active { transform: scale(.96); }
    .btn .ic { transition: transform .2s; }
    .btn:hover .ic-go { transform: translateX(4px); }
    .btn-icon { width: 44px; height: 44px; padding: 0; }
    .to-top { position: fixed; right: 16px; bottom: 16px; z-index: 1020; }
    .to-top[hidden] { display: none; }
    .btn-neon { background: var(--cyan); color: #04111f; border: 0; }
    .btn-neon:hover, .btn-neon:focus { background: #8cf0ff; color: #04111f; box-shadow: 0 0 24px rgba(62, 230, 255, .45); }
    .btn-ghost { border: 1px solid var(--violet); color: var(--text); }
    .btn-ghost:hover, .btn-ghost.active { background: var(--violet) !important; border-color: var(--violet) !important; color: #0b0824 !important; }
 
    /* Hero */
    .hero { position: relative; min-height: 100vh; display: flex; align-items: center; padding: 7rem 0 4rem; overflow: hidden;
            background: radial-gradient(ellipse at 80% 20%, rgba(154, 123, 255, .22), transparent 55%); }
    #neural { position: absolute; inset: 0; width: 100%; height: 100%; opacity: .55; }
    .hero .container { position: relative; }
    .hero h1 { font-size: clamp(2.3rem, 6vw, 4.2rem); font-weight: 700; line-height: 1.08; }
    .hero p.lead { color: var(--muted); max-width: 34rem; }
 
    /* Terminal */
    .terminal { background: rgba(5, 8, 24, .92); border: 1px solid var(--line); border-radius: 12px;
                box-shadow: 0 30px 80px rgba(0, 0, 0, .5), 0 0 50px rgba(62, 230, 255, .12);
                font-family: 'JetBrains Mono', monospace; font-size: .85rem; }
    .terminal-bar { display: flex; gap: 7px; align-items: center; padding: .7rem 1rem; border-bottom: 1px solid var(--line); color: var(--muted); }
    .terminal-bar span { width: 11px; height: 11px; border-radius: 50%; background: var(--violet); }
    .terminal-bar span:nth-child(2) { background: var(--amber); }
    .terminal-bar span:nth-child(3) { background: var(--cyan); }
    #output { height: 270px; overflow-y: auto; padding: 1rem; white-space: pre-wrap; overflow-wrap: anywhere; }
    #output .cmd { color: var(--cyan); }
    .terminal form { display: flex; align-items: center; gap: .5rem; padding: .75rem 1rem; border-top: 1px solid var(--line); }
    .terminal input { flex: 1; min-width: 0; background: transparent; border: 0; color: var(--text); font: inherit; font-size: 16px; }
    .quick button { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; min-height: 44px; background: transparent; color: var(--muted); border: 1px solid var(--line); border-radius: 6px; padding: .25rem .75rem; }
    .quick button:hover { color: var(--cyan); border-color: var(--cyan); }
 
    /* Berita */
    .news-card { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; overflow: hidden; height: 100%;
                 display: flex; flex-direction: column; transition: transform .25s, border-color .25s; }
    .news-card:hover, .news-card:focus-within { transform: translateY(-5px); border-color: var(--cyan); }
    .news-art { display: block; width: 100%; height: auto; aspect-ratio: 400 / 220; object-fit: cover; }
    .news-card .body { padding: 1.25rem; display: flex; flex-direction: column; flex: 1; }
    .news-card p { color: var(--muted); }
    .tag { color: var(--cyan); font-weight: 600; font-size: .85rem; }
    .form-control, .form-select { background-color: #0c1131; border-color: var(--line); }
    .form-control:focus, .form-select:focus { background-color: #0c1131; border-color: var(--cyan); box-shadow: 0 0 0 .2rem rgba(62, 230, 255, .18); }
 
    /* Event */
    #event { background: linear-gradient(180deg, #0d1231, var(--bg)); border-top: 1px solid var(--line); }
    .countdown { border: 1px solid var(--amber); border-radius: 12px; padding: 1.5rem; }
    .countdown .num { font: 700 clamp(1.6rem, 5vw, 2.4rem) 'JetBrains Mono', monospace; color: var(--amber); }
    .event-thumb { display: block; width: 100%; aspect-ratio: 400 / 220; border-radius: 8px; }
    .event-row { display: grid; grid-template-columns: 84px 130px 1fr auto; gap: 1.25rem; align-items: center; padding: 1.4rem 0; border-bottom: 1px solid var(--line); }
    .date-box { text-align: center; border-left: 3px solid var(--cyan); }
    .date-box strong { display: block; font: 700 2rem 'Chakra Petch', sans-serif; line-height: 1; }
    @media (max-width: 991.98px) {
      .navbar .btn { width: 100%; }
    }
    @media (max-width: 767.98px) {
      .event-row { grid-template-columns: 70px 1fr; }
      .event-row .date-box { grid-row: span 3; align-self: start; }
      .event-thumb, .event-row > div, .event-row .btn { grid-column: 2; }
      .event-row .date-box { grid-column: 1; }
      .event-row .btn { width: 100%; }
    }
    @media (max-width: 575.98px) {
      .btn-stack > .btn { width: 100%; }
      #filters { display: grid !important; grid-template-columns: 1fr 1fr; }
      #filters .btn:first-child { grid-column: 1 / -1; }
      .news-card .btn { align-self: stretch !important; }
      .quick button { flex: 1 1 40%; }
    }
 
    /* Newsletter + footer */
    .subscribe { background: linear-gradient(120deg, rgba(62, 230, 255, .14), rgba(154, 123, 255, .24)); border: 1px solid var(--line); border-radius: 16px; }
    footer { border-top: 1px solid var(--line); color: var(--muted); }
    .modal-content { background: var(--surface); border: 1px solid var(--line); }
 
    /* =====================================================
       12 PRINSIP ANIMASI (Johnston & Thomas, 1981)
       ===================================================== */
    /* 6. Slow in & slow out  +  9. Timing */
    :root {
      --ease-out: cubic-bezier(.05, .7, .1, 1);
      --ease-in: cubic-bezier(.3, 0, .8, .15);
      --ease-inout: cubic-bezier(.2, 0, 0, 1);
      --t-fast: 100ms; --t-mid: 250ms; --t-slow: 400ms;
    }
    .btn { transition: transform var(--t-fast) var(--ease-out), box-shadow var(--t-mid) var(--ease-out), background-color var(--t-mid); }

    /* 2. Anticipation: tombol terangkat saat hover, panah mundur dulu sebelum maju */
    .btn:hover:not(:disabled) { transform: translateY(-2px); }
    .btn:hover .ic-go { animation: antisipasi .5s var(--ease-inout) forwards; }
    @keyframes antisipasi { 30% { transform: translateX(-4px); } 100% { transform: translateX(5px); } }

    /* 1. Squash & stretch: tombol memipih saat ditekan */
    .btn:active:not(:disabled) { transform: scale(1.04, .92); }

    /* 3. Staging: latar diredupkan agar fokus ke satu hal */
    .modal-backdrop.show { opacity: .75; }
    @media (hover: hover) {
      #newsList:has(.news-card:hover) .news-card:not(:hover) { opacity: .5; }
    }

    /* 11. Solid drawing: bayangan ikut membesar saat kartu terangkat */
    .news-card { box-shadow: 0 4px 10px rgba(0, 0, 0, .25);
                 transition: transform var(--t-mid) var(--ease-out), box-shadow var(--t-mid) var(--ease-out), border-color var(--t-mid), opacity var(--t-mid); }
    .news-card:hover, .news-card:focus-within { transform: translateY(-8px); box-shadow: 0 24px 40px rgba(0, 0, 0, .55); }

    /* 4. Pose to pose: modal punya pose awal dan akhir */
    .modal.fade .modal-dialog { transform: translateY(40px) scale(.9); transition: transform var(--t-mid) var(--ease-in); }
    .modal.show .modal-dialog { transform: none; transition-timing-function: var(--ease-out); }

    /* 5. Follow through & overlapping: elemen masuk bergantian */
    @keyframes masuk { from { opacity: 0; transform: translateY(28px); } 70% { opacity: 1; transform: translateY(-5px); } }
    .hero h1, .hero .lead, .hero .btn-stack { animation: masuk .6s var(--ease-out) backwards; }
    .hero .lead { animation-delay: 80ms; }
    .hero .btn-stack { animation-delay: 160ms; }
    .play .news-card, .play .event-row { animation: masuk var(--t-slow) var(--ease-out) backwards; animation-delay: calc(var(--i) * 60ms); }

    /* 8. Secondary action: konfeti (dibuat lewat JavaScript) */
    .konfeti { position: fixed; width: 8px; height: 12px; border-radius: 2px; pointer-events: none; z-index: 2000; }
    .tiket { position: fixed; left: 0; top: 0; width: 34px; height: 34px; color: var(--amber); pointer-events: none; z-index: 2000; }

    /* 12. Appeal: maskot robot melambai */
    .maskot { width: 110px; height: 110px; }
    .maskot .tangan { transform-box: fill-box; transform-origin: 0 100%; animation: lambai 1.4s var(--ease-inout) infinite; }
    @keyframes lambai { 0%, 100% { transform: rotate(0); } 50% { transform: rotate(-30deg); } }

    /* ===== Bagian demo 12 prinsip ===== */
    .prinsip-card { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; height: 100%; padding: 1rem; }
    .prinsip-card p { color: var(--muted); font-size: .92rem; }
    .panggung { position: relative; height: 130px; margin-bottom: 1rem; border-radius: 8px; background: #0c1131; overflow: hidden; }
    .panggung i { position: absolute; display: block; }
    .bola { width: 30px; height: 30px; border-radius: 50%; background: var(--cyan); left: calc(50% - 15px); bottom: 16px; }
    .kotak { width: 34px; height: 34px; border-radius: 8px; background: var(--violet); }
    .lantai { left: 12%; right: 12%; bottom: 14px; height: 2px; background: var(--line); }

    .d1 .bola { transform-origin: bottom; animation: d1 1.4s infinite; }
    @keyframes d1 {
      0%, 100% { transform: translateY(0) scale(1.35, .65); animation-timing-function: var(--ease-out); }
      12% { transform: translateY(-12px) scale(.85, 1.2); animation-timing-function: var(--ease-out); }
      50% { transform: translateY(-72px) scale(1); animation-timing-function: var(--ease-in); }
      88% { transform: translateY(-8px) scale(.85, 1.2); } }

    .d2 .kotak { left: calc(50% - 17px); bottom: 16px; transform-origin: bottom; animation: d2 2.4s var(--ease-inout) infinite; }
    @keyframes d2 { 0%, 15% { transform: none; } 35% { transform: scale(1.3, .7); } 55% { transform: translateY(-70px) scale(.85, 1.15); } 75%, 100% { transform: none; } }

    .d3 .kotak { top: 48px; opacity: .8; animation: d3redup 3s infinite; }
    .d3 .kotak:nth-child(1) { left: 18%; }
    .d3 .kotak:nth-child(3) { right: 18%; }
    .d3 .kotak:nth-child(2) { left: calc(50% - 17px); background: var(--amber); animation-name: d3fokus; }
    @keyframes d3redup { 30%, 70% { opacity: .15; } }
    @keyframes d3fokus { 30%, 70% { transform: scale(1.6); opacity: 1; } }

    .d4 .kotak { left: 15%; top: 70px; animation: d4 3.2s var(--ease-inout) infinite; }
    .d4 .kotak.hantu { background: none; border: 2px dashed var(--muted); animation: none; }
    .d4 .hantu:nth-child(2) { left: calc(50% - 17px); top: 20px; }
    .d4 .hantu:nth-child(3) { left: calc(85% - 34px); }
    .d4 .kotak:not(.hantu) { animation-name: d4; }
    @keyframes d4 { 0%, 10% { left: 15%; top: 70px; } 35%, 45% { left: calc(50% - 17px); top: 20px; } 70%, 85% { left: calc(85% - 34px); top: 70px; } 100% { left: 15%; top: 70px; } }

    .d5 i { left: 12%; height: 18px; border-radius: 6px; background: var(--violet); animation: d5 2.4s var(--ease-out) infinite backwards; }
    .d5 i:nth-child(1) { top: 24px; width: 45%; background: var(--cyan); }
    .d5 i:nth-child(2) { top: 56px; width: 70%; animation-delay: .12s; }
    .d5 i:nth-child(3) { top: 88px; width: 60%; animation-delay: .24s; }
    @keyframes d5 { 0% { transform: translateX(-130%); } 30% { transform: translateX(14px); } 45%, 85% { transform: none; } 100% { opacity: 0; } }

    .jalur { position: absolute; left: 12%; right: calc(12% + 30px); }
    .d6 .jalur i, .d9 .jalur i { left: 0; width: 30px; height: 30px; border-radius: 50%; background: var(--cyan); }
    .d6 .jalur, .d9 .jalur { height: 30px; }
    .jalur b { position: absolute; inset: 0 -30px 0 0; animation: geser 2s infinite alternate; }
    @keyframes geser { from { transform: translateX(0); } to { transform: translateX(calc(100% - 30px)); } }
    .d6 .jalur:nth-child(1) { top: 26px; }
    .d6 .jalur:nth-child(1) b { animation-timing-function: linear; }
    .d6 .jalur:nth-child(2) { top: 76px; }
    .d6 .jalur:nth-child(2) b { animation-timing-function: cubic-bezier(.75, 0, .25, 1); }
    .d6 .jalur:nth-child(2) i { background: var(--amber); }

    .d7 .jalur { bottom: 14px; height: 30px; }
    .d7 .jalur b { animation: geser 1.6s linear infinite alternate; }
    .d7 .jalur i { left: 0; width: 30px; height: 30px; border-radius: 50%; background: var(--amber); animation: lengkung .8s cubic-bezier(.3, .6, .6, 1) infinite alternate; }
    @keyframes lengkung { to { transform: translateY(-75px); } }

    .d8 .kotak { left: calc(50% - 40px); top: 46px; width: 80px; animation: d8tekan 2.4s infinite; }
    .d8 i.percik { left: calc(50% - 4px); top: 59px; width: 8px; height: 8px; background: var(--amber); opacity: 0; animation: d8 2.4s var(--ease-out) infinite; }
    @keyframes d8tekan { 20% { transform: scale(.85); } 32% { transform: scale(1.1); } 45% { transform: none; } }
    @keyframes d8 { 0%, 24% { opacity: 0; transform: none; } 26% { opacity: 1; } 65%, 100% { opacity: 0; transform: translate(var(--x), var(--y)) rotate(220deg); } }

    .d9 .jalur b { animation-timing-function: var(--ease-inout); }
    .d9 .jalur:nth-child(1) { top: 12px; }
    .d9 .jalur:nth-child(2) { top: 50px; }
    .d9 .jalur:nth-child(3) { top: 88px; }
    .d9 .jalur:nth-child(1) b { animation-duration: .6s; }
    .d9 .jalur:nth-child(2) b { animation-duration: 1.4s; }
    .d9 .jalur:nth-child(3) b { animation-duration: 2.8s; }

    .d10 .kotak { left: calc(50% - 60px); width: 120px; top: 48px; background: transparent; border: 2px solid var(--cyan); animation: d10 2.4s infinite; }
    @keyframes d10 { 0%, 40%, 100% { transform: none; border-color: var(--cyan); }
      45%, 55%, 65% { transform: translateX(-22px) rotate(-4deg); border-color: #ff5d73; }
      50%, 60%, 70% { transform: translateX(22px) rotate(4deg); border-color: #ff5d73; } }

    .d11 .kotak { left: calc(50% - 35px); width: 70px; height: 50px; bottom: 34px; animation: d11 2.4s var(--ease-inout) infinite alternate; }
    .d11 i.bayang { left: calc(50% - 35px); width: 70px; height: 12px; bottom: 12px; border-radius: 50%; background: #000; filter: blur(3px); animation: d11b 2.4s var(--ease-inout) infinite alternate; }
    @keyframes d11 { to { transform: translateY(-42px) scale(1.12); } }
    @keyframes d11b { from { opacity: .9; } to { opacity: .35; transform: scale(1.4); } }

    .d12 { display: grid; place-items: center; }

    /* Tombol jeda (WCAG 2.2.2) */
    html.jeda *, html.jeda *::before { animation-play-state: paused !important; }

    @media (prefers-reduced-motion: reduce) {
      * { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
    }
  </style>
</head>
<body>
 
  <!-- ===== SPRITE SVG: ikon (i-...) dan gambar (art-...) ===== -->
  <svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" class="position-absolute" aria-hidden="true">
    <symbol id="i-chip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="6" width="12" height="12" rx="2"/><rect x="10" y="10" width="4" height="4"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></symbol>
    <symbol id="i-news" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16M14 6l6 6-6 6"/></symbol>
    <symbol id="i-up" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V4M6 10l6-6 6 6"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l4 2"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.800 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 3 3 10.500l7 3 3 7z M10 13.500 21 3"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m4 12 5 5L20 6"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 7 9-7"/></symbol>
    <symbol id="i-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-8 8H4l2-3a8 8 0 1 1 15-5z"/></symbol>
    <symbol id="i-code" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></symbol>
    <symbol id="i-grid" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol>
    <symbol id="i-flask" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6M10 3v6L4.500 19a1.500 1.500 0 0 0 1.300 2h12.400a1.500 1.500 0 0 0 1.300-2L14 9V3M7.500 15h9"/></symbol>
    <symbol id="i-trophy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4a4 4 0 0 0 4 5M16 6h4a4 4 0 0 1-4 5M12 14v4M8 21h8M10 18h4v3h-4z"/></symbol>
    <symbol id="i-book" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6c-2-2-6-2-9-1v14c3-1 7-1 9 1 2-2 6-2 9-1V5c-3-1-7-1-9 1zM12 6v14"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.500"/><path d="M3 20a6 6 0 0 1 12 0M16 5a3.500 3.500 0 0 1 0 6.500M18 14.500a6 6 0 0 1 3 5.500"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></symbol>
    <symbol id="i-help" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.500 9.500a2.500 2.500 0 1 1 3.500 2.300c-.7.4-1 .9-1 1.700M12 17h.01"/></symbol>
    <symbol id="art-daun" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#5dffb0" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#5dffb0" fill-opacity=".12"/><g fill="none" stroke="#5dffb0" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M135 170C120 80 200 40 285 45C290 135 220 190 135 170ZM120 190 245 85M165 152l-3-43M195 127l45 2"/><rect x="188" y="70" width="62" height="48" stroke="#ffbe55" stroke-dasharray="10 8"/></g></symbol>
    <symbol id="art-piala" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#ffbe55" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#ffbe55" fill-opacity=".12"/><g fill="none" stroke="#ffbe55" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M160 50h80v50a40 40 0 0 1-80 0zM160 65h-30a32 32 0 0 0 36 40M240 65h30a32 32 0 0 1-36 40M200 140v30M165 185h70M178 170h44"/><circle cx="90" cy="60" r="7" fill="#3ee6ff" stroke="none"/><circle cx="310" cy="50" r="7" fill="#3ee6ff" stroke="none"/><circle cx="320" cy="150" r="7" fill="#3ee6ff" stroke="none"/><circle cx="80" cy="160" r="7" fill="#3ee6ff" stroke="none"/></g></symbol>
    <symbol id="art-lab" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#9a7bff" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#9a7bff" fill-opacity=".12"/><g fill="none" stroke="#9a7bff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><rect x="95" y="45" width="210" height="120" rx="8"/><path d="M70 185h260M180 165v20M220 165v20"/><path stroke="#3ee6ff" d="m140 85-25 20 25 20M260 85l25 20-25 20M215 75l-30 60"/></g></symbol>
    <symbol id="art-git" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#5dffb0" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#5dffb0" fill-opacity=".12"/><g fill="none" stroke="#5dffb0" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M80 150h240M130 150c35 0 30-80 70-80h50c40 0 30 80 70 80"/><circle cx="80" cy="150" r="7" fill="#3ee6ff" stroke="none"/><circle cx="130" cy="150" r="7" fill="#3ee6ff" stroke="none"/><circle cx="200" cy="70" r="7" fill="#3ee6ff" stroke="none"/><circle cx="250" cy="70" r="7" fill="#3ee6ff" stroke="none"/><circle cx="320" cy="150" r="7" fill="#3ee6ff" stroke="none"/><circle cx="220" cy="150" r="7" fill="#3ee6ff" stroke="none"/></g></symbol>
    <symbol id="art-chat" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#3ee6ff" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#3ee6ff" fill-opacity=".12"/><g fill="none" stroke="#3ee6ff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><rect x="75" y="40" width="170" height="85" rx="18"/><path d="M105 125v25l30-25M105 70h110M105 95h70"/><rect x="185" y="115" width="145" height="65" rx="18" stroke="#9a7bff"/><circle cx="225" cy="148" r="7" fill="#9a7bff" stroke="none"/><circle cx="258" cy="148" r="7" fill="#9a7bff" stroke="none"/><circle cx="291" cy="148" r="7" fill="#9a7bff" stroke="none"/></g></symbol>
    <symbol id="art-etika" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#9a7bff" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#9a7bff" fill-opacity=".12"/><g fill="none" stroke="#9a7bff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M200 45v135M155 185h90M115 70h170M115 70l-35 60h70zM285 70l-35 60h70z"/><path stroke="#ffbe55" d="M80 130a35 20 0 0 0 70 0M250 130a35 20 0 0 0 70 0"/><circle cx="200" cy="45" r="7" fill="#3ee6ff" stroke="none"/></g></symbol>
    <symbol id="art-workshop" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#3ee6ff" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#3ee6ff" fill-opacity=".12"/><g fill="none" stroke="#3ee6ff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><rect x="80" y="40" width="240" height="140" rx="10"/><path d="M80 72h240M110 100h60M130 125h110M130 150h75"/><circle cx="103" cy="56" r="7" fill="#ffbe55" stroke="none"/><circle cx="125" cy="56" r="7" fill="#ffbe55" stroke="none"/><circle cx="147" cy="56" r="7" fill="#ffbe55" stroke="none"/></g></symbol>
    <symbol id="art-seminar" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#ffbe55" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#ffbe55" fill-opacity=".12"/><g fill="none" stroke="#ffbe55" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><rect x="170" y="35" width="60" height="95" rx="30"/><path d="M145 100a55 55 0 0 0 110 0M200 155v30M165 190h70"/><path stroke="#3ee6ff" d="M110 70q-20 30 0 60M290 70q20 30 0 60M80 55q-35 45 0 90M320 55q35 45 0 90"/></g></symbol>
    <symbol id="art-hackathon" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#9a7bff" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#9a7bff" fill-opacity=".12"/><g fill="none" stroke="#9a7bff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><rect x="100" y="55" width="200" height="110" rx="8"/><path d="M65 185h270l-30-20H95z"/><path stroke="#ffbe55" d="m210 70-35 45h30l-15 38 40-50h-30z"/></g></symbol>
    <symbol id="art-web" viewBox="0 0 400 220"><rect width="400" height="220" fill="#0c1233"/><g stroke="#5dffb0" stroke-opacity=".1"><path d="M40 0V220"/><path d="M80 0V220"/><path d="M120 0V220"/><path d="M160 0V220"/><path d="M200 0V220"/><path d="M240 0V220"/><path d="M280 0V220"/><path d="M320 0V220"/><path d="M360 0V220"/><path d="M0 40H400"/><path d="M0 80H400"/><path d="M0 120H400"/><path d="M0 160H400"/><path d="M0 200H400"/></g><circle cx="200" cy="110" r="95" fill="#5dffb0" fill-opacity=".12"/><g fill="none" stroke="#5dffb0" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><rect x="70" y="35" width="260" height="150" rx="10"/><path d="M70 65h260"/><rect x="90" y="85" width="105" height="80" stroke="#3ee6ff"/><path d="M215 95h90M215 120h90M215 145h55"/><rect x="275" y="150" width="60" height="55" rx="8" fill="#0c1233" stroke="#9a7bff"/></g></symbol>
  </svg>
 
  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand brand" href="#beranda"><svg class="ic" aria-hidden="true"><use href="#i-chip"/></svg> NeuraCampus</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto me-lg-3">
          <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#asisten">Asisten</a></li>
          <li class="nav-item"><a class="nav-link" href="#berita">Berita</a></li>
          <li class="nav-item"><a class="nav-link" href="#event">Event</a></li>
          <li class="nav-item"><a class="nav-link" href="#prinsip">Animasi</a></li>
          <li class="nav-item"><a class="nav-link" href="#langganan">Langganan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route ('dashboard.index')}}"target="_blank">SB Admin</a></li>
        </ul>
        <a class="btn btn-neon btn-sm my-2 my-lg-0" href="#event"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg>Lihat jadwal</a>
      </div>
    </div>
  </nav>
 
  <main>
    <!-- ===== HERO ===== -->
    <header class="hero" id="beranda">
      <canvas id="neural" aria-hidden="true"></canvas>
      <div class="container">
        <div class="row align-items-center gx-lg-5 gy-5">
          <div class="col-lg-6">
            <h1>Kabar kampus untuk generasi pembangun AI</h1>
            <p class="lead my-4">Ikuti berita riset, lomba pemrograman, dan workshop kecerdasan buatan. Daftar event langsung dari satu halaman.</p>
            <div class="d-flex flex-wrap gap-3 btn-stack">
              <a href="#event" class="btn btn-neon btn-lg"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg>Daftar event<svg class="ic ic-go" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              <a href="#berita" class="btn btn-ghost btn-lg"><svg class="ic" aria-hidden="true"><use href="#i-news"/></svg>Baca berita</a>
            </div>
          </div>
          <div class="col-lg-6">
            <svg class="hero-art" viewBox="0 0 600 400" role="img" aria-label="Ilustrasi chip kecerdasan buatan dengan jalur sirkuit"><circle cx="300" cy="200" r="160" fill="#9a7bff" fill-opacity=".14"/><g class="trace" fill="none" stroke="#3ee6ff" stroke-width="3"><path d="M250 130V70L200 30"/><path d="M300 130V60L300 20"/><path d="M350 130V70L400 30"/><path d="M250 270V330L200 370"/><path d="M300 270V340L300 380"/><path d="M350 270V330L400 370"/><path d="M230 150H150L100 100"/><path d="M230 200H130L60 200"/><path d="M230 250H150L100 300"/><path d="M370 150H450L500 100"/><path d="M370 200H470L540 200"/><path d="M370 250H450L500 300"/></g><circle cx="200" cy="30" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="300" cy="20" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="400" cy="30" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="200" cy="370" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="300" cy="380" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="400" cy="370" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="100" cy="100" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="60" cy="200" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="100" cy="300" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="500" cy="100" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="540" cy="200" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><circle cx="500" cy="300" r="8" fill="#090d24" stroke="#3ee6ff" stroke-width="3"/><rect x="220" y="120" width="160" height="160" rx="22" fill="#121842" stroke="#9a7bff" stroke-width="5"/><rect x="244" y="144" width="112" height="112" rx="12" fill="#090d24" stroke="#3ee6ff" stroke-width="2"/><text x="300" y="222" text-anchor="middle" font-family="Chakra Petch, sans-serif" font-size="64" font-weight="700" fill="#3ee6ff">AI</text><g font-family="JetBrains Mono, monospace" font-size="18" fill="#ffbe55"><text x="20" y="45">def belajar():</text><text x="430" y="365">model.fit(x, y)</text></g></svg>
          </div>
        </div>
      </div>
    </header>
 
    <!-- ===== ASISTEN ===== -->
    <section id="asisten" class="pt-4">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-lg-5">
            <h2>Tanya asisten kampus</h2>
            <p class="text-secondary">Ketik perintah atau tekan tombol untuk melihat berita dan jadwal event.</p>
          </div>
          <div class="col-lg-7">
            <div class="terminal">
              <div class="terminal-bar"><span></span><span></span><span></span><div class="ms-2">asisten_kampus.py</div></div>
              <div id="output" role="log" aria-live="polite"></div>
              <form id="termForm" autocomplete="off">
                <label for="termInput" class="cmd text-info">&gt;&gt;&gt;</label>
                <input id="termInput" placeholder="ketik: event" spellcheck="false" autocapitalize="off">
                <button class="btn btn-neon btn-icon" aria-label="Kirim perintah"><svg class="ic" aria-hidden="true"><use href="#i-send"/></svg></button>
              </form>
              <div class="quick d-flex flex-wrap gap-2 px-3 pb-3">
                <button type="button" data-cmd="berita"><svg class="ic" aria-hidden="true"><use href="#i-news"/></svg>berita</button>
                <button type="button" data-cmd="event"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg>event</button>
                <button type="button" data-cmd="bantuan"><svg class="ic" aria-hidden="true"><use href="#i-help"/></svg>bantuan</button>
                <button type="button" data-cmd="bersihkan"><svg class="ic" aria-hidden="true"><use href="#i-trash"/></svg>bersihkan</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
 
    <!-- ===== BERITA ===== -->
    <section id="berita">
      <div class="container">
        <div class="row g-3 align-items-end mb-4">
          <div class="col-lg-7">
            <h2>Berita terbaru</h2>
            <p class="text-secondary mb-0">Pilih kategori atau cari judul yang kamu mau.</p>
          </div>
          <div class="col-lg-5">
            <label for="search" class="visually-hidden">Cari berita</label>
            <input type="search" id="search" class="form-control form-control-lg" placeholder="Cari berita...">
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-4" id="filters"></div>
        <div class="row g-4" id="newsList"></div>
        <div id="emptyNews" class="text-center text-secondary py-5" hidden>
          <!-- 12. Appeal -->
          <svg class="maskot" viewBox="0 0 120 120" role="img" aria-label="Maskot robot melambai" fill="none" stroke="#3ee6ff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M55 30V16"/><circle cx="55" cy="13" r="4" fill="#ffbe55" stroke="none"/><rect x="25" y="30" width="60" height="46" rx="14"/><circle cx="43" cy="50" r="5" fill="#3ee6ff"/><circle cx="67" cy="50" r="5" fill="#3ee6ff"/><path d="M45 64q10 7 20 0M35 76v26h40V76M35 84 18 96"/><path class="tangan" stroke="#9a7bff" d="M75 86 104 62"/></svg>
          <p class="mb-0 mt-3">Belum ada berita yang cocok. Coba kata kunci lain atau pilih "Semua".</p>
        </div>
      </div>
    </section>
 
    <!-- ===== EVENT ===== -->
    <section id="event">
      <div class="container">
        <div class="row gx-lg-5 gy-5">
          <div class="col-lg-4">
            <h2>Agenda event</h2>
            <p class="text-secondary">Kuota terbatas, daftar sebelum acara dimulai.</p>
            <div class="countdown mt-4">
              <p class="mb-1 text-secondary">Event terdekat</p>
              <h3 class="h5" id="nextTitle"></h3>
              <div class="row text-center mt-3 g-1" id="timer"></div>
            </div>
          </div>
          <div class="col-lg-8" id="eventList"></div>
        </div>
      </div>
    </section>
 
    <!-- ===== 12 PRINSIP ANIMASI ===== -->
    <section id="prinsip">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
          <div>
            <h2>12 prinsip animasi</h2>
            <p class="text-secondary mb-0">Prinsip Disney (Johnston &amp; Thomas, 1981) yang diterapkan pada antarmuka.</p>
          </div>
          <button type="button" class="btn btn-ghost" id="jeda" aria-pressed="false">Jeda animasi</button>
        </div>
        <div class="row g-4" id="prinsipList"></div>
      </div>
    </section>

    <!-- ===== LANGGANAN ===== -->
    <section id="langganan">
      <div class="container">
        <div class="subscribe p-4 p-md-5">
          <div class="row align-items-center g-4">
            <div class="col-lg-6">
              <h2>Jangan ketinggalan event</h2>
              <p class="mb-0 text-secondary">Masukkan email untuk menerima ringkasan agenda mingguan.</p>
            </div>
            <div class="col-lg-6">
              <form id="newsletter" class="d-flex flex-column flex-sm-row gap-2">
                <label for="email" class="visually-hidden">Alamat email</label>
                <input type="email" id="email" class="form-control form-control-lg" placeholder="nama@email.com" required>
                <button class="btn btn-neon text-nowrap"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg>Berlangganan</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
 
  <!-- ===== FOOTER ===== -->
  <footer class="py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
      <span class="brand"><svg class="ic" aria-hidden="true"><use href="#i-chip"/></svg> NeuraCampus</span>
      <small>&copy; <span id="year"></span> NeuraCampus. Seluruh berita dan event adalah data contoh.</small>
      <div class="d-flex gap-2">
        <a class="btn btn-ghost btn-icon" href="mailto:redaksi@example.com" aria-label="Kirim email"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg></a>
        <a class="btn btn-ghost btn-icon" href="#asisten" aria-label="Buka asisten"><svg class="ic" aria-hidden="true"><use href="#i-chat"/></svg></a>
        <a class="btn btn-ghost btn-icon" href="#berita" aria-label="Lihat berita"><svg class="ic" aria-hidden="true"><use href="#i-news"/></svg></a>
      </div>
    </div>
  </footer>
 
  <button type="button" class="btn btn-neon btn-icon to-top" id="toTop" aria-label="Kembali ke atas" hidden><svg class="ic" aria-hidden="true"><use href="#i-up"/></svg></button>
 
  <!-- ===== MODAL BERITA ===== -->
  <div class="modal fade" id="newsModal" tabindex="-1" aria-labelledby="newsTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="newsTitle"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <p class="tag" id="newsMeta"></p>
          <p id="newsBody" class="mb-0"></p>
        </div>
      </div>
    </div>
  </div>
 
  <!-- ===== MODAL DAFTAR EVENT ===== -->
  <div class="modal fade" id="regModal" tabindex="-1" aria-labelledby="regTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content needs-validation" id="regForm" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="regTitle">Daftar event</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <p class="tag" id="regEvent"></p>
          <div class="mb-3">
            <label for="nama" class="form-label">Nama lengkap</label>
            <input id="nama" class="form-control" required pattern=".*\S.*">
            <div class="invalid-feedback">Isi nama lengkap.</div>
          </div>
          <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input id="nim" class="form-control" inputmode="numeric" required pattern="[0-9]{5,20}">
            <div class="invalid-feedback">NIM berisi 5 sampai 20 angka.</div>
          </div>
          <div>
            <label for="regEmail" class="form-label">Email</label>
            <input type="email" id="regEmail" class="form-control" required>
            <div class="invalid-feedback">Isi alamat email yang benar.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-neon w-100"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>Daftar</button>
        </div>
      </form>
    </div>
  </div>
 
  <!-- ===== TOAST ===== -->
  <div class="toast-container position-fixed bottom-0 start-0 p-3">
    <div class="toast text-bg-info" id="toast" role="status">
      <div class="toast-body fw-semibold" id="toastText"></div>
    </div>
  </div>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    /* ===== DATA (ubah bagian ini untuk mengganti isi halaman) ===== */
    // Pakai foto sendiri: tambahkan img: "gambar/foto.jpg" pada berita atau event.
    const news = [
      { art: "daun", cat: "Riset", date: "2026-11-24", title: "Mahasiswa merancang model AI pendeteksi penyakit daun padi",
        summary: "Prototipe memakai kamera ponsel untuk membantu petani mengenali gejala lebih awal.",
        body: "Tim riset mahasiswa mengembangkan model klasifikasi gambar untuk mengenali gejala penyakit pada daun padi. Tahap berikutnya adalah menambah data latih dan menguji aplikasi bersama petani sekitar kampus." },
      { art: "piala", cat: "Prestasi", date: "2026-11-20", title: "Tim koding kampus lolos ke final hackathon regional",
        summary: "Aplikasi antrean layanan akademik mengantar tim ke babak final.",
        body: "Tim beranggotakan tiga mahasiswa lolos ke babak final lewat aplikasi yang memperkirakan waktu tunggu layanan akademik. Presentasi final dijadwalkan bulan depan." },
      { art: "lab", cat: "Akademik", date: "2026-11-17", title: "Laboratorium AI membuka jam praktik tambahan",
        summary: "Mahasiswa bisa memakai komputer lab untuk proyek pada sore hari.",
        body: "Laboratorium AI menambah jam praktik pada Senin sampai Kamis. Mahasiswa perlu memesan tempat melalui pengelola lab sebelum datang." },
      { art: "git", cat: "Komunitas", date: "2026-11-12", title: "Komunitas open source ajak pemula kirim kontribusi pertama",
        summary: "Pendampingan Git dan GitHub dari nol setiap akhir pekan.",
        body: "Peserta belajar membuat branch, menulis pesan commit yang jelas, dan membuka pull request. Tidak diperlukan pengalaman sebelumnya." },
      { art: "chat", cat: "Riset", date: "2026-11-08", title: "Chatbot informasi akademik masuk tahap uji coba",
        summary: "Asisten digital menjawab pertanyaan seputar jadwal dan administrasi.",
        body: "Uji coba terbatas dilakukan untuk mengukur ketepatan jawaban. Pertanyaan yang tidak bisa dijawab akan diteruskan ke petugas akademik." },
      { art: "etika", cat: "Akademik", date: "2026-11-03", title: "Kelas pilihan etika kecerdasan buatan segera dibuka",
        summary: "Membahas bias data, privasi, dan tanggung jawab pengembang.",
        body: "Mata kuliah pilihan ini mengajak mahasiswa membedah studi kasus nyata tentang penggunaan AI yang bertanggung jawab." }
    ];
 
    const events = [
      { title: "Workshop Python untuk Machine Learning", start: "2026-12-05T09:00:00+07:00", place: "Lab Komputer 1", art: "workshop" },
      { title: "Seminar Nasional AI dan Masa Depan Karier", start: "2026-12-12T08:30:00+07:00", place: "Aula Utama", art: "seminar" },
      { title: "Hackathon Kampus 24 Jam", start: "2026-12-19T08:00:00+07:00", place: "Gedung Inovasi", art: "hackathon" },
      { title: "Bootcamp Web Modern dengan Bootstrap", start: "2027-01-09T09:00:00+07:00", place: "Daring", art: "web" }
    ];
 
    /* ===== BANTUAN ===== */
    const $ = (id) => document.getElementById(id);
    const zone = "Asia/Jakarta";
    const fmt = (d, opt) => new Intl.DateTimeFormat("id-ID", { timeZone: zone, ...opt }).format(new Date(d));
    const fullDate = (d) => fmt(d, { day: "numeric", month: "long", year: "numeric" });
    const showToast = (msg) => { $("toastText").textContent = msg; bootstrap.Toast.getOrCreateInstance($("toast")).show(); };
    $("year").textContent = new Date().getFullYear();
 
    /* ===== BERITA: kartu, filter, pencarian ===== */
    const colors = { Riset: "#3ee6ff", Prestasi: "#ffbe55", Akademik: "#9a7bff", Komunitas: "#5dffb0" };
 
    const catIcons = { Semua: "grid", Riset: "flask", Prestasi: "trophy", Akademik: "book", Komunitas: "users" };
    const icon = (name, cls = "") => `<svg class="ic ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
    // Foto (img) dipakai jika diisi; kalau tidak, tampil ilustrasi SVG
    const picture = (item, cls) => item.img
      ? `<img class="${cls}" src="${item.img}" alt="${item.title}" loading="lazy">`
      : `<svg class="${cls}" viewBox="0 0 400 220" aria-hidden="true"><use href="#art-${item.art}"/></svg>`;
 
    let activeCat = "Semua";
    function renderNews() {
      const q = $("search").value.trim().toLowerCase();
      const list = news.map((n, i) => ({ ...n, i })).filter(n =>
        (activeCat === "Semua" || n.cat === activeCat) && (n.title + " " + n.summary).toLowerCase().includes(q));
      $("newsList").innerHTML = list.map((n, urut) => `
        <div class="col-md-6 col-lg-4">
          <article class="news-card" style="--i:${urut}">
            ${picture(n, "news-art")}
            <div class="body">
              <div class="d-flex justify-content-between mb-2">
                <span class="tag" style="color:${colors[n.cat]}">${n.cat}</span>
                <small class="text-secondary">${fullDate(n.date)}</small>
              </div>
              <h3 class="h5">${n.title}</h3>
              <p>${n.summary}</p>
              <button class="btn btn-ghost btn-sm mt-auto align-self-start" data-news="${n.i}">Baca selengkapnya${icon("arrow", "ic-go")}</button>
            </div>
          </article>
        </div>`).join("");
      $("emptyNews").hidden = list.length > 0;
    }
 
    $("filters").innerHTML = ["Semua", ...new Set(news.map(n => n.cat))].map(c =>
      `<button type="button" class="btn btn-ghost btn-sm ${c === "Semua" ? "active" : ""}" aria-pressed="${c === "Semua"}" data-cat="${c}">${icon(catIcons[c] || "news")}${c}</button>`).join("");
    $("filters").addEventListener("click", (e) => {
      const btn = e.target.closest("[data-cat]");
      if (!btn) return;
      activeCat = btn.dataset.cat;
      $("filters").querySelectorAll("button").forEach(b => {
        b.classList.toggle("active", b === btn);
        b.setAttribute("aria-pressed", b === btn);
      });
      renderNews();
    });
    $("search").addEventListener("input", renderNews);
    $("newsList").addEventListener("click", (e) => {
      const btn = e.target.closest("[data-news]");
      if (!btn) return;
      const n = news[btn.dataset.news];
      $("newsTitle").textContent = n.title;
      $("newsMeta").textContent = `${n.cat}, ${fullDate(n.date)}`;
      $("newsBody").textContent = n.body;
      bootstrap.Modal.getOrCreateInstance($("newsModal")).show();
    });
    renderNews();
 
    /* ===== EVENT: daftar, hitung mundur, pendaftaran ===== */
    function renderEvents() {
      $("eventList").innerHTML = events.map((ev, i) => {
        const started = new Date(ev.start) <= new Date();
        return `
        <div class="event-row" style="--i:${i}">
          <div class="date-box"><strong>${fmt(ev.start, { day: "2-digit" })}</strong>${fmt(ev.start, { month: "short", year: "numeric" })}</div>
          ${picture(ev, "event-thumb")}
          <div>
            <h3 class="h5 mb-1">${ev.title}</h3>
            <small class="text-secondary"><span class="text-nowrap me-3">${icon("clock")} ${fmt(ev.start, { hour: "2-digit", minute: "2-digit" })} WIB</span>
              <span class="text-nowrap">${icon("pin")} ${ev.place}</span></small>
          </div>
          <button class="btn ${started ? "btn-secondary" : "btn-neon"} btn-sm" data-event="${i}" ${started ? "disabled" : ""}>${started ? "Ditutup" : icon("check") + "Daftar"}</button>
        </div>`;
      }).join("");
    }
 
    let nextKey;
    function tick() {
      const next = events.filter(e => new Date(e.start) > new Date()).sort((a, b) => new Date(a.start) - new Date(b.start))[0];
      const key = next ? next.start : "none";
      if (key !== nextKey) { nextKey = key; renderEvents(); }
      $("nextTitle").textContent = next ? next.title : "Belum ada jadwal baru";
      if (!next) { $("timer").innerHTML = ""; return; }
      let s = Math.floor((new Date(next.start) - new Date()) / 1000);
      const parts = { Hari: Math.floor(s / 86400), Jam: Math.floor(s / 3600) % 24, Menit: Math.floor(s / 60) % 60, Detik: s % 60 };
      $("timer").innerHTML = Object.entries(parts).map(([label, v]) =>
        `<div class="col-3"><div class="num">${String(v).padStart(2, "0")}</div><small class="text-secondary">${label}</small></div>`).join("");
    }
    tick();
    setInterval(tick, 1000);
 
    let chosen;
    $("eventList").addEventListener("click", (e) => {
      const btn = e.target.closest("[data-event]");
      if (!btn) return;
      chosen = events[btn.dataset.event];
      $("regEvent").textContent = chosen.title;
      $("regForm").reset();
      $("regForm").classList.remove("was-validated");
      bootstrap.Modal.getOrCreateInstance($("regModal")).show();
    });
 
    // Catatan: ini simulasi. Hubungkan ke backend (PHP, Node.js, dll.) agar data tersimpan.
    $("regForm").addEventListener("submit", (e) => {
      e.preventDefault();
      const form = e.currentTarget;
      form.classList.add("was-validated");
      if (!form.checkValidity()) { form.querySelectorAll("input:invalid").forEach(getar); return; }
      const asal = e.submitter.getBoundingClientRect(); // posisi tombol sebelum modal ditutup
      bootstrap.Modal.getInstance($("regModal")).hide();
      terbang(asal);   // 7. Arc
      konfeti(asal);   // 8. Secondary action
      showToast(`Simulasi berhasil: ${$("nama").value.trim()} terdaftar di ${chosen.title}. Data belum disimpan.`);
    });
    $("newsletter").addEventListener("submit", (e) => {
      e.preventDefault();
      konfeti(e.submitter.getBoundingClientRect());
      e.target.reset();
      showToast("Simulasi langganan berhasil. Email belum disimpan.");
    });
 
    /* ===== TERMINAL INTERAKTIF ===== */
    function print(text, cls = "") {
      const line = document.createElement("div");
      line.className = cls;
      line.textContent = text;
      $("output").appendChild(line);
      $("output").scrollTop = $("output").scrollHeight;
    }
    const commands = {
      bantuan: () => "Perintah: berita, event, bantuan, bersihkan",
      berita: () => news.slice(0, 3).map(n => "- " + n.title).join("\n"),
      event: () => events.filter(e => new Date(e.start) > new Date()).map(e => `- ${fullDate(e.start)}: ${e.title}`).join("\n") || "Belum ada jadwal baru."
    };
    function run(raw) {
      const cmd = raw.trim().toLowerCase();
      if (!cmd) return;
      if (cmd === "bersihkan") { $("output").textContent = ""; return; }
      print(">>> " + cmd, "cmd mt-2");
      print(Object.hasOwn(commands, cmd) ? commands[cmd]() : `Perintah "${cmd}" tidak dikenal. Ketik: bantuan`);
    }
    $("termForm").addEventListener("submit", (e) => { e.preventDefault(); run($("termInput").value); $("termInput").value = ""; });
    document.querySelectorAll("[data-cmd]").forEach(b => b.addEventListener("click", () => run(b.dataset.cmd)));
    print("Halo! Saya asisten kampus.");
    print("Ketik perintah atau tekan tombol di bawah.");
    run("event");
 
    /* ===== 12 PRINSIP ANIMASI ===== */
    const kurangiGerak = matchMedia("(prefers-reduced-motion: reduce)").matches;
    const bolehGerak = () => !kurangiGerak && !document.documentElement.classList.contains("jeda");

    // 10. Exaggeration: kolom yang salah bergetar keras
    function getar(el) {
      if (!bolehGerak()) return;
      el.animate([0, -16, 16, -12, 12, -6, 0].map(x => ({ transform: `translateX(${x}px)` })), { duration: 450 });
    }
    $("email").addEventListener("invalid", (e) => getar(e.target));

    // 7. Arc: tiket terbang melengkung menuju notifikasi
    function terbang(asal) {
      if (!bolehGerak()) return;
      const el = document.createElement("div");
      el.className = "tiket";
      el.innerHTML = '<svg width="34" height="34" aria-hidden="true"><use href="#i-check"/></svg>';
      document.body.appendChild(el);
      const x0 = asal.left + asal.width / 2, y0 = asal.top, x1 = 40, y1 = innerHeight - 60;
      const cx = (x0 + x1) / 2, cy = Math.min(y0, y1) - 160; // titik kendali lengkungan
      const jalur = Array.from({ length: 21 }, (_, i) => {
        const t = i / 20, u = 1 - t;
        return { transform: `translate(${u * u * x0 + 2 * u * t * cx + t * t * x1}px, ${u * u * y0 + 2 * u * t * cy + t * t * y1}px)` };
      });
      el.animate(jalur, { duration: 900, easing: "cubic-bezier(.4, 0, .2, 1)" }).onfinish = () => el.remove();
    }

    // 8. Secondary action: konfeti kecil setelah aksi berhasil
    function konfeti(asal) {
      if (!bolehGerak()) return;
      const warna = ["#3ee6ff", "#9a7bff", "#ffbe55", "#5dffb0"];
      for (let i = 0; i < 24; i++) {
        const el = document.createElement("span");
        el.className = "konfeti";
        el.style.cssText = `left:${asal.left + asal.width / 2}px;top:${asal.top}px;background:${warna[i % 4]}`;
        document.body.appendChild(el);
        const x = (Math.random() - .5) * 260, y = -60 - Math.random() * 110;
        el.animate([
          { transform: "none", opacity: 1 },
          { transform: `translate(${x}px, ${y}px) rotate(180deg)`, opacity: 1, offset: .5 },
          { transform: `translate(${x * 1.3}px, ${y + 160}px) rotate(400deg)`, opacity: 0 }
        ], { duration: 900, easing: "ease-out" }).onfinish = () => el.remove();
      }
    }

    // Isi bagian demo: [nama, penjelasan, penerapan di halaman ini, isi panggung]
    const percik = [[-70, -40], [-35, -55], [35, -55], [70, -40], [-70, 35], [70, 35]]
      .map(([x, y]) => `<i class="percik" style="--x:${x}px;--y:${y}px"></i>`).join("");
    const jalur = '<div class="jalur"><b><i></i></b></div>';
    const principles = [
      ["Squash & stretch", "Elemen memipih atau meregang agar terasa lentur.", "Tombol memipih saat ditekan.", '<i class="lantai"></i><i class="bola"></i>'],
      ["Anticipation", "Gerakan kecil sebelum aksi utama sebagai tanda.", "Tombol terangkat saat disorot, panahnya mundur dulu.", '<i class="lantai"></i><i class="kotak"></i>'],
      ["Staging", "Fokus diarahkan ke satu hal penting.", "Latar modal diredupkan, kartu berita lain memudar.", '<i class="kotak"></i><i class="kotak"></i><i class="kotak"></i>'],
      ["Straight ahead & pose to pose", "Bingkai demi bingkai, atau dari pose kunci. UI memakai pose kunci.", "Modal bergerak dari pose awal ke pose akhir.", '<i class="kotak hantu" style="left:15%;top:70px"></i><i class="kotak hantu"></i><i class="kotak hantu" style="top:70px"></i><i class="kotak"></i>'],
      ["Follow through & overlapping", "Bagian elemen tidak bergerak dan berhenti bersamaan.", "Teks hero, kartu berita, dan event muncul bergantian.", "<i></i><i></i><i></i>"],
      ["Slow in & slow out", "Gerakan melambat di awal dan akhir. Atas: linear, bawah: easing.", "Kurva easing pada tombol, kartu, dan modal.", jalur + jalur],
      ["Arc", "Gerakan alami mengikuti lintasan melengkung.", "Tanda centang melengkung ke notifikasi setelah daftar event.", '<div class="jalur"><b><i></i></b></div>'],
      ["Secondary action", "Gerakan pendukung yang memperkuat aksi utama.", "Konfeti setelah daftar event atau berlangganan.", '<i class="kotak"></i>' + percik],
      ["Timing", "Durasi menentukan kesan cepat, santai, atau berat.", "Hover 100 ms, modal 250 ms, kartu masuk 400 ms.", jalur + jalur + jalur],
      ["Exaggeration", "Gerakan dilebihkan agar pesannya jelas.", "Kolom formulir bergetar keras saat isian salah.", '<i class="kotak"></i>'],
      ["Solid drawing", "Bentuk, bayangan, dan perspektif tetap konsisten.", "Bayangan kartu berita membesar saat terangkat.", '<i class="bayang"></i><i class="kotak"></i>'],
      ["Appeal", "Gerakan menarik dan sesuai karakter merek.", "Maskot melambai saat pencarian berita kosong.", document.querySelector(".maskot").outerHTML]
    ];
    $("prinsipList").innerHTML = principles.map(([nama, arti, contoh, isi], i) => `
      <div class="col-sm-6 col-lg-4 col-xl-3">
        <article class="prinsip-card">
          <div class="panggung d${i + 1}" aria-hidden="true">${isi}</div>
          <h3 class="h6">${i + 1}. ${nama}</h3>
          <p class="mb-2">${arti}</p>
          <p class="mb-0"><span class="tag">Di halaman ini:</span> ${contoh}</p>
        </article>
      </div>`).join("");

    // 5. Follow through: animasi bergantian dimulai saat bagian terlihat di layar
    const pengamat = new IntersectionObserver((entri) => entri.forEach(en => {
      if (!en.isIntersecting) return;
      en.target.classList.add("play");
      pengamat.unobserve(en.target);
    }), { threshold: .1 });
    [$("newsList"), $("eventList")].forEach(el => pengamat.observe(el));

    /* ===== TOMBOL KEMBALI KE ATAS ===== */
    addEventListener("scroll", () => $("toTop").hidden = scrollY < 500, { passive: true });
    $("toTop").addEventListener("click", () => scrollTo({ top: 0, behavior: "smooth" }));
 
    /* ===== MENU MOBILE: tutup setelah link dipilih ===== */
    document.querySelectorAll("#menu a").forEach(a => a.addEventListener("click", () => {
      if ($("menu").classList.contains("show")) bootstrap.Collapse.getOrCreateInstance($("menu")).hide();
    }));
 
    /* ===== ANIMASI JARINGAN SARAF DI HERO ===== */
    const canvas = $("neural"), ctx = canvas.getContext("2d");
    let still = kurangiGerak, raf;
    let nodes = [], w, h;
    function resize() {
      w = canvas.offsetWidth; h = canvas.offsetHeight;
      const ratio = window.devicePixelRatio || 1;
      canvas.width = w * ratio; canvas.height = h * ratio;
      ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
      nodes = Array.from({ length: Math.min(80, Math.floor(w / 18)) }, () => ({
        x: Math.random() * w, y: Math.random() * h, vx: (Math.random() - .5) * .45, vy: (Math.random() - .5) * .45 }));
    }
    function draw() {
      ctx.clearRect(0, 0, w, h);
      nodes.forEach((a, i) => {
        if (!still) {
          a.x += a.vx; a.y += a.vy;
          if (a.x < 0 || a.x > w) a.vx *= -1;
          if (a.y < 0 || a.y > h) a.vy *= -1;
        }
        for (let j = i + 1; j < nodes.length; j++) {
          const b = nodes[j], d = Math.hypot(a.x - b.x, a.y - b.y);
          if (d < 130) {
            ctx.strokeStyle = `rgba(130,150,255,${(1 - d / 130) * .6})`;
            ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
          }
        }
        ctx.fillStyle = "#3ee6ff";
        ctx.beginPath(); ctx.arc(a.x, a.y, 2, 0, Math.PI * 2); ctx.fill();
      });
      if (!still) raf = requestAnimationFrame(draw);
    }
    addEventListener("resize", () => { resize(); if (still) draw(); });
    resize();
    draw();

    /* ===== JEDA / LANJUTKAN SEMUA ANIMASI ===== */
    $("jeda").addEventListener("click", (e) => {
      const jeda = document.documentElement.classList.toggle("jeda");
      e.currentTarget.textContent = jeda ? "Lanjutkan animasi" : "Jeda animasi";
      e.currentTarget.setAttribute("aria-pressed", jeda);
      cancelAnimationFrame(raf);
      still = jeda || kurangiGerak;
      draw();
    });
  </script>
</body>
</html>
 