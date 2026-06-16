<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';
$id = $_GET['id_ruangan']; //ambil data di URL
$ruangan = tampil("SELECT * FROM ruangan WHERE id_ruangan='$id'")[0];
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
                            <h2 class="card-title">Detail Ruangan</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nomor_ruangan">Nomor Ruangan</label>
                                    <input type="text" name="nomor_ruangan" class="form-control" id="nomor_ruangan" value="<?php echo $ruangan['nomor_ruangan'] ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="nama_gedung">Nama Gedung</label>
                                    <input type="text" name="nama_gedung" class="form-control" id="nama_gedung" value="<?php echo $ruangan['nama_gedung'] ?>"readonly>
                                </div>
                                <div class="form-group">
                                    <label for="alamat_gedung">Alamat Gedung</label>
                                    <textarea name="alamat_gedung" class="form-control" id="alamat_gedung" readonly><?php echo $ruangan['alamat_gedung']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="kapasitas">Kapasitas</label>
                                    <input type="text" name="kapasitas" class="form-control" id="kapasitas" value="<?php echo $ruangan['kapasitas']; ?>"readonly>
                                </div>
                                <div class="form-group">
                                    <label for="fasilitas">Fasilitas</label>
                                    <textarea name="fasilitas" class="form-control" id="fasilitas" readonly><?php echo $ruangan['fasilitas']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="user_id">User ID</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $ruangan['user_id']; ?>" readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <a href="?page=ruangan" class="btn btn-secondary">Kembali</a>
                            </div>
                            <!-- Menyertakan ID ruangan sebagai input tersembunyi untuk digunakan saat update -->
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
<!-- ./wrapper -->
