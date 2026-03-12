<?php
// pages/dashboard.php
// Pastikan tidak bisa diakses langsung
if (!defined('BASE_URL'))
    exit();

// Mengambil beberapa summary data (opsional, untuk contoh)
$stmt_siswa = $pdo->query("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
$total_siswa = $stmt_siswa->fetch()['total'];

$stmt_gtk = $pdo->query("SELECT COUNT(*) as total FROM gtk");
$total_gtk = $stmt_gtk->fetch()['total'];

// Filter tagihan yang belum lunas
$stmt_tagihan = $pdo->query("SELECT COUNT(*) as total FROM pembayaran WHERE status = 'belum lunas'");
$total_tagihan = $stmt_tagihan->fetch()['total'];
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Dashboard</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</div>

<div class="row g-4 mb-4">
    <!-- Card Siswa -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 stat-card-siswa position-relative overflow-hidden">
            <div class="card-body position-relative z-1">
                <h6 class="fw-medium mb-1 opacity-75">Total Siswa Aktif</h6>
                <h2 class="fw-bold mb-0 display-6">
                    <?= number_format($total_siswa) ?>
                </h2>
            </div>
            <i class="fa-solid fa-users stat-card-icon"></i>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 position-relative z-1">
                <a href="<?= url('?page=siswa') ?>"
                    class="text-decoration-none small text-white fw-bold opacity-75 hover-opacity-100">
                    Lihat detail <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card GTK -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 stat-card-gtk position-relative overflow-hidden">
            <div class="card-body position-relative z-1">
                <h6 class="fw-medium mb-1 opacity-75">Total Guru & Pegawai</h6>
                <h2 class="fw-bold mb-0 display-6">
                    <?= number_format($total_gtk) ?>
                </h2>
            </div>
            <i class="fa-solid fa-chalkboard-user stat-card-icon"></i>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 position-relative z-1">
                <a href="<?= url('?page=gtk') ?>" class="text-decoration-none small text-white fw-bold opacity-75">
                    Lihat detail <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Tagihan -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 stat-card-tagihan position-relative overflow-hidden">
            <div class="card-body position-relative z-1">
                <h6 class="fw-medium mb-1 opacity-75">Tagihan Belum Lunas</h6>
                <h2 class="fw-bold mb-0 display-6">
                    <?= number_format($total_tagihan) ?>
                </h2>
            </div>
            <i class="fa-solid fa-file-invoice-dollar stat-card-icon"></i>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 position-relative z-1">
                <a href="<?= url('?page=pembayaran') ?>"
                    class="text-decoration-none small text-white fw-bold opacity-75">
                    Lihat detail <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Absensi Hari Ini -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 stat-card-absen position-relative overflow-hidden">
            <div class="card-body position-relative z-1">
                <h6 class="fw-medium mb-1 opacity-75">Absensi GTK Hari ini</h6>
                <h2 class="fw-bold mb-0 display-6">
                    <?php
                    $stmt_abs_gtk = $pdo->prepare("SELECT COUNT(*) FROM absen_gtk WHERE tanggal = ?");
                    $stmt_abs_gtk->execute([date('Y-m-d')]);
                    echo number_format($stmt_abs_gtk->fetchColumn());
                    ?> <span class="fs-5 opacity-75">/ <?= number_format($total_gtk) ?></span>
                </h2>
            </div>
            <i class="fa-solid fa-user-check stat-card-icon"></i>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 position-relative z-1">
                <a href="<?= url('?page=absensi_gtk') ?>"
                    class="text-decoration-none small text-white fw-bold opacity-75">
                    Lihat detail <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-bottom-0 py-3">
                <h6 class="mb-0 fw-bold fs-5 text-dark"><i class="fa-solid fa-circle-info text-primary me-2"></i> Info
                    Sistem</h6>
            </div>
            <div class="card-body pt-0">
                <p class="text-muted" style="line-height: 1.8;">Sistem Informasi Akademik SMK GATA dirancang secara
                    khusus untuk mempermudah tata kelola administrasi sekolah,
                    dari mulai pendaftaran siswa baru, pencatatan absensi yang transparan, hingga manajemen tagihan
                    secara komprehensif.
                    Gunakan panel menu di sebelah kiri untuk melakukan berbagai transaksi operasional harian sekolah.
                </p>
            </div>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="col-lg-4">
        <div class="card h-100 border-0 shadow-sm"
            style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <div class="mb-3">
                    <div class="bg-white bg-opacity-10 p-3 rounded-circle d-inline-block">
                        <i class="fa-solid fa-user-shield fa-2x text-white"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</h5>
                <p class="mb-4 small opacity-75">Anda login dengan hak akses <strong
                        class="text-uppercase"><?= $_SESSION['role'] ?></strong></p>
                <div class="mt-auto opacity-50 small">
                    <i class="fa-regular fa-clock me-1"></i> <?= date('d M Y') ?>
                </div>
            </div>
        </div>
    </div>
</div>
