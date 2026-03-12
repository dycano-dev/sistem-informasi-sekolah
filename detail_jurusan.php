<?php
// detail_jurusan.php
require_once 'includes/jurusan_data.php';

$id = isset($_GET['id']) ? strtoupper($_GET['id']) : '';

if (!isset($jurusanMap[$id])) {
    $detail = $jurusanMap['DEFAULT'];
    $id = 'Program Keahlian';
} else {
    $detail = $jurusanMap[$id];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($detail['name']) ?> - SMK GATA</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #ffc107;
            --dark-color: #212529;
            --light-color: #f8f9fa;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f4f6f9; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Navbar */
        .navbar {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            background-color: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }

        /* Hero */
        .hero {
            /* Using a linear gradient overlay to make text readable */
            background: linear-gradient(rgba(0,43,109,0.85), rgba(0,43,109,0.7)), url('<?= $detail['img'] ?>') center/cover no-repeat;
            padding: 120px 0 150px;
            color: white;
            text-align: center;
            position: relative;
        }
        
        .hero h1 { 
            font-weight: 800; 
            font-size: 3.5rem; 
            margin-bottom: 20px; 
            animation: fadeInDown 0.8s ease;
        }
        
        .hero p {
            font-size: 1.25rem;
            opacity: 0.9;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        
        /* Main Content Card */
        .content-card {
            background: #fff;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            margin-top: -80px;
            position: relative;
            z-index: 10;
            margin-bottom: 50px;
            animation: fadeInUp 0.8s ease 0.4s both;
        }
        
        .icon-box {
            width: 90px; 
            height: 90px;
            background: linear-gradient(135deg, var(--primary-color), #0a58ca);
            color: #fff;
            border-radius: 50%;
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(13,110,253,0.3);
            border: 5px solid #fff;
            transform: translateY(-50px);
            margin-bottom: -25px;
        }
        
        .prospect-card {
            background: var(--light-color);
            border-radius: 15px;
            padding: 30px;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .prospect-list {
            list-style: none; 
            padding-left: 0;
            margin: 0;
        }
        
        .prospect-list li {
            padding: 12px 0;
            border-bottom: 1px dashed #dee2e6;
            display: flex;
            align-items: center;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .prospect-list li:last-child {
            border-bottom: none;
        }
        
        .prospect-list li i {
            color: var(--primary-color);
            margin-right: 15px;
            font-size: 1.2rem;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Footer margin push */
        main {
            flex-grow: 1;
        }
        
        footer {
            background-color: #1a1e23;
            color: #adb5bd;
            padding: 30px 0;
            text-align: center;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php?page=landing">
                <i class="fas fa-graduation-cap me-2"></i>SMK GATA
            </a>
            <div class="d-flex">
                <a href="index.php?page=landing" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <h1><?= htmlspecialchars($detail['name']) ?></h1>
            <p class="lead w-75 mx-auto"><?= htmlspecialchars($detail['desc']) ?></p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-card">
                    <div class="text-center">
                        <div class="icon-box"><i class="fas <?= $detail['icon'] ?>"></i></div>
                        <h2 class="fw-bold text-dark mb-2">Tentang Program Keahlian</h2>
                        <div style="width: 60px; height: 4px; background: var(--secondary-color); margin: 0 auto 40px; border-radius: 2px;"></div>
                    </div>
                    
                    <div class="row g-5">
                        <div class="col-md-7">
                            <h4 class="fw-bold mb-4" style="color: var(--primary-color);">
                                <i class="fas fa-info-circle me-2"></i>Detail Pembelajaran
                            </h4>
                            <p class="text-muted" style="line-height: 1.8; font-size: 1.1rem; text-align: justify;">
                                <?= nl2br(htmlspecialchars($detail['details'])) ?>
                            </p>
                            
                            <div class="mt-5">
                                <h4 class="fw-bold mb-3" style="color: var(--primary-color);">
                                    <i class="fas fa-bullseye me-2"></i>Fokus Keahlian Utama
                                </h4>
                                <div class="row g-3 mt-2">
                                    <div class="col-sm-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded">
                                            <i class="fas fa-check-circle text-success me-3 fs-4"></i>
                                            <span class="fw-medium">Teori Komprehensif</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded">
                                            <i class="fas fa-check-circle text-success me-3 fs-4"></i>
                                            <span class="fw-medium">Praktik Lab & Bengkel</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded">
                                            <i class="fas fa-check-circle text-success me-3 fs-4"></i>
                                            <span class="fw-medium">Sertifikasi Industri</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded">
                                            <i class="fas fa-check-circle text-success me-3 fs-4"></i>
                                            <span class="fw-medium">Kunjungan Industri</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-5">
                            <div class="prospect-card shadow-sm">
                                <h4 class="fw-bold mb-4" style="color: var(--primary-color);">
                                    <i class="fas fa-briefcase me-2"></i>Prospek Kerja (Karir)
                                </h4>
                                <p class="text-muted small mb-4">Lulusan program keahlian ini memiliki peluang karir yang luas di berbagai sektor industri, antara lain:</p>
                                
                                <ul class="prospect-list">
                                    <?php foreach ($detail['prospek'] as $prospek): ?>
                                    <li><i class="fas fa-star"></i> <?= htmlspecialchars($prospek) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                
                                <div class="mt-4 pt-4 border-top text-center">
                                    <a href="index.php?page=landing#kontak" class="btn btn-primary w-100 rounded-pill fw-bold py-2">Hubungi Kami untuk Pendaftaran</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> SMK GATA. All Rights Reserved. Designed by Academic Team.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
