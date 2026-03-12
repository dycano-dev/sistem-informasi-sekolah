<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses: admin, kepsek, guru
if (!has_role(['admin', 'kepsek', 'guru'])) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

$kelas_filter = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT * FROM siswa WHERE 1=1";

if (!empty($kelas_filter)) {
    $query .= " AND kelas = :kelas";
}
if (!empty($status_filter)) {
    $query .= " AND status = :status";
}
$query .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query);
$params = [];
if (!empty($kelas_filter))
    $params[':kelas'] = $kelas_filter;
if (!empty($status_filter))
    $params[':status'] = $status_filter;
$stmt->execute($params);

$siswa = $stmt->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Data Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Siswa</li>
    </ol>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="siswa">

            <div class="col-md-4">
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

            <div class="col-md-4">
                <label class="form-label small fw-bold">Filter Status</label>
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" <?= $status_filter == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="lulus" <?= $status_filter == 'lulus' ? 'selected' : '' ?>>Lulus</option>
                    <option value="out" <?= $status_filter == 'out' ? 'selected' : '' ?>>Keluar (Out)</option>
                </select>
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-primary fw-bold shadow-sm w-100">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Siswa</h6>
        <?php if (has_role('admin')): ?>
            <a href="<?= url('?page=siswa&action=create') ?>" class="btn btn-primary btn-sm fw-bold shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah Data
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered datatable align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">NIS</th>
                        <th width="25%">Nama</th>
                        <th width="10%">Kelas</th>
                        <th width="20%">Kontak</th>
                        <th width="10%">Status</th>
                        <?php if (has_role('admin')): ?>
                            <th width="15%" class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($siswa as $index => $row): ?>
                        <tr>
                            <td class="text-center">
                                <?= $index + 1 ?>
                            </td>
                            <td><span class="badge bg-secondary">
                                    <?= htmlspecialchars($row['nis']) ?>
                                </span></td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </div>
                                <div class="small text-muted">
                                    <?= htmlspecialchars($row['tanggal_lahir'] ? date('d-m-Y', strtotime($row['tanggal_lahir'])) : '-') ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?= htmlspecialchars($row['kelas']) ?>
                            </td>
                            <td>
                                <div class="small"><i class="fa-solid fa-phone me-1 text-muted"></i>
                                    <?= htmlspecialchars($row['no_tlp'] ?: '-') ?>
                                </div>
                                <div class="small"><i class="fa-solid fa-envelope me-1 text-muted"></i>
                                    <?= htmlspecialchars($row['email'] ?: '-') ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php
                                $status_color = ['aktif' => 'success', 'lulus' => 'primary', 'out' => 'danger'];
                                $color = isset($status_color[$row['status']]) ? $status_color[$row['status']] : 'secondary';
                                ?>
                                <span class="badge bg-<?= $color ?> text-uppercase">
                                    <?= $row['status'] ?>
                                </span>
                            </td>

                            <?php if (has_role('admin')): ?>
                                <td class="text-center">
                                    <a href="<?= url('?page=siswa&action=edit&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= url('pages/siswa/process.php?action=delete&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
