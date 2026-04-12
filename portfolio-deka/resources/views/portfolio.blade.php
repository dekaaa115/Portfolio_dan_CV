<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Muhammad Deka Maulana — Web Developer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    :root {
      --bg: #0f172a;
      --surface: rgba(30, 41, 59, 0.45);
      --surface2: rgba(51, 65, 85, 0.4);
      --accent: #0ea5e9;
      --accent-dim: #0284c7;
      --text: #f8fafc;
      --muted: #94a3b8;
      --border: rgba(14, 165, 233, 0.2);
      --radius: 12px;
      --ff-head: 'Outfit', sans-serif;
      --ff-body: 'DM Sans', sans-serif;
      --ff-mono: 'JetBrains Mono', monospace;
      --nav-h: 68px;
      --ease: cubic-bezier(.22,1,.36,1);
    }
    [data-theme="light"] {
      --bg: #f8fafc;
      --surface: rgba(255, 255, 255, 0.55);
      --surface2: rgba(241, 245, 249, 0.5);
      --accent: #0284c7;
      --accent-dim: #0369a1;
      --text: #0f172a;
      --muted: #64748b;
      --border: rgba(2, 132, 199, 0.25);
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{font-family:var(--ff-body);background:var(--bg);color:var(--text);overflow-x:hidden;transition:background .4s var(--ease),color .4s var(--ease);cursor:none}
    ::selection{background:var(--accent);color:#0f172a}
    a{cursor:none}

    #cursor-dot{position:fixed;top:0;left:0;width:8px;height:8px;background:var(--accent);border-radius:50%;pointer-events:none;z-index:9999;transform:translate(-50%,-50%);transition:width .2s var(--ease),height .2s var(--ease)}
    #cursor-ring{position:fixed;top:0;left:0;width:36px;height:36px;border:1.5px solid var(--accent);border-radius:50%;pointer-events:none;z-index:9998;transform:translate(-50%,-50%);opacity:.6;transition:width .3s var(--ease),height .3s var(--ease)}
    body.cursor-hover #cursor-ring{width:56px;height:56px;opacity:1}
    body.cursor-hover #cursor-dot{width:4px;height:4px}
    @media(pointer:coarse){#cursor-dot,#cursor-ring{display:none}body,a{cursor:auto}}

    #preloader{position:fixed;inset:0;background:var(--bg);z-index:10000;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:24px}
    #preloader .pre-name{font-family:var(--ff-head);font-size:clamp(2rem,6vw,4rem);font-weight:600;letter-spacing:.12em;color:var(--accent);clip-path:inset(0 100% 0 0);animation:revealText .9s .3s var(--ease) forwards}
    #preloader .pre-bar{width:180px;height:1px;background:var(--border);position:relative;overflow:hidden}
    #preloader .pre-bar::after{content:'';position:absolute;inset:0;background:var(--accent);transform:translateX(-100%);animation:barSlide 1.2s .4s var(--ease) forwards}
    #preloader.done{opacity:0;pointer-events:none;transition:opacity .6s .2s}
    @keyframes revealText{to{clip-path:inset(0 0 0 0)}}
    @keyframes barSlide{to{transform:translateX(0)}}

    #navbar{position:fixed;top:0;left:0;right:0;height:var(--nav-h);z-index:1000;transition:background .3s,box-shadow .3s}
    #navbar.scrolled{background:rgba(15, 23, 42, 0.7);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);box-shadow:0 1px 0 var(--border)}
    [data-theme="light"] #navbar.scrolled{background:rgba(248, 250, 252, 0.7)}
    .nav-inner{max-width:1280px;margin:0 auto;height:100%;display:flex;align-items:center;justify-content:space-between;padding:0 32px}
    .nav-logo{font-family:var(--ff-head);font-size:1.45rem;font-weight:700;letter-spacing:.08em;color:var(--accent);text-decoration:none}
    .nav-logo span{font-weight:400;color:var(--text)}
    .nav-links{display:flex;gap:24px;list-style:none}
    .nav-links a{font-size:.76rem;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);text-decoration:none;position:relative;transition:color .2s}
    .nav-links a::after{content:'';position:absolute;bottom:-4px;left:0;width:0;height:1px;background:var(--accent);transition:width .3s var(--ease)}
    .nav-links a:hover{color:var(--accent)}
    .nav-links a:hover::after{width:100%}
    .nav-right{display:flex;align-items:center;gap:14px}
    #theme-toggle{background:none;border:1px solid var(--border);color:var(--muted);width:38px;height:38px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1rem;transition:border-color .2s,color .2s}
    #theme-toggle:hover{border-color:var(--accent);color:var(--accent)}
    .nav-cta{font-size:.76rem;letter-spacing:.1em;text-transform:uppercase;color:var(--bg);background:var(--accent);border:none;padding:9px 20px;border-radius:100px;cursor:pointer;text-decoration:none;font-family:var(--ff-body);font-weight:600;transition:opacity .2s,transform .2s}
    .nav-cta:hover{opacity:.85;transform:translateY(-1px);color:var(--bg)}
    #hamburger{display:none;background:none;border:1px solid var(--border);color:var(--text);width:38px;height:38px;border-radius:8px;cursor:pointer;align-items:center;justify-content:center;font-size:1.1rem;transition:border-color .2s}
    #hamburger:hover{border-color:var(--accent);color:var(--accent)}
    #mobile-menu{display:none;position:fixed;top:var(--nav-h);left:0;right:0;background:var(--surface);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid var(--border);padding:24px 32px;flex-direction:column;gap:20px;z-index:999}
    #mobile-menu.open{display:flex}
    #mobile-menu a{font-size:.9rem;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);text-decoration:none;transition:color .2s}
    #mobile-menu a:hover{color:var(--accent)}
    @media(max-width:960px){.nav-links,.nav-cta{display:none}#hamburger{display:flex}}

    .container-xl{max-width:1280px;margin:0 auto;padding:0 32px}
    @media(max-width:576px){.container-xl{padding:0 20px}}
    .sec-label{display:inline-flex;align-items:center;gap:10px;font-size:.72rem;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);font-family:var(--ff-mono);margin-bottom:16px}
    .sec-label::before{content:'';display:block;width:28px;height:1px;background:var(--accent)}
    .sec-title{font-family:var(--ff-head);font-size:clamp(2.2rem,5vw,3.8rem);font-weight:600;line-height:1.15}
    .sec-title em{font-style:normal;font-weight:300;color:var(--accent)}
    .accent-divider{width:60px;height:2px;background:var(--accent);margin:28px 0;border-radius:2px}

    .reveal{opacity:0;transform:translateY(40px);transition:opacity .8s var(--ease),transform .8s var(--ease)}
    .reveal-left{opacity:0;transform:translateX(-40px);transition:opacity .8s var(--ease),transform .8s var(--ease)}
    .reveal-right{opacity:0;transform:translateX(40px);transition:opacity .8s var(--ease),transform .8s var(--ease)}
    .reveal.visible,.reveal-left.visible,.reveal-right.visible{opacity:1;transform:none}

    .skeleton{background:linear-gradient(90deg,var(--surface2) 25%,var(--surface) 50%,var(--surface2) 75%);background-size:200% 100%;animation:shimmer 1.4s infinite;border-radius:6px}
    @keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
    .api-error{color:var(--muted);font-size:.83rem;font-style:italic}
    .api-badge{display:inline-flex;align-items:center;gap:6px;font-family:var(--ff-mono);font-size:.65rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);background:var(--surface2);backdrop-filter:blur(10px);border:1px solid var(--border);border-radius:100px;padding:4px 12px;margin-top:12px}
    .api-badge i{color:var(--accent)}

    .glass-card {
        background: var(--surface);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid var(--border);
        border-radius: var(--radius);
    }

    #hero{min-height:100vh;display:flex;align-items:center;padding-top:var(--nav-h);overflow:hidden;position:relative}
    .hero-bg{position:absolute;inset:0;pointer-events:none}
    .hero-bg .grid-lines{position:absolute;inset:0;opacity:.25;background-image:linear-gradient(var(--border) 1px,transparent 1px),linear-gradient(90deg,var(--border) 1px,transparent 1px);background-size:80px 80px}
    .glow-blob{position:absolute;border-radius:50%;filter:blur(90px);opacity:.2;animation:blobFloat 8s ease-in-out infinite alternate}
    .glow-blob.b1{width:600px;height:600px;background:var(--accent);top:-100px;right:-150px}
    .glow-blob.b2{width:400px;height:400px;background:#3b82f6;bottom:50px;left:-100px;animation-delay:-3s}
    @keyframes blobFloat{from{transform:translate(0,0) scale(1)}to{transform:translate(30px,20px) scale(1.05)}}
    .hero-content{position:relative;z-index:1;width:100%}
    .hero-eyebrow{display:inline-flex;align-items:center;gap:10px;font-family:var(--ff-mono);font-size:.76rem;letter-spacing:.15em;color:var(--accent);text-transform:uppercase;margin-bottom:28px}
    .hero-eyebrow .dot{width:6px;height:6px;background:var(--accent);border-radius:50%;animation:pulse 2s ease-in-out infinite}
    @keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
    .hero-name{font-family:var(--ff-head);font-size:clamp(3rem,9vw,7.5rem);font-weight:700;line-height:1;letter-spacing:-.02em}
    .hero-name .line{display:block;animation:slideUp .9s var(--ease) both}
    .hero-name .line:nth-child(2){animation-delay:.12s;font-weight:300;color:var(--accent)}
    .hero-name .line:nth-child(3){animation-delay:.24s}
    @keyframes slideUp{from{transform:translateY(100%);opacity:0}to{transform:none;opacity:1}}
    .hero-role{font-size:clamp(1rem,2.5vw,1.2rem);color:var(--muted);font-weight:400;margin-top:20px;letter-spacing:.04em;animation:fadeIn .8s .5s var(--ease) both}
    .hero-desc{max-width:540px;color:var(--muted);line-height:1.75;margin-top:20px;font-size:.95rem;animation:fadeIn .8s .65s var(--ease) both}
    @keyframes fadeIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
    .hero-actions{display:flex;gap:16px;flex-wrap:wrap;margin-top:40px;animation:fadeIn .8s .8s var(--ease) both}
    
    .btn-primary-accent{background:var(--accent);color:#0f172a;border:none;padding:14px 34px;border-radius:100px;font-family:var(--ff-body);font-size:.85rem;letter-spacing:.08em;text-transform:uppercase;cursor:pointer;text-decoration:none;font-weight:600;transition:transform .2s,box-shadow .2s;display:inline-flex;align-items:center;gap:8px}
    .btn-primary-accent:hover{transform:translateY(-3px);box-shadow:0 12px 30px rgba(14, 165, 233, .35);color:#0f172a}
    .btn-outline-accent{background:transparent;color:var(--text);border:1px solid var(--border);padding:14px 34px;border-radius:100px;font-family:var(--ff-body);font-size:.85rem;letter-spacing:.08em;text-transform:uppercase;cursor:pointer;text-decoration:none;transition:border-color .2s,color .2s,transform .2s;display:inline-flex;align-items:center;gap:8px; backdrop-filter:blur(4px)}
    .btn-outline-accent:hover{border-color:var(--accent);color:var(--accent);transform:translateY(-3px)}
    
    .hero-stats{display:flex;gap:48px;margin-top:64px;flex-wrap:wrap;animation:fadeIn .8s 1s var(--ease) both}
    .hero-stat .num{font-family:var(--ff-head);font-size:2.8rem;font-weight:600;color:var(--accent);line-height:1}
    .hero-stat .lbl{font-size:.75rem;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-top:4px}
    .hero-scroll{position:absolute;bottom:40px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:8px;font-size:.7rem;letter-spacing:.15em;text-transform:uppercase;color:var(--muted);animation:fadeIn 1s 1.2s both}
    .hero-scroll .arrow{animation:bounce 2s ease-in-out infinite}
    @keyframes bounce{0%,100%{transform:translateY(0)}50%{transform:translateY(6px)}}

    #weather-widget{position:absolute;top:calc(var(--nav-h) + 20px);right:32px;padding:18px 22px;min-width:190px;z-index:2;animation:fadeIn .8s 1.4s var(--ease) both}
    .ww-label{font-family:var(--ff-mono);font-size:.65rem;letter-spacing:.14em;text-transform:uppercase;color:var(--accent);margin-bottom:10px;display:flex;align-items:center;gap:6px}
    .ww-label .live-dot{width:6px;height:6px;border-radius:50%;background:#4ade80;animation:pulse 2s infinite}
    .ww-temp{font-family:var(--ff-head);font-size:2.4rem;font-weight:600;color:var(--text);line-height:1}
    .ww-meta{font-size:.76rem;color:var(--muted);margin-top:6px;line-height:1.65}
    .ww-icon{font-size:1.6rem;margin-bottom:4px}
    @media(max-width:768px){#weather-widget{display:none}}

    #about{padding:120px 0}
    .about-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:start}
    @media(max-width:900px){.about-grid{grid-template-columns:1fr;gap:48px}}
    .about-photo-wrap{position:relative;aspect-ratio:3/4;border-radius:var(--radius);overflow:hidden;}
    .about-photo-placeholder{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;color:var(--muted)}
    .about-photo-placeholder i{font-size:4rem;opacity:.3}
    .about-frame-deco{position:absolute;top:-14px;right:-14px;width:80px;height:80px;border-top:2px solid var(--accent);border-right:2px solid var(--accent);border-radius:0 var(--radius) 0 0}
    .about-frame-deco2{position:absolute;bottom:-14px;left:-14px;width:80px;height:80px;border-bottom:2px solid var(--accent);border-left:2px solid var(--accent);border-radius:0 0 0 var(--radius)}
    .about-text-wrap{display:flex;flex-direction:column;gap:20px}
    .about-body{color:var(--muted);line-height:1.8;font-size:.97rem}
    .about-chips{display:flex;flex-wrap:wrap;gap:10px}
    .chip{font-family:var(--ff-mono);font-size:.74rem;letter-spacing:.08em;border:1px solid var(--border);border-radius:100px;padding:6px 16px;color:var(--muted);background:var(--surface2);transition:border-color .2s,color .2s}
    .chip:hover{border-color:var(--accent);color:var(--accent)}
    .contact-item{display:flex;align-items:center;gap:12px;font-size:.87rem;color:var(--muted)}
    .contact-item i{color:var(--accent);width:18px}

    #skills{padding:100px 0;position:relative;}
    .skills-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;margin-top:60px}
    .skill-card{padding:32px 28px;transition:border-color .3s,transform .3s var(--ease),box-shadow .3s;position:relative;overflow:hidden}
    .skill-card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(14, 165, 233, .06),transparent);opacity:0;transition:opacity .3s}
    .skill-card:hover{border-color:var(--accent);transform:translateY(-6px);box-shadow:0 20px 40px rgba(0,0,0,.3)}
    .skill-card:hover::before{opacity:1}
    .skill-icon{font-size:2rem;margin-bottom:16px;color:var(--accent)}
    .skill-name{font-family:var(--ff-head);font-size:1.5rem;font-weight:600;margin-bottom:6px}
    .skill-desc{font-size:.82rem;color:var(--muted);line-height:1.6}
    .skill-bar-wrap{margin-top:16px;background:var(--surface2);border-radius:100px;height:3px;overflow:hidden}
    .skill-bar{height:100%;background:linear-gradient(90deg,var(--accent-dim),var(--accent));border-radius:100px;width:0;transition:width 1.2s var(--ease)}

    #experience{padding:120px 0}
    .timeline{position:relative;margin-top:60px;padding-left:32px}
    .timeline::before{content:'';position:absolute;left:0;top:8px;bottom:0;width:1px;background:linear-gradient(to bottom,var(--accent),transparent)}
    .tl-item{position:relative;margin-bottom:56px}
    .tl-item::before{content:'';position:absolute;left:-36px;top:8px;width:10px;height:10px;border-radius:50%;border:2px solid var(--accent);background:var(--bg);transition:background .2s}
    .tl-item:hover::before{background:var(--accent)}
    .tl-date{font-family:var(--ff-mono);font-size:.72rem;letter-spacing:.1em;color:var(--accent);text-transform:uppercase;margin-bottom:8px}
    .tl-role{font-family:var(--ff-head);font-size:1.6rem;font-weight:600;margin-bottom:4px}
    .tl-org{font-size:.88rem;color:var(--muted);margin-bottom:14px}
    .tl-desc{color:var(--muted);line-height:1.75;font-size:.9rem;max-width:640px}
    .tl-tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px}
    .tl-tag{font-size:.72rem;font-family:var(--ff-mono);border:1px solid var(--border);color:var(--muted);padding:4px 12px;border-radius:100px; background:var(--surface2)}

    #education{padding:100px 0;}
    .edu-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;margin-top:60px}
    .edu-card{padding:36px 32px;position:relative;overflow:hidden;transition:border-color .3s,transform .3s var(--ease)}
    .edu-card:hover{border-color:var(--accent);transform:translateY(-5px)}
    .edu-period{font-family:var(--ff-mono);font-size:.72rem;letter-spacing:.1em;color:var(--accent);text-transform:uppercase;margin-bottom:12px}
    .edu-school{font-family:var(--ff-head);font-size:1.5rem;font-weight:600;margin-bottom:6px}
    .edu-major{font-size:.85rem;color:var(--muted);margin-bottom:14px}
    .edu-desc{font-size:.83rem;color:var(--muted);line-height:1.7}
    .edu-num{position:absolute;top:24px;right:28px;font-family:var(--ff-head);font-size:5rem;font-weight:700;color:var(--border);line-height:1;pointer-events:none}

    #portfolio{padding:120px 0}
    .portfolio-filters{display:flex;gap:10px;flex-wrap:wrap;margin:40px 0 48px}
    .pf-btn{background:var(--surface);backdrop-filter:blur(4px);border:1px solid var(--border);color:var(--muted);padding:8px 22px;border-radius:100px;cursor:pointer;font-family:var(--ff-mono);font-size:.74rem;letter-spacing:.08em;text-transform:uppercase;transition:border-color .2s,color .2s,background .2s}
    .pf-btn:hover,.pf-btn.active{border-color:var(--accent);color:var(--bg);background:var(--accent)}
    .portfolio-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
    @media(max-width:992px){.portfolio-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:640px){.portfolio-grid{grid-template-columns:1fr}}
    .proj-card{position:relative;border-radius:16px;overflow:hidden;cursor:pointer;transition:transform .4s var(--ease),box-shadow .4s var(--ease),border-color .3s;}
    .proj-card:hover{transform:translateY(-8px) scale(1.01);box-shadow:0 28px 56px rgba(0,0,0,.45);border-color:var(--accent)}
    .proj-card.featured{grid-column:span 2}
    @media(max-width:992px){.proj-card.featured{grid-column:span 1}}
    .proj-img-wrap{position:relative;overflow:hidden;background:var(--surface2);}
    .proj-card.featured .proj-img-wrap{aspect-ratio:16/9}
    .proj-card:not(.featured) .proj-img-wrap{aspect-ratio:4/3}
    .proj-img-wrap img{width:100%;height:100%;object-fit:cover;transition:transform .6s var(--ease),filter .4s;display:block;}
    .proj-card:hover .proj-img-wrap img{transform:scale(1.06);filter:brightness(.75)}
    .proj-img-wrap .proj-img-fallback{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;opacity:1;transition:opacity .3s;pointer-events:none;}
    .proj-img-wrap img.loaded + .proj-img-fallback{opacity:0}
    .proj-img-wrap .proj-img-fallback i{font-size:3rem;opacity:.25;color:var(--accent)}
    .proj-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.95) 0%,rgba(15,23,42,.3) 60%,transparent 100%);display:flex;flex-direction:column;justify-content:flex-end;padding:28px 26px;opacity:0;transition:opacity .4s var(--ease);}
    .proj-card:hover .proj-overlay{opacity:1}
    .proj-overlay-tags{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
    .proj-overlay-tag{font-family:var(--ff-mono);font-size:.65rem;letter-spacing:.08em;text-transform:uppercase;border:1px solid rgba(14,165,233,.4);color:var(--accent);padding:3px 10px;border-radius:100px; backdrop-filter:blur(4px)}
    .proj-overlay-cta{display:inline-flex;align-items:center;gap:6px;color:#fff;font-size:.8rem;letter-spacing:.06em;text-transform:uppercase;font-family:var(--ff-mono)}
    .proj-body{padding:22px 24px}
    .proj-platform{display:inline-flex;align-items:center;gap:6px;font-family:var(--ff-mono);font-size:.66rem;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:8px;}
    .proj-name{font-family:var(--ff-head);font-size:1.55rem;font-weight:600;line-height:1.1;margin-bottom:8px}
    .proj-desc{font-size:.82rem;color:var(--muted);line-height:1.65}
    .proj-footer{display:flex;align-items:center;justify-content:space-between;margin-top:18px;padding-top:16px;border-top:1px solid var(--border)}
    .proj-tools{display:flex;gap:6px;flex-wrap:wrap}
    .proj-tool{font-family:var(--ff-mono);font-size:.68rem;background:var(--surface2);border:1px solid var(--border);color:var(--muted);padding:3px 10px;border-radius:100px}
    .proj-arrow{width:34px;height:34px;border-radius:50%;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:.85rem;flex-shrink:0;transition:border-color .2s,color .2s,transform .2s}
    .proj-card:hover .proj-arrow{border-color:var(--accent);color:var(--accent);transform:rotate(-45deg)}

    #proj-modal{display:none;position:fixed;inset:0;z-index:8000;background:rgba(15,23,42,.8);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);align-items:center;justify-content:center;padding:20px;}
    #proj-modal.open{display:flex}
    .modal-box{background:var(--bg); border:1px solid var(--border); border-radius:20px;width:100%;max-width:860px;max-height:90vh;overflow-y:auto;animation:modalIn .4s var(--ease);}
    @keyframes modalIn{from{opacity:0;transform:scale(.94) translateY(20px)}to{opacity:1;transform:none}}
    .modal-img{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:16px 16px 0 0;background:var(--surface2);display:block}
    .modal-img-fallback{width:100%;aspect-ratio:16/9;background:var(--surface2);border-radius:16px 16px 0 0;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px;color:var(--muted)}
    .modal-body{padding:32px 36px 40px}
    .modal-platform{font-family:var(--ff-mono);font-size:.7rem;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-bottom:10px;display:flex;align-items:center;gap:6px}
    .modal-title{font-family:var(--ff-head);font-size:2.2rem;font-weight:600;margin-bottom:12px}
    .modal-desc{color:var(--muted);line-height:1.8;font-size:.93rem;margin-bottom:24px}
    .modal-tools{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:28px}
    .modal-tool{font-family:var(--ff-mono);font-size:.74rem;border:1px solid var(--border);color:var(--muted);padding:5px 14px;border-radius:100px}
    .modal-close{position:absolute;top:20px;right:20px;background:var(--surface);backdrop-filter:blur(4px);border:1px solid var(--border);color:var(--muted);width:40px;height:40px;border-radius:50%;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;transition:border-color .2s,color .2s}
    .modal-close:hover{border-color:var(--accent);color:var(--accent)}
    .modal-wrap{position:relative}

    #github-section{padding:100px 0}
    .github-top{display:grid;grid-template-columns:auto 1fr;gap:32px;align-items:center;margin-bottom:48px}
    @media(max-width:600px){.github-top{grid-template-columns:1fr}}
    .github-avatar{width:100px;height:100px;border-radius:50%;border:2px solid var(--accent);object-fit:cover;background:var(--surface2)}
    .github-name{font-family:var(--ff-head);font-size:2rem;font-weight:600}
    .github-bio{color:var(--muted);font-size:.9rem;margin-top:6px}
    .github-link{color:var(--accent);font-size:.82rem;font-family:var(--ff-mono);text-decoration:none;display:inline-flex;align-items:center;gap:6px;margin-top:8px}
    .github-link:hover{opacity:.7}
    .github-stats{display:flex;gap:32px;flex-wrap:wrap;margin-top:16px}
    .gh-stat .gh-num{font-family:var(--ff-head);font-size:1.8rem;color:var(--accent);line-height:1; font-weight:700;}
    .gh-stat .gh-lbl{font-size:.72rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-top:2px}
    .repo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
    .repo-card{padding:24px 22px;transition:border-color .3s,transform .3s var(--ease);display:flex;flex-direction:column;gap:10px;text-decoration:none!important}
    .repo-card:hover{border-color:var(--accent);transform:translateY(-4px)}
    .repo-name{font-family:var(--ff-mono);font-size:.88rem;color:var(--accent); font-weight:600;}
    .repo-desc{font-size:.82rem;color:var(--muted);line-height:1.6;flex:1}
    .repo-footer{display:flex;gap:16px;align-items:center}
    .repo-lang{font-size:.75rem;font-family:var(--ff-mono);color:var(--muted);display:flex;align-items:center;gap:5px}
    .lang-dot{width:9px;height:9px;border-radius:50%;flex-shrink:0}
    .repo-stars{font-size:.75rem;color:var(--muted);display:flex;align-items:center;gap:4px}
    .gh-sk-avatar{width:100px;height:100px;border-radius:50%}
    .repo-sk{height:130px;border-radius:var(--radius)}

    #quote-section{padding:100px 0;position:relative;overflow:hidden}
    #quote-section::before{content:'\201C';position:absolute;top:-60px;left:10px;font-family:var(--ff-head);font-size:20rem;font-weight:700;color:var(--border);line-height:1;pointer-events:none}
    .quote-inner{position:relative;z-index:1;max-width:800px;margin:0 auto;text-align:center}
    #quote-text{font-family:var(--ff-head);font-size:clamp(1.5rem,3.5vw,2.4rem);font-weight:300;font-style:italic;line-height:1.5;color:var(--text);transition:opacity .4s}
    #quote-author{font-family:var(--ff-mono);font-size:.78rem;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-top:24px}
    #quote-refresh{margin-top:28px;background:var(--surface);backdrop-filter:blur(4px);border:1px solid var(--border);color:var(--muted);padding:10px 24px;border-radius:100px;cursor:pointer;font-family:var(--ff-body);font-size:.82rem;transition:border-color .2s,color .2s;display:inline-flex;align-items:center;gap:8px}
    #quote-refresh:hover{border-color:var(--accent);color:var(--accent)}
    #quote-refresh.spinning i{animation:spin .6s linear infinite}
    @keyframes spin{to{transform:rotate(360deg)}}
    .q-sk{width:100%;height:32px;margin-bottom:14px}
    .q-sk2{width:65%;height:32px;margin:0 auto 14px}
    .q-sk3{width:140px;height:16px;margin:20px auto 0}

    #marquee-section{padding:60px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);overflow:hidden; background:var(--surface2); backdrop-filter:blur(10px)}
    .marquee-track{display:flex;white-space:nowrap;animation:marquee 28s linear infinite}
    .marquee-track:hover{animation-play-state:paused}
    @keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
    .marquee-item{display:inline-flex;align-items:center;gap:28px;padding:0 40px;font-family:var(--ff-head);font-size:clamp(1.5rem,3.5vw,2.4rem);font-weight:600;color:var(--muted);white-space:nowrap}
    .marquee-item .sep{color:var(--accent);font-size:1rem}

    #contact{padding:120px 0}
    .contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:start}
    @media(max-width:900px){.contact-grid{grid-template-columns:1fr;gap:56px}}
    .contact-info{display:flex;flex-direction:column;gap:32px}
    .contact-info-item{display:flex;align-items:flex-start;gap:20px}
    .ci-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--accent);flex-shrink:0}
    .ci-label{font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-bottom:4px}
    .ci-value{font-size:.95rem;color:var(--text);word-break:break-all}
    .ci-value a{color:inherit;text-decoration:none}
    .ci-value a:hover{color:var(--accent)}
    .btn-wa{display:inline-flex;align-items:center;gap:10px;background:#25D366;color:#fff;border:none;padding:14px 30px;border-radius:100px;font-family:var(--ff-body);font-size:.85rem;font-weight:600;letter-spacing:.06em;cursor:pointer;text-decoration:none;transition:transform .2s,box-shadow .2s}
    .btn-wa:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(37,211,102,.3);color:#fff}
    .contact-form{display:flex;flex-direction:column;gap:20px}
    .form-group{display:flex;flex-direction:column;gap:8px}
    .form-group label{font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted)}
    .form-group input,.form-group textarea{background:var(--surface);backdrop-filter:blur(10px);border:1px solid var(--border);border-radius:var(--radius);padding:14px 18px;color:var(--text);font-family:var(--ff-body);font-size:.9rem;transition:border-color .2s;width:100%;resize:vertical}
    .form-group input:focus,.form-group textarea:focus{outline:none;border-color:var(--accent)}
    .form-group textarea{min-height:120px}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    @media(max-width:576px){.form-row{grid-template-columns:1fr}}
    #form-success{display:none;background:rgba(14, 165, 233, .1);border:1px solid var(--border);border-radius:var(--radius);padding:16px 20px;color:var(--accent);font-size:.88rem;text-align:center}

    footer{border-top:1px solid var(--border);padding:40px 0;background:var(--surface2);backdrop-filter:blur(10px);}
    .footer-inner{max-width:1280px;margin:0 auto;padding:0 32px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px}
    .footer-logo{font-family:var(--ff-head);font-size:1.2rem;font-weight:700;color:var(--accent)}
    .footer-copy{font-size:.78rem;color:var(--muted)}
    .footer-links{display:flex;gap:20px}
    .footer-links a{color:var(--muted);text-decoration:none;font-size:1.1rem;transition:color .2s}
    .footer-links a:hover{color:var(--accent)}
    .back-to-top{position:fixed;bottom:32px;right:32px;width:46px;height:46px;border-radius:12px;background:var(--accent);color:#0f172a;border:none;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;opacity:0;transform:translateY(20px);pointer-events:none;transition:opacity .3s,transform .3s;z-index:500}
    .back-to-top.show{opacity:1;transform:translateY(0);pointer-events:auto}
    .back-to-top:hover{background:var(--accent-dim)}
  </style>
</head>
<body>

<div id="cursor-dot"></div>
<div id="cursor-ring"></div>

<div id="preloader">
  <div class="pre-name">Deka</div>
  <div class="pre-bar"></div>
</div>

<nav id="navbar">
  <div class="nav-inner">
    <a href="#hero" class="nav-logo">M<span>uhammad</span></a>
    <ul class="nav-links">
      <li><a href="#about">Tentang</a></li>
      <li><a href="#skills">Keahlian</a></li>
      <li><a href="#experience">Pengalaman</a></li>
      <li><a href="#portfolio">Proyek</a></li>
      <li><a href="#github-section">GitHub</a></li>
      <li><a href="#contact">Kontak</a></li>
    </ul>
    <div class="nav-right">
      <button id="theme-toggle" aria-label="Toggle tema"><i class="bi bi-moon-stars-fill" id="theme-icon"></i></button>
      <a href="#contact" class="nav-cta">Hubungi Saya</a>
      <button id="hamburger" aria-label="Menu"><i class="bi bi-list"></i></button>
    </div>
  </div>
</nav>

<div id="mobile-menu">
  <a href="#about" onclick="closeMobileMenu()">Tentang</a>
  <a href="#skills" onclick="closeMobileMenu()">Keahlian</a>
  <a href="#experience" onclick="closeMobileMenu()">Pengalaman</a>
  <a href="#portfolio" onclick="closeMobileMenu()">Proyek</a>
  <a href="#github-section" onclick="closeMobileMenu()">GitHub</a>
  <a href="#contact" onclick="closeMobileMenu()">Kontak</a>
</div>

<section id="hero">
  <div class="hero-bg">
    <div class="grid-lines"></div>
    <div class="glow-blob b1"></div>
    <div class="glow-blob b2"></div>
  </div>

  <div id="weather-widget" aria-label="Cuaca Purwokerto" class="glass-card">
    <div class="ww-label"><span class="live-dot"></span>Cuaca Purwokerto</div>
    <div id="ww-body">
      <div class="skeleton" style="width:80px;height:38px;margin-bottom:8px;"></div>
      <div class="skeleton" style="width:130px;height:14px;margin-bottom:6px;"></div>
      <div class="skeleton" style="width:100px;height:14px;margin-bottom:6px;"></div>
    </div>
  </div>

  <div class="container-xl">
    <div class="hero-content">
      <div class="hero-eyebrow"><span class="dot"></span>Web Developer &amp; Tech Enthusiast</div>
      <h1 class="hero-name">
        <span class="line">Muhammad</span>
        <span class="line">Deka</span>
        <span class="line">Maulana</span>
      </h1>
      <p class="hero-role">Mahasiswa S1 Teknik Informatika — Telkom University Purwokerto</p>
      <p class="hero-desc">Berfokus pada pengembangan aplikasi berbasis web menggunakan ekosistem PHP dengan ketertarikan mendalam pada Artificial Intelligence dan Computer Vision.</p>
      <div class="hero-actions">
        <a href="#portfolio" class="btn-primary-accent"><i class="bi bi-laptop"></i> Lihat Karya</a>
        <a href="#contact" class="btn-outline-accent"><i class="bi bi-envelope"></i> Hubungi Saya</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><div class="num">6</div><div class="lbl">Semester Aktif</div></div>
        <div class="hero-stat"><div class="num">12</div><div class="lbl">Versi Laravel</div></div>
        <div class="hero-stat"><div class="num">5+</div><div class="lbl">Teknologi</div></div>
      </div>
    </div>
  </div>
  <div class="hero-scroll" aria-hidden="true">
    <span>Scroll</span><i class="bi bi-chevron-down arrow"></i>
  </div>
</section>

<section id="about">
  <div class="container-xl">
    <div class="about-grid">
      <div class="reveal-left">
        <div class="about-photo-wrap glass-card">
          
          <img src="{{ asset('assets/profile.jpeg') }}" alt="Foto Profil Deka" style="width: 100%; height: 100%; object-fit: cover; position: relative; z-index: 1;">
          
          <div class="about-frame-deco"></div><div class="about-frame-deco2"></div>
        </div>
      </div>
      <div class="about-text-wrap reveal-right">
        <div>
          <div class="sec-label">TENTANG SAYA</div>
          <h2 class="sec-title">Muhammad Deka Maulana<br><em>Web Developer</em></h2>
        </div>
        <div class="accent-divider"></div>
        <p class="about-body">Saya adalah mahasiswa S1 Teknik Informatika di Telkom University Purwokerto. Fokus utama saya adalah membangun aplikasi web profesional menggunakan teknologi terkini, khususnya dengan bahasa PHP dan framework Laravel.</p>
        <p class="about-body">Selain web development, saya juga memiliki antusiasme dalam bereksplorasi dengan kecerdasan buatan, seperti melatih model untuk deteksi objek dan analisis teks.</p>
        <div class="about-chips">
          <span class="chip">Web Dev</span>
          <span class="chip">Laravel Framework</span>
          <span class="chip">PHP Ecosystem</span>
          <span class="chip">Computer Vision</span>
          <span class="chip">YOLOv11</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;margin-top:16px;">
          <div class="contact-item"><i class="bi bi-geo-alt-fill"></i><span>Purbalingga, Jawa Tengah</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="skills">
  <div class="container-xl">
    <div class="reveal" style="text-align:center;">
      <div class="sec-label" style="justify-content:center;">Keahlian</div>
      <h2 class="sec-title">Teknologi yang <em>Dikuasai</em></h2>
    </div>
    <div class="skills-grid">
      <div class="skill-card glass-card reveal" style="transition-delay:.05s"><div class="skill-icon"><i class="bi bi-filetype-php"></i></div><div class="skill-name">PHP & Laravel</div><div class="skill-desc">Pengembangan backend yang solid dengan ekosistem Laravel terkini.</div><div class="skill-bar-wrap"><div class="skill-bar" data-width="90%"></div></div></div>
      <div class="skill-card glass-card reveal" style="transition-delay:.1s"><div class="skill-icon"><i class="bi bi-browser-chrome"></i></div><div class="skill-name">HTML, CSS, JS</div><div class="skill-desc">Penyusunan antarmuka web murni dan integrasi menggunakan AJAX.</div><div class="skill-bar-wrap"><div class="skill-bar" data-width="85%"></div></div></div>
      <div class="skill-card glass-card reveal" style="transition-delay:.15s"><div class="skill-icon"><i class="bi bi-robot"></i></div><div class="skill-name">Python & AI</div><div class="skill-desc">Implementasi YOLOv11 untuk deteksi objek dan model Machine Learning.</div><div class="skill-bar-wrap"><div class="skill-bar" data-width="75%"></div></div></div>
      <div class="skill-card glass-card reveal" style="transition-delay:.2s"><div class="skill-icon"><i class="bi bi-database-fill"></i></div><div class="skill-name">Database</div><div class="skill-desc">Manajemen relasi dan arsitektur data.</div><div class="skill-bar-wrap"><div class="skill-bar" data-width="80%"></div></div></div>
      <div class="skill-card glass-card reveal" style="transition-delay:.25s"><div class="skill-icon"><i class="bi bi-github"></i></div><div class="skill-name">Git & GitHub</div><div class="skill-desc">Version control dan kolaborasi kode dengan best practice.</div><div class="skill-bar-wrap"><div class="skill-bar" data-width="85%"></div></div></div>
    </div>
  </div>
</section>

<section id="experience">
  <div class="container-xl">
    <div class="reveal"><div class="sec-label">Proyek & Aktivitas</div><h2 class="sec-title">Perjalanan <em>Akademik</em></h2></div>
    <div class="timeline">
      <div class="tl-item reveal">
        <div class="tl-date">Proyek Berjalan</div>
        <div class="tl-role">Pengembang E-Commerce (FootVibe)</div>
        <div class="tl-org">Proyek Aplikasi Web</div>
        <div class="tl-desc">Membangun platform e-commerce sepatu terinspirasi dari standar industri menggunakan Laravel 12, PHP 8, dan Tailwind CSS. Mengimplementasikan arsitektur kode modern.</div>
        <div class="tl-tags"><span class="tl-tag">Laravel 12</span><span class="tl-tag">PHP</span><span class="tl-tag">E-Commerce</span></div>
      </div>
      <div class="tl-item reveal">
        <div class="tl-date">Proyek Berjalan</div>
        <div class="tl-role">Pengembangan Sistem Presensi & Komunitas</div>
        <div class="tl-org">Aliqa Web</div>
        <div class="tl-desc">Mengatur routing, controller presensi, serta integrasi dashboard administratif berbasis Laravel.</div>
        <div class="tl-tags"><span class="tl-tag">Web Dev</span><span class="tl-tag">Backend</span><span class="tl-tag">Dashboard</span></div>
      </div>
    </div>
  </div>
</section>

<section id="portfolio">
  <div class="container-xl">
    <div class="reveal">
      <div class="sec-label">Portofolio</div>
      <h2 class="sec-title">Karya <em>Proyek Web & AI</em></h2>
      <p style="color:var(--muted);margin-top:16px;max-width:520px;font-size:.95rem;line-height:1.75;">
        Kumpulan proyek yang sedang dan telah diselesaikan selama perkuliahan, meliputi aplikasi web utuh dan riset kecerdasan buatan.
      </p>
    </div>

    <div class="portfolio-filters reveal" style="transition-delay:.1s">
      <button class="pf-btn active" data-filter="all">Semua</button>
      <button class="pf-btn" data-filter="web">Web App</button>
      <button class="pf-btn" data-filter="ai">AI / Computer Vision</button>
    </div>

    <div class="portfolio-grid">
      <div class="proj-card glass-card featured reveal" data-category="web" data-index="0" style="transition-delay:.05s">
        <div class="proj-img-wrap">
          <div class="proj-img-fallback"><i class="bi bi-shop"></i><span>FootVibe E-Commerce</span></div>
          <div class="proj-overlay">
            <div class="proj-overlay-tags"><span class="proj-overlay-tag">Laravel 12</span><span class="proj-overlay-tag">E-Commerce</span></div>
            <div class="proj-overlay-cta"><i class="bi bi-eye"></i> Detail Proyek</div>
          </div>
        </div>
        <div class="proj-body">
          <div class="proj-platform"><i class="bi bi-globe2"></i> Web Application</div>
          <div class="proj-name">FootVibe Store</div>
          <div class="proj-desc">Platform toko sepatu digital berbasis Laravel 12 dengan struktur Service Repository Pattern yang rapi.</div>
          <div class="proj-footer">
            <div class="proj-tools"><span class="proj-tool">Laravel</span><span class="proj-tool">PHP 8</span><span class="proj-tool">Tailwind CSS</span></div>
            <div class="proj-arrow"><i class="bi bi-arrow-up-right"></i></div>
          </div>
        </div>
      </div>

      <div class="proj-card glass-card reveal" data-category="ai" data-index="1" style="transition-delay:.1s">
        <div class="proj-img-wrap">
          <div class="proj-img-fallback"><i class="bi bi-robot"></i><span>Deteksi Kerusakan Jalan</span></div>
          <div class="proj-overlay">
            <div class="proj-overlay-tags"><span class="proj-overlay-tag">YOLOv11</span><span class="proj-overlay-tag">Computer Vision</span></div>
            <div class="proj-overlay-cta"><i class="bi bi-eye"></i> Detail Proyek</div>
          </div>
        </div>
        <div class="proj-body">
          <div class="proj-platform"><i class="bi bi-cpu"></i> Artificial Intelligence</div>
          <div class="proj-name">Road Damage Detection</div>
          <div class="proj-desc">Proyek Computer Vision yang melatih dataset kerusakan jalan menggunakan arsitektur mutakhir YOLOv11.</div>
          <div class="proj-footer">
            <div class="proj-tools"><span class="proj-tool">Python</span><span class="proj-tool">Roboflow</span></div>
            <div class="proj-arrow"><i class="bi bi-arrow-up-right"></i></div>
          </div>
        </div>
      </div>

      <div class="proj-card glass-card reveal" data-category="web" data-index="2" style="transition-delay:.15s">
        <div class="proj-img-wrap">
          <div class="proj-img-fallback"><i class="bi bi-people"></i><span>Aliqa Web System</span></div>
          <div class="proj-overlay">
            <div class="proj-overlay-tags"><span class="proj-overlay-tag">Web Dev</span><span class="proj-overlay-tag">Backend</span></div>
            <div class="proj-overlay-cta"><i class="bi bi-eye"></i> Detail Proyek</div>
          </div>
        </div>
        <div class="proj-body">
          <div class="proj-platform"><i class="bi bi-globe2"></i> Web Application</div>
          <div class="proj-name">Sistem Presensi Aliqa</div>
          <div class="proj-desc">Pengelolaan controller backend untuk manajemen pengguna, autentikasi presensi, dan aktivitas komunitas.</div>
          <div class="proj-footer">
            <div class="proj-tools"><span class="proj-tool">Laravel</span><span class="proj-tool">Database</span></div>
            <div class="proj-arrow"><i class="bi bi-arrow-up-right"></i></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div id="proj-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-el">
  <div class="modal-wrap">
    <button class="modal-close" id="modal-close-btn" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
    <div class="modal-box">
      <div id="modal-media"></div>
      <div class="modal-body">
        <div class="modal-platform" id="modal-platform"></div>
        <div class="modal-title"  id="modal-title-el"></div>
        <div class="modal-desc"   id="modal-desc"></div>
        <div class="modal-tools"  id="modal-tools"></div>
      </div>
    </div>
  </div>
</div>

<section id="github-section">
  <div class="container-xl">
    <div class="reveal"><div class="sec-label">Open Source</div><h2 class="sec-title">Profil <em>GitHub</em></h2></div>
    <div id="github-content" style="margin-top:48px;">
      <div class="github-top">
        <div class="skeleton gh-sk-avatar"></div>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <div class="skeleton" style="width:200px;height:28px;"></div>
          <div class="skeleton" style="width:300px;height:16px;"></div>
        </div>
      </div>
      <div class="repo-grid">
        <div class="skeleton repo-sk"></div><div class="skeleton repo-sk"></div><div class="skeleton repo-sk"></div>
      </div>
    </div>
    <div id="github-err" style="display:none;" class="api-error"><i class="bi bi-exclamation-circle"></i> Tidak dapat memuat data GitHub saat ini.</div>
    <span class="api-badge"><i class="bi bi-plug-fill"></i> Live dari GitHub API</span>
  </div>
</section>

<section id="quote-section">
  <div class="container-xl">
    <div class="quote-inner reveal">
      <div class="sec-label" style="justify-content:center;">Quote of the Day</div>
      <div id="q-loading">
        <div class="skeleton q-sk"></div><div class="skeleton q-sk2"></div><div class="skeleton q-sk3"></div>
      </div>
      <blockquote id="q-display" style="display:none;">
        <p id="quote-text"></p>
        <footer id="quote-author" style="margin-top:24px;"></footer>
      </blockquote>
      <button id="quote-refresh"><i class="bi bi-arrow-clockwise"></i> Quote Baru</button>
    </div>
  </div>
</section>

<section id="marquee-section" aria-hidden="true">
  <div class="marquee-track">
    <span class="marquee-item">Web Development <span class="sep">✦</span></span>
    <span class="marquee-item">Laravel Framework <span class="sep">✦</span></span>
    <span class="marquee-item">PHP 8 <span class="sep">✦</span></span>
    <span class="marquee-item">Computer Vision <span class="sep">✦</span></span>
    <span class="marquee-item">YOLOv11 <span class="sep">✦</span></span>
    <span class="marquee-item">MySQL <span class="sep">✦</span></span>
    <span class="marquee-item">Web Development <span class="sep">✦</span></span>
    <span class="marquee-item">Laravel Framework <span class="sep">✦</span></span>
    <span class="marquee-item">PHP 8 <span class="sep">✦</span></span>
  </div>
</section>

<section id="contact">
  <div class="container-xl">
    <div class="reveal" style="text-align:center;margin-bottom:64px;">
      <div class="sec-label" style="justify-content:center;">Kontak</div>
      <h2 class="sec-title">Mari <em>Terhubung</em></h2>
      <p style="color:var(--muted);margin-top:16px;max-width:480px;margin-left:auto;margin-right:auto;font-size:.95rem;">Terbuka untuk kolaborasi atau diskusi seputar Web Development dan AI.</p>
    </div>
    <div class="contact-grid">
      <div class="contact-info reveal-left">
        <div class="contact-info-item"><div class="ci-icon glass-card"><i class="bi bi-github"></i></div><div><div class="ci-label">GitHub</div><div class="ci-value"><a href="https://github.com/dekaaa115" target="_blank">github.com/dekaaa115</a></div></div></div>
        <div class="contact-info-item"><div class="ci-icon glass-card"><i class="bi bi-geo-alt-fill"></i></div><div><div class="ci-label">Lokasi</div><div class="ci-value">Purbalingga, Jawa Tengah</div></div></div>
        <div class="contact-info-item"><div class="ci-icon glass-card"><i class="bi bi-mortarboard-fill"></i></div><div><div class="ci-label">Institusi</div><div class="ci-value">Universitas Telkom Purwokerto</div></div></div>
      </div>
      <div class="reveal-right">
        <form class="contact-form" id="contact-form" novalidate>
          <div class="form-row">
            <div class="form-group"><label for="cf-name">Nama</label><input type="text" id="cf-name" required/></div>
            <div class="form-group"><label for="cf-email">Email</label><input type="email" id="cf-email" required/></div>
          </div>
          <div class="form-group"><label for="cf-msg">Pesan</label><textarea id="cf-msg" required></textarea></div>
          <button type="submit" class="btn-primary-accent" style="align-self:flex-start;"><i class="bi bi-send-fill"></i> Kirim Menggunakan AJAX</button>
          <div id="form-success"><i class="bi bi-check-circle-fill"></i> Pesan terkirim!</div>
        </form>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="footer-inner">
    <div class="footer-logo">Muhammad Deka Maulana</div>
    <div class="footer-copy">© 2026 Muhammad Deka Maulana · Web Developer</div>
    <div class="footer-links">
      <a href="https://github.com/dekaaa115" target="_blank" rel="noopener"><i class="bi bi-github"></i></a>
    </div>
  </div>
</footer>
<button class="back-to-top" id="backToTop" aria-label="Ke atas"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
'use strict';

window.addEventListener('load',()=>{
  setTimeout(()=>{
    const p=document.getElementById('preloader');
    p.classList.add('done');
    setTimeout(()=>p.remove(),800);
    initSkillBars();
  },1200);
});

(()=>{
  const d=document.getElementById('cursor-dot'),r=document.getElementById('cursor-ring');
  let mx=0,my=0,rx=0,ry=0;
  document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;});
  (function loop(){
    rx+=(mx-rx)*.15; ry+=(my-ry)*.15;
    d.style.left=mx+'px'; d.style.top=my+'px';
    r.style.left=rx+'px'; r.style.top=ry+'px';
    requestAnimationFrame(loop);
  })();
  document.querySelectorAll('a,button,.skill-card,.edu-card,.tl-item,.repo-card,.proj-card').forEach(el=>{
    el.addEventListener('mouseenter',()=>document.body.classList.add('cursor-hover'));
    el.addEventListener('mouseleave',()=>document.body.classList.remove('cursor-hover'));
  });
})();

