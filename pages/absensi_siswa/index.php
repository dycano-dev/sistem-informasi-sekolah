<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses: admin, guru
if (!has_role(['admin', 'guru'])) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

// ============================================================
// FILTER LOGIC (admin mendapat filter lengkap)
// ============================================================
$filter_mode = isset($_GET['filter_mode']) ? $_GET['filter_mode'] : 'tanggal'; // tanggal | bulan | semua

// Nilai filter
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$kelas_filter = isset($_GET['kelas']) ? $_GET['kelas'] : '';

// Guru non-admin selalu pakai mode tanggal
if (!has_role('admin')) {
    $filter_mode = 'tanggal';
}

// Bangun query sesuai mode
$query = "
    SELECT a.*, s.nis, s.nama as nama_siswa, s.kelas, g.nama as nama_guru
    FROM absen_siswa a
    JOIN siswa s ON a.id_siswa = s.id
    JOIN gtk g ON a.id_guru = g.id
    WHERE 1=1
";

$params = [];

if ($filter_mode === 'tanggal') {
    $query .= " AND a.tanggal = :tanggal ";
    $params[':tanggal'] = $tanggal;
} elseif ($filter_mode === 'bulan') {
    $query .= " AND MONTH(a.tanggal) = :bulan AND YEAR(a.tanggal) = :tahun ";
    $params[':bulan'] = $bulan_filter;
    $params[':tahun'] = $tahun_filter;
}
// mode 'semua' tidak menambah kondisi tanggal

if (!empty($kelas_filter)) {
    $query .= " AND s.kelas = :kelas ";
    $params[':kelas'] = $kelas_filter;
}

$query .= " ORDER BY a.tanggal DESC, s.kelas ASC, s.nama ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$absensi = $stmt->fetchAll();

// Label judul
$nama_bulan_list = [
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

if ($filter_mode === 'tanggal') {
    $judul_periode = date('d M Y', strtotime($tanggal));
} elseif ($filter_mode === 'bulan') {
    $judul_periode = ($nama_bulan_list[$bulan_filter] ?? $bulan_filter) . ' ' . $tahun_filter;
} else {
    $judul_periode = 'Semua Data';
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Data Absensi Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Absensi Siswa</li>
    </ol>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="absensi_siswa">

            <?php if (has_role('admin')): ?>
                <!-- Pilihan mode filter – hanya admin -->
                <div class="col-12">
                    <label class="form-label small fw-bold">Mode Filter</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="filter_mode" id="mode_tanggal"
                                value="tanggal" <?= $filter_mode === 'tanggal' ? 'checked' : '' ?>
                                onchange="this.form.submit()">
                            <label class="form-check-label" for="mode_tanggal">Per Tanggal</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="filter_mode" id="mode_bulan" value="bulan"
                                <?= $filter_mode === 'bulan' ? 'checked' : '' ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="mode_bulan">Per Bulan</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="filter_mode" id="mode_semua" value="semua"
                                <?= $filter_mode === 'semua' ? 'checked' : '' ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="mode_semua">Semua Data</label>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Filter Tanggal -->
            <?php if ($filter_mode === 'tanggal'): ?>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" required>
                </div>
            <?php endif; ?>

            <!-- Filter Bulan + Tahun -->
            <?php if ($filter_mode === 'bulan'): ?>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Bulan</label>
                    <select name="bulan" class="form-select">
                        <?php foreach ($nama_bulan_list as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= $bulan_filter == $num ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Tahun</label>
                    <select name="tahun" class="form-select">
                        <?php $thn_skr = date('Y');
                        for ($i = $thn_skr; $i >= $thn_skr - 4; $i--): ?>
                            <option value="<?= $i ?>" <?= $tahun_filter == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Filter Kelas (selalu tampil) -->
            <?php if ($filter_mode !== 'semua'): ?>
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
            <?php else: ?>
                <!-- tetap kirim kelas walau di mode semua, agar filter kelas tetap bisa dipakai -->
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
            <?php endif; ?>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary fw-bold shadow-sm w-100">
                    <i class="fa-solid fa-filter me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            Rekap Absensi &mdash;
            <span class="text-primary"><?= $judul_periode ?></span>
            <span class="badge bg-secondary ms-2"><?= count($absensi) ?> Data</span>
        </h6>
        <?php if (has_role('guru')): ?>
            <a href="<?= url('?page=absensi_siswa&action=input') ?>" class="btn btn-success btn-sm fw-bold shadow-sm">
                <i class="fa-solid fa-clipboard-check me-1"></i> Input Absen Hari Ini
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table
                class="table table-hover table-bordered <?= !empty($absensi) ? 'datatable' : '' ?> align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <?php if ($filter_mode !== 'tanggal'): ?>
                            <th width="12%">Tanggal</th>
                        <?php endif; ?>
                        <th width="25%">Siswa</th>
                        <th width="13%">Kelas</th>
                        <th width="20%">Guru Pengabsen</th>
                        <th width="12%" class="text-center">Status</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absensi as $index => $row): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <?php if ($filter_mode !== 'tanggal'): ?>
                                <td class="fw-medium text-primary small"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <?php endif; ?>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_siswa']) ?></div>
                                <div class="small text-muted">NIS: <?= htmlspecialchars($row['nis']) ?></div>
                            </td>
                            <td class="text-center fw-bold"><?= htmlspecialchars($row['kelas']) ?></td>
                            <td><?= htmlspecialchars($row['nama_guru']) ?></td>
                            <td class="text-center">
                                <?php
                                $status_color = [
                                    'hadir' => 'success',
                                    'izin' => 'info',
                                    'sakit' => 'warning',
                                    'alpha' => 'danger',
                                    'dispen' => 'secondary'
                                ];
                                $color = isset($status_color[$row['status']]) ? $status_color[$row['status']] : 'secondary';
                                ?>
                                <span class="badge bg-<?= $color ?> text-uppercase"><?= $row['status'] ?></span>
                            </td>
                            <td class="text-center">
                                <?php if (has_role('admin') || $_SESSION['user_id'] == $row['id_guru']): ?>
                                    <a href="<?= url('pages/absensi_siswa/process.php?action=delete&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-danger btn-delete" title="Hapus Data">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="small text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($absensi)): ?>
                        <tr>
                            <?php
                            // Fixed columns: No, Siswa, Kelas, Guru Pengabsen, Status, Aksi = 6
                            $colspan = 6;
                            if ($filter_mode !== 'tanggal')
                                $colspan++; // Tanggal column
                            ?>
                            <td colspan="<?= $colspan ?>" class="text-center text-muted py-4">Tidak ada data absensi untuk
                                filter yang dipilih.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
