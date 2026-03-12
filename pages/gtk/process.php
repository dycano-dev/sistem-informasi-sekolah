<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Hak akses admin
if (!has_role('admin')) {
    $_SESSION['flash_message'] = "Anda tidak memiliki akses untuk melakukan tindakan ini.";
    $_SESSION['flash_type'] = "error";
    header("Location: " . BASE_URL . "/index.php?page=gtk");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $username = trim($_POST['username']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $nama = trim($_POST['nama']);
                $role = trim($_POST['role']);
                $tanggal_lahir = !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
                $keterangan = trim($_POST['keterangan']);
                $no_tlp = trim($_POST['no_tlp']);
                $email = trim($_POST['email']);
                $alamat = trim($_POST['alamat']);

                // Cek username unik
                $stmt_cek = $pdo->prepare("SELECT id FROM gtk WHERE username = ?");
                $stmt_cek->execute([$username]);
                if ($stmt_cek->rowCount() > 0) {
                    throw new Exception("Username sudah digunakan!");
                }

                // Cek maksimal 1 akun Kepsek
                if ($role == 'kepsek') {
                    $stmt_cek_kepsek = $pdo->query("SELECT id FROM gtk WHERE role = 'kepsek'");
                    if ($stmt_cek_kepsek->rowCount() > 0) {
                        throw new Exception("Akses Kepsek ditolak! Hanya boleh ada 1 akun Kepala Sekolah di dalam sistem.");
                    }
                }

                $stmt = $pdo->prepare("INSERT INTO gtk (username, password, nama, role, tanggal_lahir, keterangan, no_tlp, email, alamat) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$username, $password, $nama, $role, $tanggal_lahir, $keterangan, $no_tlp, $email, $alamat]);

                $_SESSION['flash_message'] = "Data GTK berhasil ditambahkan!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=gtk");
            exit();
        }
        break;

    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = (int) $_POST['id'];
                $username = trim($_POST['username']);
                $nama = trim($_POST['nama']);
                $role = trim($_POST['role']);
                $tanggal_lahir = !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
                $keterangan = trim($_POST['keterangan']);
                $no_tlp = trim($_POST['no_tlp']);
                $email = trim($_POST['email']);
                $alamat = trim($_POST['alamat']);

                // Cek username unik untuk id selain ini
                $stmt_cek = $pdo->prepare("SELECT id FROM gtk WHERE username = ? AND id != ?");
                $stmt_cek->execute([$username, $id]);
                if ($stmt_cek->rowCount() > 0) {
                    throw new Exception("Username sudah digunakan akun lain!");
                }

                // Cek maksimal 1 akun Kepsek (kecuali untuk dirinya sendiri)
                if ($role == 'kepsek') {
                    $stmt_cek_kepsek = $pdo->prepare("SELECT id FROM gtk WHERE role = 'kepsek' AND id != ?");
                    $stmt_cek_kepsek->execute([$id]);
                    if ($stmt_cek_kepsek->rowCount() > 0) {
                        throw new Exception("Akses Kepsek ditolak! Hanya boleh ada 1 akun Kepala Sekolah di dalam sistem.");
                    }
                }

                if (!empty($_POST['password'])) {
                    // Update dengan password baru
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE gtk SET username=?, password=?, nama=?, role=?, tanggal_lahir=?, keterangan=?, no_tlp=?, email=?, alamat=? WHERE id=?");
                    $stmt->execute([$username, $password, $nama, $role, $tanggal_lahir, $keterangan, $no_tlp, $email, $alamat, $id]);
                } else {
                    // Update tanpa mengubah password
                    $stmt = $pdo->prepare("UPDATE gtk SET username=?, nama=?, role=?, tanggal_lahir=?, keterangan=?, no_tlp=?, email=?, alamat=? WHERE id=?");
                    $stmt->execute([$username, $nama, $role, $tanggal_lahir, $keterangan, $no_tlp, $email, $alamat, $id]);
                }

                $_SESSION['flash_message'] = "Data GTK berhasil diperbarui!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=gtk");
            exit();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            try {
                $id = (int) $_GET['id'];

                // Proteksi hapus diri sendiri / admin utama
                $stmt_cek = $pdo->prepare("SELECT username FROM gtk WHERE id = ?");
                $stmt_cek->execute([$id]);
                $user = $stmt_cek->fetch();

                if ($user && $user['username'] == 'admin') {
                    throw new Exception("Akun Administrator utama tidak boleh dihapus!");
                }

                if ($id == $_SESSION['user_id']) {
                    throw new Exception("Anda tidak bisa menghapus akun yang sedang Anda gunakan!");
                }

                $stmt = $pdo->prepare("DELETE FROM gtk WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['flash_message'] = "Data GTK berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=gtk");
            exit();
        }
        break;
}

header("Location: " . BASE_URL . "/index.php?page=gtk");
exit();
?>
