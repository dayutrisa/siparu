<?php
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../index.html'</script>";
}
$q_data_ruangan = "SELECT * FROM ruangan";
$ex_data_ruangan = mysqli_query($conn, $q_data_ruangan);
$total_ruangan = $ex_data_ruangan->num_rows;

$q_data_pengajuan = "SELECT * FROM pengajuan WHERE status='diproses'";
$ex_data_pengajuan = mysqli_query($conn, $q_data_pengajuan);
$total_pengajuan = $ex_data_pengajuan->num_rows;

$q_data_history = "SELECT * FROM pengajuan WHERE status='disetujui'";
$ex_data_history = mysqli_query($conn, $q_data_history);
$total_history = $ex_data_history->num_rows;
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h1>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <!-- Your content  goes here -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo $total_ruangan ?></h3>
                            <p>Data Ruangan</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="?page=ruangan" class="small-box-footer">Informasi Lainnya<i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-secondary">
                        <div class="inner">
                            <h3><?php echo $total_pengajuan ?></h3>
                            <p>Data Pengajuan</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="?page=pengajuan" class="small-box-footer">Informasi Lainnya<i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo $total_history ?></h3>
                            <p>Data History</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="?page=history" class="small-box-footer">Informasi Lainnya<i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content -->
    </section>
    <!-- /.main-content -->
</div>
<!-- /.content-wrapper -->
