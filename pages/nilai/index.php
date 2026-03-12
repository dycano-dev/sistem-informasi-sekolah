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
$mapel_filter = isset($_GET['mapel']) ? (int) $_GET['mapel'] : 0;
$semester_filter = isset($_GET['semester']) ? $_GET['semester'] : '';
$tahun_filter = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';

// Daftar mapel untuk dropdown filter
if (has_role('guru')) {
    // Guru hanya lihat mapelnya sendiri
    $stmt_mapel = $pdo->prepare("SELECT * FROM mata_pelajaran WHERE id_guru = ? ORDER BY nama ASC");
    $stmt_mapel->execute([$_SESSION['user_id']]);
} else {
    $stmt_mapel = $pdo->query("SELECT * FROM mata_pelajaran ORDER BY nama ASC");
}
$daftar_mapel = $stmt_mapel->fetchAll();

// Build query
$query = "
    SELECT n.*, s.nis, s.nama as nama_siswa, s.kelas, 
           m.kode as kode_mapel, m.nama as nama_mapel, 
           g.nama as nama_guru
    FROM nilai n
    JOIN siswa s ON n.id_siswa = s.id
    JOIN mata_pelajaran m ON n.id_mapel = m.id
    JOIN gtk g ON n.id_guru = g.id
    WHERE 1=1
";
$params = [];

// Guru hanya lihat nilainya sendiri
if (has_role('guru') && !has_role('admin')) {
    $query .= " AND n.id_guru = :id_guru ";
    $params[':id_guru'] = $_SESSION['user_id'];
}

if (!empty($kelas_filter)) {
    $query .= " AND s.kelas = :kelas ";
    $params[':kelas'] = $kelas_filter;
}
if ($mapel_filter > 0) {
    $query .= " AND n.id_mapel = :mapel ";
    $params[':mapel'] = $mapel_filter;
}
if (!empty($semester_filter)) {
    $query .= " AND n.semester = :semester ";
    $params[':semester'] = $semester_filter;
}
if (!empty($tahun_filter)) {
    $query .= " AND n.tahun_ajaran = :tahun_ajaran ";
    $params[':tahun_ajaran'] = $tahun_filter;
}

$query .= " ORDER BY n.updated_at DESC, s.kelas ASC, s.nama ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$nilai_list = $stmt->fetchAll();

// Tahun ajaran options
$current_year = (int) date('Y');
$tahun_ajaran_options = [];
for ($i = $current_year + 1; $i >= $current_year - 3; $i--) {
    $tahun_ajaran_options[] = ($i - 1) . '/' . $i;
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Data Nilai Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nilai Siswa</li>
    </ol>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="nilai">

            <div class="col-md-3">
                <label class="form-label small fw-bold">Filter Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    <?php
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
                <label class="form-label small fw-bold">Mata Pelajaran</label>
                <select name="mapel" class="form-select">
                    <option value="">-- Semua Mapel --</option>
                    <?php foreach ($daftar_mapel as $mp): ?>
                        <option value="<?= $mp['id'] ?>" <?= $mapel_filter == $mp['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($mp['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold">Semester</label>
                <select name="semester" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="ganjil" <?= $semester_filter == 'ganjil' ? 'selected' : '' ?>>Ganjil</option>
                    <option value="genap" <?= $semester_filter == 'genap' ? 'selected' : '' ?>>Genap</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold">Tahun Ajaran</label>
                <select name="tahun_ajaran" class="form-select">
                    <option value="">-- Semua --</option>
                    <?php foreach ($tahun_ajaran_options as $ta): ?>
                        <option value="<?= $ta ?>" <?= $tahun_filter == $ta ? 'selected' : '' ?>><?= $ta ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary fw-bold shadow-sm w-100">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            Rekap Nilai
            <span class="badge bg-secondary ms-2"><?= count($nilai_list) ?> Data</span>
        </h6>
        <?php if (has_role('guru')): ?>
            <?php
            // Cek apakah guru ini punya mapel
            $stmt_my_mapel = $pdo->prepare("SELECT id FROM mata_pelajaran WHERE id_guru = ?");
            $stmt_my_mapel->execute([$_SESSION['user_id']]);
            $my_mapel = $stmt_my_mapel->fetch();
            ?>
            <?php if ($my_mapel): ?>
                <a href="<?= url('?page=nilai&action=input') ?>" class="btn btn-success btn-sm fw-bold shadow-sm">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Input Nilai
                </a>
            <?php else: ?>
                <span class="badge bg-warning text-dark">Anda belum ditugaskan mata pelajaran</span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table
                class="table table-hover table-bordered text-nowrap <?= !empty($nilai_list) ? 'datatable' : '' ?> align-middle w-100">
                <thead>
                    <tr>
                        <th width="4%">No</th>
                        <th width="18%">Siswa</th>
                        <th width="8%">Kelas</th>
                        <th width="14%">Mapel</th>
                        <th width="8%">Semester</th>
                        <th width="8%" class="text-center">Tugas</th>
                        <th width="8%" class="text-center">UTS</th>
                        <th width="8%" class="text-center">UAS</th>
                        <th width="8%" class="text-center">N. Akhir</th>
                        <th width="10%">Guru</th>
                        <th width="6%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nilai_list as $index => $row): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_siswa']) ?></div>
                                <div class="small text-muted">NIS: <?= htmlspecialchars($row['nis']) ?></div>
                            </td>
                            <td class="text-center fw-bold"><?= htmlspecialchars($row['kelas']) ?></td>
                            <td>
                                <span class="badge bg-primary me-1"><?= htmlspecialchars($row['kode_mapel']) ?></span>
                                <?= htmlspecialchars($row['nama_mapel']) ?>
                            </td>
                            <td class="text-center">
                                <div class="text-capitalize"><?= $row['semester'] ?></div>
                                <div class="small text-muted"><?= $row['tahun_ajaran'] ?></div>
                            </td>
                            <td class="text-center"><?= $row['nilai_tugas'] !== null ? number_format($row['nilai_tugas'], 1) : '-' ?></td>
                            <td class="text-center"><?= $row['nilai_uts'] !== null ? number_format($row['nilai_uts'], 1) : '-' ?></td>
                            <td class="text-center"><?= $row['nilai_uas'] !== null ? number_format($row['nilai_uas'], 1) : '-' ?></td>
                            <td class="text-center">
                                <?php if ($row['nilai_akhir'] !== null): ?>
                                    <?php
                                    $na = $row['nilai_akhir'];
                                    $na_color = $na >= 75 ? 'success' : ($na >= 60 ? 'warning' : 'danger');
                                    ?>
                                    <span class="badge bg-<?= $na_color ?>"><?= number_format($na, 1) ?></span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="small"><?= htmlspecialchars($row['nama_guru']) ?></td>
                            <td class="text-center">
                                <?php if (has_role('admin') || $_SESSION['user_id'] == $row['id_guru']): ?>
                                    <a href="<?= url('pages/nilai/process.php?action=delete&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="small text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($nilai_list)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">Tidak ada data nilai untuk filter yang
                                dipilih.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
