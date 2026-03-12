<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses: admin, kepsek
if (!has_role(['admin', 'kepsek'])) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

// Ambil data mapel + guru pengampu
$stmt = $pdo->query("
    SELECT m.*, g.nama as nama_guru 
    FROM mata_pelajaran m 
    LEFT JOIN gtk g ON m.id_guru = g.id 
    ORDER BY m.kode ASC
");
$mapel = $stmt->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Data Mata Pelajaran</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Mata Pelajaran</li>
    </ol>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Mata Pelajaran & Guru Pengampu</h6>
        <?php if (has_role('admin')): ?>
            <a href="<?= url('?page=mapel&action=create') ?>" class="btn btn-primary btn-sm fw-bold shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah Mapel
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered text-nowrap <?= !empty($mapel) ? 'datatable' : '' ?> align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Kode</th>
                        <th width="30%">Nama Mata Pelajaran</th>
                        <th width="30%">Guru Pengampu</th>
                        <?php if (has_role('admin')): ?>
                            <th width="15%" class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mapel as $index => $row): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td>
                                <span class="badge bg-primary"><?= htmlspecialchars($row['kode']) ?></span>
                            </td>
                            <td class="fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                            <td>
                                <?php if ($row['nama_guru']): ?>
                                    <span class="text-dark">
                                        <i class="fa-solid fa-user-tie me-1 text-muted"></i>
                                        <?= htmlspecialchars($row['nama_guru']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">
                                        <i class="fa-solid fa-user-slash me-1"></i> Belum ditentukan
                                    </span>
                                <?php endif; ?>
                            </td>
                            <?php if (has_role('admin')): ?>
                                <td class="text-center">
                                    <a href="<?= url('?page=mapel&action=edit&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= url('pages/mapel/process.php?action=delete&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($mapel)): ?>
                        <tr>
                            <td colspan="<?= has_role('admin') ? 5 : 4 ?>" class="text-center text-muted py-4">
                                Belum ada data mata pelajaran. Silakan tambahkan terlebih dahulu.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
