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
$tahun_filter = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';
$siswa_id = isset($_GET['id_siswa']) ? (int) $_GET['id_siswa'] : 0;

$current_year = (int) date('Y');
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

// MODE 1: Detail per siswa (id_siswa diberikan)
if ($siswa_id > 0) {
    $stmt_siswa = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
    $stmt_siswa->execute([$siswa_id]);
    $data_siswa = $stmt_siswa->fetch();

    if (!$data_siswa) {
        echo "<div class='alert alert-danger'>Data siswa tidak ditemukan.</div>";
        exit();
    }

    // Ambil semua nilai siswa ini
    $query_detail = "
        SELECT n.*, m.kode as kode_mapel, m.nama as nama_mapel, g.nama as nama_guru
        FROM nilai n
        JOIN mata_pelajaran m ON n.id_mapel = m.id
        JOIN gtk g ON n.id_guru = g.id
        WHERE n.id_siswa = :id_siswa
    ";
    $params_detail = [':id_siswa' => $siswa_id];

    if (!empty($semester_filter)) {
        $query_detail .= " AND n.semester = :semester ";
        $params_detail[':semester'] = $semester_filter;
    }
    if (!empty($tahun_filter)) {
        $query_detail .= " AND n.tahun_ajaran = :tahun_ajaran ";
        $params_detail[':tahun_ajaran'] = $tahun_filter;
    }

    $query_detail .= " ORDER BY n.tahun_ajaran DESC, n.semester, m.nama ASC";

    $stmt_detail = $pdo->prepare($query_detail);
    $stmt_detail->execute($params_detail);
    $nilai_siswa = $stmt_detail->fetchAll();

    // Hitung rata-rata keseluruhan
    $total_na = 0;
    $count_na = 0;
    foreach ($nilai_siswa as $ns) {
        if ($ns['nilai_akhir'] !== null) {
            $total_na += $ns['nilai_akhir'];
            $count_na++;
        }
    }
    $avg_overall = $count_na > 0 ? round($total_na / $count_na, 1) : 0;
    ?>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
        <h3 class="fw-bold mb-0 text-dark">Rekap Nilai Siswa</h3>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= url('?page=nilai') ?>">Nilai</a></li>
            <li class="breadcrumb-item"><a href="<?= url('?page=nilai&action=rekap_siswa&kelas=' . urlencode($data_siswa['kelas'])) ?>">Kelas <?= htmlspecialchars($data_siswa['kelas']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($data_siswa['nama']) ?></li>
        </ol>
    </div>

    <!-- Info Siswa -->
    <div class="card border-0 shadow-sm mb-4 border-top border-primary border-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-1 text-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block">
                        <i class="fa-solid fa-user-graduate fa-2x text-primary"></i>
                    </div>
                </div>
                <div class="col-md-5">
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($data_siswa['nama']) ?></h5>
                    <div class="text-muted">
                        <span class="badge bg-secondary me-2">NIS: <?= htmlspecialchars($data_siswa['nis']) ?></span>
                        <span class="badge bg-primary">Kelas: <?= htmlspecialchars($data_siswa['kelas']) ?></span>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="small text-muted fw-bold text-uppercase">Jumlah Mapel Dinilai</div>
                    <h3 class="fw-bold text-dark mb-0"><?= $count_na ?></h3>
                </div>
                <div class="col-md-3 text-center">
                    <div class="small text-muted fw-bold text-uppercase">Rata-rata Keseluruhan</div>
                    <h3 class="fw-bold <?= $avg_overall >= 75 ? 'text-success' : 'text-danger' ?> mb-0"><?= $avg_overall ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Nilai -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">
                <i class="fa-solid fa-list-check me-2 text-primary"></i>Detail Nilai Semua Mata Pelajaran
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-nowrap align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="25%">Mata Pelajaran</th>
                            <th width="10%">Semester</th>
                            <th width="10%">Thn Ajaran</th>
                            <th width="10%" class="text-center">Tugas</th>
                            <th width="10%" class="text-center">UTS</th>
                            <th width="10%" class="text-center">UAS</th>
                            <th width="10%" class="text-center">Nilai Akhir</th>
                            <th width="10%">Guru</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nilai_siswa as $index => $row): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td>
                                    <span class="badge bg-primary me-1"><?= htmlspecialchars($row['kode_mapel']) ?></span>
                                    <?= htmlspecialchars($row['nama_mapel']) ?>
                                </td>
                                <td class="text-capitalize"><?= $row['semester'] ?></td>
                                <td><?= $row['tahun_ajaran'] ?></td>
                                <td class="text-center"><?= $row['nilai_tugas'] !== null ? number_format($row['nilai_tugas'], 1) : '-' ?></td>
                                <td class="text-center"><?= $row['nilai_uts'] !== null ? number_format($row['nilai_uts'], 1) : '-' ?></td>
                                <td class="text-center"><?= $row['nilai_uas'] !== null ? number_format($row['nilai_uas'], 1) : '-' ?></td>
                                <td class="text-center">
                                    <?php if ($row['nilai_akhir'] !== null): ?>
                                        <?php $na_color = $row['nilai_akhir'] >= 75 ? 'success' : ($row['nilai_akhir'] >= 60 ? 'warning' : 'danger'); ?>
                                        <span class="badge bg-<?= $na_color ?> px-3"><?= number_format($row['nilai_akhir'], 1) ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="small"><?= htmlspecialchars($row['nama_guru']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($nilai_siswa)): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Belum ada data nilai untuk siswa ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
    exit(); // End mode detail per siswa
}

