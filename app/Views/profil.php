<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Arial, sans-serif; }
        .profile-container { margin-top: 40px; margin-bottom: 60px; }
        
        .sticky-sidebar {
            position: -webkit-sticky;
            position: sticky;
            top: 40px;
            z-index: 10;
        }

        .main-card { border: none; border-radius: 14px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); background-color: #ffffff; }
        .sidebar-card { border-top: 4px solid #0b58ca; }
        .content-card { border-top: 4px solid #ffca28; }
        
        .section-heading { color: #0f172a; font-weight: 700; font-size: 1.15rem; margin-bottom: 15px; border-bottom: 2px solid #eff6ff; padding-bottom: 6px; }
        .section-heading i { color: #0b58ca; margin-right: 8px; }
        
        .avatar-box { width: 100%; height: 400px; background-color: #e2e8f0; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #64748b; font-weight: 500; font-size: 0.9rem; overflow: hidden; }
        .social-btn { display: block; width: 100%; text-align: center; background-color: #f0f4f8; color: #0b58ca; font-size: 0.8rem; font-weight: 600; text-decoration: none; padding: 10px; margin-top: 10px; border-radius: 8px; transition: 0.2s; }
        .social-btn:hover { background-color: #0b58ca; color: #ffffff; }
        
        .skill-tag { background-color: #eff6ff; color: #0b58ca; border: 1px solid #bfdbfe; padding: 6px 14px; font-size: 0.78rem; font-weight: 600; border-radius: 20px; display: inline-block; margin-right: 6px; margin-bottom: 8px; }
        .job-title { font-weight: 700; color: #1e293b; font-size: 1rem; margin-bottom: 2px; }
        .job-meta { font-size: 0.82rem; color: #0b58ca; font-weight: 600; margin-bottom: 8px; }
        .job-bullet { font-size: 0.85rem; color: #475569; text-align: justify; margin-bottom: 4px; }
    </style>
</head>
<body>

    <?= view('navbar'); ?>

    <div class="container profile-container">
        <div class="row g-4">
            
            <div class="col-md-4">
                <div class="sticky-sidebar">
                    <div class="card main-card sidebar-card p-4 text-center">
                        <div class="avatar-box mb-3 shadow-sm border">
                            <img src="<?= base_url('thaya.jpeg'); ?>" alt="Foto Athaya Laily Syafitri" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <h4 class="fw-bold text-dark mb-1" style="font-size: 1.25rem;"><?= $nama; ?></h4>
                        <p class="text-muted mb-3" style="font-size: 0.82rem; font-weight: 500;">Teknologi Informasi (IPK 3.70)</p>
                        <div class="border-top pt-3 mt-2">
                            <a href="https://github.com/athayalailys/PRAK601" target="_blank" class="social-btn"><i class="bi bi-github me-2"></i>GitHub Repository</a>
                            <a href="https://instagram.com/athayalaily" target="_blank" class="social-btn"><i class="bi bi-instagram me-2"></i>Instagram</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card main-card content-card p-4">
                    
                    <div class="mb-4">
                        <div class="section-heading"><i class="bi bi-file-earmark-person-fill"></i>Tentang Saya</div>
                        <p class="text-secondary" style="font-size: 0.88rem; line-height: 1.6; text-align: justify;">
                            <?= $tentang; ?>
                        </p>
                    </div>

                    <div class="mb-4">
                        <div class="section-heading"><i class="bi bi-briefcase-fill"></i>Pengalaman Kerja</div>
                        <?php foreach($pengalaman_kerja as $kerja): ?>
                            <div class="mb-4 border-start border-2 border-primary ps-3">
                                <div class="job-title"><?= $kerja['posisi']; ?></div>
                                <div class="job-meta d-flex justify-content-between">
                                    <span><?= $kerja['perusahaan']; ?></span>
                                    <span class="text-muted fw-normal"><?= $kerja['periode']; ?></span>
                                </div>
                                <ul class="ps-3 mb-0">
                                    <?php foreach($kerja['tugas'] as $tg): ?>
                                        <li class="job-bullet"><?= $tg; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-4">
                        <div class="section-heading"><i class="bi bi-diagram-3-fill"></i>Pengalaman Organisasi</div>
                        <?php foreach($organisasi as $org): ?>
                            <div class="mb-3">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.92rem;"><?= $org['peran']; ?></h6>
                                <p class="text-primary mb-1 fw-medium" style="font-size: 0.8rem;"><?= $org['wadah']; ?></p>
                                <p class="text-muted" style="font-size: 0.85rem; text-align: justify;"><?= $org['desc']; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div>
                        <div class="section-heading"><i class="bi bi-patch-check-fill"></i>Keahlian & Kompetensi</div>
                        <div class="pt-1">
                            <?php foreach($skills as $sk): ?>
                                <span class="skill-tag"><?= $sk; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</body>
</html>