const nav=document.getElementById('navbar'),btt=document.getElementById('backToTop');
window.addEventListener('scroll',()=>{
  nav.classList.toggle('scrolled',scrollY>30);
  btt.classList.toggle('show',scrollY>400);
},{passive:true});
btt.addEventListener('click',()=>window.scrollTo({top:0,behavior:'smooth'}));

const ham=document.getElementById('hamburger'),mm=document.getElementById('mobile-menu');
ham.addEventListener('click',()=>mm.classList.toggle('open'));
function closeMobileMenu(){mm.classList.remove('open');}

(()=>{
  const root=document.documentElement,icon=document.getElementById('theme-icon');
  const saved=localStorage.getItem('theme-deka')||'dark';
  root.setAttribute('data-theme',saved);
  icon.className=saved==='dark'?'bi bi-moon-stars-fill':'bi bi-sun-fill';
  document.getElementById('theme-toggle').addEventListener('click',()=>{
    const n=root.getAttribute('data-theme')==='dark'?'light':'dark';
    root.setAttribute('data-theme',n);
    icon.className=n==='dark'?'bi bi-moon-stars-fill':'bi bi-sun-fill';
    localStorage.setItem('theme-deka',n);
  });
})();

const revealObs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      const d=parseFloat(e.target.style.transitionDelay)||0;
      setTimeout(()=>e.target.classList.add('visible'),d*1000);
      revealObs.unobserve(e.target);
    }
  });
},{threshold:.1});
document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el=>revealObs.observe(el));

