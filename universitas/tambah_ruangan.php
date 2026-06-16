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
                    <h2 class="card-title">Tambah Ruangan</h2>
                    </div>
                        <!-- form start -->
                        <form id="quickForm" action="" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nomor_ruangan">Nomor Ruangan</label>
                                    <input type="text" name="nomor_ruangan" class="form-control" id="nomor_ruangan" placeholder="Masukkan Nomor Ruangan">
                                </div>
                                <div class="form-group">
                                    <label for="nama_gedung">Nama Gedung</label>
                                    <input type="text" name="nama_gedung" class="form-control" id="nama_gedung" placeholder="Masukkan Nama Gedung">
                                </div>
                                <div class="form-group">
                                    <label for="alamat_gedung">Alamat Gedung</label>
                                    <textarea name="alamat_gedung" class="form-control" id="alamat_gedung" placeholder="Masukkan Alamat Gedung"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="kapasitas">Kapasitas</label>
                                    <input type="text" name="kapasitas" class="form-control" id="kapasitas" placeholder="Masukkan Kapasitas">
                                </div>
                                <div class="form-group">
                                    <label for="fasilitas">Fasilitas</label>
                                    <textarea name="fasilitas" class="form-control" id="fasilitas" placeholder="Masukkan Fasilitas"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="user_id">User ID</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $_SESSION['user_id']; ?>" readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                <a href="?page=ruangan" class="btn btn-secondary">Kembali</a>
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

  if (tambah_ruangan($_POST) > 0) {
      echo "<script>alert('Data ruangan berhasil ditambah!');document.location='universitas.php?page=ruangan'</script>";
  } else {
      echo "<script>alert('Data ruangan gagal ditambah!');document.location='universitas.php?page=ruangan&action=tambah_ruangan'</script>";
  }
}

?>
<script>
document.getElementById('quickForm').addEventListener('submit', function(event) {
    // Mendapatkan elemen input
    let nomorRuangan = document.getElementById('nomor_ruangan').value.trim();
    let namaGedung = document.getElementById('nama_gedung').value.trim();
    let alamatGedung = document.getElementById('alamat_gedung').value.trim();
    let kapasitas = document.getElementById('kapasitas').value.trim();
    let fasilitas = document.getElementById('fasilitas').value.trim();

    // Cek apakah ada input yang kosong
    if (!nomorRuangan || !namaGedung || !alamatGedung || !kapasitas || !fasilitas) {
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


