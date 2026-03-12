<?php
// landing.php - First page that users see when visiting the app and not logged in

// Fetch totals
$stmtSiswa = $pdo->query("SELECT COUNT(*) FROM siswa WHERE status = 'aktif'");
$totalSiswa = $stmtSiswa->fetchColumn();

$stmtGuru = $pdo->query("SELECT COUNT(*) FROM gtk");
$totalGuru = $stmtGuru->fetchColumn();

// Fetch distinct classes to derive majors
$stmtKelas = $pdo->query("SELECT DISTINCT kelas FROM siswa WHERE status = 'aktif'");
$kelasData = $stmtKelas->fetchAll(PDO::FETCH_ASSOC);

$jurusanList = [];
foreach ($kelasData as $row) {
    if (empty(trim($row['kelas'])))
        continue;

    $parts = explode(' ', trim($row['kelas']));
    if (isset($parts[1])) {
        $jur = strtoupper($parts[1]);
        if (!in_array($jur, $jurusanList)) {
            $jurusanList[] = $jur;
        }
    }
}
$totalJurusan = count($jurusanList);

// Fallback if no data
if ($totalSiswa == 0)
    $totalSiswa = 1250;
if ($totalGuru == 0)
    $totalGuru = 85;
if ($totalJurusan == 0)
    $totalJurusan = 6;