function initSkillBars(){
  const o=new IntersectionObserver(entries=>{
    entries.forEach(e=>{
      if(e.isIntersecting){setTimeout(()=>{e.target.style.width=e.target.dataset.width;},300);o.unobserve(e.target);}
    });
  },{threshold:.3});
  document.querySelectorAll('.skill-bar').forEach(b=>o.observe(b));
}

(function loadWeather(){
  const WMO={ 0:'Cerah',1:'Sebagian Cerah',2:'Berawan',3:'Mendung',61:'Hujan Ringan',63:'Hujan Sedang',65:'Hujan Lebat',95:'Badai Petir' };
  const WMO_ICON={ 0:'☀️',1:'🌤',2:'⛅',3:'☁️',61:'🌦',63:'🌧',65:'🌧',95:'⛈' };
  fetch('https://api.open-meteo.com/v1/forecast?latitude=-7.42&longitude=109.24&current=temperature_2m,relative_humidity_2m,weathercode,windspeed_10m&timezone=Asia%2FJakarta')
    .then(r=>r.json())
    .then(data=>{
      const c=data.current, code=c.weathercode;
      document.getElementById('ww-body').innerHTML=
        `<div class="ww-icon">${WMO_ICON[code]||'🌡'}</div>
         <div class="ww-temp">${Math.round(c.temperature_2m)}°C</div>
         <div class="ww-meta">${WMO[code]||'Real-time'}<br>💧 ${c.relative_humidity_2m}% &nbsp; 💨 ${c.windspeed_10m} km/h</div>`;
    }).catch(()=>document.getElementById('ww-body').innerHTML='<span class="api-error">Gagal memuat cuaca</span>');
})();

