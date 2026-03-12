<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses: admin, kepsek
if (!has_role(['admin', 'kepsek'])) {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$kelas_filter = isset($_GET['kelas']) ? $_GET['kelas'] : '';

$query = "
    SELECT p.*, s.nis, s.nama as nama_siswa, s.kelas, g.nama as nama_petugas
    FROM pembayaran p
    JOIN siswa s ON p.id_siswa = s.id
    JOIN gtk g ON p.id_gtk = g.id
    WHERE 1=1
";

if (!empty($status_filter)) {
    $query .= " AND p.status = :status ";
}
if (!empty($kelas_filter)) {
    $query .= " AND s.kelas = :kelas ";
}
$query .= " ORDER BY p.created_at DESC, p.id DESC";

$stmt = $pdo->prepare($query);
$params = [];
if (!empty($status_filter))
    $params[':status'] = $status_filter;
if (!empty($kelas_filter))
    $params[':kelas'] = $kelas_filter;
$stmt->execute($params);
$pembayaran = $stmt->fetchAll();

// Using pre-defined list of classes
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Data Pembayaran Siswa</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
    </ol>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= url() ?>" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="pembayaran">

            <div class="col-md-3">
                <label class="form-label small fw-bold">Filter Status</label>
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="belum lunas" <?= $status_filter == 'belum lunas' ? 'selected' : '' ?>>Belum Lunas
                    </option>
                    <option value="lunas" <?= $status_filter == 'lunas' ? 'selected' : '' ?>>Lunas / Selesai</option>
                </select>
            </div>

            <div class="col-md-3">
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

            <div class="col-md-6 d-flex justify-content-between align-items-end">
                <button type="submit" class="btn btn-primary fw-bold shadow-sm">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan
                </button>

                <?php if (has_role(['admin'])): ?>
                    <a href="<?= url('?page=pembayaran&action=create') ?>" class="btn btn-success fw-bold shadow-sm">
                        <i class="fa-solid fa-file-invoice-dollar me-1"></i> Buat Tagihan Baru
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Daftar Tagihan & Pembayaran</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered datatable align-middle w-100">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">No. Transaksi</th>
                        <th width="20%">Siswa</th>
                        <th width="15%" class="text-end">Nominal Tagihan</th>
                        <th width="15%" class="text-end">Sisa Tagihan</th>
                        <th width="10%" class="text-center">Status</th>
                        <th width="13%">Terakhir Update</th>
                        <th width="10%" class="text-center">Aksi / Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pembayaran as $index => $row): ?>
                        <tr>
                            <td class="text-center">
                                <?= $index + 1 ?>
                            </td>
                            <td class="small fw-bold text-muted">TRX-
                                <?= str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars($row['nama_siswa']) ?>
                                </div>
                                <div class="small text-muted">NIS:
                                    <?= htmlspecialchars($row['nis']) ?> | Kelas:
                                    <?= $row['kelas'] ?>
                                </div>
                            </td>
                            <td class="text-end fw-bold">Rp
                                <?= number_format($row['nominal'], 0, ',', '.') ?>
                            </td>
                            <td
                                class="text-end fw-bold <?= $row['sisa_tanggungan'] > 0 ? 'text-danger' : 'text-success' ?>">
                                Rp
                                <?= number_format($row['sisa_tanggungan'], 0, ',', '.') ?>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status'] == 'lunas'): ?>
                                    <span class="badge bg-success text-uppercase"><i
                                            class="fa-solid fa-check-circle me-1"></i>Lunas</span>
                                <?php else: ?>
                                    <span class="badge bg-danger text-uppercase"><i class="fa-solid fa-clock me-1"></i>Belum
                                        Lunas</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted">
                                <?= date('d M Y', strtotime($row['update_at'])) ?>
                                <div class="fst-italic opacity-75">oleh:
                                    <?= $row['nama_petugas'] ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if (has_role(['admin']) && $row['sisa_tanggungan'] > 0): ?>
                                    <a href="#" class="btn btn-sm btn-success btn-bayar-cepat mb-1" data-bs-toggle="modal"
                                        data-bs-target="#modalBayar" data-id="<?= $row['id'] ?>"
                                        data-sisa="<?= $row['sisa_tanggungan'] ?>" title="Bayar Cepat dari sini">
                                        <i class="fa-solid fa-money-bill-wave"></i> Bayar
                                    </a>
                                <?php endif; ?>

                                <a href="<?= url('?page=pembayaran&action=detail&id=' . $row['id']) ?>"
                                    class="btn btn-sm btn-outline-primary mb-1" title="Lihat Detail Histori Cicilan">
                                    <i class="fa-solid fa-list"></i> Detail
                                </a>

                                <?php if (has_role(['admin']) && $row['nominal'] == $row['sisa_tanggungan']): ?>
                                    <!-- Hanya admin yang bisa hapus tagihan utuh yang belum dicicil -->
                                    <a href="<?= url('pages/pembayaran/process.php?action=delete&id=' . $row['id']) ?>"
                                        class="btn btn-sm btn-outline-danger btn-delete mb-1" title="Hapus Tagihan">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Bayar Cepat -->
<div class="modal fade" id="modalBayar" tabindex="-1" aria-labelledby="modalBayarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= url('pages/pembayaran/process.php?action=bayar_cicilan') ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalBayarLabel"><i
                            class="fa-solid fa-money-bill-wave me-2 text-success"></i>Bayar Cicilan Cepat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_pembayaran" id="modal_id_pembayaran">
                    <input type="hidden" name="redirect_to" value="index">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Pembayaran</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Nominal Pembayaran (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Rp</span>
                            <input type="number" name="nominal" id="modal_nominal"
                                class="form-control fw-bold text-success" required min="1">
                        </div>
                        <div class="form-text text-danger mt-2 fw-bold" id="modal_sisa_text">Maksimal bayar: Rp 0</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-white border fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold shadow-sm"><i
                            class="fa-solid fa-cash-register me-1"></i> Input Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('.btn-bayar-cepat').click(function () {
            var id = $(this).data('id');
            var sisa = $(this).data('sisa');

            $('#modal_id_pembayaran').val(id);
            $('#modal_nominal').attr('max', sisa);
            $('#modal_nominal').attr('placeholder', 'Maks ' + new Intl.NumberFormat('id-ID').format(sisa));
            $('#modal_sisa_text').html('<i class="fa-solid fa-circle-exclamation me-1"></i> Maksimal bayar: Rp ' + new Intl.NumberFormat('id-ID').format(sisa));
        });
    });
</script>