// Jurusan details map
require_once 'includes/jurusan_data.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK GATA - Sekolah Menengah Kejuruan</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            /* Blue */
            --secondary-color: #ffc107;
            /* Yellow */
            --dark-color: #212529;
            --light-color: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            background-color: #f4f6f9;
        }

        /* Topbar */
        .topbar {
            background-color: var(--primary-color);
            color: #fff;
            font-size: 0.85rem;
            padding: 5px 0;
        }

        .topbar a {
            color: #fff;
            text-decoration: none;
            margin-left: 15px;
        }

        .topbar a:hover {
            color: var(--secondary-color);
        }

        /* Navbar */
        .navbar {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-color);
            margin: 0 5px;
            transition: color 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color);
        }

        .btn-login {
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2);
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(13, 110, 253, 0.3);
            color: #fff;
        }

        /* Hero Section */
        .hero {
            position: relative;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.9) 0%, rgba(0, 43, 109, 0.9) 100%), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop') center/cover;
            padding: 120px 0 100px;
            color: white;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 30px;
            opacity: 0.9;
            animation: fadeInUp 1s ease 0.2s;
            animation-fill-mode: both;
        }

        .hero-btns {
            animation: fadeInUp 1s ease 0.4s;
            animation-fill-mode: both;
        }

        .btn-hero-primary {
            background-color: var(--secondary-color);
            color: #000;
            font-weight: 600;
            border-radius: 50px;
            padding: 12px 30px;
            transition: all 0.3s;
            border: none;
        }

        .btn-hero-primary:hover {
            background-color: #e0a800;
            transform: translateY(-3px);
            color: #000;
        }

        .btn-hero-outline {
            background: transparent;
            color: #fff;
            border: 2px solid #fff;
            font-weight: 600;
            border-radius: 50px;
            padding: 10px 30px;
            transition: all 0.3s;
            margin-left: 15px;
        }

        .btn-hero-outline:hover {
            background-color: #fff;
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        /* Features/Stats */
        .stats-section {
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }

        .stat-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 15px;
        }

        .stat-card h3 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 5px;
            color: var(--dark-color);
        }

        .stat-card p {
            color: #6c757d;
            margin: 0;
            font-weight: 500;
        }

        /* Section Headings */
        .section-heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-heading h2 {
            font-weight: 700;
            color: var(--dark-color);
            position: relative;
            display: inline-block;
            margin-bottom: 15px;
        }

        .section-heading h2::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 4px;
            background-color: var(--primary-color);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .section-heading p {
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto;
        }

        /* About / Principal */
        .about-section {
            padding: 100px 0;
            background: #fff;
        }

        .about-img {
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .about-img-bg {
            position: absolute;
            top: -20px;
            left: -20px;
            width: 100%;
            height: 100%;
            border: 3px solid var(--primary-color);
            border-radius: 20px;
            z-index: 0;
        }

        .about-img img {
            position: relative;
            z-index: 1;
            border-radius: 20px;
        }

        /* Programs/Jurusan */
        .programs-section {
            padding: 100px 0;
            background: var(--light-color);
        }

        .program-card {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            border: none;
        }

        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .program-img {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .program-icon {
            position: absolute;
            bottom: -25px;
            right: 25px;
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
            z-index: 2;
        }

        .program-content {
            padding: 35px 25px 25px;
        }

        .program-content h4 {
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark-color);
        }

        .program-content p {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Footer */
        footer {
            background-color: #1a1e23;
            color: #adb5bd;
            padding: 70px 0 20px;
        }

        .footer-logo {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: inline-block;
        }

        .footer-logo span {
            color: var(--primary-color);
        }

        .footer-heading {
            color: #fff;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary-color);
            padding-left: 5px;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 50px;
            padding-top: 20px;
            text-align: center;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <!-- Topbar -->
    <div class="topbar d-none d-md-block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-start">
                    <span class="me-3"><i class="fas fa-envelope me-2"></i>info@smkgata.sch.id</span>
                    <span><i class="fas fa-phone-alt me-2"></i>(0356) 123456</span>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2 text-primary"></i>SMK GATA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profil">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#jurusan">Jurusan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="btn btn-login" href="auth/login.php">
                            <i class="fas fa-sign-in-alt me-2"></i>Login Portal
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">Penerimaan Siswa Baru
                        Dibuka</span>
                    <h1>Membangun Generasi Cerdas & Berkualitas</h1>
                    <p>SMK GATA berkomitmen memberikan pendidikan menengah kejuruan terbaik untuk mencetak lulusan yang
                        siap kerja, inovatif, dan berakhlak mulia.</p>
                    <div class="hero-btns mt-4">
                        <a href="#jurusan" class="btn btn-hero-primary">Jelajahi Program <i
                                class="fas fa-arrow-right ms-2"></i></a>
                        <a href="#profil" class="btn btn-hero-outline">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row justify-content-center g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <h3><?= number_format($totalSiswa) ?>+</h3>
                        <p>Siswa Aktif</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <h3><?= number_format($totalGuru) ?>+</h3>
                        <p>Guru & Staf</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-building"></i></div>
                        <h3><?= number_format($totalJurusan) ?></h3>
                        <p>Program Keahlian</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-handshake"></i></div>
                        <h3>150+</h3>
                        <p>Mitra Industri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="profil" class="about-section">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-5 mb-lg-0 pr-lg-5">
                    <div class="position-relative">
                        <div class="about-img-bg"></div>
                        <div class="about-img">
                            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=2070&auto=format&fit=crop"
                                alt="Kepala Sekolah" class="img-fluid w-100 object-fit-cover" style="height: 450px;">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h5 class="text-primary fw-bold text-uppercase mb-2">Sambutan Kepala Sekolah</h5>
                    <h2 class="fw-bold mb-4" style="color: var(--dark-color); font-size: 2.5rem;">Selamat Datang di
                        Portal Resmi SMK GATA</h2>
                    <p class="text-muted mb-4 lead">"Pendidikan adalah senjata paling mematikan di dunia, karena dengan
                        pendidikan, Anda dapat mengubah dunia."</p>
                    <p class="text-muted mb-4">Kami menyambut baik kehadiran website SMK GATA. Melalui teknologi
                        informasi yang semakin berkembang, kami berupaya memberikan informasi terkini seputar kegiatan
                        akademik, program kejuruan, dan pencapaian siswa-siswi kami. SMK GATA bukan hanya tempat
                        belajar, namun wadah untuk mengasah kompetensi agar siap bersaing di dunia industri kreatif dan
                        teknologi global.</p>

                    <div class="d-flex align-items-center mt-4 pt-2">
                        <div class="me-4 border-end pe-4">
                            <h5 class="fw-bold mb-0">H. Ahmad Dahlan, S.Pd., M.Kom.</h5>
                            <span class="text-muted small">Kepala Sekolah SMK GATA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs/Jurusan Section -->
    <section id="jurusan" class="programs-section">
        <div class="container">
            <div class="section-heading">
                <h2>Program Keahlian</h2>
                <p>Mempersiapkan lulusan yang kompeten, profesional, dan siap kerja pada spesialisasi keterampilan di
                    kancah nasional maupun internasional.</p>
            </div>

            <div class="row g-4">
                <?php foreach ($jurusanList as $jur):
                    $detail = isset($jurusanMap[$jur]) ? $jurusanMap[$jur] : $jurusanMap['DEFAULT'];
                    $namaJurusan = isset($jurusanMap[$jur]) ? $detail['name'] : $jur;
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="program-card">
                            <div class="program-img" style="background-image: url('<?= $detail['img'] ?>');">
                                <div class="program-icon"><i class="fas <?= $detail['icon'] ?>"></i></div>
                            </div>
                            <div class="program-content">
                                <h4><?= htmlspecialchars($namaJurusan) ?></h4>
                                <p><?= htmlspecialchars($detail['desc']) ?></p>
                                <a href="index.php?page=detail_jurusan&id=<?= urlencode($jur) ?>"
                                    class="btn btn-link text-primary p-0 fw-bold text-decoration-none">Detail Program <i
                                        class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($jurusanList)): ?>
                    <div class="col-12 text-center text-muted">Belum ada data program keahlian.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <a href="#" class="footer-logo"><i class="fas fa-graduation-cap me-2"></i>SMK <span>GATA</span></a>
                    <p class="mt-3 mb-4">Menjadi lembaga pendidikan dan pelatihan kejuruan yang unggul, menghasilkan
                        lulusan berakhlak mulia, kompeten berstandar global dan peduli lingkungan.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h4 class="footer-heading">Tautan Cepat</h4>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Beranda</a></li>
                        <li><a href="#profil"><i class="fas fa-angle-right me-2"></i>Profil</a></li>
                        <li><a href="#jurusan"><i class="fas fa-angle-right me-2"></i>Jurusan</a></li>
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Berita</a></li>
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Galeri</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="footer-heading">Program Keahlian</h4>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Teknik Keamanan Jaringan</a></li>
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Rekayasa Perangkat Lunak</a></li>
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Desain Komunikasi Visual</a></li>
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Akuntansi</a></li>
                        <li><a href="#"><i class="fas fa-angle-right me-2"></i>Pemasaran Digital</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="footer-heading">Hubungi Kami</h4>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-3 d-flex">
                            <i class="fas fa-map-marker-alt mt-1 me-3 text-primary"></i>
                            <span>Jl. Pendidikan No. 123, Kota Teknologi, Provinsi Masa Depan 12345</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-phone-alt me-3 text-primary"></i>
                            <span>(0356) 123456</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-envelope me-3 text-primary"></i>
                            <span>info@smkgata.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="mb-0">&copy;
                    <?php echo date('Y'); ?> SMK GATA. All Rights Reserved. Designed by Academic Team.
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar on scroll effect
        window.addEventListener('scroll', function () {
            var navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
            } else {
                navbar.style.boxShadow = '0 4px 12px rgba(0,0,0,0.05)';
            }
        });
    </script>
</body>

</html>