// MODE 2: Daftar siswa per kelas
// Ambil rekap per siswa
$query_siswa = "
    SELECT s.id, s.nis, s.nama, s.kelas,
           COUNT(DISTINCT n.id_mapel) as jumlah_mapel,
           ROUND(AVG(n.nilai_akhir), 1) as rata_rata,
           ROUND(MIN(n.nilai_akhir), 1) as nilai_min,
           ROUND(MAX(n.nilai_akhir), 1) as nilai_max,
           SUM(CASE WHEN n.nilai_akhir >= 75 THEN 1 ELSE 0 END) as tuntas,
           SUM(CASE WHEN n.nilai_akhir < 75 THEN 1 ELSE 0 END) as belum_tuntas
    FROM siswa s
    JOIN nilai n ON s.id = n.id_siswa
    WHERE n.nilai_akhir IS NOT NULL
";
$params = [];

if (!empty($kelas_filter)) {
    $query_siswa .= " AND s.kelas = :kelas ";
    $params[':kelas'] = $kelas_filter;
}
if (!empty($semester_filter)) {
    $query_siswa .= " AND n.semester = :semester ";
    $params[':semester'] = $semester_filter;
}
if (!empty($tahun_filter)) {
    $query_siswa .= " AND n.tahun_ajaran = :tahun_ajaran ";
    $params[':tahun_ajaran'] = $tahun_filter;
}

if (has_role('guru') && !has_role('admin')) {
    $query_siswa .= " AND n.id_guru = :id_guru ";
    $params[':id_guru'] = $_SESSION['user_id'];
}

$query_siswa .= " GROUP BY s.id, s.nis, s.nama, s.kelas ORDER BY s.kelas ASC, s.nama ASC";

$stmt = $pdo->prepare($query_siswa);
$stmt->execute($params);
$rekap_siswa = $stmt->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Rekap Nilai Per Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=nilai') ?>">Nilai Siswa</a></li>
        <li class="breadcrumb-item active" aria-current="page">Rekap Siswa</li>
    </ol>
</div>

<!-- Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="nilai">
            <input type="hidden" name="action" value="rekap_siswa">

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

<!-- Tabel Rekap Siswa -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            <i class="fa-solid fa-users me-2 text-primary"></i>
            Daftar Siswa
            <?php if (!empty($kelas_filter)): ?>
                &mdash; <span class="text-primary"><?= htmlspecialchars($kelas_filter) ?></span>
            <?php endif; ?>
            <span class="badge bg-secondary ms-2"><?= count($rekap_siswa) ?> Siswa</span>
        </h6>
        <a href="<?= url('?page=nilai&action=rekap_kelas' . (!empty($semester_filter) ? '&semester=' . $semester_filter : '') . (!empty($tahun_filter) ? '&tahun_ajaran=' . urlencode($tahun_filter) : '')) ?>"
            class="btn btn-outline-primary btn-sm fw-bold">
            <i class="fa-solid fa-chart-bar me-1"></i> Lihat Rekap Kelas
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered text-nowrap <?= !empty($rekap_siswa) ? 'datatable' : '' ?> align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%">NIS</th>
                        <th width="25%">Nama Siswa</th>
                        <th width="10%">Kelas</th>
                        <th width="8%" class="text-center">Mapel</th>
                        <th width="10%" class="text-center">Rata-rata</th>
                        <th width="8%" class="text-center">Min</th>
                        <th width="8%" class="text-center">Max</th>
                        <th width="8%" class="text-center">Tuntas</th>
                        <th width="8%" class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rekap_siswa as $index => $row): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nis']) ?></span></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['kelas']) ?></td>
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
                                <?php $total = $row['tuntas'] + $row['belum_tuntas'];
                                $pct = $total > 0 ? round(($row['tuntas'] / $total) * 100) : 0; ?>
                                <span class="small fw-bold <?= $pct >= 75 ? 'text-success' : 'text-danger' ?>"><?= $pct ?>%</span>
                            </td>
                            <td class="text-center">
                                <a href="<?= url('?page=nilai&action=rekap_siswa&id_siswa=' . $row['id'] . (!empty($semester_filter) ? '&semester=' . $semester_filter : '') . (!empty($tahun_filter) ? '&tahun_ajaran=' . urlencode($tahun_filter) : '')) ?>"
                                    class="btn btn-sm btn-outline-primary" title="Lihat Detail Nilai">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rekap_siswa)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">Belum ada data nilai untuk filter yang dipilih.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
