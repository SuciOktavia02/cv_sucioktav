<?php
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Pendidikan - <?= esc($biodata['nama'] ?? '') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
       
        :root{
            --g1: #ffc2d4;
            --g2: #fff4e6;
            --g3: #906a47;
            --dark: #1c1917;
            --muted: #6b7280;
            --glass-alpha: .86;
            --card-shadow: 0 20px 50px rgba(16,24,40,0.12);
            --soft-shadow: 0 10px 30px rgba(16,24,40,0.06);
            --radius-lg: 18px;
            --radius-md: 12px;
            --container-max: 1200px;
            --nav-height: 68px;
            --topbar-offset: var(--nav-height);
        }

       
        html { scroll-behavior: smooth; scroll-padding-top: calc(var(--nav-height) + 12px); }

        html,body{height:100%;}
        body{
            margin:0;
            font-family: "Poppins", system-ui, -apple-system, "Inter", "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color:var(--dark);
            /* Initial background is now set by JS on load */
            background-attachment: fixed;
            -webkit-font-smoothing:antialiased;
            padding-bottom: 60px;
        }
       


        /* NAVBAR (match other pages) */
        .arb-topbar {
            position:fixed;
            top:12px;
            left: 50%;
            transform: translateX(-50%);
            z-index:60;
            width: calc(100% - 32px);
            max-width: var(--container-max);
            padding:.55rem 16px;
            border-radius: 14px;
            background-color: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px) saturate(120%);
            -webkit-backdrop-filter: blur(10px) saturate(120%);
            border: 1px solid rgba(255,255,255,0.18);
            box-shadow: 0 10px 30px rgba(16,24,40,0.06);
            color: var(--dark);
        }

        .arb-container{ max-width:var(--container-max); margin:0 auto; padding:0 12px; display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .arb-brand { display:flex; align-items:center; gap:12px; text-decoration:none; color:var(--dark); }
        .logo{ width:48px; height:48px; border-radius:10px; display:inline-grid; place-items:center; color:#fff; font-weight:800;
            background: linear-gradient(135deg,var(--g1),var(--g3)); box-shadow: 0 10px 30px rgba(144,106,71,0.18); font-family: "Poppins"; letter-spacing: -0.5px; }
        .arb-brand h3 { margin:0; font-size:1.05rem; font-weight:800; line-height:1; }
        .arb-brand .small { font-size:0.8rem; color:var(--muted); margin-top:2px; }

        .arb-nav a.nav-link{
            padding:.45rem .9rem; border-radius:12px; text-decoration:none; color:var(--muted); font-weight:600;
            transition: all .18s cubic-bezier(.2,.8,.2,1);
            display:inline-flex; align-items:center; gap:.5rem; font-size:0.95rem;
        }
        .arb-nav a.nav-link:hover{ transform: translateY(-3px); color:var(--dark); background: rgba(255,255,255,0.05); }
        .arb-nav .active{
            color: #fff;
            background: linear-gradient(90deg, var(--g1), var(--g3));
            box-shadow: 0 10px 30px rgba(144,106,71,0.18);
            font-weight:800;
        }

        .arb-cta{
            background: linear-gradient(90deg, var(--g1), var(--g3));
            color: #fff;
            border-radius:999px;
            padding:.45rem 1.05rem;
            box-shadow: 0 12px 36px rgba(144,106,71,0.18);
            font-weight:800; border:none;
            transition: transform .16s ease, box-shadow .16s ease;
            font-size:0.95rem;
        }

        /* mobile hamburger (only change: lines color blue) */
        .hamburger-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:44px;
            height:44px;
            border-radius:10px;
            background: transparent;
            border: none;
            color: #3B82F6;
        }

        /* layout / content */
        .wrap { max-width: var(--container-max); margin: calc(var(--topbar-offset) + 1.25rem) auto 3rem; padding: 0 16px; }

        .page-head {
            display:flex;
            justify-content:space-between;
            gap:16px;
            align-items:flex-start;
            margin-bottom:1rem;
        }
        .title {
            font-size:2.25rem;
            font-weight:900;
            color:var(--dark);
            margin:0 0 .25rem 0;
        }

        .card-glass {
            background: linear-gradient(180deg, rgba(255,255,255,var(--glass-alpha)), rgba(255,255,255,0.9));
            border-radius: var(--radius-lg);
            padding: 1.6rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(255,255,255,0.45);
            box-shadow: var(--soft-shadow);
            backdrop-filter: blur(12px) saturate(120%);
        }

        .timeline {
            position:relative;
            padding-left: 34px;
        }
        .timeline::before{
            content:"";
            position:absolute;
            left:10px;
            top:12px;
            bottom:12px;
            width:3px;
            background: linear-gradient(180deg, rgba(255,255,255,0.5), rgba(0,0,0,0.06));
            border-radius:999px;
            box-shadow: inset 0 0 8px rgba(0,0,0,0.03);
        }

        .edu-item {
            display:flex;
            gap:14px;
            align-items:flex-start;
            padding:18px 12px;
            border-radius:12px;
            transition: transform .18s cubic-bezier(.2,.8,.2,1), box-shadow .18s ease;
            position:relative;
            background: linear-gradient(180deg, rgba(255,255,255,0.025), rgba(255,255,255,0.0));
        }
        .edu-item + .edu-item { margin-top:10px; }

        .edu-item:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 50px rgba(16,24,40,0.08);
            background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
        }

        .dot-wrap { width:34px; flex-shrink:0; display:flex; justify-content:center; }
        .timeline-dot{
            width:14px; height:14px; border-radius:50%;
            background: linear-gradient(90deg,var(--g1),var(--g3));
            box-shadow:0 8px 26px rgba(144,106,71,0.18);
            margin-top:6px;
        }

        .edu-body h4 { margin:0 0 6px 0; font-weight:800; font-size:1.05rem; }
        .edu-body .meta { color:var(--muted); font-size:.92rem; font-weight:700; margin-left:6px; }
        .edu-body .inst { margin:4px 0 8px 0; font-weight:700; color: #222; }
        .edu-body p.desc { margin:0; color:#475057; line-height:1.5; }

        .badge-ipk { display:inline-block; margin-top:8px; padding:6px 12px; border-radius:999px; background: linear-gradient(90deg,var(--g1),var(--g3)); color:#fff; font-weight:800; box-shadow:0 8px 26px rgba(144,106,71,0.12); font-size:.9rem; }

        .empty { padding:40px 22px; border-radius:12px; background: rgba(255,255,255,0.6); border:1px solid rgba(255,255,255,0.42); color:var(--muted); text-align:center; }

        /* Offcanvas transparan (glass) */
        .offcanvas.offcanvas-start.offcanvas-transparent {
          background-color: rgba(255,255,255,0.06) !important;
          backdrop-filter: blur(10px) saturate(120%) !important;
          -webkit-backdrop-filter: blur(10px) saturate(120%) !important;
          border-right: 1px solid rgba(255,255,255,0.08) !important;
          color: var(--dark);
        }
        .offcanvas.offcanvas-start.offcanvas-transparent .offcanvas-header,
        .offcanvas.offcanvas-start.offcanvas-transparent .offcanvas-body { background: transparent !important; }
        .offcanvas.offcanvas-start.offcanvas-transparent .nav-link { color: var(--dark) !important; font-weight:700; }
        .offcanvas-backdrop { background-color: rgba(0,0,0,0.06) !important; }

        /* Increase top spacing on small screens so title not hidden by navbar */
        @media (max-width: 480px) {
            .wrap { margin-top: calc(var(--nav-height) + 2.2rem); padding: 0 12px; }
        }
        @media (min-width: 481px) and (max-width: 992px) {
            .wrap { margin-top: calc(var(--nav-height) + 1.4rem); padding: 0 14px; }
        }

        @media (max-width:992px) {
            .arb-nav.d-none.d-lg-flex { display:none !important; }
        }
    </style>
</head>
<body class="theme-initialized">

    <!-- NAVBAR -->
    <nav class="arb-topbar" role="navigation" aria-label="Main navigation">
        <div class="arb-container">
            <a href="<?= base_url('/') ?>" class="arb-brand">
                <div class="logo">CV</div>
                <div>
                    <h3>Curriculum Vitae </h3>
                    <div class="small muted"><?= esc($biodata['nama'] ?? '') ?></div>
                </div>
            </a>

            <!-- Desktop nav -->
            <div class="arb-nav d-none d-lg-flex" id="arbNav">
                <a href="<?= base_url('/') ?>#hero" class="nav-link" data-target="#hero"><i class="fas fa-home me-1"></i> Beranda</a>
                <a href="<?= base_url('/') ?>#tentang" class="nav-link" data-target="#tentang"><i class="fas fa-user-circle me-1"></i> Tentang</a>
                <a href="<?= base_url('/') ?>#riwayat" class="nav-link active" data-target="#riwayat"><i class="fas fa-user me-1"></i> Riwayat</a>
                <a href="<?= base_url('/') ?>#keahlian" class="nav-link" data-target="#keahlian"><i class="fas fa-lightbulb me-1"></i> Keahlian</a>
                <a href="<?= base_url('/') ?>#portofolio" class="nav-link" data-target="#portofolio"><i class="fas fa-briefcase me-1"></i> Portofolio</a>
                <a href="<?= base_url('/') ?>#kontak" class="nav-link" data-target="#kontak"><i class="fas fa-paper-plane me-1"></i> Kontak</a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Hamburger visible only on mobile -->
                <button class="hamburger-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Buka menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="dropdown">
                    <a class="arb-cta btn dropdown-toggle" href="#" id="temaDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="font-size:0.9rem;">
                        Ganti Tema
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="temaDropdown" style="min-width:180px; border-radius:12px; backdrop-filter: blur(8px); background:rgba(255,255,255,0.9);">
                        <li><button class="dropdown-item" onclick="applyTheme('pinkCreamBrown')"><i class="fas fa-palette me-2"></i> Pink · Brown (Default)</button></li>
                        <li><button class="dropdown-item" onclick="applyTheme('pink')"><i class="fas fa-heart me-2"></i> Soft Pink</button></li>
                        <li><button class="dropdown-item" onclick="applyTheme('mono')"><i class="fas fa-grip-lines me-2"></i> Grayscale</button></li>
                        <li><button class="dropdown-item" onclick="applyTheme('sunset')"><i class="fas fa-sun me-2"></i> Sunset Orange</button></li>
                        <li><button class="dropdown-item" onclick="applyTheme('ocean')"><i class="fas fa-water me-2"></i> Ocean Blue</button></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Offcanvas mobile menu (transparent) -->
    <div class="offcanvas offcanvas-start offcanvas-transparent" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileNavLabel">Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
      </div>
      <div class="offcanvas-body">
        <nav class="arb-nav-mobile d-flex flex-column gap-2">
            <a href="<?= base_url('/') ?>#hero" class="nav-link py-2" data-target="#hero"><i class="fas fa-home me-2"></i> Beranda</a>
            <a href="<?= base_url('/') ?>#tentang" class="nav-link py-2" data-target="#tentang"><i class="fas fa-user-circle me-2"></i> Tentang</a>
            <a href="<?= base_url('/') ?>#riwayat" class="nav-link py-2" data-target="#riwayat"><i class="fas fa-user me-2"></i> Riwayat</a>
            <a href="<?= base_url('/') ?>#keahlian" class="nav-link py-2" data-target="#keahlian"><i class="fas fa-lightbulb me-2"></i> Keahlian</a>
            <a href="<?= base_url('/') ?>#portofolio" class="nav-link py-2" data-target="#portofolio"><i class="fas fa-briefcase me-2"></i> Portofolio</a>
            <a href="<?= base_url('/') ?>#kontak" class="nav-link py-2" data-target="#kontak"><i class="fas fa-paper-plane me-2"></i> Kontak</a>
        </nav>
      </div>
    </div>

    <main class="wrap" id="maincontent" tabindex="-1">
        <div class="page-head">
            <div>
                <h1 class="title">Riwayat Pendidikan</h1>
            </div>
            <div class="d-none d-md-block text-end" style="min-width:220px;"></div>
        </div>

        <section class="card-glass" aria-labelledby="riwayat-heading">
            <div id="riwayat-heading" class="visually-hidden">Daftar riwayat pendidikan</div>

            <?php if (!empty($pendidikan_detail) && is_array($pendidikan_detail)): ?>
                <div class="timeline">
                    <?php foreach ($pendidikan_detail as $edu): ?>
                        <article class="edu-item" aria-labelledby="edu-<?= esc($edu['id'] ?? (string)rand(1000,9999)) ?>">
                            <div class="dot-wrap" aria-hidden="true">
                                <span class="timeline-dot"></span>
                            </div>

                            <div class="edu-body">
                                <h4 id="edu-<?= esc($edu['id'] ?? (string)rand(1000,9999)) ?>">
                                    <?= esc($edu['jenjang']) ?>
                                    <span class="meta">· (<?= esc($edu['tahun_mulai']) ?> – <?= esc($edu['tahun_selesai']) ?>)</span>
                                </h4>

                                <div class="inst"><?= esc($edu['instansi']) ?></div>

                                <?php if (!empty($edu['keterangan'])): ?>
                                    <p class="desc"><?= nl2br(esc($edu['keterangan'])) ?></p>
                                <?php else: ?>
                                    <p class="desc text-muted">Tidak ada keterangan tambahan.</p>
                                <?php endif; ?>

                                <?php if (!empty($edu['ipk'])): ?>
                                    <div><span class="badge-ipk">IPK: <?= esc($edu['ipk']) ?></span></div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty">
                    <i class="fas fa-school fa-2x mb-3" aria-hidden="true"></i>
                    <div class="mt-2">Belum ada data pendidikan.</div>
                    <div class="mt-3"><a href="<?= base_url('/') ?>" class="arb-cta" style="text-decoration:none;">Kembali ke CV</a></div>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container text-center">
            <h5 class="fw-bold mb-2"><?= esc($biodata['nama']) ?></h5>
            <p class="small mb-0">Email: <a href="mailto:<?= esc($biodata['email']) ?>"><?= esc($biodata['email']) ?></a> | HP: <a href="tel:<?= esc($biodata['no_hp']) ?>"><?= esc($biodata['no_hp']) ?></a></p>
            <p class="small mt-2 mb-0">&copy; <?= date('Y') ?> <?= esc($biodata['nama']) ?>. </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        
        // Theme switcher functions, stored globally for easy access from HTML
        function applyTheme(name){
            console.log('Applying theme:', name); // Debug log: Check if function is executed
            const root = document.documentElement.style;
            let g1, g2, g3, dark, muted, background;

            // Define themes
            if (name === 'pinkCreamBrown' || name === 'default'){
                g1 = '#ffc2d4'; // Light Pink
                g2 = '#fff4e6'; // Cream
                g3 = '#906a47'; // Brown
                dark = '#1c1917'; // Dark Brown/Black
                muted = '#6b7280';
                background = 'linear-gradient(120deg, var(--g1) 0%, var(--g2) 48%, var(--g3) 100%)';
            } else if (name === 'pink'){
                g1 = '#ff9aa2'; // Soft Red/Pink
                g2 = '#ffb3c1'; // Medium Pink
                g3 = '#ffcbd6'; // Light Pink
                dark = '#333';
                muted = '#777';
                background = 'linear-gradient(120deg, var(--g1) 0%, var(--g2) 45%, var(--g3) 100%)';
            } else if (name === 'mono'){
                g1 = '#a8a29e'; // Stone
                g2 = '#e5e7eb'; // Light Gray
                g3 = '#1f2937'; // Dark Slate
                dark = '#1f2937'; // Dark Slate
                muted = '#6b7280';
                background = 'linear-gradient(120deg, var(--g1) 0%, var(--g2) 45%, var(--g3) 100%)';
            } else if (name === 'sunset'){
                g1 = '#ff8000'; // Orange
                g2 = '#ffbf00'; // Yellow
                g3 = '#ff6666'; // Red
                dark = '#444';
                muted = '#666';
                background = 'linear-gradient(120deg, var(--g1) 0%, var(--g2) 45%, var(--g3) 100%)';
            } else if (name === 'ocean'){
                g1 = '#2a9d8f'; // Teal
                g2 = '#264653'; // Dark Blue/Green
                g3 = '#8d99ae'; // Light Slate
                dark = '#1a1a1a'; // Dark, change from white for better contrast
                muted = '#4f5963';
                background = 'linear-gradient(120deg, var(--g1) 0%, var(--g2) 45%, var(--g3) 100%)';
            } else {
                // Fallback to default if name is unknown
                console.warn('Unknown theme:', name, '. Falling back to pinkCreamBrown.');
                g1 = '#ffc2d4'; 
                g2 = '#fff4e6'; 
                g3 = '#906a47'; 
                dark = '#1c1917'; 
                muted = '#6b7280';
                background = 'linear-gradient(120deg, var(--g1) 0%, var(--g2) 48%, var(--g3) 100%)';
            }

            // Apply variables
            root.setProperty('--g1', g1);
            root.setProperty('--g2', g2);
            root.setProperty('--g3', g3);
            root.setProperty('--dark', dark);
            root.setProperty('--muted', muted); // Ensure muted color is updated
            
            // Update body background with the new gradient
            document.body.style.setProperty('background', 
                `radial-gradient(900px 420px at 8% 10%, rgba(255,255,255,0.06), transparent 7%), ${background}`
            );

            // Save theme to localStorage
            localStorage.setItem('cvTheme', name);
        }
        
        // The IIFE structure is maintained to encapsulate the rest of the script
        (function(){
            
            // --- Existing Scroll & Navigation Logic ---
            // animate edu items on scroll
            const items = document.querySelectorAll('.edu-item');
            if ('IntersectionObserver' in window && items.length) {
                const io = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = 1;
                            entry.target.style.transform = 'translateY(0)';
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                items.forEach(i => {
                    i.style.opacity = 0;
                    i.style.transform = 'translateY(10px)';
                    io.observe(i);
                });
            }

            // helper scroll with offset
            function scrollToWithOffset(targetSelector) {
                if (!targetSelector) return;
                const el = document.querySelector(targetSelector);
                if (!el) return;
                const offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-height')) || 68;
                const rect = el.getBoundingClientRect();
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const top = rect.top + scrollTop - offset - 12;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }

            function isSamePageAnchor(href){
                if (!href) return false;
                try {
                    const url = new URL(href, location.href);
                    return url.pathname === location.pathname && url.hash && url.hash.length > 1;
                } catch(e) {
                    return href.startsWith('#') && href.length > 1;
                }
            }
            function getHashFromHref(href){
                try { return (new URL(href, location.href)).hash; } catch(e){ return href && href.startsWith('#') ? href : ''; }
            }

            // Desktop nav anchors
            document.querySelectorAll('#arbNav .nav-link, #arbNavDesktop .nav-link').forEach(function(link){
                link.addEventListener('click', function(e){
                    const href = this.getAttribute('href') || '';
                    if (isSamePageAnchor(href)) {
                        e.preventDefault();
                        const targetHash = getHashFromHref(href);
                        scrollToWithOffset(targetHash);
                        document.querySelectorAll('.arb-nav .nav-link').forEach(n => n.classList.remove('active'));
                        this.classList.add('active');
                    }
                });
            });

            // Offcanvas mobile links: close then scroll
            (function(){
                const offcanvasEl = document.getElementById('mobileNav');
                const bsOffcanvas = offcanvasEl ? bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl) : null;
                const offLinks = document.querySelectorAll('.offcanvas .nav-link, .arb-nav-mobile .nav-link');
                offLinks.forEach(function(link){
                    link.addEventListener('click', function(e){
                        const href = this.getAttribute('href') || '';
                        if (isSamePageAnchor(href)) {
                            e.preventDefault();
                            const targetHash = getHashFromHref(href);
                            if (bsOffcanvas) {
                                const onHidden = function(){
                                    scrollToWithOffset(targetHash);
                                    offcanvasEl.removeEventListener('hidden.bs.offcanvas', onHidden);
                                };
                                offcanvasEl.addEventListener('hidden.bs.offcanvas', onHidden);
                                bsOffcanvas.hide();
                            } else {
                                scrollToWithOffset(targetHash);
                            }
                        }
                    });
                });
            })();

            // highlight nav on scroll
            (function(){
                const sections = ['#hero','#tentang','#riwayat','#keahlian','#portofolio','#kontak'];
                function refreshActive(){
                    const fromTop = window.scrollY + 100;
                    sections.forEach(sel => {
                        const el = document.querySelector(sel);
                        if (!el) return;
                        if (el.offsetTop <= fromTop && el.offsetTop + el.offsetHeight > fromTop) {
                            document.querySelectorAll('.arb-nav a.nav-link').forEach(n => {
                                const href = n.getAttribute('href') || '';
                                const linkHash = getHashFromHref(href);
                                n.classList.toggle('active', linkHash === sel);
                            });
                        }
                    });
                }
                window.addEventListener('scroll', refreshActive);
                window.addEventListener('load', refreshActive);
            })();

            // --- Theme Initialization Logic ---
            window.addEventListener('load', function(){
                // 1. Load theme from localStorage
                const savedTheme = localStorage.getItem('cvTheme');
                const themeToApply = savedTheme || 'pinkCreamBrown';
                
                // 2. Apply the theme
                if (typeof applyTheme === 'function') {
                    applyTheme(themeToApply);
                }

                // 3. Focus and Navigation activation
                const main = document.getElementById('maincontent');
                if (main) main.focus({preventScroll:true});

                // ensure riwayat is active
                document.querySelectorAll('.arb-nav .nav-link').forEach(n => n.classList.remove('active'));
                var riwayatLink = Array.from(document.querySelectorAll('.arb-nav .nav-link')).find(a => (a.getAttribute('href') || '').indexOf('#riwayat') !== -1);
                if (riwayatLink) riwayatLink.classList.add('active');
                
                // Remove the initial class to let the JavaScript control the background
                document.body.classList.remove('theme-initialized');
            });
        })();
    </script>
</body>
</html>