<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role('guru')) {
    echo "<div class='alert alert-danger'>Hanya guru yang memiliki akses untuk menginput absensi siswa.</div>";
    exit();
}

$kelas_pilih = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// Using pre-defined list of classes

// Get siswa in selected kelas
$siswa = [];
if (!empty($kelas_pilih)) {
    // Check if attendance already exists for this class and date
    // We left-join to see if there's already data so we can prepopulate or disable
    $query = "
        SELECT s.id as id_siswa, s.nis, s.nama, a.status as status_absen
        FROM siswa s
        LEFT JOIN absen_siswa a ON s.id = a.id_siswa AND a.tanggal = :tanggal
        WHERE s.kelas = :kelas AND s.status = 'aktif'
        ORDER BY s.nama ASC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':tanggal' => $tanggal, ':kelas' => $kelas_pilih]);
    $siswa = $stmt->fetchAll();
}
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Input Absensi Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=absensi_siswa') ?>">Absensi Siswa</a></li>
        <li class="breadcrumb-item active" aria-current="page">Input</li>
    </ol>
</div>

<div class="row">
    <!-- Filter Card -->
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-filter me-2 text-primary"></i>Pilih Kelas & Tanggal</h6>
            </div>
            <div class="card-body">
                <form action="<?= url() ?>" method="GET">
                    <input type="hidden" name="page" value="absensi_siswa">
                    <input type="hidden" name="action" value="input">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Absen</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Pilih Kelas</label>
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
                                        $selected = ($kelas_pilih == $nama_kelas) ? 'selected' : '';
                                        echo "<option value=\"$nama_kelas\" $selected>$nama_kelas</option>";
                                    }
                                }
                                echo "</optgroup>";
                            }
                            ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold">Load Data Siswa</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Form Input Card -->
    <div class="col-md-8 mb-4">
        <?php if (empty($kelas_pilih)): ?>
            <div class="alert alert-info border-0 shadow-sm text-center py-5">
                <i class="fa-solid fa-hand-pointer fa-3x mb-3 text-info opacity-50"></i>
                <h5>Silakan pilih Kelas dan Tanggal terlebih dahulu.</h5>
                <p class="text-muted mb-0">Data siswa akan muncul di panel ini untuk diinputkan absensinya.</p>
            </div>
        <?php elseif (count($siswa) == 0): ?>
            <div class="alert alert-warning border-0 shadow-sm text-center py-5">
                <i class="fa-solid fa-triangle-exclamation fa-3x mb-3 text-warning opacity-50"></i>
                <h5>Data Siswa Tidak Ditemukan!</h5>
                <p class="mb-0">Tidak ada siswa aktif di kelas <strong>
                        <?= htmlspecialchars($kelas_pilih) ?>
                    </strong>.</p>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm border-top border-primary border-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        Form Absensi Kelas: <span class="text-primary">
                            <?= htmlspecialchars($kelas_pilih) ?>
                        </span>
                    </h6>
                    <span class="badge bg-light text-dark border">
                        Tanggal:
                        <?= date('d M Y', strtotime($tanggal)) ?>
                    </span>
                </div>
                <div class="card-body p-0">
                    <form action="<?= url('pages/absensi_siswa/process.php?action=create') ?>" method="POST">
                        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                        <input type="hidden" name="kelas" value="<?= $kelas_pilih ?>">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="15%">NIS</th>
                                        <th width="40%">Nama Lengkap</th>
                                        <th width="40%" class="text-center">Status Kehadiran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($siswa as $index => $row): ?>
                                        <tr>
                                            <td class="text-center">
                                                <?= $index + 1 ?>
                                            </td>
                                            <td class="small fw-bold text-muted">
                                                <?= htmlspecialchars($row['nis']) ?>
                                            </td>
                                            <td class="fw-bold fs-6">
                                                <?= htmlspecialchars($row['nama']) ?>
                                            </td>
                                            <td>
                                                <input type="hidden" name="id_siswa[]" value="<?= $row['id_siswa'] ?>">
                                                <select name="status[]" class="form-select form-select-sm" required>
                                                    <?php $curr_status = $row['status_absen'] ?: 'hadir'; ?>
                                                    <option value="hadir" <?= $curr_status == 'hadir' ? 'selected' : '' ?>>Hadir
                                                    </option>
                                                    <option value="izin" <?= $curr_status == 'izin' ? 'selected' : '' ?>>Izin
                                                    </option>
                                                    <option value="sakit" <?= $curr_status == 'sakit' ? 'selected' : '' ?>>Sakit
                                                    </option>
                                                    <option value="alpha" <?= $curr_status == 'alpha' ? 'selected' : '' ?>>Alpha
                                                    </option>
                                                    <option value="dispen" <?= $curr_status == 'dispen' ? 'selected' : '' ?>>Dispen
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                            <a href="<?= url('?page=absensi_siswa') ?>" class="btn btn-light border fw-bold">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold shadow-sm">
                                <i class="fa-solid fa-save me-1"></i> Simpan Absensi Kelas Ini
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="alert alert-info mt-3 small">
                <i class="fa-solid fa-circle-info me-2"></i><strong>Tips:</strong> Jika data absensi sudah pernah diinput
                untuk tanggal ini, maka menekan tombol Simpan akan <strong>memperbarui (update)</strong> data absensi
                sebelumnya.
            </div>
        <?php endif; ?>
    </div>
</div>
