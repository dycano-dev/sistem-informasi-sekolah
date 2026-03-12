<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Hak akses admin & guru
if (!has_role(['admin', 'guru'])) {
    $_SESSION['flash_message'] = "Anda tidak memiliki akses untuk melakukan tindakan ini.";
    $_SESSION['flash_type'] = "error";
    header("Location: " . BASE_URL . "/index.php?page=nilai");
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create':
        if (!has_role('guru')) {
            $_SESSION['flash_message'] = "Hanya guru yang dapat menginput nilai siswa.";
            $_SESSION['flash_type'] = "error";
            header("Location: " . BASE_URL . "/index.php?page=nilai");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id_mapel = (int) $_POST['id_mapel'];
                $kelas = $_POST['kelas'];
                $semester = $_POST['semester'];
                $tahun_ajaran = $_POST['tahun_ajaran'];
                $id_siswa_arr = $_POST['id_siswa'];
                $tugas_arr = $_POST['nilai_tugas'];
                $uts_arr = $_POST['nilai_uts'];
                $uas_arr = $_POST['nilai_uas'];
                $id_guru = $_SESSION['user_id'];

                // Verify guru owns this mapel
                $stmt_verify = $pdo->prepare("SELECT id FROM mata_pelajaran WHERE id = ? AND id_guru = ?");
                $stmt_verify->execute([$id_mapel, $id_guru]);
                if ($stmt_verify->rowCount() == 0) {
                    throw new Exception("Anda tidak memiliki akses ke mata pelajaran ini!");
                }

                $pdo->beginTransaction();

                $tgl_sekarang = date('Y-m-d');

                // Prepared statements
                $stmt_cek = $pdo->prepare("SELECT id FROM nilai WHERE id_siswa = ? AND id_mapel = ? AND semester = ? AND tahun_ajaran = ?");
                $stmt_insert = $pdo->prepare("INSERT INTO nilai (id_siswa, id_mapel, id_guru, semester, tahun_ajaran, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt_update = $pdo->prepare("UPDATE nilai SET id_guru=?, nilai_tugas=?, nilai_uts=?, nilai_uas=?, nilai_akhir=?, updated_at=? WHERE id=?");

                $count_saved = 0;
                for ($i = 0; $i < count($id_siswa_arr); $i++) {
                    $id_siswa = (int) $id_siswa_arr[$i];
                    $tugas = ($tugas_arr[$i] !== '' && $tugas_arr[$i] !== null) ? (float) $tugas_arr[$i] : null;
                    $uts = ($uts_arr[$i] !== '' && $uts_arr[$i] !== null) ? (float) $uts_arr[$i] : null;
                    $uas = ($uas_arr[$i] !== '' && $uas_arr[$i] !== null) ? (float) $uas_arr[$i] : null;

                    // Hitung nilai akhir (rata-rata dari yang terisi)
                    $sum = 0;
                    $count = 0;
                    if ($tugas !== null) { $sum += $tugas; $count++; }
                    if ($uts !== null) { $sum += $uts; $count++; }
                    if ($uas !== null) { $sum += $uas; $count++; }
                    $nilai_akhir = $count > 0 ? round($sum / $count, 1) : null;

                    // Skip jika semua nilai kosong
                    if ($tugas === null && $uts === null && $uas === null) {
                        continue;
                    }

                    // Cek existing
                    $stmt_cek->execute([$id_siswa, $id_mapel, $semester, $tahun_ajaran]);
                    $existing = $stmt_cek->fetch();

                    if ($existing) {
                        $stmt_update->execute([$id_guru, $tugas, $uts, $uas, $nilai_akhir, $tgl_sekarang, $existing['id']]);
                    } else {
                        $stmt_insert->execute([$id_siswa, $id_mapel, $id_guru, $semester, $tahun_ajaran, $tugas, $uts, $uas, $nilai_akhir, $tgl_sekarang, $tgl_sekarang]);
                    }
                    $count_saved++;
                }

                $pdo->commit();

                $_SESSION['flash_message'] = "Nilai {$count_saved} siswa kelas {$kelas} berhasil disimpan!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $_SESSION['flash_message'] = "Gagal menyimpan nilai: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }

            // Redirect back to input form
            header("Location: " . BASE_URL . "/index.php?page=nilai&action=input&kelas=" . urlencode($kelas) . "&semester={$semester}&tahun_ajaran=" . urlencode($tahun_ajaran));
            exit();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            try {
                $id = (int) $_GET['id'];

                // Cek otorisasi
                $stmt_cek = $pdo->prepare("SELECT id_guru FROM nilai WHERE id = ?");
                $stmt_cek->execute([$id]);
                $data = $stmt_cek->fetch();

                if (!$data)
                    throw new Exception("Data tidak ditemukan");

                if (!has_role('admin') && $data['id_guru'] != $_SESSION['user_id']) {
                    throw new Exception("Anda hanya bisa menghapus nilai yang Anda input sendiri");
                }

                $stmt = $pdo->prepare("DELETE FROM nilai WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['flash_message'] = "Data nilai berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } catch (Exception $e) {
                $_SESSION['flash_message'] = "Gagal: " . $e->getMessage();
                $_SESSION['flash_type'] = "error";
            }
            header("Location: " . BASE_URL . "/index.php?page=nilai");
            exit();
        }
        break;
}

header("Location: " . BASE_URL . "/index.php?page=nilai");
exit();
?>
