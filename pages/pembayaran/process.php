<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

if (!has_role('admin')) {
    $_SESSION['flash_message'] = "Akses Ditolak!";
    $_SESSION['flash_type'] = "error";
    header("Location: " . BASE_URL . "/index.php?page=pembayaran");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create': // Buat Tagihan Baru
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id_siswa = (int) $_POST['id_siswa'];
                $nominal = (float) $_POST['nominal'];
                $tanggal = $_POST['tanggal'];
                $id_gtk = $_SESSION['user_id'];

                $sisa_tanggungan = $nominal;

                $stmt = $pdo->prepare("INSERT INTO pembayaran (id_siswa, id_gtk, nominal, sisa_tanggungan, created_at, update_at, status) VALUES (?, ?, ?, ?, ?, ?, 'belum lunas')");
                $stmt->execute([$id_siswa, $id_gtk, $nominal, $sisa_tanggungan, $tanggal, $tanggal]);

                $_SESSION['flash_message'] = "Tagihan berhasil dibuat!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal membuat tagihan: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=pembayaran");
            exit();
        }
        break;

    case 'bayar_cicilan': // Input Cicilan Baru
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id_pembayaran = (int) $_POST['id_pembayaran'];
                $nominal_bayar = (float) $_POST['nominal'];
                $tanggal = $_POST['tanggal'];
                $id_gtk = $_SESSION['user_id']; // admin/tu yang menginput

                $pdo->beginTransaction();

                // 1. Dapatkan info tagihan saat ini dgn Exclusive Lock (FOR UPDATE)
                $stmt_tagihan = $pdo->prepare("SELECT sisa_tanggungan FROM pembayaran WHERE id = ? FOR UPDATE");
                $stmt_tagihan->execute([$id_pembayaran]);
                $tagihan = $stmt_tagihan->fetch();

                if (!$tagihan)
                    throw new Exception("Tagihan tidak ditemukan");

                if ($nominal_bayar > $tagihan['sisa_tanggungan']) {
                    throw new Exception("Nominal bayar melebihi sisa tanggungan! Sisa: " . $tagihan['sisa_tanggungan']);
                }

                $sisa_baru = $tagihan['sisa_tanggungan'] - $nominal_bayar;
                $status_baru = $sisa_baru <= 0 ? 'lunas' : 'belum lunas';

                // 2. Insert ke detail_pembayaran
                $stmt_detail = $pdo->prepare("INSERT INTO detail_pembayaran (id_pembayaran, nominal_pembayaran, created_at) VALUES (?, ?, ?)");
                $stmt_detail->execute([$id_pembayaran, $nominal_bayar, $tanggal]);

                // 3. Update master pembayaran
                $stmt_update = $pdo->prepare("UPDATE pembayaran SET sisa_tanggungan = ?, status = ?, id_gtk = ?, update_at = ? WHERE id = ?");
                $stmt_update->execute([$sisa_baru, $status_baru, $id_gtk, $tanggal, $id_pembayaran]);

                $pdo->commit();

                $_SESSION['flash_message'] = "Cicilan Rp " . number_format($nominal_bayar, 0, ',', '.') . " berhasil ditambahkan. " . ($status_baru == 'lunas' ? "Tagihan Seusai/Lunas!" : "");
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $pdo->rollBack();
                $_SESSION['flash_message'] = "Gagal memproses cicilan: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }

            $redirect = (isset($_POST['redirect_to']) && $_POST['redirect_to'] == 'index')
                ? "/index.php?page=pembayaran"
                : "/index.php?page=pembayaran&action=detail&id=" . $id_pembayaran;

            header("Location: " . BASE_URL . $redirect);
            exit();
        }
        break;

    case 'delete_cicilan': // Batal cicilan
        if (isset($_GET['id']) && isset($_GET['id_pembayaran']) && has_role('admin')) {
            try {
                $id_detail = (int) $_GET['id'];
                $id_pembayaran = (int) $_GET['id_pembayaran'];

                $pdo->beginTransaction();

                // 1. Ambil detail pembayaran ini
                $stmt_cek = $pdo->prepare("SELECT nominal_pembayaran FROM detail_pembayaran WHERE id = ? AND id_pembayaran = ? FOR UPDATE");
                $stmt_cek->execute([$id_detail, $id_pembayaran]);
                $detail = $stmt_cek->fetch();

                if (!$detail)
                    throw new Exception("Detail cicilan tidak ditemukan");

                $nominal_kembali = $detail['nominal_pembayaran'];

                // 2. Ambil tagihan master nya
                $stmt_master = $pdo->prepare("SELECT nominal, sisa_tanggungan FROM pembayaran WHERE id = ? FOR UPDATE");
                $stmt_master->execute([$id_pembayaran]);
                $master = $stmt_master->fetch();

                // Tambahkan sisa tanggungan (mengembalikan hutang)
                $sisa_baru = $master['sisa_tanggungan'] + $nominal_kembali;
                $status_baru = $sisa_baru <= 0 ? 'lunas' : 'belum lunas'; // Pasti jd belum lunas

                // 3. Delete detail pembayaran
                $stmt_del = $pdo->prepare("DELETE FROM detail_pembayaran WHERE id = ?");
                $stmt_del->execute([$id_detail]);

                // 4. Update master
                $stmt_update = $pdo->prepare("UPDATE pembayaran SET sisa_tanggungan = ?, status = ? WHERE id = ?");
                $stmt_update->execute([$sisa_baru, $status_baru, $id_pembayaran]);

                $pdo->commit();

                $_SESSION['flash_message'] = "Pembayaran cicilan dibatalkan. Sisa tanggungan naik kembali.";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $pdo->rollBack();
                $_SESSION['flash_message'] = "Batal gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=pembayaran&action=detail&id=" . $id_pembayaran);
            exit();
        }
        break;

    case 'delete': // Hapus Tagihan Penuh
        if (isset($_GET['id']) && has_role('admin')) {
            try {
                $id = (int) $_GET['id'];

                // Cek apakah belum ada cicilan (nominal == sisa)
                $stmt_cek = $pdo->prepare("SELECT nominal, sisa_tanggungan FROM pembayaran WHERE id = ?");
                $stmt_cek->execute([$id]);
                $tagihan = $stmt_cek->fetch();

                if ($tagihan['nominal'] != $tagihan['sisa_tanggungan']) {
                    throw new Exception("Tagihan sudah sebagian dicicil. Silahkan hapus histori cicilannya dulu.");
                }

                $stmt = $pdo->prepare("DELETE FROM pembayaran WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['flash_message'] = "Tagihan berhasil dihapus sepenuhnya!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=pembayaran");
            exit();
        }
        break;
}

header("Location: " . BASE_URL . "/index.php?page=pembayaran");
exit();
?>
