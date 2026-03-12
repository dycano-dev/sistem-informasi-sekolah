<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Hanya admin
if (!has_role('admin')) {
    $_SESSION['flash_message'] = "Anda tidak memiliki akses untuk melakukan tindakan ini.";
    $_SESSION['flash_type'] = "error";
    header("Location: " . BASE_URL . "/index.php?page=mapel");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $kode = strtoupper(trim($_POST['kode']));
                $nama = trim($_POST['nama']);
                $id_guru = !empty($_POST['id_guru']) ? (int) $_POST['id_guru'] : null;

                // Cek kode unik
                $stmt_cek = $pdo->prepare("SELECT id FROM mata_pelajaran WHERE kode = ?");
                $stmt_cek->execute([$kode]);
                if ($stmt_cek->rowCount() > 0) {
                    throw new Exception("Kode mata pelajaran sudah digunakan!");
                }

                // Cek guru belum memegang mapel lain
                if ($id_guru) {
                    $stmt_cek_guru = $pdo->prepare("SELECT id FROM mata_pelajaran WHERE id_guru = ?");
                    $stmt_cek_guru->execute([$id_guru]);
                    if ($stmt_cek_guru->rowCount() > 0) {
                        throw new Exception("Guru tersebut sudah memegang mata pelajaran lain!");
                    }
                }

                $stmt = $pdo->prepare("INSERT INTO mata_pelajaran (kode, nama, id_guru) VALUES (?, ?, ?)");
                $stmt->execute([$kode, $nama, $id_guru]);

                $_SESSION['flash_message'] = "Mata pelajaran berhasil ditambahkan!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=mapel");
            exit();
        }
        break;

    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = (int) $_POST['id'];
                $kode = strtoupper(trim($_POST['kode']));
                $nama = trim($_POST['nama']);
                $id_guru = !empty($_POST['id_guru']) ? (int) $_POST['id_guru'] : null;

                // Cek kode unik (selain id ini)
                $stmt_cek = $pdo->prepare("SELECT id FROM mata_pelajaran WHERE kode = ? AND id != ?");
                $stmt_cek->execute([$kode, $id]);
                if ($stmt_cek->rowCount() > 0) {
                    throw new Exception("Kode mata pelajaran sudah digunakan!");
                }

                // Cek guru belum memegang mapel lain (kecuali mapel ini)
                if ($id_guru) {
                    $stmt_cek_guru = $pdo->prepare("SELECT id FROM mata_pelajaran WHERE id_guru = ? AND id != ?");
                    $stmt_cek_guru->execute([$id_guru, $id]);
                    if ($stmt_cek_guru->rowCount() > 0) {
                        throw new Exception("Guru tersebut sudah memegang mata pelajaran lain!");
                    }
                }

                $stmt = $pdo->prepare("UPDATE mata_pelajaran SET kode=?, nama=?, id_guru=? WHERE id=?");
                $stmt->execute([$kode, $nama, $id_guru, $id]);

                $_SESSION['flash_message'] = "Mata pelajaran berhasil diperbarui!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=mapel");
            exit();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            try {
                $id = (int) $_GET['id'];
                $stmt = $pdo->prepare("DELETE FROM mata_pelajaran WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['flash_message'] = "Mata pelajaran berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } catch (PDOException $e) {
                $_SESSION['flash_message'] = "Data tidak bisa dihapus karena terkait dengan data nilai siswa.";
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=mapel");
            exit();
        }
        break;
}

header("Location: " . BASE_URL . "/index.php?page=mapel");
exit();
?>
