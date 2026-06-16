<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

$id = $_GET['user_id']; //ambil data di URL
$users = tampil("SELECT * FROM users WHERE user_id='$id'")[0] ?? [];

if (isset($_POST['submit'])) {
    if (edit_pengguna($_POST) > 0) {
        echo "<script>alert('Data pengguna berhasil diedit!');document.location='universitas.php?page=pengguna'</script>";
    } else {
        echo "<script>alert('Data pengguna gagal diedit!');document.location='universitas.php?page=pengguna&action=tambah_pengguna'</script>";
    }
}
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
                            <h2 class="card-title">Edit Pengguna</h2>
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
                                    <input type="text" name="nama" class="form-control" id="nama" value="<?php echo $users['nama'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email" value="<?php echo $users['email'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="telepon">Telepon</label>
                                    <input type="text" name="telepon" class="form-control" id="telepon" value="<?php echo $users['telepon'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="prodi">Program Studi</label>
                                    <input type="text" name="prodi" class="form-control" id="prodi" value="<?php echo $users['prodi'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="fakultas">Fakultas</label>
                                    <input type="text" name="fakultas" class="form-control" id="fakultas" value="<?php echo $users['fakultas'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" class="form-control" id="password" value="<?php echo $users['password'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="role">Peran</label>
                                    <select name="role" class="form-control" id="role">
                                        <option value="univ" <?php echo ($users['role'] ?? '') == 'univ' ? 'selected' : ''; ?>>Univ</option>
                                        <option value="fakultas" <?php echo ($users['role'] ?? '') == 'fakultas' ? 'selected' : ''; ?>>Fakultas</option>
                                        <option value="prodi" <?php echo ($users['role'] ?? '') == 'prodi' ? 'selected' : ''; ?>>Prodi</option>
                                        <option value="mahasiswa" <?php echo ($users['role'] ?? '') == 'mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
                                    </select>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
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
<!-- ./wrapper -->

<script>
document.getElementById('quickForm').addEventListener('submit', function(event) {
    // Mendapatkan elemen input
    let idPengguna = document.getElementById('user_id').value.trim();
    let nama = document.getElementById('nama').value.trim();
    let email = document.getElementById('email').value.trim();
    let telepon = document.getElementById('telepon').value.trim();
    let programStudi = document.getElementById('prodi').value.trim();
    let fakultas = document.getElementById('fakultas').value.trim();
    let password = document.getElementById('password').value.trim();
    let role = document.getElementById('role').value.trim();

    // Cek apakah ada input yang kosong
    if (!idPengguna || !nama || !email || !telepon || !password || !role) {
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan',
            text: 'Semua kolom harus diisi!',
            showConfirmButton: true,
            confirmButtonColor: '#3085d6',
            position: 'top-center'
        });
        event.preventDefault(); // Mencegah form dari pengiriman
    }
});
</script>