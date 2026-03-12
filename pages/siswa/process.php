<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek autentikasi dan otorisasi
if (!has_role('admin')) {
    $_SESSION['flash_message'] = "Anda tidak memiliki akses untuk melakukan tindakan ini.";
    $_SESSION['flash_type'] = "error";
    header("Location: " . BASE_URL . "/index.php?page=siswa");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nis = trim($_POST['nis']);
                $nama = trim($_POST['nama']);
                $kelas = trim($_POST['kelas']);
                $tanggal_lahir = !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
                $no_tlp = trim($_POST['no_tlp']);
                $email = trim($_POST['email']);
                $alamat = trim($_POST['alamat']);
                $status = trim($_POST['status']);

                // Cek nis unik
                $stmt_cek = $pdo->prepare("SELECT id FROM siswa WHERE nis = ?");
                $stmt_cek->execute([$nis]);
                if ($stmt_cek->rowCount() > 0) {
                    throw new Exception("NIS sudah terdaftar!");
                }

                // Use a transaction since we might be inserting into two tables
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama, kelas, tanggal_lahir, no_tlp, email, alamat, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nis, $nama, $kelas, $tanggal_lahir, $no_tlp, $email, $alamat, $status]);

                $id_siswa_baru = $pdo->lastInsertId();

                // Cek apakah opsional tagihan tahunan dicentang
                if (isset($_POST['auto_tagihan']) && $_POST['auto_tagihan'] == '1') {
                    $nominal_tagihan = 4800000;
                    $id_admin = $_SESSION['user_id'];
                    $tgl_sekarang = date('Y-m-d');

                    $stmt_byr = $pdo->prepare("INSERT INTO pembayaran (id_siswa, id_gtk, nominal, sisa_tanggungan, created_at, update_at, status) 
                                               VALUES (?, ?, ?, ?, ?, ?, 'belum lunas')");
                    $stmt_byr->execute([$id_siswa_baru, $id_admin, $nominal_tagihan, $nominal_tagihan, $tgl_sekarang, $tgl_sekarang]);
                }

                $pdo->commit();

                $_SESSION['flash_message'] = "Data siswa berhasil ditambahkan!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=siswa");
            exit();
        }
        break;

    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = (int) $_POST['id'];
                $nis = trim($_POST['nis']);
                $nama = trim($_POST['nama']);
                $kelas = trim($_POST['kelas']);
                $tanggal_lahir = !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
                $no_tlp = trim($_POST['no_tlp']);
                $email = trim($_POST['email']);
                $alamat = trim($_POST['alamat']);
                $status = trim($_POST['status']);

                // Cek nis unik (selain id ini)
                $stmt_cek = $pdo->prepare("SELECT id FROM siswa WHERE nis = ? AND id != ?");
                $stmt_cek->execute([$nis, $id]);
                if ($stmt_cek->rowCount() > 0) {
                    throw new Exception("NIS sudah digunakan siswa lain!");
                }

                $stmt = $pdo->prepare("UPDATE siswa SET nis=?, nama=?, kelas=?, tanggal_lahir=?, no_tlp=?, email=?, alamat=?, status=? WHERE id=?");
                $stmt->execute([$nis, $nama, $kelas, $tanggal_lahir, $no_tlp, $email, $alamat, $status, $id]);

                $_SESSION['flash_message'] = "Data siswa berhasil diperbarui!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=siswa");
            exit();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            try {
                $id = (int) $_GET['id'];
                $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['flash_message'] = "Data siswa berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } catch (PDOException $e) {
                // Biasanya gagal karena foreign key (sudah ada transaksi tsb)
                $_SESSION['flash_message'] = "Data tidak bisa dihapus karena terkait dengan absensi atau pembayaran.";
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=siswa");
            exit();
        }
        break;
}

header("Location: " . BASE_URL . "/index.php?page=siswa");
exit();
?>
