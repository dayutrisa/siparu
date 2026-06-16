<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';
$id = $_GET['id_regulasi']; //ambil data di URL
$regulasi = tampil("SELECT * FROM regulasi WHERE id_regulasi='$id'")[0];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <!-- jquery validation -->
                    <div class="card card-primary mt-3">
                        <div class="card-header">
                            <h2 class="card-title">Detail Regulasi</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" method="POST">
                        <div class="card-body">
                        <div class="form-group">
                                <div class="form-group">
                                    <label for="judul">Judul</label>
                                    <input type="text" name="judul" class="form-control" id="judul" value="<?php echo $regulasi['judul'] ?>"readonly>
                                </div>
                                <div class="form-group">
                                    <label for="isi_regulasi">Isi Regulasi</label>
                                    <textarea name="isi_regulasi" class="form-control" id="isi_regulasi" readonly><?php echo $regulasi['isi_regulasi']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="user_id">User ID</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $regulasi['user_id']; ?>"readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <a href="?page=regulasi&action=data_regulasi" class="btn btn-secondary">Kembali</a>
                            </div>
                            <!-- Menyertakan ID regulasi sebagai input tersembunyi untuk digunakan saat update -->
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                        </form>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- ./wrapper -->
