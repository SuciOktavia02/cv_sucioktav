<?php
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Keahlian - <?= esc($biodata['nama'] ?? 'Profil') ?></title>

    <!-- Tailwind (utility, optional) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --g1: #ffc2d4;
            --g2: #fff4e6;
            --g3: #906a47;
            --dark: #1c1917;
            /* KEMBALIKAN muted ke abu — hanya hamburger yang akan diberi warna biru */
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

        html { scroll-behavior: smooth; /* smooth anchors */ }
        /* ensure anchors are offset by navbar height */
        html { scroll-padding-top: calc(var(--nav-height) + 12px); }

        html,body{height:100%;}
        body{
            margin:0;
            font-family: "Poppins", system-ui, -apple-system, "Inter", "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color:var(--dark);
            background:
                radial-gradient(900px 420px at 8% 10%, rgba(255,255,255,0.06), transparent 7%),
                linear-gradient(120deg, var(--g1) 0%, var(--g2) 48%, var(--g3) 100%);
            background-attachment: fixed;
            -webkit-font-smoothing:antialiased;
            padding-bottom: 60px;
        }

        /* ===================================================================
           Topbar / Navbar - glass (transparan + blur) and mobile toggler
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

        /* make the hamburger button look clean */
        .hamburger-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:44px;
            height:44px;
            border-radius:10px;
            background: transparent;
            border: none;
            /* HANYA UBAH WARNA GARIS HAMBURGER JADI BIRU */
            color: #3B82F6;
        }

        /* reduce top gap so content sits closer to navbar */
        .wrap { max-width: var(--container-max); margin: calc(var(--topbar-offset) + 1.6rem) auto 3rem; padding: 0 16px; }

        /* header area */
        .page-head {
            display:flex;
            justify-content:space-between;
            gap:16px;
            align-items:flex-start;
            margin-bottom:1rem;
        }
        .page-head .title {
            font-size:2.25rem;
            font-weight:900;
            color:var(--dark);
            margin:0 0 .25rem 0;
        }
        .page-head .lead {
            color:var(--muted);
            max-width:760px;
            margin:0;
            font-size:1.02rem;
        }

        .back-btn {
            display:inline-flex;
            align-items:center;
            gap:.6rem;
            background: linear-gradient(90deg,var(--g3),var(--g1));
            color:#fff;
            padding:8px 14px;
            border-radius:12px;
            font-weight:800;
            text-decoration:none;
            box-shadow: 0 12px 36px rgba(144,106,71,0.16);
        }

        /* layout columns */
        .row-cols-custom {
            display:flex;
            gap:28px;
            align-items:flex-start;
            flex-wrap:wrap;
        }
        .main-col { flex:1 1 640px; min-width:280px; }
        .aside-col { flex:0 0 320px; min-width:260px; }

        /* category card */
        .category-card {
            background: linear-gradient(180deg, rgba(255,255,255,var(--glass-alpha)), rgba(255,255,255,0.84));
            border-radius: var(--radius-lg);
            padding: 1.2rem;
            margin-bottom:1rem;
            border: 1px solid rgba(255,255,255,0.42);
            box-shadow: var(--card-shadow);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .category-card:hover { transform: translateY(-6px); box-shadow: 0 28px 70px rgba(16,24,40,0.12); }

        .category-title {
            display:flex;
            align-items:center;
            gap:.6rem;
            font-weight:800;
            color:var(--g3);
            margin-bottom:.6rem;
        }

        /* skill row */
        .skill-item {
            padding: .55rem 0;
            border-top: 1px dashed rgba(16,24,40,0.03);
            display:block;
        }
        .skill-item:first-of-type { border-top: none; padding-top: .2rem; }

        .skill-head {
            display:flex;
            justify-content:space-between;
            gap:12px;
            align-items:center;
        }
        .skill-name {
            font-weight:800;
            color:var(--dark);
            font-size:1.02rem;
        }
        .skill-level {
            color:var(--muted);
            font-weight:700;
            font-size:.9rem;
        }

        .progress-wrap {
            display:flex;
            gap:12px;
            align-items:center;
            margin-top:.55rem;
        }
        .progress {
            flex:1 1 auto;
            height:12px;
            border-radius:999px;
            background: linear-gradient(90deg, rgba(0,0,0,0.03), rgba(0,0,0,0.02));
            overflow:hidden;
            box-shadow: inset 0 -3px 10px rgba(0,0,0,0.04);
        }
        .progress-bar {
            height:100%;
            width:0%;
            background: linear-gradient(90deg,var(--g1),var(--g3));
            transition: width 1.1s cubic-bezier(.2,.85,.2,1);
            box-shadow: 0 8px 22px rgba(144,106,71,0.12);
        }
        .percent-badge {
            min-width:54px;
            text-align:center;
            font-weight:800;
            color:var(--dark);
            background: rgba(255,255,255,0.94);
            border-radius:999px;
            padding:6px 8px;
            font-size:.86rem;
            box-shadow: 0 6px 18px rgba(16,24,40,0.04);
        }

        .skill-desc {
            margin: .45rem 0 0 0;
            color: #475057;
            font-size:.96rem;
            line-height:1.45;
        }

        /* aside summary */
        .summary {
            position: sticky;
            top: calc(var(--nav-height) + 8px);
            background: linear-gradient(180deg, rgba(255,255,255,var(--glass-alpha)), rgba(255,255,255,0.9));
            padding:1.2rem;
            border-radius: var(--radius-md);
            border:1px solid rgba(255,255,255,0.42);
            box-shadow: var(--soft-shadow);
            line-height:1.4;
        }
        .summary h4 { margin:0 0 .6rem 0; font-weight:800; }
        .summary-row { display:flex; justify-content:space-between; padding:.5rem 0; border-bottom:1px dashed rgba(0,0,0,0.04); }
        .summary-row:last-child { border-bottom:none; }

        /* empty */
        .empty {
            padding:1.6rem;
            border-radius:12px;
            background: rgba(255,255,255,0.6);
            border:1px solid rgba(255,255,255,0.42);
            color:var(--muted);
            text-align:center;
        }

        /* Offcanvas transparan (glass) */
        .offcanvas.offcanvas-start.offcanvas-transparent {
          background-color: rgba(255,255,255,0.06) !important;
          backdrop-filter: blur(10px) saturate(120%) !important;
          -webkit-backdrop-filter: blur(10px) saturate(120%) !important;
          border-right: 1px solid rgba(255,255,255,0.08) !important;
          color: var(--dark);
        }
        .offcanvas.offcanvas-start.offcanvas-transparent .offcanvas-header,
        .offcanvas.offcanvas-start.offcanvas-transparent .offcanvas-body {
          background: transparent !important;
        }
        .offcanvas.offcanvas-start.offcanvas-transparent .nav-link {
          color: var(--dark) !important;
          font-weight: 700;
        }
        .offcanvas-backdrop {
          background-color: rgba(0,0,0,0.06) !important;
        }

        @media (max-width: 980px) {
            .row-cols-custom { flex-direction: column-reverse; }
            .aside-col { position: static; top:auto; }
            .summary { position: relative; margin-top:1rem; }
            /* reduce top gap further on small screens */
            .wrap { margin-top: calc(var(--topbar-offset) + 0.9rem); padding: 0 12px; }
            .arb-nav.d-none.d-lg-flex { display:none !important; }

            /* mobile topbar nicer placement */
            .arb-topbar {
                top: 8px;
                left: 8px;
                right: 8px;
                transform: none;
                width: calc(100% - 16px);
                max-width: none;
                border-radius: 12px;
                padding: .4rem .75rem;
            }

            /* ensure main content not covered by fixed topbar */
            .wrap { margin-top: calc(var(--nav-height) + 1.1rem); }
        }
    </style>
</head>
<body>

    <!-- NAVBAR copied/adjusted from Cv_view.php to be identical; added hamburger & offcanvas trigger for mobile -->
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
                <a href="<?= base_url('/') ?>#riwayat" class="nav-link" data-target="#riwayat"><i class="fas fa-user me-1"></i> Riwayat</a>
                <a href="<?= base_url('/') ?>#keahlian" class="nav-link active" data-target="#keahlian"><i class="fas fa-lightbulb me-1"></i> Keahlian</a>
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

    <main class="wrap" id="maincontent" tabindex="-1">
        <div class="page-head">
            <div>
                <h1 class="title">Detail Keahlian</h1>
            </div>

            <div class="d-none d-md-block text-end" style="min-width:220px;">
            </div>
        </div>

        <?php if (!empty($kategori) && is_array($kategori)): ?>

            <div class="row-cols-custom">

                <section class="main-col" aria-labelledby="skills-heading">
                    <h2 id="skills-heading" class="visually-hidden">Daftar Keahlian</h2>

                    <?php foreach ($kategori as $namaKategori => $skills): ?>
                        <section class="category-card" aria-labelledby="cat-<?= esc(preg_replace('/\s+/','-', $namaKategori)) ?>">
                            <h3 id="cat-<?= esc(preg_replace('/\s+/','-', $namaKategori)) ?>" class="category-title">
                                <i class="fas fa-folder-open" style="color:var(--g3)"></i>
                                <?= esc($namaKategori) ?>
                            </h3>

                            <?php if (!empty($skills) && is_array($skills)): ?>
                                <?php foreach ($skills as $skill): 
                                    $percent = isset($skill['persen']) ? (int)$skill['persen'] : 0;
                                ?>
                                    <div class="skill-item" role="region" aria-label="<?= esc($skill['nama_skill']) ?>">
                                        <div class="skill-head">
                                            <div class="skill-name"><?= esc($skill['nama_skill']) ?></div>
                                            <div class="skill-level"><?= esc($skill['level']) ?></div>
                                        </div>

                                        <div class="progress-wrap">
                                            <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $percent ?>">
                                                <div class="progress-bar" data-percent="<?= $percent ?>"></div>
                                            </div>

                                            <div class="percent-badge"><?= $percent ?>%</div>
                                        </div>

                                        <?php if (!empty($skill['deskripsi'])): ?>
                                            <p class="skill-desc"><?= esc($skill['deskripsi']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="empty">Belum ada skill pada kategori ini.</div>
                            <?php endif; ?>

                        </section>
                    <?php endforeach; ?>
                </section>

                <aside class="aside-col" aria-labelledby="summary-heading">
                    <div class="summary" id="summary-heading">
                        <h4>Ringkasan Keahlian</h4>

                        <?php
                            $totalCats = is_array($kategori) ? count($kategori) : 0;
                            $totalSkills = 0;
                            $sum = 0; $cnt = 0;
                            if (is_array($kategori)) {
                                foreach ($kategori as $skills) {
                                    if (is_array($skills)) {
                                        $totalSkills += count($skills);
                                        foreach ($skills as $s) {
                                            if (isset($s['persen'])) { $sum += (int)$s['persen']; $cnt++; }
                                        }
                                    }
                                }
                            }
                            $avg = $cnt ? round($sum / $cnt) : 0;
                        ?>

                        <div class="summary-row"><div>Jumlah Kategori</div><div><strong><?= $totalCats ?></strong></div></div>
                        <div class="summary-row"><div>Total Keahlian</div><div><strong><?= $totalSkills ?></strong></div></div>
                        <div class="summary-row"><div>Rata‑rata Kemampuan</div><div><strong><?= $avg ?>%</strong></div></div>
                    </div>
                </aside>

            </div>

        <?php else: ?>
            <div class="empty">Belum ada data keahlian.</div>
        <?php endif; ?>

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
        // improved nav/offcanvas handlers to correctly detect same-page anchors (absolute or relative)
        // helper: scroll to target with navbar offset
        function scrollToWithOffset(targetSelector, offset) {
            if (!targetSelector) return;
            const el = document.querySelector(targetSelector);
            if (!el) return;
            const rect = el.getBoundingClientRect();
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const top = rect.top + scrollTop - (offset || parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-height')) || 68) - 12;
            window.scrollTo({ top: top, behavior: 'smooth' });
        }

        // detect whether an href points to an anchor on the same page
        function isSamePageAnchor(href) {
            if (!href) return false;
            try {
                const url = new URL(href, location.href);
                return url.pathname === location.pathname && url.hash && url.hash.length > 1;
            } catch (err) {
                return href.startsWith('#') && href.length > 1;
            }
        }

        // get anchor hash from href (works for absolute or relative)
        function getHashFromHref(href) {
            try {
                const url = new URL(href, location.href);
                return url.hash; // includes '#'
            } catch (err) {
                return href && href.startsWith('#') ? href : '';
            }
        }

        /* -------------------------
           Desktop nav: smooth scroll for same-page anchors
           ------------------------- */
        document.querySelectorAll('#arbNavDesktop .nav-link').forEach(function(link){
            link.addEventListener('click', function(e){
                const href = this.getAttribute('href') || '';
                if (isSamePageAnchor(href)) {
                    // same-page anchor -> prevent navigation and smooth scroll
                    e.preventDefault();
                    const targetHash = getHashFromHref(href);
                    scrollToWithOffset(targetHash);
                    // update active state
                    document.querySelectorAll('#arbNavDesktop .nav-link').forEach(n => n.classList.remove('active'));
                    this.classList.add('active');
                }
                // otherwise: allow normal navigation (no preventDefault)
            });
        });

        /* -------------------------
           Offcanvas (mobile) nav: close offcanvas then scroll for same-page anchors
           ------------------------- */
        (function(){
            const offcanvasEl = document.getElementById('mobileNav');
            const bsOffcanvas = offcanvasEl ? bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl) : null;
            const offLinks = document.querySelectorAll('.offcanvas .nav-link, .arb-nav-mobile .nav-link');

            offLinks.forEach(function(link){
                link.addEventListener('click', function(e){
                    const href = this.getAttribute('href') || '';
                    if (isSamePageAnchor(href)) {
                        // anchor on same page -> prevent default, close offcanvas, then scroll
                        e.preventDefault();
                        const targetHash = getHashFromHref(href);
                        if (bsOffcanvas) {
                            const onHidden = function(){
                                scrollToWithOffset(targetHash);
                                // sync active state on desktop nav (if present)
                                document.querySelectorAll('#arbNavDesktop .nav-link').forEach(n => n.classList.remove('active'));
                                const desktopLink = document.querySelector(`#arbNavDesktop .nav-link[href$="${targetHash}"], #arbNavDesktop .nav-link[href*="${targetHash}"]`);
                                if (desktopLink) desktopLink.classList.add('active');
                                offcanvasEl.removeEventListener('hidden.bs.offcanvas', onHidden);
                            };
                            offcanvasEl.addEventListener('hidden.bs.offcanvas', onHidden);
                            bsOffcanvas.hide();
                        } else {
                            // no bootstrap offcanvas instance -> just scroll
                            scrollToWithOffset(targetHash);
                        }
                    } else {
                        // Not same-page anchor: let browser navigate normally
                    }
                });
            });
        })();

        /* -------------------------
           Section active highlight on scroll
           ------------------------- */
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

        /* -------------------------
           Animate progress bars when categories appear
           ------------------------- */
        (function(){
            const categories = document.querySelectorAll('.category-card');

            function fillBars(container) {
                const bars = container.querySelectorAll('.progress-bar[data-percent]');
                bars.forEach((bar, idx) => {
                    const p = Math.max(0, Math.min(100, parseInt(bar.dataset.percent || 0, 10)));
                    setTimeout(() => bar.style.width = p + '%', idx * 80);
                });
            }

            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            fillBars(entry.target);
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.18 });

                categories.forEach(c => io.observe(c));
            } else {
                categories.forEach(c => fillBars(c));
            }

            // accessibility: focus main on load
            window.addEventListener('load', function(){
                applyTheme('pinkCreamBrown');
                const main = document.getElementById('maincontent');
                if (main) main.focus({preventScroll:true});

                // set arb-nav active to Keahlian link if present
                document.querySelectorAll('.arb-nav .nav-link').forEach(n => n.classList.remove('active'));
                var keahlianLink = Array.from(document.querySelectorAll('.arb-nav .nav-link')).find(a => (a.getAttribute('href') || '').indexOf('#keahlian') !== -1);
                if (keahlianLink) keahlianLink.classList.add('active');
            });
        })();

        // theme switcher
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
    </script>
</body>
</html>