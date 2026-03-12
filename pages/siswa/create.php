<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role('admin')) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Tambah Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=siswa') ?>">Siswa</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
</div>

<div class="card border-0 shadow-sm max-w-800 mx-auto">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-plus-circle me-2 text-primary"></i>Form Data Siswa Baru</h6>
    </div>
    <div class="card-body">
        <form action="<?= url('pages/siswa/process.php?action=create') ?>" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">NIS <span class="text-danger">*</span></label>
                    <input type="number" name="nis" class="form-control" required placeholder="Ex: 232410101">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" required placeholder="Nama Siswa">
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
                                    echo "<option value=\"$nama_kelas\">$nama_kelas</option>";
                                }
                            }
                            echo "</optgroup>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">No. Telepon / WhatsApp</label>
                    <input type="text" name="no_tlp" class="form-control" placeholder="08xxx">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="siswa@example.com">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="lulus">Lulus</option>
                        <option value="out">Keluar (Out)</option>
                    </select>
                </div>

                <div class="col-12 mt-4">
                    <div class="alert alert-info border-0 shadow-sm mb-0">
                        <div class="form-check form-switch d-flex align-items-center mb-0">
                            <input class="form-check-input fs-5 me-3" type="checkbox" role="switch" id="auto_tagihan"
                                name="auto_tagihan" value="1" checked>
                            <label class="form-check-label fw-bold" for="auto_tagihan">
                                Otomatis Buat Tagihan SPP Tahunan (Rp 4.800.000)
                                <div class="small fw-normal text-muted mt-1">Sistem akan langsung membuat tagihan atas
                                    nama siswa ini begitu data disimpan.</div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('?page=siswa') ?>" class="btn btn-light border fw-bold text-muted">Batal</a>
                <button type="submit" class="btn btn-primary fw-bold shadow-sm">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
