<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses: admin, guru, kepsek
if (!has_role(['admin', 'kepsek', 'guru'])) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

// Filter
$kelas_filter = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$semester_filter = isset($_GET['semester']) ? $_GET['semester'] : '';
$current_year = (int) date('Y');
$tahun_filter = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';

// Tahun ajaran options
$tahun_ajaran_options = [];
for ($i = $current_year + 1; $i >= $current_year - 3; $i--) {
    $tahun_ajaran_options[] = ($i - 1) . '/' . $i;
}

// Daftar kelas
$tingkat = ['X', 'XI', 'XII'];
$jurusan = [
    'RPL' => ['A', 'B'],
    'TKR' => ['A', 'B', 'C'],
    'TPM' => ['A', 'B', 'C'],
    'KI' => [''],
    'TPTU' => [''],
    'APL' => [''],
    'Boga' => ['']
];

// Ambil rekap per kelas: rata-rata nilai akhir per kelas
$query_rekap = "
    SELECT s.kelas, 
           COUNT(DISTINCT n.id_siswa) as jumlah_siswa,
           COUNT(DISTINCT n.id_mapel) as jumlah_mapel,
           ROUND(AVG(n.nilai_akhir), 1) as rata_rata,
           ROUND(MIN(n.nilai_akhir), 1) as nilai_min,
           ROUND(MAX(n.nilai_akhir), 1) as nilai_max,
           SUM(CASE WHEN n.nilai_akhir >= 75 THEN 1 ELSE 0 END) as tuntas,
           SUM(CASE WHEN n.nilai_akhir < 75 THEN 1 ELSE 0 END) as belum_tuntas
    FROM nilai n
    JOIN siswa s ON n.id_siswa = s.id
    WHERE n.nilai_akhir IS NOT NULL
";
$params = [];

if (!empty($kelas_filter)) {
    $query_rekap .= " AND s.kelas = :kelas ";
    $params[':kelas'] = $kelas_filter;
}
if (!empty($semester_filter)) {
    $query_rekap .= " AND n.semester = :semester ";
    $params[':semester'] = $semester_filter;
}
if (!empty($tahun_filter)) {
    $query_rekap .= " AND n.tahun_ajaran = :tahun_ajaran ";
    $params[':tahun_ajaran'] = $tahun_filter;
}

// Guru hanya lihat nilai yang dia input
if (has_role('guru') && !has_role('admin')) {
    $query_rekap .= " AND n.id_guru = :id_guru ";
    $params[':id_guru'] = $_SESSION['user_id'];
}

$query_rekap .= " GROUP BY s.kelas ORDER BY s.kelas ASC";

$stmt = $pdo->prepare($query_rekap);
$stmt->execute($params);
$rekap_kelas = $stmt->fetchAll();

