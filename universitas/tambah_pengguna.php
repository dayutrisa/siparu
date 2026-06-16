<?php
include '../koneksi/koneksi.php';
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../index.html'</script>";
    exit();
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
                    <h2 class="card-title">Tambah Pengguna</h2>
                    </div>
                        <!-- form start -->
                        <form id="quickForm" action="" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="user_id">NIM/NIP</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" placeholder="Masukkan Id Pengguna">
                                </div>
                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <input type="text" name="nama" class="form-control" id="nama" placeholder="Masukkan Nama">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Masukkan Email">
                                </div>
                                <div class="form-group">
                                    <label for="telepon">Telepon</label>
                                    <input type="text" name="telepon" class="form-control" id="telepon" placeholder="Masukkan Telepon">
                                </div>
                                <div class="form-group">
                                    <label for="prodi">Program Studi</label>
                                    <input type="text" name="prodi" class="form-control" id="prodi" placeholder="Masukkan Program Studi">
                                </div>
                                <div class="form-group">
                                    <label for="fakultas">Fakultas</label>
                                    <input type="text" name="fakultas" class="form-control" id="fakultas" placeholder="Masukkan Fakultas">
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan Password">
                                </div>
                                <div class="form-group">
                                    <label for="password">Peran</label>
                                    <select name="role" class="form-control" id="role">
                                        <option value="univ" readonly="">Pilih peran</option>
                                        <option value="univ">Univ</option>
                                        <option value="fakultas">Fakultas</option>
                                        <option value="prodi">Prodi</option>
                                        <option value="mahasiswa">Mahasiswa</option>
                                    </select>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                <a href="?page=pengguna" class="btn btn-secondary">Kembali</a>
                            </div>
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

<?php
include '../function/fungsi.php';

if (isset($_POST['submit'])) {

  if (tambah_pengguna($_POST) > 0) {
      echo "<script>alert('Data pengguna berhasil ditambah!');document.location='universitas.php?page=pengguna'</script>";
  } else {
      echo "<script>alert('Data pengguna gagal ditambah!');document.location='universitas.php?page=pengguna&action=tambah_pengguna'</script>";
  }
}

?>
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