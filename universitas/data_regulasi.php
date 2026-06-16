<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

$sql_regulasi = "SELECT id_regulasi, judul, isi_regulasi FROM regulasi";
$result_regulasi = $conn->query($sql_regulasi);

// Initialize regulations array
$regulations = [];

if ($result_regulasi->num_rows > 0) {
    // Fetch all regulations into an array
    while ($row = $result_regulasi->fetch_assoc()) {
        $regulations[] = $row;
    }
} else {
    echo "No regulations found.";
}

$conn->close();
?>
<div class="wrapper">
<!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h3 class="card-title">Data Regulasi</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <a href="?page=regulasi&action=tambah_regulasi" class="btn btn-dark btn-tambah-data mb-3">Tambah Data</a>
                                <a href="?page=regulasi" class="btn btn-secondary btn-tambah-data mb-3">Kembali</a>
                                    <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Isi Regulasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($regulations as $rows) {
                                        ?>
                                        <tr>
                                            <td><?php echo $no++ ?></td>
                                            <td><?php echo $rows['judul']; ?></td>
                                            <td><?php echo $rows['isi_regulasi']; ?></td>
                                            <td>
                                                <a href="?page=regulasi&action=detail_regulasi&id_regulasi=<?php echo $rows['id_regulasi']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-folder"></i>
                                                </a>
                                                
                                                <a href="?page=regulasi&action=edit_regulasi&id_regulasi=<?php echo $rows['id_regulasi']; ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
</div>