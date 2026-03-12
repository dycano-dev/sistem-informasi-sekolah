<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role('admin')) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

// Get list siswa aktif
$stmt_siswa = $pdo->query("SELECT id, nis, nama, kelas FROM siswa WHERE status = 'aktif' ORDER BY kelas ASC, nama ASC");
$siswa = $stmt_siswa->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Buat Tagihan Baru</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=pembayaran') ?>">Pembayaran</a></li>
        <li class="breadcrumb-item active" aria-current="page">Buat Tagihan</li>
    </ol>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-file-invoice-dollar me-2 text-primary"></i>Form Tagihan
                    Siswa</h6>
            </div>
            <div class="card-body">
                <form action="<?= url('pages/pembayaran/process.php?action=create') ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Siswa <span class="text-danger">*</span></label>
                        <select name="id_siswa" class="form-select" required>
                            <option value="">-- Cari / Pilih Siswa --</option>
                            <?php
                            $current_kelas = '';
                            foreach ($siswa as $s):
                                if ($current_kelas != $s['kelas']) {
                                    if ($current_kelas != '')
                                        echo "</optgroup>";
                                    echo "<optgroup label='Kelas {$s['kelas']}'>";
                                    $current_kelas = $s['kelas'];
                                }
                                ?>
                                <option value="<?= $s['id'] ?>">
                                    <?= $s['nis'] ?> -
                                    <?= htmlspecialchars($s['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Dibuat <span
                                class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Nominal Tagihan (Rp) <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Rp</span>
                            <input type="number" name="nominal" class="form-control" placeholder="Contoh: 150000"
                                min="1000" required>
                        </div>
                        <div class="form-text small">Masukkan angka saja (tanpa titik/koma)</div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('?page=pembayaran') ?>"
                            class="btn btn-light border fw-bold text-muted">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold shadow-sm">Simpan Tagihan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
