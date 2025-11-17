<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV Suci Oktavia Ramadhani</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8fafc;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background: linear-gradient(90deg, #6BC2B2, #409c8d);
    }
    .navbar-brand, .nav-link {
      color: white !important;
      font-weight: 500;
    }
    .footer {
      background: #6BC2B2;
      color: white;
      text-align: center;
      padding: 10px 0;
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="<?= base_url() ?>">CV Suci 🌸</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('pendidikan') ?>">Pendidikan</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Data Diri</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Keahlian</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ISI HALAMAN -->
  <main class="container my-5">
    <?= $this->renderSection('content') ?>
  </main>

  <!-- FOOTER -->
  <div class="footer">
    &copy; <?= date('Y') ?> Suci Oktavia Ramadhani | Dibuat dengan 💖 dan CodeIgniter 4
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
