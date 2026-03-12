<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Hak akses admin & guru
if (!has_role(['admin', 'guru'])) {
    $_SESSION['flash_message'] = "Anda tidak memiliki akses untuk melakukan tindakan ini.";
    $_SESSION['flash_type'] = "error";
    header("Location: " . BASE_URL . "/index.php?page=absensi_siswa");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        if (!has_role('guru')) {
            $_SESSION['flash_message'] = "Hanya guru yang dapat menginput absensi siswa.";
            $_SESSION['flash_type'] = "error";
            header("Location: " . BASE_URL . "/index.php?page=absensi_siswa");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $tanggal = $_POST['tanggal'];
                $kelas = $_POST['kelas'];
                $id_siswa_arr = $_POST['id_siswa'];
                $status_arr = $_POST['status'];
                $id_guru = $_SESSION['user_id'];

                $pdo->beginTransaction();

                // Prepared statements
                $stmt_cek = $pdo->prepare("SELECT id FROM absen_siswa WHERE id_siswa = ? AND tanggal = ?");
                $stmt_insert = $pdo->prepare("INSERT INTO absen_siswa (id_siswa, id_guru, tanggal, status) VALUES (?, ?, ?, ?)");
                $stmt_update = $pdo->prepare("UPDATE absen_siswa SET id_guru = ?, status = ? WHERE id = ?");

                for ($i = 0; $i < count($id_siswa_arr); $i++) {
                    $id_siswa = $id_siswa_arr[$i];
                    $status = $status_arr[$i];

                    // Cek apakah sudah ada absen di tanggal ini untuk siswa tsb
                    $stmt_cek->execute([$id_siswa, $tanggal]);
                    $existing = $stmt_cek->fetch();

                    if ($existing) {
                        // Update jika sudah ada
                        $stmt_update->execute([$id_guru, $status, $existing['id']]);
                    } else {
                        // Insert jika belum ada
                        $stmt_insert->execute([$id_siswa, $id_guru, $tanggal, $status]);
                    }
                }

                $pdo->commit();

                $_SESSION['flash_message'] = "Data Absensi kelas {$kelas} tanggal {$tanggal} berhasil disimpan!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $_SESSION['flash_message'] = "Gagal menyimpan absensi: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }

            // Redirect back to input form to see the saved state easily
            header("Location: " . BASE_URL . "/index.php?page=absensi_siswa&action=input&tanggal={$tanggal}&kelas=" . urlencode($kelas));
            exit();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            try {
                $id = (int) $_GET['id'];

                // Cek otorisasi hapus (hanya admin atau guru yang menginput)
                $stmt_cek = $pdo->prepare("SELECT id_guru FROM absen_siswa WHERE id = ?");
                $stmt_cek->execute([$id]);
                $data = $stmt_cek->fetch();

                if (!$data)
                    throw new Exception("Data tidak ditemukan");

                if (!has_role('admin') && $data['id_guru'] != $_SESSION['user_id']) {
                    throw new Exception("Anda hanya bisa menghapus absensi yang Anda input sendiri");
                }

                $stmt = $pdo->prepare("DELETE FROM absen_siswa WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['flash_message'] = "Catatan absensi berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=absensi_siswa");
            exit();
        }
        break;
}

header("Location: " . BASE_URL . "/index.php?page=absensi_siswa");
exit();
?>
