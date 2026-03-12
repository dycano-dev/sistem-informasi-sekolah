<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role(['admin', 'kepsek'])) {
    echo "<div class='alert alert-danger'>Akses Ditolak. Halaman ini khusus Admin dan Kepala Sekolah.</div>";
    exit();
}

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Rekap Keuangan Bulan Terpilih
$stmt_masuk = $pdo->prepare("SELECT SUM(nominal_pembayaran) as total FROM detail_pembayaran WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
$stmt_masuk->execute([$bulan, $tahun]);
$total_masuk = $stmt_masuk->fetch()['total'] ?: 0;

$stmt_piutang = $pdo->query("SELECT SUM(sisa_tanggungan) as total FROM pembayaran WHERE status = 'belum lunas'");
$total_piutang = $stmt_piutang->fetch()['total'] ?: 0;

// Rekap Absensi Bulan Terpilih
$stmt_absen = $pdo->prepare("SELECT status, count(*) as jumlah FROM absen_siswa WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ? GROUP BY status");
$stmt_absen->execute([$bulan, $tahun]);
$rekap_absen = $stmt_absen->fetchAll(PDO::FETCH_KEY_PAIR);

$hadir = isset($rekap_absen['hadir']) ? $rekap_absen['hadir'] : 0;
$izin = isset($rekap_absen['izin']) ? $rekap_absen['izin'] : 0;
$sakit = isset($rekap_absen['sakit']) ? $rekap_absen['sakit'] : 0;
$alpha = isset($rekap_absen['alpha']) ? $rekap_absen['alpha'] : 0;

$nama_bulan = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Laporan & Rekapitulasi</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Laporan</li>
    </ol>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="laporan">

            <div class="col-md-3">
                <label class="form-label small fw-bold">Bulan</label>
                <select name="bulan" class="form-select">
                    <?php foreach ($nama_bulan as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $bulan == $k ? 'selected' : '' ?>>
                            <?= $v ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold">Tahun</label>
                <select name="tahun" class="form-select">
                    <?php for ($i = date('Y'); $i >= date('Y') - 3; $i--): ?>
                        <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>>
                            <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="col-md-7 d-flex align-items-end gap-2 text-md-end">
                <button type="submit" class="btn btn-primary fw-bold shadow-sm px-4">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan
                </button>
                <a href="<?= url('pages/laporan/index.php?print_rekap=1&bulan=' . $bulan . '&tahun=' . $tahun) ?>"
                    target="_blank" class="btn btn-outline-success fw-bold shadow-sm" style="display: none;">
                    <i class="fa-solid fa-print me-1"></i> Cetak Rekap Ini
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4 border-top border-primary border-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-file-export me-2 text-primary"></i>Cetak & Unduh Laporan Master
        </h6>
    </div>
    <div class="card-body">
        <form action="<?= url('pages/laporan/export.php') ?>" method="POST" target="_blank" class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Jenis Laporan</label>
                <select name="jenis_laporan" class="form-select" required>
                    <option value="">-- Pilih Laporan --</option>
                    <option value="siswa">1. Data Induk Siswa</option>
                    <option value="gtk">2. Data Induk GTK (Guru & TU)</option>
                    <option value="absensi_siswa">3. Laporan Absensi Siswa</option>
                    <option value="absensi_gtk">4. Laporan Absensi GTK</option>
                    <option value="pembayaran">5. Laporan Transaksi Pembayaran</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Bulan (Opsional)</label>
                <select name="bulan" class="form-select">
                    <option value="all">Semua Bulan</option>
                    <?php foreach ($nama_bulan as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $bulan == $k ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text" style="font-size: 0.75rem;">Abaikan jika cetak data Induk.</div>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Tahun (Opsional)</label>
                <select name="tahun" class="form-select">
                    <option value="all">Semua Tahun</option>
                    <?php for ($i = date('Y'); $i >= date('Y') - 3; $i--): ?>
                        <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-12 mt-4 d-flex gap-2">
                <button type="submit" name="format" value="print" class="btn btn-secondary fw-bold shadow-sm px-4">
                    <i class="fa-solid fa-print me-1"></i> Mode Cetak
                </button>
                <button type="submit" name="format" value="pdf" class="btn btn-danger fw-bold shadow-sm px-4">
                    <i class="fa-solid fa-file-pdf me-1"></i> Unduh PDF
                </button>
                <button type="submit" name="format" value="excel" class="btn btn-success fw-bold shadow-sm px-4">
                    <i class="fa-solid fa-file-excel me-1"></i> Unduh Excel
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Rekap Keuangan -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-top border-success border-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-money-bill-wave me-2 text-success"></i>Rekap Keuangan (
                    <?= $nama_bulan[$bulan] ?>
                    <?= $tahun ?>)
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="p-3 bg-success bg-opacity-10 rounded-3 border border-success border-opacity-25">
                            <span class="d-block small text-success fw-bold text-uppercase mb-1">Total Penerimaan (Uang
                                Masuk)</span>
                            <h3 class="fw-bold text-success mb-0 d-flex justify-content-between align-items-center">
                                <span>Rp
                                    <?= number_format($total_masuk, 0, ',', '.') ?>
                                </span>
                                <i class="fa-solid fa-arrow-up-right-dots opacity-50"></i>
                            </h3>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-danger bg-opacity-10 rounded-3 border border-danger border-opacity-25">
                            <span class="d-block small text-danger fw-bold text-uppercase mb-1">Total Piutang Siswa
                                (Tunggakan Aktif)</span>
                            <h4 class="fw-bold text-danger mb-0 d-flex justify-content-between align-items-center">
                                <span>Rp
                                    <?= number_format($total_piutang, 0, ',', '.') ?>
                                </span>
                                <i class="fa-solid fa-hand-holding-dollar opacity-50"></i>
                            </h4>
                        </div>
                        <div class="small text-muted mt-2 fst-italic">*Tunggakan aktif adalah total sisa tagihan dari
                            awal penerapan sistem hingga saat ini yang belum lunas.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Absensi -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-top border-primary border-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-users-viewfinder me-2 text-primary"></i>Statistik Absensi
                    Siswa (
                    <?= $nama_bulan[$bulan] ?>
                    <?= $tahun ?>)
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <h4 class="fw-bold text-success mb-1">
                                <?= number_format($hadir) ?>
                            </h4>
                            <span class="small text-muted text-uppercase fw-bold">Hadir</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <h4 class="fw-bold text-danger mb-1">
                                <?= number_format($alpha) ?>
                            </h4>
                            <span class="small text-muted text-uppercase fw-bold">Alpha / Tanpa Ket.</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <h4 class="fw-bold text-info mb-1">
                                <?= number_format($izin) ?>
                            </h4>
                            <span class="small text-muted text-uppercase fw-bold">Izin</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <h4 class="fw-bold text-warning mb-1">
                                <?= number_format($sakit) ?>
                            </h4>
                            <span class="small text-muted text-uppercase fw-bold">Sakit</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {

        #sidebar,
        nav,
        .breadcrumb,
        form,
        .sidebar-toggle,
        .card:nth-child(2) {
            display: none !important;
        }

        .main {
            margin-left: 0 !important;
            width: 100% !important;
            background: white !important;
        }

        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            page-break-inside: avoid;
        }
    }
</style>
