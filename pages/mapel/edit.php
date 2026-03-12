<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role('admin')) {
    echo "<div class='alert alert-danger'>Hanya admin yang dapat mengedit mata pelajaran.</div>";
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM mata_pelajaran WHERE id = ?");
$stmt->execute([$id]);
$mapel = $stmt->fetch();

if (!$mapel) {
    echo "<div class='alert alert-danger'>Data mata pelajaran tidak ditemukan.</div>";
    exit();
}

// Ambil daftar guru yang BELUM memegang mapel ATAU guru yang saat ini memegang mapel ini
$stmt_guru = $pdo->prepare("
    SELECT g.id, g.nama 
    FROM gtk g 
    WHERE g.role = 'guru' 
      AND (
          g.id NOT IN (SELECT COALESCE(id_guru, 0) FROM mata_pelajaran WHERE id_guru IS NOT NULL)
          OR g.id = ?
      )
    ORDER BY g.nama ASC
");
$stmt_guru->execute([$mapel['id_guru']]);
$guru_tersedia = $stmt_guru->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Edit Mata Pelajaran</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=mapel') ?>">Mata Pelajaran</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Mapel</h6>
            </div>
            <div class="card-body">
                <form action="<?= url('pages/mapel/process.php?action=edit') ?>" method="POST">
                    <input type="hidden" name="id" value="<?= $mapel['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kode Mapel <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control"
                            value="<?= htmlspecialchars($mapel['kode']) ?>" maxlength="10" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Mata Pelajaran <span
                                class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($mapel['nama']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Guru Pengampu</label>
                        <select name="id_guru" class="form-select">
                            <option value="">-- Belum Ditentukan --</option>
                            <?php foreach ($guru_tersedia as $guru): ?>
                                <option value="<?= $guru['id'] ?>"
                                    <?= $mapel['id_guru'] == $guru['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($guru['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Hanya guru yang belum memegang mapel lain yang ditampilkan.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('?page=mapel') ?>" class="btn btn-light border fw-bold">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold shadow-sm">
                            <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
