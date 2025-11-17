<?php
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Detail Pengalaman - <?= esc($biodata['nama'] ?? 'Profil') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --g1: #ffc2d4;
            --g2: #fff4e6;
            --g3: #906a47;
            --accent-grad: linear-gradient(90deg,var(--g1),var(--g3));

            --bg-muted: rgba(16,24,40,0.04);
            --muted: #6b6b6b;
            --dark: #1c1917;

            --glass-alpha: .88;
            --radius-lg: 18px;
            --radius-md: 12px;

            --container-max: 1200px;
            --nav-height: 68px;
            --topbar-offset: var(--nav-height);
        }

        /* ensure anchors are offset by navbar height on all pages */
        html {
            scroll-behavior: smooth;
            scroll-padding-top: calc(var(--nav-height) + 12px);
        }

        html,body { height:100%; }
        body{
            margin:0;
            font-family: "Poppins", system-ui, -apple-system, "Inter", "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color:var(--dark);
            /* Initial background setup */
            background:
                radial-gradient(900px 420px at 8% 10%, rgba(255,255,255,0.06), transparent 7%),
                linear-gradient(120deg, var(--g1) 0%, var(--g2) 48%, var(--g3) 100%);
            background-size: 300% 300%;
            -webkit-font-smoothing:antialiased;
            padding-bottom: 4rem;
        }

        @keyframes floatIn {
            from { transform: translateY(10px); opacity:0; }
            to  { transform: translateY(0); opacity:1; }
        }

        /* Safety: hide legacy header if present to avoid duplicates */
        .top-floating { display: none !important; }

        /* NAVBAR (identical to keahlian_detail / CV_view) */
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
            /* glass look */
            background-color: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px) saturate(120%);
            -webkit-backdrop-filter: blur(10px) saturate(120%);
            border: 1px solid rgba(255,255,255,0.18);
            box-shadow: 0 10px 30px rgba(16,24,40,0.06);
            color: var(--dark);
        }

        .arb-container{ max-width:var(--container-max); margin:0 auto; padding:0 12px; display:flex; align-items:center; justify-content:space-between; gap:12px; }

        .arb-brand { display:flex; align-items:center; gap:12px; text-decoration:none; color:var(--dark); }
        .logo{
            width:48px; height:48px; border-radius:10px;
            display:inline-grid; place-items:center; color:#fff; font-weight:800;
            background: linear-gradient(135deg,var(--g1),var(--g3));
            box-shadow: 0 10px 30px rgba(144,106,71,0.18);
            font-family: "Poppins";
            letter-spacing: -0.5px;
        }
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

        /* hamburger (mobile) - only change: lines color blue */
        .hamburger-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:44px;
            height:44px;
            border-radius:10px;
            background: transparent;
            border: none;
            color: #3B82F6; /* blue */
        }

        /* Page wrapper: match spacing used on other detail pages */
        .wrap { max-width: var(--container-max); margin: calc(var(--topbar-offset) + 1.25rem) auto 3rem; padding: 0 16px; }

        .section-title{
            font-weight:900;
            font-size:2rem;
            margin-bottom:1.2rem;
            position:relative;
            display:inline-block;
        }
        .section-title::after{
            content:""; position:absolute; left:0; bottom:-8px; width:56%; height:6px; border-radius:999px; background:var(--accent-grad);
        }

        .card-glass{
            background: linear-gradient(180deg, rgba(255,255,255,var(--glass-alpha)), rgba(255,255,255,0.82));
            border-radius: var(--radius-md);
            border:1px solid rgba(255,255,255,0.44);
            box-shadow: 0 18px 50px rgba(16,24,40,0.08);
            padding:1.6rem;
            backdrop-filter: blur(12px) saturate(120%);
            animation: floatIn .5s ease both;
        }

        /* Timeline */
        .timeline { position:relative; padding-left:34px; }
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

        .item {
            display:flex;
            gap:14px;
            align-items:flex-start;
            padding:18px 12px;
            border-radius:12px;
            transition: transform .18s cubic-bezier(.2,.8,.2,1), box-shadow .18s ease, background .18s ease;
            position:relative;
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0));
            opacity:0; transform: translateY(8px);
        }
        .item.visible { opacity:1; transform: none; }

        .item:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 50px rgba(16,24,40,0.08);
            background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
        }

        .dot-wrap { width:34px; flex-shrink:0; display:flex; justify-content:center; }
        .timeline-dot { width:14px; height:14px; border-radius:50%; background: linear-gradient(90deg,var(--g1),var(--g3)); box-shadow:0 8px 26px rgba(144,106,71,0.18); margin-top:6px; }

        .item h4 { margin:0 0 6px 0; font-weight:800; font-size:1.05rem; }
        .meta { color:var(--muted); font-weight:700; font-size:.92rem; margin-left:6px; }
        .desc { margin:0; color:#475057; line-height:1.55; white-space:pre-line; }

        .empty {
            padding:46px 22px;
            text-align:center;
            color:var(--muted);
            font-weight:700;
        }

        /* Offcanvas transparan (glass) for mobile menu */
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

        @media print {
            body { background: #fff !important; color:#111; }
            .arb-topbar, .back-btn { display:none !important; }
            .card-glass { box-shadow:none; border:none; background:transparent; }
        }

        /* IMPORTANT: increase top spacing on small screens so title never sits under navbar */
        @media (max-width: 480px) {
            /* mobile very small: add larger top margin to .wrap */
            .wrap { margin-top: calc(var(--nav-height) + 2.2rem); padding: 0 12px; }
        }
        @media (min-width: 481px) and (max-width: 992px) {
            /* tablets / medium phones: slightly smaller offset */
            .wrap { margin-top: calc(var(--nav-height) + 1.4rem); padding: 0 14px; }
        }

        @media (max-width:992px){
            .section-title{ font-size:1.6rem; }
            .item{ padding:14px 8px; gap:10px; }
            .arb-nav.d-none.d-lg-flex { display:none !important; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR (with hamburger for mobile) -->
    <nav class="arb-topbar" role="navigation" aria-label="Main navigation">
        <div class="arb-container">
            <a href="<?= base_url('/') ?>" class="arb-brand">
                <div class="logo">CV</div>
                <div>
                    <h3>Curriculum Vitae</h3>
                    <div class="small muted"><?= esc($biodata['nama'] ?? '') ?></div>
                </div>
            </a>

            <!-- Desktop nav -->
            <div class="arb-nav d-none d-lg-flex" id="arbNavDesktop">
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

    <!-- Offcanvas mobile menu (transparent/glass) -->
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

    <main class="wrap" id="maincontent" tabindex="-1" role="main" aria-labelledby="title-exp">
        <div class="d-flex align-items-start justify-content-between mb-3">
            <h1 id="title-exp" class="section-title">Detail Pengalaman</h1>
            <div class="d-none d-md-block text-muted" style="margin-top:8px;"></div>
        </div>

        <section class="card-glass" aria-labelledby="title-exp">
            <?php if (!empty($detail) && is_array($detail)): ?>
                <div class="timeline" role="list">
                    <?php foreach ($detail as $d): ?>
                        <article class="item" role="listitem" aria-labelledby="exp-<?= esc($d['id'] ?? (string)rand(1000,9999)) ?>">
                            <div class="dot-wrap" aria-hidden="true">
                                <span class="timeline-dot"></span>
                            </div>

                            <div>
                                <h4 id="exp-<?= esc($d['id'] ?? (string)rand(1000,9999)) ?>">
                                    <?= esc($d['nama_kegiatan']) ?>
                                </h4>

                                <p class="meta mb-1">
                                    <?= esc($d['kategori'] ?? 'Umum') ?> —
                                    <?= esc($d['peran'] ?? '-') ?>
                                    <span class="ms-2" style="color:var(--muted); font-weight:600;">
                                        (<?= esc($d['tahun_mulai'] ?? '-') ?><?= !empty($d['tahun_selesai']) ? '–' . esc($d['tahun_selesai']) : '' ?>)
                                    </span>
                                </p>

                                <?php if (!empty($d['deskripsi'])): ?>
                                    <p class="desc"><?= nl2br(esc($d['deskripsi'])) ?></p>
                                <?php else: ?>
                                    <p class="desc text-muted">Tidak ada deskripsi tambahan untuk pengalaman ini.</p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty">
                    <i class="fas fa-briefcase fa-2x mb-3" aria-hidden="true"></i>
                    <div class="mt-2">Belum ada data pengalaman.</div>
                    <div class="mt-3">
                        <a href="<?= base_url('/') ?>" class="arb-cta" style="text-decoration:none;">Kembali ke CV</a>
                    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <script>
        // Theme Switcher Logic (Global function for 'onclick' attributes)
        /**
         * Applies a new theme by updating CSS variables and persists the choice to localStorage.
         * @param {string} name - The name of the theme to apply.
         */
        function applyTheme(name){
            // 1. Save theme to localStorage for persistence
            localStorage.setItem('arb_theme', name);

            const root = document.documentElement.style;
            const body = document.body.style;
            const fullBackground = 'radial-gradient(900px 420px at 8% 10%, rgba(255,255,255,0.06), transparent 7%), linear-gradient(120deg, var(--g1) 0%, var(--g2) 48%, var(--g3) 100%)';
            const defaultGradient = 'linear-gradient(90deg,var(--g1),var(--g3))';

            if (name === 'pinkCreamBrown' || name === 'default'){
                root.setProperty('--g1','#ffc2d4');
                root.setProperty('--g2','#fff4e6');
                root.setProperty('--g3','#906a47');
                root.setProperty('--accent-grad', defaultGradient);
                root.setProperty('--dark','#1c1917');
                body.setProperty('color', 'var(--dark)');
            } else if (name === 'pink'){
                root.setProperty('--g1','#ff9aa2');
                root.setProperty('--g2','#ffb3c1');
                root.setProperty('--g3','#ffcbd6');
                root.setProperty('--accent-grad', defaultGradient);
                root.setProperty('--dark','#333');
                body.setProperty('color', 'var(--dark)');
            } else if (name === 'mono'){
                root.setProperty('--g1','#a8a29e');
                root.setProperty('--g2','#e5e7eb');
                root.setProperty('--g3','#f9fafb');
                root.setProperty('--accent-grad', defaultGradient);
                root.setProperty('--dark','#1f2937');
                body.setProperty('color', 'var(--dark)');
            } else if (name === 'sunset'){
                root.setProperty('--g1','#ff8000');
                root.setProperty('--g2','#ffbf00');
                root.setProperty('--g3','#ff6666');
                root.setProperty('--accent-grad', defaultGradient);
                root.setProperty('--dark','#444');
                body.setProperty('color', 'var(--dark)');
            } else if (name === 'ocean'){
                root.setProperty('--g1','#2a9d8f');
                root.setProperty('--g2','#264653');
                root.setProperty('--g3','#8d99ae');
                root.setProperty('--accent-grad', defaultGradient);
                root.setProperty('--dark','#1f2937'); // Keeping dark for readability
                body.setProperty('color', 'var(--dark)');
            }
            
            // Reapply full background to ensure 300% 300% size is not lost
            body.setProperty('background', fullBackground);
            body.setProperty('background-size', '300% 300%');
        }

        (function(){
            // reveal animations for timeline items
            const items = document.querySelectorAll('.item');
            if ('IntersectionObserver' in window && items.length) {
                const io = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px -12% 0px', threshold: 0.08 });
                items.forEach(it => io.observe(it));
            } else {
                items.forEach(i => i.classList.add('visible'));
            }

            // helper: scroll to target with navbar offset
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

            // detect same-page anchor (supports absolute href that point to this page)
            function isSamePageAnchor(href) {
                if (!href) return false;
                try {
                    const url = new URL(href, location.href);
                    return url.pathname === location.pathname && url.hash && url.hash.length > 1;
                } catch (err) {
                    return href.startsWith('#') && href.length > 1;
                }
            }
            function getHashFromHref(href) {
                try {
                    const url = new URL(href, location.href);
                    return url.hash;
                } catch (err) {
                    return href && href.startsWith('#') ? href : '';
                }
            }

            // Desktop nav: smooth scroll for same-page anchors
            document.querySelectorAll('#arbNavDesktop .nav-link').forEach(function(link){
                link.addEventListener('click', function(e){
                    const href = this.getAttribute('href') || '';
                    if (isSamePageAnchor(href)) {
                        e.preventDefault();
                        const targetHash = getHashFromHref(href);
                        scrollToWithOffset(targetHash);
                        document.querySelectorAll('#arbNavDesktop .nav-link').forEach(n => n.classList.remove('active'));
                        this.classList.add('active');
                    }
                });
            });

            // Offcanvas (mobile) nav: close offcanvas then scroll for same-page anchors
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
                                    // sync desktop active state
                                    document.querySelectorAll('#arbNavDesktop .nav-link').forEach(n => n.classList.remove('active'));
                                    const desktopLink = document.querySelector(`#arbNavDesktop .nav-link[href$="${targetHash}"], #arbNavDesktop .nav-link[href*="${targetHash}"]`);
                                    if (desktopLink) desktopLink.classList.add('active');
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
                function refreshActive() {
                    const fromTop = window.scrollY + 100;
                    sections.forEach(function(sel){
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

            // initialize theme and focus main on load
            window.addEventListener('load', function(){
                // Load saved theme from localStorage, default to 'pinkCreamBrown'
                const savedTheme = localStorage.getItem('arb_theme') || 'pinkCreamBrown';
                applyTheme(savedTheme);

                const main = document.getElementById('maincontent');
                if (main) main.focus({preventScroll:true});

                // ensure "Riwayat" nav appears active
                document.querySelectorAll('.arb-nav .nav-link').forEach(n => n.classList.remove('active'));
                var riwayatLink = Array.from(document.querySelectorAll('.arb-nav .nav-link')).find(a => (a.getAttribute('href') || '').indexOf('#riwayat') !== -1);
                if (riwayatLink) riwayatLink.classList.add('active');
            });
        })();
    </script>
</body>
</html>