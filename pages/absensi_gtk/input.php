<?php
if (!defined('BASE_URL'))
    exit();

// Hak akses guru, tenaga_kependidikan
if (!has_role(['guru', 'tenaga_kependidikan'])) {
    echo "<div class='alert alert-danger'>Hanya guru dan tenaga kependidikan yang dapat mengisi absensi GTK.</div>";
    exit();
}

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$id_gtk = $_SESSION['user_id'];

// Cek absensi hr ini
$stmt_cek = $pdo->prepare("SELECT * FROM absen_gtk WHERE id_gtk = ? AND tanggal = ?");
$stmt_cek->execute([$id_gtk, $tanggal]);
$absen_hari_ini = $stmt_cek->fetch();
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <h3 class="fw-bold mb-0 text-dark">Input Absensi GTK</h3>
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('?page=absensi_gtk') ?>">Absensi GTK</a></li>
        <li class="breadcrumb-item active" aria-current="page">Input</li>
    </ol>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-clipboard-user me-2 text-primary"></i>Isi Kehadiran Anda
                </h6>
            </div>
            <div class="card-body">

                <?php if ($absen_hari_ini): ?>
                    <div class="alert alert-success border-0 shadow-sm d-flex align-items-center">
                        <i class="fa-solid fa-circle-check fa-2x me-3"></i>
                        <div>
                            <h6 class="alert-heading fw-bold mb-1">Sudah Mengisi Absen</h6>
                            <span class="small">Terima kasih, catatan kehadiran Anda pada tanggal <strong>
                                    <?= date('d M Y', strtotime($tanggal)) ?>
                                </strong> telah tersimpan sebagai: <strong class="text-uppercase">
                                    <?= $absen_hari_ini['status'] ?>
                                </strong>.</span>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= url('pages/absensi_gtk/process.php?action=create') ?>" method="POST"
                    enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control bg-light"
                                value="<?= htmlspecialchars($tanggal) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilih Status <span
                                    class="text-danger">*</span></label>
                            <select name="status" class="form-select" required id="status_absen">
                                <?php $cs = $absen_hari_ini ? $absen_hari_ini['status'] : 'hadir'; ?>
                                <option value="hadir" <?= $cs == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                                <option value="izin" <?= $cs == 'izin' ? 'selected' : '' ?>>Izin</option>
                                <option value="sakit" <?= $cs == 'sakit' ? 'selected' : '' ?>>Sakit</option>
                                <option value="dispen" <?= $cs == 'dispen' ? 'selected' : '' ?>>Dinas Luar</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Keterangan / Catatan Tambahan (Bila ada)</label>
                            <textarea name="keterangan" class="form-control" rows="2"
                                placeholder="Cth: Mengajar sesi pertama saja lalu izin..."><?= $absen_hari_ini ? htmlspecialchars($absen_hari_ini['keterangan']) : '' ?></textarea>
                        </div>
                        <div class="col-12" id="box_bukti">
                            <label class="form-label small fw-bold">Ambil Foto Bukti Kehadiran (Webcam)</label>

                            <div class="card bg-dark text-white text-center rounded overflow-hidden position-relative mb-2"
                                style="min-height: 240px;">
                                <video id="webcam_video" autoplay playsinline
                                    style="width: 100%; height: auto; max-height: 480px;"></video>
                                <img id="webcam_result" src=""
                                    style="width: 100%; height: auto; max-height: 480px; display: none;" />
                                <canvas id="webcam_canvas" style="display: none;"></canvas>

                                <div id="location_overlay"
                                    class="position-absolute bottom-0 start-0 w-100 p-2 bg-dark bg-opacity-50 text-start"
                                    style="font-size: 0.8rem; text-shadow: 1px 1px 2px black;">
                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> Mencari lokasi...
                                </div>
                            </div>

                            <button type="button" id="btn_capture" class="btn btn-info fw-bold w-100 mb-2">
                                <i class="fa-solid fa-camera me-1"></i> Ambil Foto
                            </button>
                            <button type="button" id="btn_retake" class="btn btn-warning fw-bold w-100 mb-2"
                                style="display: none;">
                                <i class="fa-solid fa-rotate-right me-1"></i> Ulangi Foto
                            </button>
                            <input type="hidden" name="foto_base64" id="foto_base64" required>
                            <input type="hidden" id="latlong_text">

                            <div class="form-text small mt-1"><i class="fa-solid fa-circle-info me-1"></i>Foto wajib
                                dilampirkan beserta watermark lokasi GPS.</div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('?page=absensi_gtk') ?>"
                            class="btn btn-light border fw-bold text-muted">Kembali</a>
                        <button type="submit" class="btn btn-primary fw-bold shadow-sm">
                            <i class="fa-solid fa-paper-plane me-1"></i>
                            <?= $absen_hari_ini ? 'Perbarui Absen' : 'Kirim Absen' ?>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    $(document).ready(function () {
        const video = document.getElementById('webcam_video');
        const canvas = document.getElementById('webcam_canvas');
        const photo = document.getElementById('webcam_result');
        const btnCapture = document.getElementById('btn_capture');
        const btnRetake = document.getElementById('btn_retake');
        const base64Input = document.getElementById('foto_base64');
        const locOverlay = document.getElementById('location_overlay');
        const latLongInput = document.getElementById('latlong_text');

        let stream;

        // Mulai Webcam & Geolocation
        async function startWebcam() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                video.srcObject = stream;
            } catch (err) {
                alert("Akses kamera ditolak atau kamera tidak ditemukan!");
            }

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const dateStr = new Date().toLocaleString('id-ID');
                    const locText = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)} | ${dateStr}`;

                    locOverlay.innerHTML = `<i class="fa-solid fa-location-dot text-danger me-1"></i> ${locText}`;
                    latLongInput.value = locText;
                }, function (error) {
                    locOverlay.innerHTML = `<i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> Gagal mendapatkan lokasi GPS`;
                    latLongInput.value = `Lokasi tidak diizinkan | ${new Date().toLocaleString('id-ID')}`;
                }, { enableHighAccuracy: true });
            } else {
                locOverlay.innerHTML = `Geolocation tidak didukung browser ini.`;
            }
        }

        startWebcam();

        // Ambil Foto
        btnCapture.addEventListener('click', function () {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;

            // Gambar frame video
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Tambahkan Watermark Lokasi & Waktu
            const locText = latLongInput.value || "Lokasi tidak tersedia";
            context.font = "16px Arial";
            context.fillStyle = "rgba(0, 0, 0, 0.5)";
            context.fillRect(0, canvas.height - 30, canvas.width, 30);

            context.fillStyle = "white";
            context.fillText(locText, 10, canvas.height - 10);

            // Simpan sebagai base64
            const dataURL = canvas.toDataURL('image/png');
            photo.src = dataURL;
            base64Input.value = dataURL;

            // Tampilkan hasil, sembunyikan video
            video.style.display = 'none';
            photo.style.display = 'block';
            btnCapture.style.display = 'none';
            btnRetake.style.display = 'block';
            locOverlay.style.display = 'none'; // Sembunyikan overlay html krn udh nempel di gambar
        });

        // Retake foto
        btnRetake.addEventListener('click', function () {
            video.style.display = 'block';
            photo.style.display = 'none';
            photo.src = "";
            base64Input.value = "";
            btnCapture.style.display = 'block';
            btnRetake.style.display = 'none';
            locOverlay.style.display = 'block';
        });

        // Validasi submit form pastikan foto ada
        $('form').on('submit', function (e) {
            if (!base64Input.value) {
                e.preventDefault();
                alert("Harap ambil foto bukti kehadiran terlebih dahulu dengan mengklik tombol 'Ambil Foto'!");
            }
        });
    });
</script>
