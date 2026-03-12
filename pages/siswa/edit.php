<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role('admin')) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
    exit();
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Edit Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=siswa') ?>">Siswa</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</div>

<div class="card border-0 shadow-sm mx-auto">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Form Edit Siswa</h6>
    </div>
    <div class="card-body">
        <form action="<?= url('pages/siswa/process.php?action=edit') ?>" method="POST">
            <input type="hidden" name="id" value="<?= $siswa['id'] ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">NIS <span class="text-danger">*</span></label>
                    <input type="text" name="nis" class="form-control" required
                        value="<?= htmlspecialchars($siswa['nis']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" required
                        value="<?= htmlspecialchars($siswa['nama']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kelas <span class="text-danger">*</span></label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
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
                                    $selected = ($siswa['kelas'] == $nama_kelas) ? 'selected' : '';
                                    echo "<option value=\"$nama_kelas\" $selected>$nama_kelas</option>";
                                }
                            }
                            echo "</optgroup>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="<?= $siswa['tanggal_lahir'] ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_tlp" class="form-control"
                        value="<?= htmlspecialchars($siswa['no_tlp']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($siswa['email']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Alamat</label>
                    <textarea name="alamat" class="form-control"
                        rows="3"><?= htmlspecialchars($siswa['alamat']) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" <?= $siswa['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="lulus" <?= $siswa['status'] == 'lulus' ? 'selected' : '' ?>>Lulus</option>
                        <option value="out" <?= $siswa['status'] == 'out' ? 'selected' : '' ?>>Keluar (Out)</option>
                    </select>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('?page=siswa') ?>" class="btn btn-light border fw-bold text-muted">Batal</a>
                <button type="submit" class="btn btn-primary fw-bold shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
