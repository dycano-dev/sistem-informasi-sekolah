<?php
if (!defined('BASE_URL'))
    exit();

if (!has_role(['admin', 'kepsek'])) {
    echo "<div class='alert alert-danger'>Anda tidak berhak mengakses halaman ini.</div>";
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT p.*, s.nis, s.nama as nama_siswa, s.kelas, g.nama as nama_petugas
    FROM pembayaran p
    JOIN siswa s ON p.id_siswa = s.id
    JOIN gtk g ON p.id_gtk = g.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$tagihan = $stmt->fetch();

if (!$tagihan) {
    echo "<div class='alert alert-danger'>Data tagihan tidak ditemukan.</div>";
    exit();
}

// Get histori cicilan
$stmt_detail = $pdo->prepare("SELECT * FROM detail_pembayaran WHERE id_pembayaran = ? ORDER BY created_at DESC, id DESC");
$stmt_detail->execute([$id]);
$histori = $stmt_detail->fetchAll();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Detail Pembayaran</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=pembayaran') ?>">Pembayaran</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
</div>

<div class="row">
    <!-- Informasi Tagihan -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Informasi Tagihan</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div
                        class="display-6 fw-bold <?= $tagihan['sisa_tanggungan'] > 0 ? 'text-danger' : 'text-success' ?>">
                        Rp
                        <?= number_format($tagihan['sisa_tanggungan'], 0, ',', '.') ?>
                    </div>
                    <div class="small fw-bold text-muted text-uppercase mb-2">Sisa Tanggungan</div>
                    <?php if ($tagihan['status'] == 'lunas'): ?>
                        <span class="badge bg-success  px-3 py-2"><i class="fa-solid fa-check fs-6 me-1"></i> TELAH
                            LUNAS</span>
                    <?php else: ?>
                        <span class="badge bg-danger px-3 py-2"><i class="fa-solid fa-triangle-exclamation fs-6 me-1"></i>
                            BELUM LUNAS</span>
                    <?php endif; ?>
                </div>

                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">No. Transaksi</span>
                        <span class="fw-bold">TRX-
                            <?= str_pad($tagihan['id'], 6, '0', STR_PAD_LEFT) ?>
                        </span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Nama Siswa</span>
                        <span class="fw-bold text-end">
                            <?= htmlspecialchars($tagihan['nama_siswa']) ?><br><small class="text-muted fw-normal">
                                <?= $tagihan['nis'] ?> • Kelas
                                <?= $tagihan['kelas'] ?>
                            </small>
                        </span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Total Tagihan Awal</span>
                        <span class="fw-bold">Rp
                            <?= number_format($tagihan['nominal'], 0, ',', '.') ?>
                        </span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Tanggal Update</span>
                        <span class="fw-bold">
                            <?= date('d M Y', strtotime($tagihan['update_at'])) ?>
                        </span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Oleh Petugas</span>
                        <span class="fw-bold text-end">
                            <?= htmlspecialchars($tagihan['nama_petugas']) ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Histori Cicilan & Bayar Baru -->
    <div class="col-lg-8 mb-4">

        <?php if ($tagihan['status'] == 'belum lunas' && has_role('admin')): ?>
            <div class="card border-0 shadow-sm mb-4 border-top border-success border-4">
                <div class="card-body">
                    <form action="<?= url('pages/pembayaran/process.php?action=bayar_cicilan') ?>" method="POST"
                        class="row g-3 align-items-end">
                        <input type="hidden" name="id_pembayaran" value="<?= $tagihan['id'] ?>">

                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal Pembayaran</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm"
                                value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Nominal Pembayaran (Rp)</label>
                            <input type="number" name="nominal" class="form-control form-control-sm fw-bold text-success"
                                max="<?= $tagihan['sisa_tanggungan'] ?>" min="1" step="1"
                                placeholder="Maks Rp <?= number_format($tagihan['sisa_tanggungan'], 0, ',', '.') ?>"
                                required>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">
                                <i class="fa-solid fa-cash-register me-1"></i> Input Cicilan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Histori Pembayaran Cicilan</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="10%" class="text-center">No</th>
                            <th width="30%">Tanggal Cicilan</th>
                            <th width="40%" class="text-end">Nominal Masuk</th>
                            <?php if (has_role('admin')): ?>
                                <th width="20%" class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_dibayar = 0;
                        foreach ($histori as $index => $row):
                            $total_dibayar += $row['nominal_pembayaran'];
                            ?>
                            <tr>
                                <td class="text-center text-muted">
                                    <?= count($histori) - $index ?>
                                </td>
                                <td class="fw-medium">
                                    <?= date('d F Y', strtotime($row['created_at'])) ?>
                                </td>
                                <td class="text-end fw-bold text-success">+ Rp
                                    <?= number_format($row['nominal_pembayaran'], 0, ',', '.') ?>
                                </td>

                                <?php if (has_role('admin')): ?>
                                    <td class="text-center">
                                        <a href="<?= url('pages/pembayaran/process.php?action=delete_cicilan&id=' . $row['id'] . '&id_pembayaran=' . $tagihan['id']) ?>"
                                            class="btn btn-sm btn-outline-danger btn-delete"
                                            title="Batalkan/Hapus Cicilan ini (Tanggungan akan naik kembali)">
                                            <i class="fa-solid fa-xmark"></i> Batal
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (count($histori) == 0): ?>
                            <tr>
                                <td colspan="<?= has_role('admin') ? '4' : '3' ?>"
                                    class="text-center py-4 text-muted fst-italic">Belum ada histori pembayaran untuk
                                    tagihan ini.</td>
                            </tr>
                        <?php else: ?>
                            <tr class="table-light fw-bold">
                                <td colspan="2" class="text-end">Total Sudah Dibayar :</td>
                                <td class="text-end text-success">Rp
                                    <?= number_format($total_dibayar, 0, ',', '.') ?>
                                </td>
                                <?php if (has_role('admin')): ?>
                                    <td></td>
                                <?php endif; ?>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