(function loadGitHub(){
  const USER='dekaaa115';
  const cont=document.getElementById('github-content');
  const err=document.getElementById('github-err');

  Promise.all([
    fetch(`https://api.github.com/users/${USER}`),
    fetch(`https://api.github.com/users/${USER}/repos?sort=updated&per_page=6`)
  ]).then(async([uR,rR])=>{
    if(!uR.ok) throw new Error();
    const user=await uR.json(), repos=rR.ok?await rR.json():[];
    const reposHTML=repos.map(r=>`
      <a href="${r.html_url}" target="_blank" class="repo-card glass-card">
        <div class="repo-name"><i class="bi bi-folder2-open"></i> ${r.name}</div>
        <div class="repo-desc">${r.description||'Tidak ada deskripsi.'}</div>
        <div class="repo-footer">
          ${r.language?`<div class="repo-lang"><span class="lang-dot" style="background:var(--accent)"></span>${r.language}</div>`:''}
          <div class="repo-stars"><i class="bi bi-star"></i>${r.stargazers_count}</div>
        </div>
      </a>`).join('');

    cont.innerHTML=`
      <div class="github-top">
        <img src="${user.avatar_url}" alt="${user.login}" class="github-avatar"/>
        <div>
          <div class="github-name">${user.name||user.login}</div>
          <div class="github-bio">${user.bio||'Web Developer'}</div>
          <div class="github-stats">
            <div class="gh-stat"><div class="gh-num">${user.public_repos}</div><div class="gh-lbl">Repos</div></div>
            <div class="gh-stat"><div class="gh-num">${user.followers}</div><div class="gh-lbl">Followers</div></div>
          </div>
          <a href="${user.html_url}" target="_blank" class="github-link"><i class="bi bi-github"></i> github.com/${user.login}</a>
        </div>
      </div>
      <div class="repo-grid">${reposHTML}</div>`;
  }).catch(()=>{ cont.innerHTML=''; err.style.display='block'; });
})();

