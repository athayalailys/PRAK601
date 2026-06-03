<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Arial', sans-serif; }
        .hero-section { min-height: 75vh; display: flex; flex-direction: column; justify-content: center; align-items: center; }
        .sub-welcome { color: #4f46e5; letter-spacing: 2px; font-size: 0.8rem; font-weight: 700; text-uppercase; }
        .main-name { color: #0f172a; font-weight: 800; font-size: 2.8rem; }
    </style>
</head>
<body>

    <?= view('navbar'); ?>

    <div class="container">
        <div class="hero-section text-center">
            <span class="sub-welcome mb-2">Selamat Datang</span>
            <h1 class="main-name mb-3"><?= $nama; ?></h1>
            <p class="text-secondary mb-1" style="font-size: 1.1rem;"><?= $prodi; ?></p>
            <p class="text-muted mb-4" style="font-size: 1rem;">NIM <?= $nim; ?></p>
            <a href="<?= base_url('profil'); ?>" class="btn btn-primary px-4 py-2 shadow-sm fw-medium" style="background-color: #0b58ca; border: none; border-radius: 6px;">
                Lihat Profil Lengkap
            </a>
        </div>
    </div>

</body>
</html>