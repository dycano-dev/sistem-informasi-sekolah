<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses: admin, guru (lihat milik sendiri), tenaga_kependidikan
if (!has_role(['admin', 'guru', 'tenaga_kependidikan'])) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

$filter_mode = isset($_GET['filter_mode']) ? $_GET['filter_mode'] : 'tanggal'; // tanggal | bulan | semua

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$query = "
    SELECT a.*, g.nama as nama_gtk, g.role, g.username
    FROM absen_gtk a
    JOIN gtk g ON a.id_gtk = g.id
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

// Guru dan TU hanya bisa lihat absensinya sendiri, hanya admin yang bisa lihat semua
if (!has_role('admin')) {
    $query .= " AND a.id_gtk = :id_gtk ";
    $params[':id_gtk'] = $_SESSION['user_id'];
}
$query .= " ORDER BY a.tanggal DESC, g.nama ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$absensi = $stmt->fetchAll();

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

// Cek absensi hari ini khusus untuk guru/TU
$sudah_absen_hari_ini = false;
if (has_role(['guru', 'tenaga_kependidikan'])) {
    $stmt_cek = $pdo->prepare("SELECT id FROM absen_gtk WHERE id_gtk = ? AND tanggal = ?");
    $stmt_cek->execute([$_SESSION['user_id'], date('Y-m-d')]);
    $sudah_absen_hari_ini = $stmt_cek->rowCount() > 0;
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Data Absensi GTK</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Absensi GTK</li>
    </ol>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="absensi_gtk">

            <!-- Pilihan mode filter -->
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

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary fw-bold shadow-sm w-100">
                    <i class="fa-solid fa-filter me-1"></i> Tampilkan
                </button>
            </div>

            <div class="col-md-12 text-md-end mt-3">
                <?php if (has_role(['guru', 'tenaga_kependidikan'])): ?>
                    <?php if (!$sudah_absen_hari_ini): ?>
                        <div class="alert alert-warning text-start mb-2 py-2 small d-inline-block border-0 shadow-sm">
                            <i class="fa-solid fa-bell me-1 text-danger"></i> Anda belum mengisi kehadiran hari ini!
                        </div><br>
                        <a href="<?= url('?page=absensi_gtk&action=input') ?>" class="btn btn-warning fw-bold shadow-sm">
                            <i class="fa-solid fa-user-clock me-1"></i> Isi Kehadiran Hari Ini
                        </a>
                    <?php else: ?>
                        <div class="alert alert-success text-start mb-2 py-2 small d-inline-block border-0 shadow-sm">
                            <i class="fa-solid fa-check-circle me-1"></i> Anda sudah absen hari ini
                        </div><br>
                        <a href="<?= url('?page=absensi_gtk&action=input') ?>" class="btn btn-success fw-bold shadow-sm">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit Kehadiran Hari Ini
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            Rekap Kehadiran &mdash;
            <span class="text-primary"><?= $judul_periode ?></span>
            <span class="badge bg-secondary ms-2"><?= count($absensi) ?> Data</span>
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table
                class="table table-hover table-bordered <?= !empty($absensi) ? 'datatable' : '' ?> align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <?php if ($filter_mode !== 'tanggal'): ?>
                            <th width="15%">Tanggal</th>
                        <?php endif; ?>
                        <th width="25%">Nama Pegawai/Guru</th>
                        <th width="15%" class="text-center">Status</th>
                        <th width="25%">Keterangan/Bukti</th>
                        <?php if (has_role('admin')): ?>
                            <th width="15%" class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absensi as $index => $row): ?>
                        <tr>
                            <td class="text-center">
                                <?= $index + 1 ?>
                            </td>
                            <?php if ($filter_mode !== 'tanggal'): ?>
                                <td class="fw-medium text-primary">
                                    <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                </td>
                            <?php endif; ?>
                            <td>
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars($row['nama_gtk']) ?>
                                </div>
                                <div class="small text-muted">@
                                    <?= htmlspecialchars($row['username']) ?>
                                    <span class="badge bg-light text-dark border ms-1">
                                        <?= str_replace('_', ' ', $row['role']) ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php
                                $status_color = ['hadir' => 'success', 'izin' => 'info', 'sakit' => 'warning', 'alpha' => 'danger', 'dispen' => 'secondary'];
                                $color = isset($status_color[$row['status']]) ? $status_color[$row['status']] : 'secondary';
                                ?>
                                <span class="badge bg-<?= $color ?> text-uppercase">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td class="small text-muted">
                                <?= htmlspecialchars($row['keterangan'] ?: '-') ?>
                                <?php if ($row['bukti']): ?>
                                    <br><a href="<?= url('assets/uploads/' . $row['bukti']) ?>" target="_blank"
                                        class="badge bg-primary text-decoration-none mt-1">
                                        <i class="fa-solid fa-image me-1"></i>Lihat Bukti
                                    </a>
                                <?php endif; ?>
                            </td>
                            <?php if (has_role('admin')): ?>
                                <td class="text-center">
                                    <a href="<?= url('pages/absensi_gtk/process.php?action=delete&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-danger btn-delete" title="Hapus Data">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($absensi)): ?>
                        <tr>
                            <?php
                            // Fixed columns: No, Nama Pegawai/Guru, Status, Keterangan/Bukti = 4
                            $colspan = 4;
                            if ($filter_mode !== 'tanggal')
                                $colspan++; // Tanggal column
                            if (has_role('admin'))
                                $colspan++;          // Aksi column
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