// Hitung total keseluruhan
$total_siswa_all = 0;
$total_tuntas = 0;
$total_belum_tuntas = 0;
$sum_rata = 0;
foreach ($rekap_kelas as $rk) {
    $total_siswa_all += $rk['jumlah_siswa'];
    $total_tuntas += $rk['tuntas'];
    $total_belum_tuntas += $rk['belum_tuntas'];
    $sum_rata += $rk['rata_rata'] * $rk['jumlah_siswa'];
}
$avg_all = $total_siswa_all > 0 ? round($sum_rata / $total_siswa_all, 1) : 0;
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Rekap Nilai Per Kelas</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=nilai') ?>">Nilai Siswa</a></li>
        <li class="breadcrumb-item active" aria-current="page">Rekap Kelas</li>
    </ol>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="small text-muted fw-bold text-uppercase mb-1">Total Kelas</div>
                <h3 class="fw-bold text-primary mb-0"><?= count($rekap_kelas) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="small text-muted fw-bold text-uppercase mb-1">Total Siswa</div>
                <h3 class="fw-bold text-dark mb-0"><?= $total_siswa_all ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="small text-muted fw-bold text-uppercase mb-1">Rata-rata Keseluruhan</div>
                <h3 class="fw-bold <?= $avg_all >= 75 ? 'text-success' : 'text-danger' ?> mb-0"><?= $avg_all ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="small text-muted fw-bold text-uppercase mb-1">Tingkat Ketuntasan</div>
                <h3 class="fw-bold text-success mb-0">
                    <?= ($total_tuntas + $total_belum_tuntas) > 0 ? round(($total_tuntas / ($total_tuntas + $total_belum_tuntas)) * 100, 1) : 0 ?>%
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="nilai">
            <input type="hidden" name="action" value="rekap_kelas">

            <div class="col-md-3">
                <label class="form-label small fw-bold">Filter Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    <?php
                    foreach ($tingkat as $t) {
                        echo "<optgroup label='Tingkat $t'>";
                        foreach ($jurusan as $j => $subs) {
                            foreach ($subs as $sub) {
                                $nama_kelas = trim("$t $j $sub");
                                $selected = ($kelas_filter == $nama_kelas) ? 'selected' : '';
                                echo "<option value=\"$nama_kelas\" $selected>$nama_kelas</option>";
                            }
                        }
                        echo "</optgroup>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold">Semester</label>
                <select name="semester" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="ganjil" <?= $semester_filter == 'ganjil' ? 'selected' : '' ?>>Ganjil</option>
                    <option value="genap" <?= $semester_filter == 'genap' ? 'selected' : '' ?>>Genap</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold">Tahun Ajaran</label>
                <select name="tahun_ajaran" class="form-select">
                    <option value="">-- Semua --</option>
                    <?php foreach ($tahun_ajaran_options as $ta): ?>
                        <option value="<?= $ta ?>" <?= $tahun_filter == $ta ? 'selected' : '' ?>><?= $ta ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary fw-bold shadow-sm w-100">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Rekap -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            <i class="fa-solid fa-chart-bar me-2 text-primary"></i>Rekap Nilai Per Kelas
            <span class="badge bg-secondary ms-2"><?= count($rekap_kelas) ?> Kelas</span>
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered text-nowrap <?= !empty($rekap_kelas) ? 'datatable' : '' ?> align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Kelas</th>
                        <th width="10%" class="text-center">Jml Siswa</th>
                        <th width="10%" class="text-center">Jml Mapel</th>
                        <th width="10%" class="text-center">Rata-rata</th>
                        <th width="10%" class="text-center">Min</th>
                        <th width="10%" class="text-center">Max</th>
                        <th width="10%" class="text-center">Tuntas</th>
                        <th width="10%" class="text-center">Belum Tuntas</th>
                        <th width="10%" class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rekap_kelas as $index => $row): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['kelas']) ?></td>
                            <td class="text-center"><?= $row['jumlah_siswa'] ?></td>
                            <td class="text-center"><?= $row['jumlah_mapel'] ?></td>
                            <td class="text-center">
                                <?php
                                $avg = $row['rata_rata'];
                                $avg_color = $avg >= 75 ? 'success' : ($avg >= 60 ? 'warning' : 'danger');
                                ?>
                                <span class="badge bg-<?= $avg_color ?> px-3"><?= $avg ?></span>
                            </td>
                            <td class="text-center"><?= $row['nilai_min'] ?></td>
                            <td class="text-center"><?= $row['nilai_max'] ?></td>
                            <td class="text-center">
                                <span class="text-success fw-bold"><?= $row['tuntas'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="text-danger fw-bold"><?= $row['belum_tuntas'] ?></span>
                            </td>
                            <td class="text-center">
                                <a href="<?= url('?page=nilai&action=rekap_siswa&kelas=' . urlencode($row['kelas']) . (!empty($semester_filter) ? '&semester=' . $semester_filter : '') . (!empty($tahun_filter) ? '&tahun_ajaran=' . urlencode($tahun_filter) : '')) ?>"
                                    class="btn btn-sm btn-outline-primary" title="Lihat Detail Siswa">
                                    <i class="fa-solid fa-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rekap_kelas)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">Belum ada data nilai. Silakan input nilai terlebih dahulu.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
