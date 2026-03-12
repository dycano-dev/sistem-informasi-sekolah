<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses: admin, kepsek
if (!has_role(['admin', 'kepsek'])) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

$stmt = $pdo->query("SELECT * FROM gtk ORDER BY id DESC");
$gtk = $stmt->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Data Guru & Tenaga Kependidikan</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">GTK</li>
    </ol>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar GTK</h6>
        <?php if (has_role('admin')): ?>
            <a href="<?= url('?page=gtk&action=create') ?>" class="btn btn-primary btn-sm fw-bold shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah GTK
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered datatable align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Username</th>
                        <th width="25%">Nama Lengkap</th>
                        <th width="15%">Role</th>
                        <th width="20%">Kontak</th>
                        <?php if (has_role('admin')): ?>
                            <th width="15%" class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gtk as $index => $row): ?>
                        <tr>
                            <td class="text-center">
                                <?= $index + 1 ?>
                            </td>
                            <td><span class="badge bg-light text-dark border">
                                    <?= htmlspecialchars($row['username']) ?>
                                </span></td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </div>
                                <div class="small text-muted">
                                    <?= htmlspecialchars($row['keterangan'] ?: '-') ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php
                                $role_color = [
                                    'admin' => 'danger',
                                    'kepsek' => 'primary',
                                    'guru' => 'success',
                                    'tenaga_kependidikan' => 'info'
                                ];
                                $color = isset($role_color[$row['role']]) ? $role_color[$row['role']] : 'secondary';
                                ?>
                                <span class="badge bg-<?= $color ?> text-uppercase">
                                    <?= str_replace('_', ' ', $row['role']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="small"><i class="fa-solid fa-phone me-1 text-muted"></i>
                                    <?= htmlspecialchars($row['no_tlp'] ?: '-') ?>
                                </div>
                                <div class="small"><i class="fa-solid fa-envelope me-1 text-muted"></i>
                                    <?= htmlspecialchars($row['email'] ?: '-') ?>
                                </div>
                            </td>

                            <?php if (has_role('admin')): ?>
                                <td class="text-center">
                                    <a href="<?= url('?page=gtk&action=edit&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <?php if ($row['username'] !== 'admin'): ?>
                                        <a href="<?= url('pages/gtk/process.php?action=delete&id=' . $row['id']) ?>"
                                            class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
