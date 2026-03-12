<!-- Sidebar -->
<aside id="sidebar">
    <div class="h-100">
        <div class="sidebar-logo text-center">
            <a href="<?= url() ?>" class="text-white text-decoration-none fw-bold fs-5">
                <i class="fa-solid fa-graduation-cap me-2 text-primary"></i>SMK GATA
            </a>
        </div>

        <div class="px-4 py-3 mb-2" style="background: rgba(0,0,0,0.15);">
            <div class="small text-muted mb-1" style="font-size: 0.70rem;text-transform:uppercase;letter-spacing:1px;">
                Login sebagai:</div>
            <div class="fw-bold text-white mb-1">
                <?= htmlspecialchars($_SESSION['nama']) ?>
            </div>
            <div class="badge text-uppercase border-0" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8;">
                <?= $_SESSION['role'] ?>
            </div>
        </div>

        <ul class="sidebar-nav list-unstyled">
            <li class="sidebar-item p-2">
                <a href="<?= url('?page=dashboard') ?>"
                    class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'dashboard') || !isset($_GET['page']) ? 'bg-primary' : '' ?>">
                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                </a>
            </li>

            <!-- Menu Master Data -->
            <?php if (has_role(['admin', 'kepsek', 'guru'])): ?>
                <li class="sidebar-item p-2">
                    <div class="text-white small fw-bold mb-1 ps-2">MASTER DATA</div>
                    <?php if (has_role(['admin', 'kepsek', 'guru'])): ?>
                        <a href="<?= url('?page=siswa') ?>"
                            class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'siswa') ? 'bg-primary' : '' ?>">
                            <i class="fa-solid fa-users me-2"></i> Data Siswa
                        </a>
                    <?php endif; ?>

                    <?php if (has_role(['admin', 'kepsek'])): ?>
                        <a href="<?= url('?page=gtk') ?>"
                            class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'gtk') ? 'bg-primary' : '' ?>">
                            <i class="fa-solid fa-chalkboard-user me-2"></i> Data GTK
                        </a>
                    <?php endif; ?>
                </li>
            <?php endif; ?>

            <!-- Menu Transaksi / Absensi -->
            <?php if (has_role(['admin', 'guru', 'tenaga_kependidikan'])): ?>
                <li class="sidebar-item p-2">
                    <div class="text-white small fw-bold mb-1 ps-2">ABSENSI</div>
                        <?php if (has_role(['admin', 'guru'])): ?>
                        <a href="<?= url('?page=absensi_siswa') ?>"
                            class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'absensi_siswa') ? 'bg-primary' : '' ?>">
                            <i class="fa-solid fa-user-check me-2"></i> Absensi Siswa
                        </a>
                        <?php endif; ?>

                        <?php if (has_role(['admin', 'guru', 'tenaga_kependidikan'])): ?>
                        <a href="<?= url('?page=absensi_gtk') ?>"
                            class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'absensi_gtk') ? 'bg-primary' : '' ?>">
                            <i class="fa-solid fa-clipboard-user me-2"></i> Absensi GTK
                        </a>
                        <?php endif; ?>
                </li>
            <?php endif; ?>

            <!-- Menu Akademik -->
            <?php if (has_role(['admin', 'guru', 'kepsek'])): ?>
                <li class="sidebar-item p-2">
                    <div class="text-white small fw-bold mb-1 ps-2">AKADEMIK</div>
                    <?php if (has_role(['admin', 'kepsek'])): ?>
                        <a href="<?= url('?page=mapel') ?>"
                            class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'mapel') ? 'bg-primary' : '' ?>">
                            <i class="fa-solid fa-book me-2"></i> Data Mapel
                        </a>
                    <?php endif; ?>
                    <a href="<?= url('?page=nilai') ?>"
                        class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'nilai' && !isset($_GET['action'])) ? 'bg-primary' : '' ?>">
                        <i class="fa-solid fa-graduation-cap me-2"></i> Nilai Siswa
                    </a>
                    <a href="<?= url('?page=nilai&action=rekap_kelas') ?>"
                        class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'nilai' && isset($_GET['action']) && $_GET['action'] == 'rekap_kelas') ? 'bg-primary' : '' ?>">
                        <i class="fa-solid fa-chart-bar me-2"></i> Rekap Per Kelas
                    </a>
                    <a href="<?= url('?page=nilai&action=rekap_siswa') ?>"
                        class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'nilai' && isset($_GET['action']) && $_GET['action'] == 'rekap_siswa') ? 'bg-primary' : '' ?>">
                        <i class="fa-solid fa-user-check me-2"></i> Rekap Per Siswa
                    </a>
                </li>
            <?php endif; ?>

            <!-- Menu Keuangan -->
            <?php if (has_role(['admin', 'kepsek'])): ?>
                <li class="sidebar-item p-2">
                    <div class="text-white small fw-bold mb-1 ps-2">KEUANGAN</div>
                    <a href="<?= url('?page=pembayaran') ?>"
                        class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'pembayaran') ? 'bg-primary' : '' ?>">
                        <i class="fa-solid fa-money-bill-wave me-2"></i> Pembayaran
                    </a>
                </li>
            <?php endif; ?>

            <!-- Laporan -->
            <?php if (has_role(['admin', 'kepsek'])): ?>
                <li class="sidebar-item p-2">
                    <div class="text-white small fw-bold mb-1 ps-2">LAPORAN</div>
                    <a href="<?= url('?page=laporan') ?>"
                        class="sidebar-link text-decoration-none d-block p-2 rounded <?= (isset($_GET['page']) && $_GET['page'] == 'laporan') ? 'bg-primary' : '' ?>">
                        <i class="fa-solid fa-print me-2"></i> Rekap Laporan
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</aside>

<!-- Main Component -->
<div class="main w-100">
    <nav class="navbar navbar-expand main-navbar d-flex justify-content-between">
        <button class="btn border-0 text-muted" id="sidebar-toggle" type="button">
            <i class="fa-solid fa-bars navbar-toggler-icon-custom"></i>
        </button>
        <div class="navbar-collapse navbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a href="#"
                        class="nav-icon pe-md-0 btn btn-light text-danger fw-bold btn-sm rounded-pill px-3 shadow-sm border"
                        onclick="confirmLogout()">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>