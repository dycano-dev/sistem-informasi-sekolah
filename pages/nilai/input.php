<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role('guru')) {
    echo "<div class='alert alert-danger'>Hanya guru yang memiliki akses untuk menginput nilai siswa.</div>";
    exit();
}

// Cek apakah guru ini punya mapel yang di-assign
$stmt_mapel = $pdo->prepare("SELECT * FROM mata_pelajaran WHERE id_guru = ?");
$stmt_mapel->execute([$_SESSION['user_id']]);
$my_mapel = $stmt_mapel->fetch();

if (!$my_mapel) {
    echo "<div class='alert alert-warning border-0 shadow-sm text-center py-5'>
        <i class='fa-solid fa-triangle-exclamation fa-3x mb-3 text-warning opacity-50'></i>
        <h5>Anda Belum Ditugaskan Mata Pelajaran</h5>
        <p class='mb-0'>Hubungi admin untuk mendapatkan penugasan mata pelajaran sebelum dapat menginput nilai.</p>
    </div>";
    exit();
}

// Filter
$kelas_pilih = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : 'ganjil';
$current_year = (int) date('Y');
$tahun_ajaran = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : ($current_year - 1) . '/' . $current_year;

// Tahun ajaran options
$tahun_ajaran_options = [];
for ($i = $current_year + 1; $i >= $current_year - 3; $i--) {
    $tahun_ajaran_options[] = ($i - 1) . '/' . $i;
}

// Get siswa in selected kelas + existing nilai
$siswa = [];
if (!empty($kelas_pilih)) {
    $query = "
        SELECT s.id as id_siswa, s.nis, s.nama, 
               n.nilai_tugas, n.nilai_uts, n.nilai_uas, n.nilai_akhir
        FROM siswa s
        LEFT JOIN nilai n ON s.id = n.id_siswa 
            AND n.id_mapel = :id_mapel 
            AND n.semester = :semester 
            AND n.tahun_ajaran = :tahun_ajaran
        WHERE s.kelas = :kelas AND s.status = 'aktif'
        ORDER BY s.nama ASC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':id_mapel' => $my_mapel['id'],
        ':semester' => $semester,
        ':tahun_ajaran' => $tahun_ajaran,
        ':kelas' => $kelas_pilih
    ]);
    $siswa = $stmt->fetchAll();
}
?>

<style>
    /* Sembunyikan tombol spinner atas/bawah agar nilai hanya bisa diketik manual */
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        padding: 2px;
        -moz-appearance: textfield;
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Input Nilai Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=nilai') ?>">Nilai Siswa</a></li>
        <li class="breadcrumb-item active" aria-current="page">Input</li>
    </ol>
</div>

