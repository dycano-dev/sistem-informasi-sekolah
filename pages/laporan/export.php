<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if (!has_role(['admin', 'kepsek'])) {
    die("Akses Ditolak. Anda tidak berhak mencetak laporan.");
}

$jenis = $_POST['jenis_laporan'] ?? '';
$format = $_POST['format'] ?? 'print';
$bulan = $_POST['bulan'] ?? 'all';
$tahun = $_POST['tahun'] ?? 'all';

if (empty($jenis)) {
    die("Pilih jenis laporan terlebih dahulu.");
}

$nama_bulan = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

$periodeText = "";
if ($bulan != 'all' && $tahun != 'all') {
    $periodeText = "Periode: " . $nama_bulan[$bulan] . " " . $tahun;
} elseif ($tahun != 'all') {
    $periodeText = "Tahun: " . $tahun;
} else {
    $periodeText = "Semua Periode";
}

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Laporan - SMK GATA</title>';
$html .= '<style>
    body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 0; }
    h2, h3, h4 { text-align: center; margin: 5px 0; }
    .header { border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
    th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .badge { padding: 3px 6px; font-size: 10px; border-radius: 3px; border: 1px solid #ccc; display: inline-block;}
</style>';
$html .= '</head><body>';

$html .= '<div class="header">
            <h2>SMK GATA (NUSA BANGSA)</h2>
            <h4>Jl. Pendidikan No. 123, Kota Cerdas</h4>
          </div>';

// Kueri berdasarkan jenis laporan
switch ($jenis) {
    case 'siswa':
        $html .= '<h3>LAPORAN DATA INDUK SISWA</h3>';

        $query = "SELECT * FROM siswa ORDER BY kelas ASC, nama ASC";
        $stmt = $pdo->query($query);
        $data = $stmt->fetchAll();

        $html .= '<table>
            <thead><tr>
                <th width="5%">No</th>
                <th width="15%">NIS</th>
                <th width="45%">Nama Siswa</th>
                <th width="20%">Kelas</th>
                <th width="15%">Status</th>
            </tr></thead><tbody>';

        foreach ($data as $i => $row) {
            $html .= '<tr>
                <td class="text-center">' . ($i + 1) . '</td>
                <td class="text-center">' . $row['nis'] . '</td>
                <td>' . htmlspecialchars($row['nama']) . '</td>
                <td class="text-center">' . htmlspecialchars($row['kelas']) . '</td>
                <td class="text-center text-uppercase">' . $row['status'] . '</td>
            </tr>';
        }
        $html .= '</tbody></table>';
        break;

    case 'gtk':
        $html .= '<h3>LAPORAN DATA INDUK GTK (Guru & TU)</h3>';

        $query = "SELECT * FROM gtk ORDER BY role ASC, nama ASC";
        $stmt = $pdo->query($query);
        $data = $stmt->fetchAll();

        $html .= '<table>
            <thead><tr>
                <th width="5%">No</th>
                <th width="25%">Nama Lengkap</th>
                <th width="15%">Role</th>
                <th width="15%">No. Telp</th>
                <th width="40%">Keterangan / Jabatan</th>
            </tr></thead><tbody>';

        foreach ($data as $i => $row) {
            $html .= '<tr>
                <td class="text-center">' . ($i + 1) . '</td>
                <td>' . htmlspecialchars($row['nama']) . '</td>
                <td class="text-center text-uppercase">' . str_replace('_', ' ', $row['role']) . '</td>
                <td class="text-center">' . htmlspecialchars($row['no_tlp']) . '</td>
                <td>' . htmlspecialchars($row['keterangan']) . '</td>
            </tr>';
        }
        $html .= '</tbody></table>';
        break;

    case 'absensi_siswa':
        $html .= '<h3>LAPORAN ABSENSI SISWA</h3>';
        $html .= '<h4>' . $periodeText . '</h4>';

        $query = "SELECT a.*, s.nama, s.kelas, s.nis 
                  FROM absen_siswa a 
                  JOIN siswa s ON a.id_siswa = s.id 
                  WHERE 1=1";

        $params = [];
        if ($bulan != 'all') {
            $query .= " AND MONTH(a.tanggal) = ?";
            $params[] = $bulan;
        }
        if ($tahun != 'all') {
            $query .= " AND YEAR(a.tanggal) = ?";
            $params[] = $tahun;
        }
        $query .= " ORDER BY a.tanggal DESC, s.kelas ASC, s.nama ASC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll();

        $html .= '<table>
            <thead><tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="15%">Kelas</th>
                <th width="35%">Nama Siswa</th>
                <th width="15%">Status</th>
                <th width="15%">Keterangan</th>
            </tr></thead><tbody>';

        foreach ($data as $i => $row) {
            $html .= '<tr>
                <td class="text-center">' . ($i + 1) . '</td>
                <td class="text-center">' . date('d/m/Y', strtotime($row['tanggal'])) . '</td>
                <td class="text-center">' . htmlspecialchars($row['kelas']) . '</td>
                <td>' . htmlspecialchars($row['nama']) . '</td>
                <td class="text-center text-uppercase">' . $row['status'] . '</td>
                <td>' . htmlspecialchars($row['keterangan']) . '</td>
            </tr>';
        }
        $html .= '</tbody></table>';
        break;

    case 'absensi_gtk':
        $html .= '<h3>LAPORAN ABSENSI GTK</h3>';
        $html .= '<h4>' . $periodeText . '</h4>';

        $query = "SELECT a.*, g.nama, g.role 
                  FROM absen_gtk a 
                  JOIN gtk g ON a.id_gtk = g.id 
                  WHERE 1=1";

        $params = [];
        if ($bulan != 'all') {
            $query .= " AND MONTH(a.tanggal) = ?";
            $params[] = $bulan;
        }
        if ($tahun != 'all') {
            $query .= " AND YEAR(a.tanggal) = ?";
            $params[] = $tahun;
        }
        $query .= " ORDER BY a.tanggal DESC, g.nama ASC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll();

        $html .= '<table>
            <thead><tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="35%">Nama Pegawai/Guru</th>
                <th width="15%">Role</th>
                <th width="15%">Status</th>
                <th width="15%">Keterangan</th>
            </tr></thead><tbody>';

        foreach ($data as $i => $row) {
            $html .= '<tr>
                <td class="text-center">' . ($i + 1) . '</td>
                <td class="text-center">' . date('d/m/Y', strtotime($row['tanggal'])) . '</td>
                <td>' . htmlspecialchars($row['nama']) . '</td>
                <td class="text-center text-uppercase">' . str_replace('_', ' ', $row['role']) . '</td>
                <td class="text-center text-uppercase">' . $row['status'] . '</td>
                <td>' . htmlspecialchars($row['keterangan']) . '</td>
            </tr>';
        }
        $html .= '</tbody></table>';
        break;

    case 'pembayaran':
        $html .= '<h3>LAPORAN TRANSAKSI PEMBAYARAN</h3>';
        $html .= '<h4>' . $periodeText . '</h4>';

        $query = "SELECT dp.*, p.nominal as tagihan_awal, p.sisa_tanggungan, s.nama as nama_siswa, s.kelas, g.nama as nama_penerima 
                  FROM detail_pembayaran dp 
                  JOIN pembayaran p ON dp.id_pembayaran = p.id
                  JOIN siswa s ON p.id_siswa = s.id
                  LEFT JOIN gtk g ON dp.id_gtk = g.id
                  WHERE 1=1";

        $params = [];
        if ($bulan != 'all') {
            $query .= " AND MONTH(dp.created_at) = ?";
            $params[] = $bulan;
        }
        if ($tahun != 'all') {
            $query .= " AND YEAR(dp.created_at) = ?";
            $params[] = $tahun;
        }
        $query .= " ORDER BY dp.created_at DESC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll();

        $html .= '<table>
            <thead><tr>
                <th width="5%">No</th>
                <th width="15%">Tgl Trx</th>
                <th width="25%">Nama Siswa (Kelas)</th>
                <th width="20%">Penerima (Kasir)</th>
                <th width="20%">Nominal Bayar</th>
                <th width="15%">Metode</th>
            </tr></thead><tbody>';

        $total_uang = 0;
        foreach ($data as $i => $row) {
            $total_uang += $row['nominal_pembayaran'];
            $html .= '<tr>
                <td class="text-center">' . ($i + 1) . '</td>
                <td class="text-center">' . date('d/m/Y H:i', strtotime($row['created_at'])) . '</td>
                <td>' . htmlspecialchars($row['nama_siswa']) . ' <br><small>(' . htmlspecialchars($row['kelas']) . ')</small></td>
                <td>' . htmlspecialchars($row['nama_penerima'] ?: "Sistem") . '</td>
                <td class="text-right">Rp ' . number_format($row['nominal_pembayaran'], 0, ',', '.') . '</td>
                <td class="text-center text-uppercase">' . $row['metode_pembayaran'] . '</td>
            </tr>';
        }
        $html .= '<tr>
                    <th colspan="4" class="text-right">TOTAL UANG MASUK PADA PERIODE INI</th>
                    <th class="text-right">Rp ' . number_format($total_uang, 0, ',', '.') . '</th>
                    <th></th>
                  </tr>';
        $html .= '</tbody></table>';
        break;
}

$html .= '<div style="text-align:right; margin-top:30px; margin-right:50px;">
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>Administrator / Kepala Sekolah</strong></p>
          </div>';
$html .= '</body></html>';

// PROSES OUTPUT BERDASARKAN FORMAT
if ($format == 'print') {
    echo $html;
    echo '<script>
        window.onload = function() { window.print(); }
    </script>';
    exit;

} elseif ($format == 'excel') {
    // Generate simple Excel from HTML Table (Browser will parse it natively)
    $filename = "Laporan_" . ucfirst(str_replace('_', '', $jenis)) . "_" . date('YmdHis') . ".xls";
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("Cache-Control: private", false);

    // Convert to simple HTML readable string for older Excel
    echo $html;
    exit;

} elseif ($format == 'pdf') {
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'Helvetica');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $filename = "Laporan_" . ucfirst(str_replace('_', '', $jenis)) . "_" . date('YmdHis') . ".pdf";
    $dompdf->stream($filename, ["Attachment" => true]);
    exit;
}
?>
