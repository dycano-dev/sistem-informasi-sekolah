<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role('admin')) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM gtk WHERE id = ?");
$stmt->execute([$id]);
$gtk = $stmt->fetch();

// Cek apakah akun Kepsek sudah ada di database (selain user ini)
$stmt_cek_kepsek = $pdo->prepare("SELECT id FROM gtk WHERE role = 'kepsek' AND id != ?");
$stmt_cek_kepsek->execute([$id]);
$kepsek_exists = $stmt_cek_kepsek->rowCount() > 0;

if (!$gtk) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
    exit();
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Edit GTK</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=gtk') ?>">GTK</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</div>

<div class="card border-0 shadow-sm max-w-800 mx-auto">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Form Edit Data GTK</h6>
    </div>
    <div class="card-body">
        <form action="<?= url('pages/gtk/process.php?action=edit') ?>" method="POST">
            <input type="hidden" name="id" value="<?= $gtk['id'] ?>">

            <h6 class="text-muted border-bottom pb-2 mb-3">Informasi Login</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" required
                        value="<?= htmlspecialchars($gtk['username']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Password Baru (Kosongkan bila tidak diubah)</label>
                    <input type="password" name="password" class="form-control">
                </div>
            </div>

            <h6 class="text-muted border-bottom pb-2 mb-3">Data Pribadi</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" required
                        value="<?= htmlspecialchars($gtk['nama']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Role Hak Akses <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required <?= $gtk['username'] == 'admin' ? 'disabled' : '' ?>>
                        <option value="guru" <?= $gtk['role'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                        <option value="admin" <?= $gtk['role'] == 'admin' ? 'selected' : '' ?>>Administrator</option>

                        <?php if ($gtk['role'] == 'kepsek' || !$kepsek_exists): ?>
                            <option value="kepsek" <?= $gtk['role'] == 'kepsek' ? 'selected' : '' ?>>Kepala Sekolah</option>
                        <?php else: ?>
                            <option value="kepsek" disabled>Kepala Sekolah (Maksimal 1 Akun)</option>
                        <?php endif; ?>

                        <option value="tenaga_kependidikan" <?= $gtk['role'] == 'tenaga_kependidikan' ? 'selected' : '' ?>>
                            Tenaga Kependidikan</option>
                    </select>
                    <?php if ($gtk['username'] == 'admin'): ?>
                        <input type="hidden" name="role" value="admin">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="<?= $gtk['tanggal_lahir'] ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Keterangan / Jabatan Tambahan</label>
                    <input type="text" name="keterangan" class="form-control"
                        value="<?= htmlspecialchars($gtk['keterangan']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_tlp" class="form-control"
                        value="<?= htmlspecialchars($gtk['no_tlp']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($gtk['email']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Alamat</label>
                    <textarea name="alamat" class="form-control"
                        rows="2"><?= htmlspecialchars($gtk['alamat']) ?></textarea>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('?page=gtk') ?>" class="btn btn-light border fw-bold text-muted">Batal</a>
                <button type="submit" class="btn btn-primary fw-bold shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
