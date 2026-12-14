<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7f3">
    <meta name="description" content="Explore Indian agricultural products, spices, grocery, and jewellery for export with Aviom Exim. Share your product specifications and destination for a direct enquiry.">
    <meta property="og:title" content="Aviom Exim | Indian products for global buyers">
    <meta property="og:description" content="Agricultural products, spices, grocery, and jewellery from India. Tell us what your market needs.">
    <meta property="og:type" content="website">
    <title>Aviom Exim | Indian products for global buyers</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #10284d;
            --muted: #627286;
            --green: #098b4a;
            --green-dark: #07653a;
            --lime: #d9f36b;
            --orange: #e7a52e;
            --paper: #f6f8f6;
            --white: #fff;
            --line: rgba(16, 39, 25, .12);
            --font-body: "DM Sans", sans-serif;
            --font-display: "Manrope", sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 100px; }
        body {
            margin: 0;
            color: var(--ink);
            background: var(--paper);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        .shell { width: min(1200px, calc(100% - 64px)); margin-inline: auto; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--green-dark);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .eyebrow::before { width: 23px; height: 1px; background: var(--orange); content: ""; }
        .button {
            display: inline-flex;
            min-height: 52px;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 23px;
            border: 1px solid transparent;
            border-radius: 999px;
            background: var(--green);
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }
        .button:hover { transform: translateY(-2px); background: var(--green-dark); box-shadow: 0 12px 25px rgba(17, 107, 54, .18); }
        .button svg, .text-link svg { width: 16px; height: 16px; }
        .text-link { display: inline-flex; align-items: center; gap: 9px; color: var(--ink); font-size: 13px; font-weight: 700; }
        .text-link svg { transition: transform .2s ease; }
        .text-link:hover svg { transform: translateX(4px); }

        .topline { height: 38px; background: #10284d; color: rgba(255,255,255,.82); font-size: 10px; letter-spacing: .05em; }
        .topline-inner { display: flex; height: 100%; align-items: center; justify-content: space-between; }
        .topline-note { display: flex; align-items: center; gap: 9px; }
        .live-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--lime); box-shadow: 0 0 0 4px rgba(215,244,91,.12); }
        .topline-right { display: flex; align-items: center; gap: 22px; color: rgba(255,255,255,.74); }
        .topline-right a { display: inline-flex; align-items: center; gap: 7px; transition: color .2s ease; }
        .topline-right a:hover { color: var(--lime); }
        .topline-right svg { width: 13px; height: 13px; }
        .site-header { position: sticky; z-index: 20; top: 0; border-bottom: 1px solid rgba(16,39,25,.07); background: rgba(246,247,243,.9); backdrop-filter: blur(18px); }
        .nav { display: flex; height: 78px; align-items: center; justify-content: space-between; }
        .brand { display: inline-flex; width: 142px; height: 78px; flex: 0 0 auto; align-items: center; }
        .brand img { display: block; width: 100%; height: 100%; object-fit: contain; }
        .nav-links { display: flex; align-items: center; gap: 36px; margin-left: auto; margin-right: 36px; }
        .nav-links a { color: #43534a; font-size: 12px; font-weight: 600; transition: color .2s ease; }
        .nav-links a:hover { color: var(--green); }
        .nav .button { min-height: 43px; padding-inline: 19px; font-size: 11px; }
        .menu-toggle { display: none; width: 42px; height: 42px; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 50%; background: transparent; color: var(--ink); }

        .hero { position: relative; overflow: hidden; padding: 68px 0 76px; }
        .hero::before { position: absolute; top: -210px; right: -210px; width: 550px; height: 550px; border: 1px solid rgba(22,139,72,.09); border-radius: 50%; content: ""; }
        .hero::after { position: absolute; top: -145px; right: -145px; width: 420px; height: 420px; border: 1px solid rgba(22,139,72,.08); border-radius: 50%; content: ""; }
        .hero-grid { position: relative; z-index: 1; display: grid; grid-template-columns: .91fr 1.09fr; align-items: center; gap: 66px; }
        .hero-copy { padding: 8px 0 12px; }
        .hero h1 { max-width: 610px; margin: 22px 0 20px; font-family: var(--font-display); font-size: clamp(45px, 5.2vw, 68px); font-weight: 700; letter-spacing: -.075em; line-height: 1.04; }
        .hero h1 span { color: var(--green); }
        .hero-description { max-width: 455px; margin: 0; color: var(--muted); font-size: 14px; line-height: 1.85; }
        .hero-actions { display: flex; align-items: center; gap: 28px; margin-top: 31px; }
        .hero-proof { display: flex; align-items: center; gap: 10px; margin-top: 31px; color: #53647a; font-size: 11px; }
        .hero-proof svg { width: 17px; height: 17px; flex: 0 0 auto; color: var(--green); }
        .hero-proof strong { color: var(--ink); }
        .hero-actions .button { box-shadow: 0 10px 24px rgba(9,139,74,.19); }
        .hero-call { display: inline-flex; align-items: center; gap: 8px; color: var(--ink); font-size: 12px; font-weight: 700; }
        .hero-call svg { width: 16px; height: 16px; color: var(--green); }
        .hero-visual { position: relative; perspective: 1300px; }
        .photo-stage {
            position: relative;
            min-height: 510px;
            overflow: hidden;
            border: 8px solid rgba(255,255,255,.72);
            border-radius: 23px;
            background: #d5e0dc;
            box-shadow: 0 35px 75px rgba(18,46,29,.17), 0 5px 15px rgba(18,46,29,.06);
            transform: rotateY(-4deg) rotateX(1deg);
            transform-style: preserve-3d;
            transition: transform .6s cubic-bezier(.2,.8,.2,1);
        }
        .hero-visual:hover .photo-stage { transform: rotateY(-1deg) rotateX(0) translateY(-5px); }
        .photo-stage::after { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(10,33,23,.02) 28%, rgba(10,33,23,.53) 100%); content: ""; }
        .hero-photo { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center; }
        .photo-caption { position: absolute; z-index: 1; right: 29px; bottom: 29px; left: 31px; display: flex; align-items: end; justify-content: space-between; color: white; transform: translateZ(30px); }
        .photo-caption small { display: block; margin-bottom: 8px; color: rgba(255,255,255,.7); font-size: 9px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .photo-caption strong { font-family: var(--font-display); font-size: 21px; font-weight: 600; letter-spacing: -.04em; }
        .photo-arrow { display: grid; width: 42px; height: 42px; place-items: center; border: 1px solid rgba(255,255,255,.45); border-radius: 50%; background: rgba(255,255,255,.15); backdrop-filter: blur(8px); }
        .photo-arrow svg { width: 17px; }
        .float-card { position: absolute; z-index: 2; display: flex; align-items: center; gap: 12px; border: 1px solid rgba(255,255,255,.78); background: rgba(255,255,255,.9); box-shadow: 0 15px 35px rgba(17,44,28,.15); backdrop-filter: blur(14px); }
        .float-card-category { top: 35px; left: -34px; padding: 12px 16px 12px 12px; border-radius: 14px; transform: translateZ(60px); animation: float 5s ease-in-out infinite; }
        .category-icon { display: grid; width: 37px; height: 37px; place-items: center; border-radius: 11px; background: #eaf5e9; color: var(--green); }
        .category-icon svg { width: 18px; height: 18px; }
        .float-card small { display: block; color: #768178; font-size: 9px; }
        .float-card strong { display: block; margin-top: 3px; font-size: 11px; }
        .float-card-market { right: -23px; bottom: 79px; padding: 13px 15px; border-radius: 13px; transform: translateZ(70px); }
        .india-mark { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 50%; background: #fff2dd; color: #b67a15; font-size: 13px; font-weight: 800; }
        .orbit { position: absolute; z-index: -1; top: 50%; left: 50%; width: 107%; height: 72%; border: 1px solid rgba(22,139,72,.13); border-radius: 50%; transform: translate(-50%,-50%) rotate(-24deg); }
        .orbit::after { position: absolute; top: 18%; right: 13%; width: 10px; height: 10px; border: 3px solid var(--paper); border-radius: 50%; background: var(--orange); box-shadow: 0 0 0 5px rgba(228,164,44,.16); content: ""; }
        @keyframes float { 0%, 100% { transform: translateY(0) translateZ(60px); } 50% { transform: translateY(-8px) translateZ(60px); } }

        .trustbar { padding: 19px 0; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); background: rgba(255,255,255,.72); }
        .trustbar-inner { display: flex; align-items: center; justify-content: space-between; gap: 22px; }
        .trustbar-label { color: #758078; font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .trust-pill { display: flex; align-items: center; gap: 9px; color: #45554a; font-size: 11px; font-weight: 600; }
        .trust-pill svg { width: 16px; height: 16px; color: var(--green); }

        .section { padding: 106px 0; }
        .section-heading { display: flex; align-items: end; justify-content: space-between; gap: 36px; margin-bottom: 40px; }
        .section-heading h2 { max-width: 550px; margin: 14px 0 0; font-family: var(--font-display); font-size: clamp(35px, 4vw, 51px); font-weight: 600; letter-spacing: -.065em; line-height: 1.08; }
        .section-heading p { max-width: 370px; margin: 0 0 5px; color: var(--muted); font-size: 13px; line-height: 1.8; }
        .service-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .service-card { position: relative; overflow: hidden; padding: 0 23px 24px; border: 1px solid var(--line); border-radius: 17px; background: rgba(255,255,255,.86); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .service-card:hover { transform: translateY(-6px); border-color: rgba(22,139,72,.22); box-shadow: 0 22px 45px rgba(20,54,32,.08); }
        .service-photo { position: relative; height: 155px; overflow: hidden; margin: 0 -23px 21px; background: #e2e8e4; }
        .service-photo img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .service-card:hover .service-photo img { transform: scale(1.045); }
        .service-photo::after { position: absolute; inset: 45% 0 0; background: linear-gradient(180deg, transparent, rgba(10,32,28,.32)); content: ""; }
        .service-number { position: absolute; top: 13px; right: 13px; padding: 7px 9px; border-radius: 999px; background: rgba(255,255,255,.92); color: #53647a; font-size: 9px; font-weight: 700; letter-spacing: .1em; }
        .service-card h3 { margin: 0 0 9px; font-family: var(--font-display); font-size: 18px; font-weight: 700; letter-spacing: -.035em; }
        .service-card p { max-width: 300px; margin: 0; color: var(--muted); font-size: 12px; line-height: 1.8; }
        .service-card .text-link { margin-top: 17px; font-size: 11px; }

        .about-band { position: relative; overflow: hidden; padding: 78px 0; background: #10284d; color: white; }
        .about-band::before { position: absolute; top: -220px; right: 5%; width: 520px; height: 520px; border: 1px solid rgba(255,255,255,.09); border-radius: 50%; content: ""; }
        .about-band::after { position: absolute; top: -150px; right: calc(5% + 70px); width: 380px; height: 380px; border: 1px solid rgba(255,255,255,.07); border-radius: 50%; content: ""; }
        .about-grid { position: relative; z-index: 1; display: grid; grid-template-columns: .95fr 1.05fr; align-items: center; gap: 90px; }
        .about-visual { position: relative; min-height: 370px; }
        .about-image { position: absolute; inset: 0 36px 0 0; overflow: hidden; border-radius: 18px 90px 18px 18px; background: #375d49; }
        .about-image img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.8); }
        .about-image::after { position: absolute; inset: 0; background: linear-gradient(0deg,rgba(8,28,18,.3),transparent 65%); content: ""; }
        .about-note { position: absolute; right: 0; bottom: 26px; display: flex; width: 200px; align-items: center; gap: 12px; padding: 16px; border-radius: 12px; background: var(--lime); color: var(--ink); box-shadow: 0 16px 35px rgba(0,0,0,.2); }
        .about-note svg { flex: 0 0 auto; width: 22px; height: 22px; }
        .about-note strong { font-family: var(--font-display); font-size: 12px; line-height: 1.35; }
        .about-copy .eyebrow { color: #c0e8a9; }
        .about-copy h2 { max-width: 540px; margin: 16px 0 18px; font-family: var(--font-display); font-size: clamp(37px, 4vw, 52px); font-weight: 600; letter-spacing: -.065em; line-height: 1.08; }
        .about-copy > p { max-width: 490px; margin: 0; color: rgba(255,255,255,.65); font-size: 13px; line-height: 1.9; }
        .about-points { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 24px; margin-top: 29px; }
        .about-point { display: flex; align-items: center; gap: 9px; color: rgba(255,255,255,.85); font-size: 11px; font-weight: 600; }
        .about-point svg { width: 15px; height: 15px; color: var(--lime); }

        .process { background: #eef1e9; }
        .process-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; margin-top: 47px; }
        .process-step { position: relative; padding: 0 34px 0 0; }
        .process-step:not(:last-child)::after { position: absolute; top: 24px; right: 27px; left: 71px; height: 1px; background: #cbd4c8; content: ""; }
        .step-index { position: relative; z-index: 1; display: grid; width: 49px; height: 49px; place-items: center; border: 1px solid #cbd8cb; border-radius: 50%; background: #eef1e9; color: var(--green-dark); font-family: var(--font-display); font-size: 13px; font-weight: 700; }
        .process-step h3 { margin: 22px 0 9px; font-family: var(--font-display); font-size: 17px; letter-spacing: -.03em; }
        .process-step p { max-width: 300px; margin: 0; color: var(--muted); font-size: 12px; line-height: 1.8; }

        .contact { padding: 90px 0; }
        .contact-card { position: relative; display: flex; min-height: 280px; overflow: hidden; align-items: center; justify-content: space-between; gap: 30px; padding: 56px 66px; border-radius: 22px; background: linear-gradient(120deg, #e1f3a5, #c8ed75); }
        .contact-card::before { position: absolute; top: -170px; right: 17%; width: 390px; height: 390px; border: 1px solid rgba(16,39,25,.13); border-radius: 50%; content: ""; }
        .contact-card::after { position: absolute; top: -110px; right: calc(17% + 58px); width: 270px; height: 270px; border: 1px solid rgba(16,39,25,.1); border-radius: 50%; content: ""; }
        .contact-copy { position: relative; z-index: 1; }
        .contact-copy .eyebrow { color: #375720; }
        .contact-copy h2 { max-width: 550px; margin: 14px 0 10px; font-family: var(--font-display); font-size: clamp(34px, 4vw, 48px); font-weight: 600; letter-spacing: -.07em; line-height: 1.05; }
        .contact-copy p { max-width: 490px; margin: 0; color: #536147; font-size: 13px; line-height: 1.75; }
        .contact-card .button { position: relative; z-index: 1; flex: 0 0 auto; background: var(--ink); }
        .contact-card .button:hover { background: var(--green-dark); }
        .contact-options { position: relative; z-index: 1; display: flex; flex: 0 0 auto; flex-direction: column; gap: 12px; }
        .contact-link { display: inline-flex; align-items: center; gap: 10px; color: var(--ink); font-size: 12px; font-weight: 700; }
        .contact-link svg { width: 17px; height: 17px; }
        .contact-link:hover { color: var(--green-dark); }
        .contact-orb { position: absolute; right: 34%; bottom: -101px; width: 210px; height: 210px; border-radius: 50%; background: radial-gradient(circle at 30% 28%, rgba(255,255,255,.7), rgba(22,139,72,.18) 44%, rgba(16,39,25,.13) 76%); filter: blur(1px); }

        .footer { padding: 26px 0 31px; border-top: 1px solid var(--line); }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 24px; }
        .footer-brand { display: flex; align-items: center; gap: 12px; }
        .footer-brand img { width: 125px; height: 70px; object-fit: contain; }
        .footer-brand span { color: var(--muted); font-size: 10px; }
        .footer-links { display: flex; gap: 24px; color: #59665d; font-size: 10px; }
        .footer-bottom { color: #8a938c; font-size: 10px; }
        .footer-social { display: flex; align-items: center; gap: 15px; color: #526179; font-size: 10px; font-weight: 600; }
        .footer-social a { display: inline-flex; align-items: center; gap: 6px; }
        .footer-social a:hover { color: var(--green); }
        .footer-social svg { width: 14px; height: 14px; }
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .65s ease, transform .65s cubic-bezier(.2,.8,.2,1); }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }

        @media (max-width: 900px) {
            .shell { width: min(100% - 44px, 700px); }
            .nav-links { gap: 20px; margin-right: 20px; }
            .hero { padding: 62px 0 70px; }
            .hero-grid { grid-template-columns: 1fr; gap: 44px; }
            .hero-copy { max-width: 650px; }
            .hero h1 { max-width: 620px; font-size: clamp(56px, 10vw, 78px); }
            .hero-visual { width: min(100%, 620px); margin-inline: auto; }
            .photo-stage { min-height: 440px; transform: none; }
            .hero-visual:hover .photo-stage { transform: translateY(-4px); }
            .float-card-category { left: -15px; }
            .float-card-market { right: -10px; }
            .about-grid { gap: 46px; }
            .about-visual { min-height: 330px; }
            .contact-card { padding: 46px; }
        }
        @media (max-width: 640px) {
            .shell { width: calc(100% - 38px); }
            .topline { height: auto; min-height: 36px; }
            .topline-inner { min-height: 36px; }
            .topline-note { display: none; }
            .topline-right { display: flex; gap: 14px; font-size: 9px; }
            .nav { height: 68px; }
            .brand { width: 124px; height: 68px; }
            .menu-toggle { display: flex; }
            .nav-links { position: absolute; top: 67px; right: 19px; left: 19px; display: none; align-items: stretch; gap: 0; margin: 0; padding: 9px 18px; border: 1px solid var(--line); border-radius: 14px; background: var(--paper); box-shadow: 0 18px 40px rgba(16,39,25,.12); }
            .nav-links.is-open { display: flex; flex-direction: column; }
            .nav-links a { padding: 13px 0; border-bottom: 1px solid var(--line); }
            .nav-links a:last-child { border-bottom: 0; }
            .nav > .button { display: none; }
            .hero { padding: 49px 0 55px; }
            .hero-grid { gap: 36px; }
            .hero h1 { margin-top: 17px; font-size: clamp(46px, 12vw, 66px); }
            .hero-description { font-size: 13px; }
            .hero-actions { flex-wrap: wrap; gap: 18px; margin-top: 25px; }
            .hero-actions { align-items: flex-start; flex-direction: column; }
            .photo-stage { min-height: 360px; border-width: 5px; border-radius: 18px; }
            .float-card-category { top: 22px; left: -8px; }
            .float-card-market { right: -5px; bottom: 80px; }
            .photo-caption { right: 20px; bottom: 22px; left: 22px; }
            .photo-caption strong { font-size: 18px; }
            .trustbar-inner { flex-wrap: wrap; justify-content: flex-start; gap: 15px 20px; }
            .trustbar-label { flex-basis: 100%; }
            .trust-pill { font-size: 10px; }
            .section { padding: 72px 0; }
            .section-heading { display: block; margin-bottom: 29px; }
            .section-heading h2 { margin-top: 12px; font-size: 38px; }
            .section-heading p { margin-top: 15px; font-size: 12px; }
            .service-grid { grid-template-columns: 1fr; gap: 11px; }
            .service-card { padding: 0 20px 21px; }
            .service-photo { height: 170px; margin: 0 -20px 20px; }
            .about-band { padding: 66px 0; }
            .about-grid { grid-template-columns: 1fr; gap: 37px; }
            .about-visual { min-height: 300px; }
            .about-image { right: 25px; }
            .about-copy h2 { font-size: 39px; }
            .about-points { gap: 14px 10px; }
            .about-point { font-size: 10px; }
            .process-grid { grid-template-columns: 1fr; gap: 30px; margin-top: 34px; }
            .process-step { display: grid; grid-template-columns: 49px 1fr; column-gap: 17px; padding: 0; }
            .process-step:not(:last-child)::after { top: 50px; bottom: -31px; left: 24px; width: 1px; height: auto; }
            .step-index { grid-row: span 2; }
            .process-step h3 { margin: 2px 0 6px; }
            .process-step p { max-width: none; }
            .contact { padding: 63px 0; }
            .contact-card { min-height: 295px; align-items: flex-start; flex-direction: column; justify-content: center; gap: 25px; padding: 36px 27px; border-radius: 18px; }
            .contact-copy h2 { font-size: 39px; }
            .contact-orb { right: -60px; bottom: -110px; }
            .footer-inner { align-items: flex-start; flex-direction: column; gap: 16px; }
            .footer-links { gap: 17px; }
            .footer-bottom { margin-left: 4px; }
            .footer-social { flex-wrap: wrap; }
            .contact-options { align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>
    <div class="topline">
        <div class="shell topline-inner">
            <div class="topline-note"><span class="live-dot"></span> INDIA-ROOTED. GLOBALLY CONNECTED.</div>
            <div class="topline-right">
                <a href="tel:+918460217965" aria-label="Call Aviom Exim at +91 84602 17965">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6.3 3.2 8.5 6l-1.3 1.6c.8 1.6 2 2.8 3.6 3.6l1.6-1.3 2.8 2.2-.8 2.6c-.2.5-.7.8-1.2.8C7.6 14.8 3.8 11 3.1 5.4c-.1-.5.2-1 .8-1.2l2.4-1Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    +91 84602 17965
                </a>
                <a href="https://www.linkedin.com/company/aviom-exim/?viewAsMember=true" target="_blank" rel="noopener noreferrer" aria-label="Visit Aviom Exim on LinkedIn">LinkedIn</a>
            </div>
        </div>
    </div>

    <header class="site-header">
        <nav class="shell nav" aria-label="Main navigation">
            <a class="brand" href="#home" aria-label="Aviom Exim home">
                <img src="{{ asset('images/aviom-exim-logo.png') }}" alt="Aviom Exim">
            </a>
            <div class="nav-links" id="nav-links">
                <a href="#about">Who we are</a>
                <a href="#services">Product categories</a>
                <a href="#process">How to enquire</a>
            </div>
            <a class="button" href="https://wa.me/918460217965?text=Hello%20Aviom%20Exim%2C%20I%27d%20like%20to%20discuss%20a%20trade%20enquiry." target="_blank" rel="noopener noreferrer">
                WhatsApp us
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="nav-links">
                <svg viewBox="0 0 20 20" width="18" height="18" fill="none" aria-hidden="true"><path d="M3 6h14M3 10h14M3 14h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </button>
        </nav>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="shell hero-grid">
                <div class="hero-copy reveal">
                    <span class="eyebrow">Indian exports · For global buyers</span>
                    <h1>India’s products,<br><span>ready for your market.</span></h1>
                    <p class="hero-description">Explore agricultural produce, spices and grocery, and jewellery from India. Tell us the product, specifications, quantity, and destination to start a direct export enquiry.</p>
                    <div class="hero-actions">
                        <a class="button" href="https://wa.me/918460217965?text=Hello%20Aviom%20Exim%2C%20I%27d%20like%20to%20discuss%20a%20trade%20enquiry." target="_blank" rel="noopener noreferrer">
                            Discuss your requirement
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a class="hero-call" href="tel:+918460217965">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6.3 3.2 8.5 6l-1.3 1.6c.8 1.6 2 2.8 3.6 3.6l1.6-1.3 2.8 2.2-.8 2.6c-.2.5-.7.8-1.2.8C7.6 14.8 3.8 11 3.1 5.4c-.1-.5.2-1 .8-1.2l2.4-1Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Call +91 84602 17965
                        </a>
                    </div>
                    <div class="hero-proof">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m10 2 6 2.5v4.7c0 3.8-2.6 6.7-6 8.8-3.4-2.1-6-5-6-8.8V4.5L10 2Z" stroke="currentColor" stroke-width="1.4"/><path d="m7.2 9.8 1.8 1.8 3.8-4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span><strong>Direct contact.</strong> Clear conversations about your trade needs.</span>
                    </div>
                </div>
                <div class="hero-visual reveal">
                    <div class="orbit"></div>
                    <div class="photo-stage">
                        <img class="hero-photo" src="{{ asset('images/indian-spices.jpg') }}" alt="An assortment of Indian spices, including turmeric, chilli and whole seeds">
                        <div class="photo-caption">
                            <div><small>Indian products · Global buyers</small><strong>Find your next export product.</strong></div>
                            <span class="photo-arrow"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 15 15 5M6 5h9v9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        </div>
                    </div>
                    <div class="float-card float-card-category">
                        <span class="category-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19.5 4.5c-7.5 0-13 3.2-13 9a5 5 0 0 0 5 5c5.8 0 8-6.5 8-14Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M4 20c2.6-4.1 6-7.1 11-10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
                        <span><small>Indian export products</small><strong>Agri · Food · Jewellery</strong></span>
                    </div>
                    <div class="float-card float-card-market">
                        <span class="india-mark">IN</span>
                        <span><small>Enquiries welcome</small><strong>Global buyers</strong></span>
                    </div>
                </div>
            </div>
        </section>

        <div class="trustbar">
            <div class="shell trustbar-inner">
                <span class="trustbar-label">Explore Indian export categories</span>
                <span class="trust-pill">Agricultural products</span>
                <span class="trust-pill">Spices &amp; grocery</span>
                <span class="trust-pill">Jewellery</span>
                <span class="trust-pill">Direct buyer enquiries</span>
            </div>
        </div>

        <section class="section" id="services">
            <div class="shell">
                <div class="section-heading reveal">
                    <div><span class="eyebrow">Product categories</span><h2>Indian products<br>worth discovering.</h2></div>
                    <p>Have a category in mind? Share the product and destination market. We’ll discuss your export enquiry directly and explain the next steps.</p>
                </div>
                <div class="service-grid">
                    <article class="service-card reveal">
                        <div class="service-photo"><img src="{{ asset('images/indian-agriculture.jpg') }}" alt="Golden crop fields in the early morning light" loading="lazy"></div>
                        <span class="service-number">01 / AGRICULTURE</span>
                        <h3>Agriculture &amp; grains</h3>
                        <p>Enquire about Indian agricultural products such as grains, pulses, and other farm produce for your market.</p>
                        <a class="text-link" href="#contact">Enquire about agriculture <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    </article>
                    <article class="service-card reveal">
                        <div class="service-photo"><img src="{{ asset('images/fresh-groceries.jpg') }}" alt="Fresh vegetables and grocery produce displayed at a market" loading="lazy"></div>
                        <span class="service-number">02 / FOOD</span>
                        <h3>Spices &amp; grocery</h3>
                        <p>Explore enquiries for spices, pantry staples, and grocery products. Tell us your preferred product and packaging needs.</p>
                        <a class="text-link" href="#contact">Enquire about food products <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    </article>
                    <article class="service-card reveal">
                        <div class="service-photo"><img src="{{ asset('images/indian-jewellery.jpg') }}" alt="Gold-tone jewellery photographed as a product" loading="lazy"></div>
                        <span class="service-number">03 / JEWELLERY</span>
                        <h3>Jewellery</h3>
                        <p>Looking for jewellery from India? Share the style, material, quantity, and destination for a focused product enquiry.</p>
                        <a class="text-link" href="#contact">Enquire about jewellery <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-band" id="about">
            <div class="shell about-grid">
                <div class="about-visual reveal">
                    <div class="about-image"><img src="{{ asset('images/indian-agriculture.jpg') }}" alt="A cultivated agricultural field at sunrise" loading="lazy"></div>
                    <div class="about-note"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2.8v18.4M2.8 12h18.4M5.5 5.5l13 13m0-13-13 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg><strong>Local insight.<br>Global perspective.</strong></div>
                </div>
                <div class="about-copy reveal">
                    <span class="eyebrow">India to your market</span>
                    <h2>Product exports, made personal.</h2>
                    <p>Aviom Exim focuses on export products from India, including agricultural goods, spices and grocery, and jewellery. Tell us what your business needs; a useful first enquiry includes product specifications, quantity, packaging, and destination.</p>
                    <div class="about-points">
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Product or commodity</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Agricultural products</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Spices &amp; grocery</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Jewellery</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Global buyer enquiries</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section process" id="process">
            <div class="shell">
                <div class="section-heading reveal">
                    <div><span class="eyebrow">A straightforward enquiry</span><h2>From product idea<br>to export discussion.</h2></div>
                    <p>Share the details that matter to your business. We’ll review your export enquiry and follow up to discuss the next step.</p>
                </div>
                <div class="process-grid">
                    <article class="process-step reveal">
                        <span class="step-index">01</span>
                        <h3>Share the product</h3>
                        <p>Tell us the product or category, destination market, and the quantity you’re considering.</p>
                    </article>
                    <article class="process-step reveal">
                        <span class="step-index">02</span>
                        <h3>Confirm specifications</h3>
                        <p>Include grade, material, packaging, or other specifications that matter for your product.</p>
                    </article>
                    <article class="process-step reveal">
                        <span class="step-index">03</span>
                        <h3>Discuss the enquiry</h3>
                        <p>We’ll get back to you to discuss the requirement, availability, and a suitable next step.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="contact" id="contact">
            <div class="shell">
                <div class="contact-card reveal">
                    <div class="contact-copy">
                        <span class="eyebrow">For international buyers</span>
                        <h2>Looking for products from India?</h2>
                        <p>Tell us what you want to buy and where it needs to go. Include the product, quantity, specifications, packaging, and destination market.</p>
                    </div>
                    <span class="contact-orb" aria-hidden="true"></span>
                    <div class="contact-options">
                        <a class="button" href="https://wa.me/918460217965?text=Hello%20Aviom%20Exim%2C%0A%0AI%27m%20interested%20in%20export%20products%20from%20India.%0A%0AProduct%20or%20category%3A%20%0AProduct%20specifications%3A%20%0APackaging%3A%20%0AQuantity%3A%20%0ADestination%20country%3A%20%0ATarget%20timeline%3A%20" target="_blank" rel="noopener noreferrer">
                            Request an export discussion
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a class="contact-link" href="tel:+918460217965">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6.3 3.2 8.5 6l-1.3 1.6c.8 1.6 2 2.8 3.6 3.6l1.6-1.3 2.8 2.2-.8 2.6c-.2.5-.7.8-1.2.8C7.6 14.8 3.8 11 3.1 5.4c-.1-.5.2-1 .8-1.2l2.4-1Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Call +91 84602 17965
                        </a>
                        <a class="contact-link" href="https://www.linkedin.com/company/aviom-exim/?viewAsMember=true" target="_blank" rel="noopener noreferrer">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 7.5v7M5 5h.01M8.5 14.5v-4a2 2 0 0 1 4 0v4m-4-4v-3m4 7v-4a2 2 0 0 0-4 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 3h14v14H3z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
                            Connect on LinkedIn
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="shell footer-inner">
            <div class="footer-brand">
                <img src="{{ asset('images/aviom-exim-logo.png') }}" alt="" loading="lazy">
                <span>Global trade, rooted in India.</span>
            </div>
            <div class="footer-links"><a href="#about">About</a><a href="#services">Products</a><a href="#process">How to enquire</a><a href="#contact">Contact</a></div>
            <div class="footer-social">
                <a href="tel:+918460217965"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6.3 3.2 8.5 6l-1.3 1.6c.8 1.6 2 2.8 3.6 3.6l1.6-1.3 2.8 2.2-.8 2.6c-.2.5-.7.8-1.2.8C7.6 14.8 3.8 11 3.1 5.4c-.1-.5.2-1 .8-1.2l2.4-1Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>+91 84602 17965</a>
                <a href="https://www.linkedin.com/company/aviom-exim/?viewAsMember=true" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            </div>
            <span class="footer-bottom">&copy; {{ date('Y') }} Aviom Exim. All rights reserved.</span>
        </div>
    </footer>

    <script>
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('#nav-links');

        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
            navLinks.classList.toggle('is-open', !isOpen);
        });

        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Open navigation');
            });
        });

        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            document.querySelectorAll('.reveal').forEach((element) => observer.observe(element));
        } else {
            document.querySelectorAll('.reveal').forEach((element) => element.classList.add('is-visible'));
        }
    </script>
</body>
</html>