(function initQuote(){
  const textEl=document.getElementById('quote-text'), authEl=document.getElementById('quote-author');
  const dispEl=document.getElementById('q-display'), loadEl=document.getElementById('q-loading');
  const btnEl=document.getElementById('quote-refresh');

  function fetchQuote(){
    btnEl.classList.add('spinning'); loadEl.style.display='block'; dispEl.style.display='none';
    fetch('https://dummyjson.com/quotes/'+(Math.floor(Math.random()*100)+1))
      .then(r=>r.json()).then(d=>{
        textEl.textContent=`"${d.quote}"`; authEl.textContent=`— ${d.author}`;
        loadEl.style.display='none'; dispEl.style.display='block'; btnEl.classList.remove('spinning');
      }).catch(()=>{
        textEl.textContent='"Kode yang bersih dan rapi merupakan kunci skalabilitas."'; authEl.textContent='— Anonymous';
        loadEl.style.display='none'; dispEl.style.display='block'; btnEl.classList.remove('spinning');
      });
  }
  fetchQuote(); btnEl.addEventListener('click',fetchQuote);
})();

(function initPortfolio(){
  const PROJECTS=[
    {index:0, name:'FootVibe Store', platform:'Web App', category:'web', desc:'Platform e-commerce dengan struktur MVC Laravel.', tools:['Laravel','PHP']},
    {index:1, name:'Road Damage Detection', platform:'AI Model', category:'ai', desc:'Melatih dataset kerusakan jalan menggunakan arsitektur YOLOv11.', tools:['Python','YOLOv11']},
    {index:2, name:'Aliqa Web System', platform:'Web App', category:'web', desc:'Sistem backend presensi dan log aktivitas untuk web berbasis komunitas.', tools:['Laravel','Database']}
  ];

  document.querySelectorAll('.pf-btn').forEach(btn=>{
    btn.addEventListener('click',function(){
      document.querySelectorAll('.pf-btn').forEach(b=>b.classList.remove('active'));
      this.classList.add('active');
      const f=this.dataset.filter;
      document.querySelectorAll('.proj-card').forEach(card=>{
        const show = f==='all' || card.dataset.category===f;
        card.style.opacity = show?'1':'0.2';
        card.style.pointerEvents = show?'auto':'none';
      });
    });
  });

  const modal=document.getElementById('proj-modal'), mMedia=document.getElementById('modal-media');
  const mPlat=document.getElementById('modal-platform'), mTitle=document.getElementById('modal-title-el');
  const mDesc=document.getElementById('modal-desc'), mTools=document.getElementById('modal-tools');

  document.querySelectorAll('.proj-card').forEach(card=>{
    card.addEventListener('click',()=>{
      const p = PROJECTS[parseInt(card.dataset.index)];
      mMedia.innerHTML=`<div class="modal-img-fallback"><i class="bi bi-code-slash"></i><span>${p.name}</span></div>`;
      mPlat.innerHTML=p.platform; mTitle.textContent=p.name; mDesc.textContent=p.desc;
      mTools.innerHTML=p.tools.map(t=>`<span class="modal-tool">${t}</span>`).join('');
      modal.classList.add('open'); document.body.style.overflow='hidden';
    });
  });

  document.getElementById('modal-close-btn').addEventListener('click',()=> {modal.classList.remove('open'); document.body.style.overflow='';});
  modal.addEventListener('click',e=> {if(e.target===modal) {modal.classList.remove('open'); document.body.style.overflow='';}});
})();

