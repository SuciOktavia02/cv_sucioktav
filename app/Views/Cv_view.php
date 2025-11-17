<?php
// app/Views/cv_view.php - Baris PHP ini perlu dipertahankan untuk framework CI
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CV Online | <?= esc($biodata['nama']) ?> - Professional</title>

    <!-- Tailwind is optional utility, included for convenience -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Font Awesome (icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ===================================================================
           Theme variables
           =================================================================== */
        :root{
            --g1: #ffc2d4;
            --g2: #fff4e6;
            --g3: #906a47;

            --accent-1: var(--g1);
            --accent-2: var(--g3);
            --muted: #6b6b6b;
            --dark: #1c1917;
            --glass-alpha: .86;

            --card-shadow: 0 20px 50px rgba(16,24,40,0.12);
            --soft-shadow: 0 10px 30px rgba(16,24,40,0.06);
            --radius-lg: 18px;
            --radius-md: 12px;

            --container-max: 1200px;
            --nav-height: 68px;
            --topbar-offset: var(--nav-height);
        }

        /* ===================================================================
           Base
           =================================================================== */
        html,body { height:100%; }
        body{
            margin:0;
            font-family: "Poppins", system-ui, -apple-system, "Inter", "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color: var(--dark);
            background:
                radial-gradient(1000px 500px at 10% 10%, rgba(255,255,255,0.06), transparent 8%),
                linear-gradient(120deg, var(--g1) 0%, var(--g2) 45%, var(--g3) 100%);
            background-size: 300% 300%;
            animation: gradientShift 16s ease-in-out infinite;
            -webkit-font-smoothing:antialiased;
            scroll-behavior:smooth;
            -webkit-tap-highlight-color: transparent;
        }

        @keyframes gradientShift {
            0%{ background-position: 0% 50%; }
            50%{ background-position: 100% 50%; }
            100%{ background-position: 0% 50%; }
        }

        /* ===================================================================
           Topbar / Navbar - glass (transparant + blur)
           =================================================================== */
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
            /* glass effect: semi-transparent + blur */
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
        .arb-cta:hover{ transform: translateY(-3px); box-shadow: 0 20px 50px rgba(144,106,71,0.26); }

        /* ===================================================================
           Header / Hero
           Smaller hero card so it looks compact
           =================================================================== */
        header#hero { padding: calc(6rem + var(--topbar-offset)) 0 2rem; }
        #hero { margin-top: 60px !important; }

        .hero-inner{
            border-radius: calc(var(--radius-lg) + 4px);
            padding:2.2rem;
            display:flex;
            gap:1rem;
            align-items:center;
            background: linear-gradient(90deg, rgba(255,255,255,0.98), rgba(255,255,255,0.95));
            box-shadow: 0 18px 40px rgba(16,24,40,0.10);
            border: 1px solid rgba(255,255,255,0.45);
            backdrop-filter: blur(14px) saturate(125%);
            position:relative;
            overflow:visible;
        }

        .hero-title{
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 900;
            line-height:1.02;
            margin:0 0 .25rem 0;
            background: linear-gradient(90deg, var(--g1), var(--g3));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.6px;
            z-index:2;
        }

        .hero-subtitle{
            font-weight:800;
            color: var(--accent-2);
            font-size:0.95rem;
            margin-bottom:0.6rem;
        }

        .hero-lead{
            color: #6b6b6b;
            font-size:0.98rem;
            max-width: 60ch;
            margin-bottom:0.6rem;
        }

        .avatar-wrap{
            width: 200px;
            height: 200px;
            border-radius: 28px;
            overflow: hidden;
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.9));
            padding: 12px;
            display: flex;
            place-items: center;
            box-shadow: 0 18px 40px rgba(16,24,40,0.10);
            border: 4px solid #fff;
            align-items: center;
            justify-content: center;
        }
        .avatar-wrap .avatar{
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
            display:block;
            filter: saturate(1.02);
        }

       
        .card-glass{
            background: linear-gradient(180deg, rgba(255,255,255,var(--glass-alpha)), rgba(255,255,255,0.72));
            border-radius: var(--radius-md);
            border: 1px solid rgba(255,255,255,0.45);
            box-shadow: var(--soft-shadow);
            padding:1.5rem;
            backdrop-filter: blur(12px) saturate(120%);
        }

        /* Section titles with decorative underline */
        .section-title{
            display:inline-block; font-weight:800; color: var(--dark); position:relative; padding-bottom:12px; font-size:1.9rem;
            letter-spacing: -0.4px;
        }
        .section-title::after{
            content:""; position:absolute; left:0; bottom:0; height:6px; width:56%; border-radius:999px;
            background: linear-gradient(90deg, var(--g1), var(--g3));
            opacity:1;
            filter: blur(.4px);
        }

        /* Timeline & items */
        .timeline-item { transition: transform .16s ease, box-shadow .16s ease; }
        .timeline-item:hover { transform: translateY(-4px); }

        .timeline-dot{
            background: linear-gradient(90deg,var(--g1),var(--g3)) !important;
            box-shadow: 0 6px 18px rgba(144,106,71,0.16);
        }

        /* Progress bars — modern */
        .progress{ height:14px; background: rgba(0,0,0,0.06); border-radius:999px; overflow:hidden; }
        .progress-bar{
            height:100%;
            background: linear-gradient(90deg, rgba(255,194,212,0.95), rgba(144,106,71,0.92));
            box-shadow: inset 0 -4px 12px rgba(0,0,0,0.08), 0 6px 20px rgba(16,24,40,0.06);
            transition: width 1.1s cubic-bezier(.2,.9,.3,1);
        }

        .skills-preview {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            align-items: start;
        }
        .skill-card-sm {
            background: linear-gradient(180deg, rgba(255,255,255,var(--glass-alpha)), rgba(255,255,255,0.9));
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.42);
            box-shadow: 0 8px 28px rgba(16,24,40,0.06);
            transition: transform .18s ease, box-shadow .18s ease;
            display:flex;
            flex-direction:column;
            gap:8px;
            min-height: 88px;
        }
        .skill-card-sm:hover { transform: translateY(-6px); box-shadow: 0 18px 50px rgba(16,24,40,0.08); }

        .skill-row { display:flex; justify-content:space-between; align-items:center; gap:12px; }
        .skill-name { font-weight:800; color:var(--dark); font-size:1rem; }
        .skill-level { color:var(--muted); font-weight:700; font-size:.85rem; }

        .skill-progress { height:10px; border-radius:999px; background: rgba(0,0,0,0.04); overflow:hidden; margin-top:6px; }
        .skill-progress > .bar { height:100%; width:0%; background: linear-gradient(90deg,var(--g1),var(--g3)); transition: width 1s cubic-bezier(.2,.85,.2,1); box-shadow: inset 0 -3px 10px rgba(0,0,0,0.04); }

        .skills-footer { display:flex; justify-content:center; margin-top:12px; }

        .selengkapnya-btn { padding:9px 16px; border-radius:999px; background: linear-gradient(90deg,var(--g1),var(--g3)); color: #fff; font-weight:800; text-decoration:none; box-shadow: 0 12px 36px rgba(144,106,71,0.16); transition: transform .16s ease, box-shadow .16s ease; display:inline-flex; align-items:center; gap:8px; }
        .selengkapnya-btn:hover { transform: translateY(-3px); box-shadow: 0 20px 50px rgba(144,106,71,0.2); }

        .skill-category-label { font-weight:700; color:var(--g3); margin-bottom:6px; display:block; font-size:.85rem; }

        .hero-cta { background: transparent; border: none; color: var(--dark); font-weight:700; padding: 12px 18px; border-radius: 999px; display:inline-flex; align-items:center; gap:10px; font-size:1.05rem; }
        .hero-cta:hover { transform: translateY(-3px); text-decoration: none; }

        .btn-outline-dark { border-radius: 999px; padding: 12px 18px; border-width:2px; font-weight:700; }

        /* ===================================================================
           Brown band: full-width translucent box above footer (friend-style)
           - inner container centers and creates the rounded box look
           =================================================================== */
        .brown-band {
            width: 100%;
            background: linear-gradient(90deg, rgba(144,106,71,0.06), rgba(144,106,71,0.04));
            padding: 28px 0;
            margin-top: 18px;
            box-shadow: 0 -6px 30px rgba(16,24,40,0.03);
        }
        .brown-band .inner {
            max-width: var(--container-max);
            margin: 0 auto;
            padding: 14px 20px;
            background: linear-gradient(180deg, rgba(144,106,71,0.12), rgba(144,106,71,0.06));
            border-radius: 12px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            border: 1px solid rgba(144,106,71,0.07);
        }
        .brown-band .inner .left { font-weight:800; color:#2a1b12; }
        .brown-band .inner .left .role { margin-top:4px; font-weight:700; color: rgba(28,25,23,0.85); }
        .brown-band .inner .right { text-align:right; color:var(--muted); font-weight:600; font-size:0.95rem; }
        .brown-band a { color: rgba(28,25,23,0.95); text-decoration:underline; }

        /* Footer container adjustments (keeps footer alignment with content) */
        footer { margin-top: 18px; }
        footer .container { max-width: var(--container-max); margin:0 auto; padding:28px 20px; }

        /* Portfolio card sizing */
        .portfolio-card { height: auto; max-height: 420px; overflow: hidden; border-radius: 18px; }
        .portfolio-card img { height: 180px; width: 100%; object-fit: cover; border-top-left-radius: 18px; border-top-right-radius: 18px; }
        .portfolio-card .card-body p { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .portfolio-card .card-body { display: flex; flex-direction: column; gap: 10px; height: 100%; }
        .portfolio-card .portfolio-actions { margin-top: auto; display: flex; gap: 8px; align-items: center; }
        .portfolio-card .selengkapnya-btn { padding: 8px 12px; border-radius: 12px; font-size: 0.95rem; }
        .portfolio-card .selengkapnya-btn:focus, .portfolio-card .selengkapnya-btn:focus-visible { outline: 3px solid rgba(144,106,71,0.18); outline-offset: 2px; }

        /* Responsive tweaks */
        @media (max-width:992px){
            .skills-preview { grid-template-columns: 1fr; }
            .avatar-wrap{ width:140px; height:140px; margin: 0 auto; }
            .hero-inner { flex-direction: column-reverse; gap:1rem; padding:1rem; }
            .hero-title{ text-align:center; font-size: clamp(1.6rem, 8vw, 2.25rem); }
            .hero-subtitle{ text-align:center; }
            .hero-lead{ text-align:center; }
            .col-md-4.order-md-2 { order: 1 !important; }
            .col-md-8.order-md-1 { order: 2 !important; }

            .brown-band .inner { flex-direction: column; align-items:flex-start; text-align:left; }
            .brown-band .inner .right { text-align:left; }
        }

        /* Mobile-specific */
        @media (max-width: 768px) {

            /* Make the topbar full-width and pinned to top on mobile, but keep glass effect */
            .arb-topbar {
                top: 8px; /* slight offset so rounded corner visible */
                left: 8px;
                right: 8px;
                transform: none;
                width: calc(100% - 16px);
                max-width: none;
                border-radius: 12px;
                padding: .4rem .75rem;
                box-shadow: 0 8px 30px rgba(16,24,40,0.06);
                border: 1px solid rgba(255,255,255,0.14);
                background-color: rgba(255,255,255,0.10);
                backdrop-filter: blur(12px) saturate(120%);
                -webkit-backdrop-filter: blur(12px) saturate(120%);
                z-index: 9999;
            }

            /* Ensure content doesn't go under the fixed topbar */
            header#hero { padding-top: calc(var(--nav-height) + 1.2rem); }

            /* Hide desktop nav on mobile (we use offcanvas instead) */
            .arb-nav.d-lg-flex { display: none !important; }

            /* Make CTA smaller on mobile */
            .arb-cta {
                padding: .35rem .7rem;
                font-size: 0.85rem;
            }
        }

        /* ================================
           Offcanvas transparan — Pilihan A (glass)
           ================================ */
        .offcanvas.offcanvas-start.offcanvas-transparent {
          /* semi-transparant agar teks tetap terbaca + beri efek glass */
          background-color: rgba(255,255,255,0.06) !important;
          backdrop-filter: blur(10px) saturate(120%) !important;
          -webkit-backdrop-filter: blur(10px) saturate(120%) !important;
          border-right: 1px solid rgba(255,255,255,0.08) !important;
          color: var(--dark);
        }

        /* pastikan header/body juga transparan */
        .offcanvas.offcanvas-start.offcanvas-transparent .offcanvas-header,
        .offcanvas.offcanvas-start.offcanvas-transparent .offcanvas-body {
          background: transparent !important;
        }

        /* warna teks & ikon */
        .offcanvas.offcanvas-start.offcanvas-transparent .nav-link {
          color: var(--dark) !important;
          font-weight: 700;
        }

        /* styling tombol close supaya tetap kontras */
        .offcanvas.offcanvas-start.offcanvas-transparent .btn-close {
          filter: none;
          opacity: 0.95;
        }

        /* backdrop (overlay) — ubah kegelapan jika perlu */
        .offcanvas-backdrop {
          background-color: rgba(0,0,0,0.06) !important; /* lebih ringan supaya background masih terasa */
        }

        /* Offcanvas nav link style default fallback */
        .offcanvas .nav-link {
            color: var(--dark);
            font-weight:700;
            border-radius: 8px;
            padding-left: 6px;
        }
        .offcanvas .nav-link:hover {
            background: rgba(0,0,0,0.03);
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="arb-topbar" role="navigation" aria-label="Main navigation">
        <div class="arb-container">
            <a href="#hero" class="arb-brand">
                <div class="logo">CV</div>
                <div>
                    <h3>Curriculum Vitae</h3>
                    <div class="small muted"><?= esc($biodata['nama']) ?></div>
                </div>
            </a>

            <!-- Desktop nav: tetap terlihat di lg ke atas -->
            <div class="arb-nav d-none d-lg-flex" id="arbNavDesktop">
                <a href="#hero" class="nav-link active" data-target="#hero"><i class="fas fa-home me-1"></i> Beranda</a>
                <a href="#tentang" class="nav-link" data-target="#tentang"><i class="fas fa-user-circle me-1"></i> Tentang</a>
                <a href="#riwayat" class="nav-link" data-target="#riwayat"><i class="fas fa-user me-1"></i> Riwayat</a>
                <a href="#keahlian" class="nav-link" data-target="#keahlian"><i class="fas fa-lightbulb me-1"></i> Keahlian</a>
                <a href="#portofolio" class="nav-link" data-target="#portofolio"><i class="fas fa-briefcase me-1"></i> Portofolio</a>
                <a href="#kontak" class="nav-link" data-target="#kontak"><i class="fas fa-paper-plane me-1"></i> Kontak</a>
            </div>

            <!-- Mobile: hamburger toggler + theme dropdown -->
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-link text-decoration-none p-0 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Buka menu">
                    <!-- hamburger icon -->
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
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

    <!-- Offcanvas mobile menu (slide-in dari kiri) -->
    <div class="offcanvas offcanvas-start offcanvas-transparent" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileNavLabel">Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
      </div>
      <div class="offcanvas-body">
        <nav class="arb-nav-mobile d-flex flex-column gap-2">
            <a href="#hero" class="nav-link py-2" data-target="#hero"><i class="fas fa-home me-2"></i> Beranda</a>
            <a href="#tentang" class="nav-link py-2" data-target="#tentang"><i class="fas fa-user-circle me-2"></i> Tentang</a>
            <a href="#riwayat" class="nav-link py-2" data-target="#riwayat"><i class="fas fa-user me-2"></i> Riwayat</a>
            <a href="#keahlian" class="nav-link py-2" data-target="#keahlian"><i class="fas fa-lightbulb me-2"></i> Keahlian</a>
            <a href="#portofolio" class="nav-link py-2" data-target="#portofolio"><i class="fas fa-briefcase me-2"></i> Portofolio</a>
            <a href="#kontak" class="nav-link py-2" data-target="#kontak"><i class="fas fa-paper-plane me-2"></i> Kontak</a>
        </nav>
      </div>
    </div>

    <!-- HERO -->
    <header id="hero" class="py-5">
        <div class="container">
            <div class="hero-inner">
                <div class="row w-100 align-items-center gx-4">

                    <!-- Avatar column -->
                    <div class="col-md-4 d-flex justify-content-center order-md-2 mb-4 mb-md-0">
                        <div class="avatar-wrap" title="Foto <?= esc($biodata['nama']) ?>">
                            <img class="avatar" src="<?= base_url('/assets/img/' . $biodata['foto']) ?>" alt="Foto Profil <?= esc($biodata['nama']) ?>">
                        </div>
                    </div>

                    <!-- Text column -->
                    <div class="col-md-8 d-flex flex-column justify-content-center text-md-start text-center order-md-1">
                        <p class="mb-1 text-sm font-semibold muted">Hallo, saya</p>
                        <h1 class="hero-title"><?= esc($biodata['nama']) ?></h1>
                        <p class="hero-subtitle mb-3 text-lg"><?= esc($biodata['profesi']) ?></p>
                        <p class="hero-lead mb-4"><?= esc($biodata['deskripsi']) ?></p>

                        <div class="flex flex-wrap gap-3 justify-content-md-start justify-content-center">
                            <a href="#portofolio" class="hero-cta btn btn-lg transition duration-200">Lihat Proyek Unggulan <i class="fas fa-arrow-right ms-2"></i></a>
                            <a href="mailto:<?= esc($biodata['email']) ?>" class="btn btn-outline-dark btn-lg transition duration-200" style="border-radius:999px;">Kirim Email <i class="fas fa-envelope ms-2"></i></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container py-5">
        <section id="tentang" class="mb-5 pb-3">
            <h2 class="section-title mb-4">Tentang Saya</h2>
            <div class="card-glass">
                <p class="lead mb-4 text-gray-700"><?= esc($biodata['tentang']) ?></p>
                <div class="row row-cols-1 row-cols-md-2 g-3 pt-3 border-t border-gray-200">
                    <div class="col">
                        <p class="mb-2"><i class="fas fa-calendar-alt me-2 text-gradient"></i> <strong class="text-gray-900">TTL:</strong> <?= esc($biodata['tempat_lahir']) ?>, <?= esc($biodata['tanggal_lahir']) ?></p>
                        <p class="mb-2"><i class="fas fa-map-marker-alt me-2 text-gradient"></i> <strong class="text-gray-900">Alamat:</strong> <?= esc($biodata['alamat']) ?></p>
                    </div>
                    <div class="col">
                        <p class="mb-2"><i class="fas fa-envelope me-2 text-gradient"></i> <strong class="text-gray-900">Email:</strong> <a href="mailto:<?= esc($biodata['email']) ?>" class="text-gray-700 hover:text-gray-900"><?= esc($biodata['email']) ?></a></p>
                        <p class="mb-2"><i class="fas fa-phone-alt me-2 text-gradient"></i> <strong class="text-gray-900">HP:</strong> <a href="tel:<?= esc($biodata['no_hp']) ?>" class="text-gray-700 hover:text-gray-900"><?= esc($biodata['no_hp']) ?></a></p>
                    </div>
                </div>
            </div>
        </section>

        <section id="riwayat" class="mb-5 pb-3">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title mb-0">Riwayat Pendidikan</h2>
                        <div></div>
                    </div>

                    <div class="card-glass space-y-4">
                        <?php if (!empty($pendidikan) && is_array($pendidikan)): ?>
                            <?php foreach ($pendidikan as $p): ?>
                                <div class="timeline-item d-flex align-items-start pb-3 mb-3 border-b border-gray-200">
                                    <span class="timeline-dot" style="width:14px; height:14px; display:inline-block; border-radius:50%; margin-right:12px; margin-top:5px;"></span>
                                    <div>
                                        <h5 class="fw-bold"><?= esc($p['jenjang'] ?? $p['level']) ?></h5>
                                        <p class="text-sm text-gray-700 fst-italic mb-1"><?= esc($p['nama_instansi'] ?? $p['instansi']) ?> (<?= esc($p['tahun_mulai'] ?? $p['tahun']) ?><?= !empty($p['tahun_selesai']) ? '–' . esc($p['tahun_selesai']) : '' ?>)</p>
                                        <p class="text-sm text-gray-600"><?= esc($p['keterangan'] ?? $p['deskripsi']) ?><?= !empty($p['ipk']) ? ' • IPK: ' . esc($p['ipk']) : '' ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="text-center mt-3">
                        <a href="<?= base_url('pendidikan-detail') ?>" class="selengkapnya-btn" title="Lihat detail pendidikan">
                            <i class="fas fa-angle-right"></i> Lihat Detail Pendidikan
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title mb-0">Pengalaman & Organisasi</h2>
                        <div></div>
                    </div>

                    <div class="card-glass space-y-4">
                        <?php if (!empty($pengalaman) && is_array($pengalaman)): ?>
                            <?php foreach ($pengalaman as $exp): ?>
                                <div class="timeline-item d-flex align-items-start pb-3 mb-3 border-b border-gray-200">
                                    <span class="timeline-dot"></span>
                                    <div>
                                        <h5 class="fw-bold"><?= esc($exp['nama_kegiatan'] ?? $exp['judul']) ?></h5>
                                        <p class="text-sm text-gray-700 fst-italic mb-1"><?= esc($exp['peran'] ?? $exp['posisi']) ?><?= !empty($exp['tempat']) ? ' — ' . esc($exp['tempat']) : '' ?> (<?= esc($exp['tahun']) ?>)</p>
                                        <p class="text-sm text-gray-600"><?= esc($exp['deskripsi']) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="text-center mt-3">
                        <a href="<?= base_url('pengalaman-detail') ?>" class="selengkapnya-btn" title="Lihat detail pengalaman">
                            <i class="fas fa-angle-right"></i> Lihat Detail Pengalaman
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="keahlian" class="mb-5 pb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title mb-0">Keahlian Teknis</h2>
                <div></div>
            </div>

            <div class="card-glass">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-8">

                        <h4 class="text-dark mb-4 border-b pb-2 border-gray-200 font-semibold text-lg">Kemampuan Teknis (Preview)</h4>

                        <?php
                        $preview = [];
                        if (!empty($keahlian) && is_array($keahlian)) {
                            $preview = array_slice($keahlian, 0, 6);
                        }
                        ?>

                        <?php if (!empty($preview)): ?>
                            <div class="skills-preview" aria-live="polite" aria-atomic="true">
                                <?php foreach ($preview as $k):
                                    $namaSkill = $k['nama_keahlian'] ?? $k['nama_skill'] ?? $k['nama'];
                                    $level = $k['level'] ?? $k['tingkat'] ?? $k['level_skill'] ?? '';
                                    $persen = isset($k['persen']) ? (int)$k['persen'] : (isset($k['persentase']) ? (int)$k['persentase'] : 0);
                                ?>
                                    <div class="skill-card-sm" role="group" aria-label="<?= esc($namaSkill) ?>">
                                        <div class="skill-row">
                                            <div>
                                                <div class="skill-name"><?= esc($namaSkill) ?></div>
                                                <div class="skill-category-label small"><?= esc($level) ?></div>
                                            </div>
                                            <div class="text-end small muted" style="min-width:48px;"><?= $persen ?>%</div>
                                        </div>

                                        <div class="skill-progress" aria-hidden="true" aria-labelledby="">
                                            <div class="bar" data-percent="<?= $persen ?>"></div>
                                        </div>

                                        <?php if (!empty($k['deskripsi'])): ?>
                                            <div class="small text-muted mt-1"><?= esc($k['deskripsi']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="skills-footer mt-4" aria-hidden="false">
                                <a href="<?= base_url('keahlian-detail') ?>" class="selengkapnya-btn" title="Lihat selengkapnya keahlian">
                                    <i class="fas fa-angle-right"></i> Selengkapnya
                                </a>
                            </div>

                        <?php else: ?>
                            <p class="text-muted mb-0">Belum ada data keahlian.</p>
                        <?php endif; ?> 

                    </div>
                </div>
            </div>
        </section>

        <section id="portofolio" class="mb-5 pb-3">
            <h2 class="section-title mb-4">Portofolio & Proyek Unggulan</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4">

                <?php if (!empty($portofolio) && is_array($portofolio)): ?>
                    <?php foreach ($portofolio as $pf):
                        $gambar = $pf['gambar'];
                        $imgPath = base_url('assets/img/' . $gambar);
                    ?>
                        <div class="col">
                            <div class="card portfolio-card h-100 shadow-xl">

                                <img src="<?= base_url('assets/img/' . $pf['gambar']) ?>"
                                    alt="<?= esc($pf['judul']) ?>">

                                <div class="card-body">

                                    <h5 class="portfolio-card-title"><?= esc($pf['judul']) ?></h5>

                                    <span class="portfolio-tech"><?= esc($pf['tech']) ?></span>
                                    <span class="portfolio-year"><?= esc($pf['tahun']) ?></span>

                                    <p class="text-gray-600 mt-3"><?= esc($pf['deskripsi']) ?></p>

                                    <?php if (!empty($pf['link'])): ?>
                                        <div class="portfolio-actions">
                                            <a href="<?= esc($pf['link']) ?>"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="selengkapnya-btn"
                                               title="Buka proyek <?= esc($pf['judul']) ?>"
                                               aria-label="Buka proyek <?= esc($pf['judul']) ?>">
                                                <i class="fas fa-external-link-alt me-2"></i> Lihat Proyek
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </section>

        <section id="kontak" class="mb-5 pt-3">
            <div class="card-glass text-center p-5 shadow-2xl">
                <h2 class="section-title fs-3 mb-3 mx-auto">Mari Terhubung!</h2>
                <p class="lead text-gray-700 mb-4"><?= esc($biodata['cta']) ?></p>
                <div class="d-grid gap-3 d-sm-flex justify-content-center">
                    <a href="mailto:<?= esc($biodata['email']) ?>" class="hero-cta btn btn-lg rounded-full shadow-lg hover:shadow-xl"><i class="fas fa-envelope me-2"></i> Kirim Email</a>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/','', $biodata['no_hp']) ?>" target="_blank" class="btn btn-outline-success btn-lg rounded-full shadow-md hover:shadow-lg"><i class="fab fa-whatsapp me-2"></i> Hubungi via WhatsApp</a>
                </div>
            </div>
        </section>

    </main>

    <div class="brown-band" role="region" aria-label="Ringkasan kontak">
        <div class="inner">
            <div class="left">
                <?php if (!empty($biodata['profesi'])): ?><div class="role"><?= esc($biodata['profesi']) ?></div><?php endif; ?>
            </div>
            <div class="right">
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <h5 class="fw-bold mb-2"><?= esc($biodata['nama']) ?></h5>
            <div class="d-flex justify-content-center gap-4 mb-3">
                <?php if (!empty($biodata['linkedin'])): ?><a href="<?= esc($biodata['linkedin']) ?>" target="_blank" class="text-white fs-4 hover:opacity-100" title="LinkedIn"><i class="fab fa-linkedin"></i></a><?php endif; ?>
                <?php if (!empty($biodata['github'])): ?><a href="<?= esc($biodata['github']) ?>" target="_blank" class="text-white fs-4 hover:opacity-100" title="GitHub"><i class="fab fa-github"></i></a><?php endif; ?>
                <?php if (!empty($biodata['instagram'])): ?><a href="<?= esc($biodata['instagram']) ?>" target="_blank" class="text-white fs-4 hover:opacity-100" title="Instagram"><i class="fab fa-instagram"></i></a><?php endif; ?>
            </div>
            <p class="small mb-0">Email: <a href="mailto:<?= esc($biodata['email']) ?>"><?= esc($biodata['email']) ?></a> | HP: <a href="tel:<?= esc($biodata['no_hp']) ?>"><?= esc($biodata['no_hp']) ?></a></p>
            <p class="small mt-2 mb-0">&copy; <?= date('Y') ?> <?= esc($biodata['nama']) ?>. </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <script>
        // Smooth scroll for desktop nav links
        document.querySelectorAll('#arbNavDesktop .nav-link').forEach(function(link){
            link.addEventListener('click', function(e){
                e.preventDefault();
                var target = this.getAttribute('href') || this.dataset.target;
                if (target && document.querySelector(target)){
                    window.scrollTo({ top: document.querySelector(target).offsetTop - 80, behavior:'smooth' });
                }
                document.querySelectorAll('#arbNavDesktop .nav-link').forEach(n => n.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // For offcanvas (mobile) nav links: close offcanvas first, then scroll
        (function(){
            var offcanvasEl = document.getElementById('mobileNav');
            var bsOffcanvas = offcanvasEl ? bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl) : null;

            var offLinks = document.querySelectorAll('.offcanvas .nav-link, .arb-nav-mobile .nav-link');
            offLinks.forEach(function(link){
                link.addEventListener('click', function(e){
                    e.preventDefault();
                    var target = this.getAttribute('href') || this.dataset.target;
                    // close offcanvas
                    if (bsOffcanvas) {
                        // attach one-time handler to perform scroll after hidden
                        var onHidden = function(){
                            if (target && document.querySelector(target)){
                                window.scrollTo({ top: document.querySelector(target).offsetTop - 70, behavior:'smooth' });
                            }
                            // mark active state in desktop nav as well
                            document.querySelectorAll('#arbNavDesktop .nav-link').forEach(n => n.classList.remove('active'));
                            var desktopLink = document.querySelector('#arbNavDesktop .nav-link[href="' + target + '"]');
                            if (desktopLink) desktopLink.classList.add('active');
                            offcanvasEl.removeEventListener('hidden.bs.offcanvas', onHidden);
                        };
                        offcanvasEl.addEventListener('hidden.bs.offcanvas', onHidden);
                        bsOffcanvas.hide();
                    } else {
                        if (target && document.querySelector(target)){
                            window.scrollTo({ top: document.querySelector(target).offsetTop - 70, behavior:'smooth' });
                        }
                    }
                });
            });
        })();

        // Section active highlight on scroll
        var sections = ['#hero','#tentang','#riwayat','#keahlian','#portofolio','#kontak'];
        window.addEventListener('scroll', function(){
            var fromTop = window.scrollY + 100;
            sections.forEach(function(sel){
                var el = document.querySelector(sel);
                if (!el) return;
                if (el.offsetTop <= fromTop && el.offsetTop + el.offsetHeight > fromTop){
                    document.querySelectorAll('.arb-nav a.nav-link').forEach(n => {
                        var href = n.getAttribute('href') || n.dataset.target;
                        n.classList.toggle('active', href === sel);
                    });
                }
            });
        });

        // Animate skill bars when visible
        (function(){
            const skillCards = document.querySelectorAll('.skill-card-sm');
            function fillBars(container) {
                const bars = container.querySelectorAll('.bar[data-percent]');
                bars.forEach((b, i) => {
                    const p = Math.max(0, Math.min(100, parseInt(b.dataset.percent || 0, 10)));
                    setTimeout(() => b.style.width = p + '%', i * 80);
                });
            }
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries, obs) => {
                    entries.forEach(en => {
                        if (en.isIntersecting) {
                            fillBars(en.target);
                            obs.unobserve(en.target);
                        }
                    });
                }, { threshold: 0.2 });
                skillCards.forEach(c => io.observe(c));
            } else {
                skillCards.forEach(c => fillBars(c));
            }
        })();

        // Theme switcher
        function applyTheme(name){
            const root = document.documentElement.style;
            if (name === 'pinkCreamBrown' || name === 'default'){
                root.setProperty('--g1','#ffc2d4');
                root.setProperty('--g2','#fff4e6');
                root.setProperty('--g3','#906a47');
                root.setProperty('--dark','#1c1917');
                document.body.style.setProperty('background', 'linear-gradient(120deg, var(--g1), var(--g2) 45%, var(--g3) 100%)');
            } else if (name === 'pink'){
                root.setProperty('--g1','#ff9aa2');
                root.setProperty('--g2','#ffb3c1');
                root.setProperty('--g3','#ffcbd6');
                root.setProperty('--dark','#333');
                document.body.style.setProperty('background', 'linear-gradient(120deg, var(--g1), var(--g2) 45%, var(--g3) 100%)');
            } else if (name === 'mono'){
                root.setProperty('--g1','#a8a29e');
                root.setProperty('--g2','#e5e7eb');
                root.setProperty('--g3','#f9fafb');
                root.setProperty('--dark','#1f2937');
                document.body.style.setProperty('background', 'linear-gradient(120deg, var(--g1), var(--g2) 45%, var(--g3) 100%)');
            } else if (name === 'sunset'){
                root.setProperty('--g1','#ff8000');
                root.setProperty('--g2','#ffbf00');
                root.setProperty('--g3','#ff6666');
                root.setProperty('--dark','#444');
                document.body.style.setProperty('background', 'linear-gradient(120deg, var(--g1), var(--g2) 45%, var(--g3) 100%)');
            } else if (name === 'ocean'){
                root.setProperty('--g1','#2a9d8f');
                root.setProperty('--g2','#264653');
                root.setProperty('--g3','#8d99ae');
                root.setProperty('--dark','#fff');
                document.body.style.setProperty('background', 'linear-gradient(120deg, var(--g1), var(--g2) 45%, var(--g3) 100%)');
            }
        }
        window.addEventListener('load', function(){
            applyTheme('pinkCreamBrown');
            var cur = document.querySelector('.arb-nav .nav-link[href="#hero"], #arbNavDesktop .nav-link[href="#hero"]');
            if (cur) { document.querySelectorAll('.arb-nav .nav-link, #arbNavDesktop .nav-link').forEach(n => n.classList.remove('active')); cur.classList.add('active'); }
        });
    </script>
</body>
</html>