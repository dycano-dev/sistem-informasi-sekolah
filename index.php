<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    $page = isset($_GET['page']) ? $_GET['page'] : '';
    if (empty($page) || $page === 'landing') {
        include 'landing.php';
        exit();
    } else if ($page === 'detail_jurusan') {
        include 'detail_jurusan.php';
        exit();
    } else {
        header("Location: auth/login.php");
        exit();
    }
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main class="content px-3 py-2">
    <div class="container-fluid">
        <?php
        // Simple routing
        $file = "pages/{$page}/index.php";

        // If it's the dashboard
        if ($page === 'dashboard') {
            include 'pages/dashboard.php';
        }
        // Specific page actions, e.g. page=siswa&action=create
        else if (isset($_GET['action'])) {
            $action = $_GET['action'];
            $file_action = "pages/{$page}/{$action}.php";
            if (file_exists($file_action)) {
                include $file_action;
            } else {
                echo "<div class='alert alert-danger'>File not found</div>";
            }
        }
        // Default list index
        else if (file_exists($file)) {
            include $file;
        } else {
            echo "<div class='alert alert-danger'>Page not found</div>";
        }
        ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>