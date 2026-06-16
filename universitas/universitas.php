<?php
include '../koneksi/koneksi.php';
session_start();
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../login.php'</script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
    <!-- DataTables Buttons -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.bootstrap4.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.1.0/dist/css/adminlte.min.css">
    <!-- Include jQuery and jQuery Validation library -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.3/jquery.validate.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="#" class="brand-link">
                <span class="brand-text font-weight-light">SIPARU</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="info">
                        <a href="#" class="d-block"><?php echo $_SESSION['nama'] ?></a>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="?page=home" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <!-- Pengguna -->
                        <li class="nav-item">
                            <a href="?page=pengguna" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Pengguna</p>
                            </a>
                        </li>

                        <!-- Ruangan -->
                        <li class="nav-item">
                            <a href="?page=ruangan" class="nav-link">
                                <i class="nav-icon fas fa-door-open"></i>
                                <p>Ruangan</p>
                            </a>
                        </li>

                        <!-- Regulasi -->
                        <li class="nav-item">
                            <a href="?page=regulasi" class="nav-link">
                                <i class="nav-icon fas fa-book"></i>
                                <p>Regulasi</p>
                            </a>
                        </li>

                        <!-- Pengajuan -->
                        <li class="nav-item">
                            <a href="?page=pengajuan" class="nav-link">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>Pengajuan</p>
                            </a>
                        </li>

                        <!-- History Peminjaman -->
                        <li class="nav-item">
                            <a href="?page=history" class="nav-link">
                                <i class="nav-icon fas fa-history"></i>
                                <p>History Peminjaman</p>
                            </a>
                        </li>

                        <!-- Kalender -->
                        <li class="nav-item">
                            <a href="?page=kalender" class="nav-link">
                                <i class="nav-icon fas fa-calendar-alt"></i>
                                <p>Kalender</p>
                            </a>
                        </li>

                        <!-- Log Out -->
                        <li class="nav-item">
                            <a href="../logout.php" class="nav-link">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>Log Out</p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

         <!-- Main content -->
        <div class="content">
            <!-- Your content goes here -->
            <?php
            // Include dynamic content based on $_GET['page']
            if (!empty($_GET['page'])) {
                switch ($page = $_GET['page']) {
                    case 'home':
                        include 'home.php';
                        break;
                    case 'pengguna':
                        switch (@$_GET['action']) {
                            case 'tambah_pengguna':
                                include 'tambah_pengguna.php';
                                break;
                            case 'detail_pengguna':
                                include 'detail_pengguna.php';
                                break;
                            case 'edit_pengguna':
                                include 'edit_pengguna.php';
                                break;
                            case 'generate_pengguna':
                                include 'generate_pengguna.php';
                                break;
                            default:
                                include 'pengguna.php';
                                break;
                        }
                    break;
                    case 'ruangan':
                        switch (@$_GET['action']) {
                            case 'tambah_ruangan':
                                include 'tambah_ruangan.php';
                                break;
                            case 'detail_ruangan':
                                include 'detail_ruangan.php';
                                break;
                            case 'edit_ruangan':
                                include 'edit_ruangan.php';
                                break;
                            case 'generate_ruangan':
                                include 'generate_ruangan.php';
                                break;
                            default:
                                include 'ruangan.php';
                                break;
                        }
                        break;
                    case 'regulasi':
                        switch (@$_GET['action']) {
                            case 'tambah_regulasi':
                                include 'tambah_regulasi.php';
                                break;
                            case 'data_regulasi':
                                include 'data_regulasi.php';
                                break;
                            case 'detail_regulasi':
                                include 'detail_regulasi.php';
                                break;
                            case 'edit_regulasi':
                                include 'edit_regulasi.php';
                                break;
                            default:
                                include 'regulasi.php';
                                break;
                        } break;
                    case 'pengajuan':
                        switch (@$_GET['action']) {
                            case 'detail_pengajuan':
                                include 'detail_pengajuan.php';
                                break;
                            case 'edit_pengajuan':
                                include 'edit_pengajuan.php';
                                break;
                            case 'edit_generate':
                                include 'edit_generate.php';
                                break;
                            default:
                                include 'pengajuan.php';
                                break;
                        }
                        break;
                    case 'history':
                        switch (@$_GET['action']) {
                            case 'generate_peminjaman':
                                include 'generate_peminjaman.php';
                                break;
                            default:
                                include 'history.php';
                                break;
                        }
                        break;
                    case 'kalender':
                        include 'kalender.php';
                        break;
                    default:
                        include 'home.php'; // Default to home if page not found
                        break;
                }
            } else {
                include 'home.php'; // Default to home if no page specified
            }
            ?>
        </div>
        <!-- /.content -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>
    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.colVis.min.js"></script>
    <!-- AdminLTE -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.1.0/dist/js/adminlte.min.js"></script>

<!-- Page specific script -->
<script>
    $(document).ready(function () {
        // Initialize DataTables
        if ($('#example1').length) {
            $('#example1').DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        }

        // Toggle mini sidebar
        $('#toggleMiniSidebar').click(function (e) {
            e.preventDefault();
            $('body').toggleClass('sidebar-collapse');
        });
    });
</script>

</body>
</html>