// === KODE AJAX UNTUK FORM KONTAK ===
document.getElementById('contact-form').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const btn = this.querySelector('button[type="submit"]');
  const suc = document.getElementById('form-success');
  
  const data = {
    name: document.getElementById('cf-name').value,
    email: document.getElementById('cf-email').value,
    message: document.getElementById('cf-msg').value
  };

  if(!data.name.trim() || !data.email.trim() || !data.message.trim()) {
    alert('Form tidak boleh kosong.');
    return;
  }

  btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
  
  fetch('/kirim-pesan', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify(data)
  })
  .then(async response => {
    // Tangkap error jika Laravel mengembalikan status selain 200 OK
    if (!response.ok) { 
      throw new Error(response.status); 
    }
    return response.json(); 
  })
  .then(result => {
    btn.innerHTML = '<i class="bi bi-send-fill"></i> Kirim Menggunakan AJAX';
    suc.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + (result.message || 'Pesan terkirim!'); 
    suc.style.display = 'block';
    this.reset();
    
    setTimeout(() => { suc.style.display = 'none'; }, 5000);
  })
  .catch(error => {
    console.error('AJAX Error:', error);
    btn.innerHTML = '<i class="bi bi-send-fill"></i> Coba Kirim Ulang';
    
    // Memberikan alert spesifik berdasarkan kode error Laravel
    let pesanError = 'Terjadi kesalahan saat menghubungi server.';
    
    if(error.message === '419') {
        pesanError = 'Error 419: Token kedaluwarsa. \nSolusi: Coba refresh halaman ini, atau jalankan perintah "php artisan optimize:clear" di terminalmu.';
    } else if(error.message === '404') {
        pesanError = 'Error 404: Rute tidak ditemukan. \nSolusi: Pastikan kode Route::post(\'/kirim-pesan\', ...) sudah kamu tambahkan ke dalam file routes/web.php.';
    } else if(error.message === '500') {
        pesanError = 'Error 500: Server Error. \nSolusi: Ada kesalahan penulisan kode PHP di dalam route/controller Laravel kamu.';
    }

    alert(pesanError);
  });
});
</script>
</body>
</html>