<div class="row">
    <!-- Filter Card -->
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-filter me-2 text-primary"></i>Pengaturan Input</h6>
            </div>
            <div class="card-body">
                <!-- Info Mapel -->
                <div class="alert alert-primary border-0 py-2 px-3 mb-3">
                    <div class="small fw-bold mb-1">Mata Pelajaran Anda:</div>
                    <div class="fw-bold">
                        <span class="badge bg-primary me-1"><?= htmlspecialchars($my_mapel['kode']) ?></span>
                        <?= htmlspecialchars($my_mapel['nama']) ?>
                    </div>
                </div>

                <form action="<?= url() ?>" method="GET">
                    <input type="hidden" name="page" value="nilai">
                    <input type="hidden" name="action" value="input">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Semester</label>
                        <select name="semester" class="form-select" required>
                            <option value="ganjil" <?= $semester == 'ganjil' ? 'selected' : '' ?>>Ganjil</option>
                            <option value="genap" <?= $semester == 'genap' ? 'selected' : '' ?>>Genap</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tahun Ajaran</label>
                        <select name="tahun_ajaran" class="form-select" required>
                            <?php foreach ($tahun_ajaran_options as $ta): ?>
                                <option value="<?= $ta ?>" <?= $tahun_ajaran == $ta ? 'selected' : '' ?>><?= $ta ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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
                <h5>Silakan pilih Kelas, Semester, dan Tahun Ajaran terlebih dahulu.</h5>
                <p class="text-muted mb-0">Data siswa akan muncul di panel ini untuk diinputkan nilainya.</p>
            </div>
        <?php elseif (count($siswa) == 0): ?>
            <div class="alert alert-warning border-0 shadow-sm text-center py-5">
                <i class="fa-solid fa-triangle-exclamation fa-3x mb-3 text-warning opacity-50"></i>
                <h5>Data Siswa Tidak Ditemukan!</h5>
                <p class="mb-0">Tidak ada siswa aktif di kelas
                    <strong><?= htmlspecialchars($kelas_pilih) ?></strong>.
                </p>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm border-top border-primary border-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        Input Nilai <span class="text-primary"><?= htmlspecialchars($my_mapel['nama']) ?></span>
                        &mdash; Kelas: <span class="text-primary"><?= htmlspecialchars($kelas_pilih) ?></span>
                    </h6>
                    <span class="badge bg-light text-dark border">
                        <?= ucfirst($semester) ?> &middot; <?= $tahun_ajaran ?>
                    </span>
                </div>
                <div class="card-body p-0">
                    <form action="<?= url('pages/nilai/process.php?action=create') ?>" method="POST">
                        <input type="hidden" name="id_mapel" value="<?= $my_mapel['id'] ?>">
                        <input type="hidden" name="kelas" value="<?= $kelas_pilih ?>">
                        <input type="hidden" name="semester" value="<?= $semester ?>">
                        <input type="hidden" name="tahun_ajaran" value="<?= $tahun_ajaran ?>">

                        <div class="table-responsive">
                            <table class="table table-hover text-nowrap align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="12%">NIS</th>
                                        <th width="28%">Nama Lengkap</th>
                                        <th width="15%" class="text-center">Tugas</th>
                                        <th width="15%" class="text-center">UTS</th>
                                        <th width="15%" class="text-center">UAS</th>
                                        <th width="10%" class="text-center">N. Akhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($siswa as $index => $row): ?>
                                        <tr>
                                            <td class="text-center"><?= $index + 1 ?></td>
                                            <td class="small fw-bold text-muted">
                                                <?= htmlspecialchars($row['nis']) ?>
                                            </td>
                                            <td class="fw-bold fs-6">
                                                <?= htmlspecialchars($row['nama']) ?>
                                            </td>
                                            <td>
                                                <input type="hidden" name="id_siswa[]" value="<?= $row['id_siswa'] ?>">
                                                <input type="number" name="nilai_tugas[]"
                                                    class="form-control form-control-sm text-center nilai-input"
                                                    data-row="<?= $index ?>" data-type="tugas" min="0" max="100" step="0.1"
                                                    value="<?= $row['nilai_tugas'] !== null ? $row['nilai_tugas'] : '' ?>"
                                                    placeholder="-"
                                                    onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46">
                                            </td>
                                            <td>
                                                <input type="number" name="nilai_uts[]"
                                                    class="form-control form-control-sm text-center nilai-input"
                                                    data-row="<?= $index ?>" data-type="uts" min="0" max="100" step="0.1"
                                                    value="<?= $row['nilai_uts'] !== null ? $row['nilai_uts'] : '' ?>"
                                                    placeholder="-"
                                                    onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46">
                                            </td>
                                            <td>
                                                <input type="number" name="nilai_uas[]"
                                                    class="form-control form-control-sm text-center nilai-input"
                                                    data-row="<?= $index ?>" data-type="uas" min="0" max="100" step="0.1"
                                                    value="<?= $row['nilai_uas'] !== null ? $row['nilai_uas'] : '' ?>"
                                                    placeholder="-"
                                                    onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46">
                                            </td>
                                            <td class="text-center">
                                                <span id="na-<?= $index ?>"
                                                    class="badge bg-secondary"><?= $row['nilai_akhir'] !== null ? number_format($row['nilai_akhir'], 1) : '-' ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                            <a href="<?= url('?page=nilai') ?>" class="btn btn-light border fw-bold">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold shadow-sm">
                                <i class="fa-solid fa-save me-1"></i> Simpan Nilai Kelas Ini
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="alert alert-info mt-3 small">
                <i class="fa-solid fa-circle-info me-2"></i><strong>Tips:</strong> Jika nilai sudah pernah diinput
                sebelumnya, menekan Simpan akan <strong>memperbarui (update)</strong> data yang sudah ada.
                Nilai akhir dihitung otomatis sebagai rata-rata dari komponen yang diisi.
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const inputs = document.querySelectorAll('.nilai-input');
                    inputs.forEach(function (input) {
                        input.addEventListener('input', function () {
                            const row = this.dataset.row;
                            const tugas = document.querySelector('[data-row="' + row + '"][data-type="tugas"]');
                            const uts = document.querySelector('[data-row="' + row + '"][data-type="uts"]');
                            const uas = document.querySelector('[data-row="' + row + '"][data-type="uas"]');
                            const naSpan = document.getElementById('na-' + row);

                            let sum = 0, count = 0;
                            if (tugas.value !== '') { sum += parseFloat(tugas.value); count++; }
                            if (uts.value !== '') { sum += parseFloat(uts.value); count++; }
                            if (uas.value !== '') { sum += parseFloat(uas.value); count++; }

                            if (count > 0) {
                                const avg = (sum / count).toFixed(1);
                                naSpan.textContent = avg;
                                naSpan.className = 'badge bg-' + (avg >= 75 ? 'success' : (avg >= 60 ? 'warning' : 'danger'));
                            } else {
                                naSpan.textContent = '-';
                                naSpan.className = 'badge bg-secondary';
                            }
                        });
                    });
                });
            </script>
        <?php endif; ?>
    </div>
</div>
