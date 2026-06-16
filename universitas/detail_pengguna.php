<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';
$id = $_GET['user_id']; //ambil data di URL
$users = tampil("SELECT * FROM users WHERE user_id='$id'")[0];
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
                            <h2 class="card-title">Detail Pengguna</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="user_id">Id Pengguna</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $users['user_id'] ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <input type="text" name="nama" class="form-control" id="nama" value="<?php echo $users['nama'] ?>"readonly>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <textarea name="email" class="form-control" id="email" readonly><?php echo $users['email']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="telepon">Telepon</label>
                                    <input type="text" name="telepon" class="form-control" id="telepon" value="<?php echo $users['telepon']; ?>"readonly>
                                </div>
                                <div class="form-group">
                                    <label for="prodi">Program Studi</label>
                                    <textarea name="prodi" class="form-control" id="prodi" readonly><?php echo $users['prodi']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="fakultas">Fakultas</label>
                                    <input type="text" name="fakultas" class="form-control" id="fakultas" value="<?php echo $users['fakultas']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" class="form-control" id="password" value="<?php echo $users['password']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="role">Peran</label>
                                    <input type="text" name="role" class="form-control" id="role" value="<?php echo $users['role']; ?>" readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <a href="?page=pengguna" class="btn btn-secondary">Kembali</a>
                            </div>
                            <!-- Menyertakan ID pengguna sebagai input tersembunyi untuk digunakan saat update -->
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