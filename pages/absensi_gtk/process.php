<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

if (!has_role(['admin', 'guru', 'tenaga_kependidikan'])) {
    $_SESSION['flash_message'] = "Anda tidak berhak memroses ini.";
    $_SESSION['flash_type'] = "error";
    header("Location: " . BASE_URL . "/index.php?page=absensi_gtk");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        if (!has_role(['guru', 'tenaga_kependidikan'])) {
            $_SESSION['flash_message'] = "Hanya guru dan tenaga kependidikan yang dapat mengisi absensi.";
            $_SESSION['flash_type'] = "error";
            header("Location: " . BASE_URL . "/index.php?page=absensi_gtk");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id_gtk = $_SESSION['user_id'];
                $tanggal = $_POST['tanggal'];
                $status = $_POST['status'];
                $keterangan = trim($_POST['keterangan']);
                $bukti = null;

                // Decode base64 image dari webcam
                $foto_base64 = $_POST['foto_base64'] ?? '';
                if (!empty($foto_base64)) {
                    // Cek apakah ada prefix data:image/png;base64,
                    $imgParts = explode(';base64,', $foto_base64);
                    if (count($imgParts) == 2) {
                        $image_base64 = base64_decode($imgParts[1]);

                        $upload_path = "../../assets/uploads/";
                        if (!is_dir($upload_path)) {
                            mkdir($upload_path, 0777, true);
                        }

                        $new_name = "webcam_gtk_{$id_gtk}_{$tanggal}_" . time() . ".png";
                        if (file_put_contents($upload_path . $new_name, $image_base64)) {
                            $bukti = $new_name;
                        }
                    }
                }

                if (empty($bukti) && !isset($_POST['id'])) {
                    throw new Exception("Foto kehadiran tidak bisa diproses, pastikan Anda telah mengambil foto melalui webcam.");
                }

                $stmt_cek = $pdo->prepare("SELECT id, bukti FROM absen_gtk WHERE id_gtk = ? AND tanggal = ?");
                $stmt_cek->execute([$id_gtk, $tanggal]);
                $existing = $stmt_cek->fetch();

                if ($existing) {
                    // Jika ada bukti baru, pertahankan upload yang lama jika ga upload
                    $file_bukti = $bukti ? $bukti : $existing['bukti'];

                    $stmt = $pdo->prepare("UPDATE absen_gtk SET status = ?, keterangan = ?, bukti = ? WHERE id = ?");
                    $stmt->execute([$status, $keterangan, $file_bukti, $existing['id']]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO absen_gtk (id_gtk, tanggal, status, keterangan, bukti) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$id_gtk, $tanggal, $status, $keterangan, $bukti]);
                }

                $_SESSION['flash_message'] = "Catatan kehadiran Anda pada {$tanggal} tersimpan!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }

            header("Location: " . BASE_URL . "/index.php?page=absensi_gtk&action=input&tanggal={$tanggal}");
            exit();
        }
        break;

    case 'delete':
        if (isset($_GET['id']) && has_role(['admin', 'tenaga_kependidikan'])) {
            try {
                $id = (int) $_GET['id'];
                $stmt = $pdo->prepare("DELETE FROM absen_gtk WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['flash_message'] = "Data absensi berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal menghapus: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=absensi_gtk");
            exit();
        }
        break;
}

header("Location: " . BASE_URL . "/index.php?page=absensi_gtk");
exit();
?>
