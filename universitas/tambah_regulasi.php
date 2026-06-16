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
                    <h2 class="card-title">Tambah Regulasi</h2>
                    </div>
                        <!-- form start -->
                        <form id="quickForm" action="" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nama_gedung">Judul Regulasi</label>
                                    <input type="text" name="judul" class="form-control" id="judul" placeholder="Masukkan Judul Regulasi">
                                </div>
                                <div class="form-group">
                                    <label for="alamat_gedung">Isi Regulasi</label>
                                    <textarea name="isi_regulasi" class="form-control" id="isi_regulasi" placeholder="Masukkan Isi Regulasi"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="user_id">User ID</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $_SESSION['user_id']; ?>" readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                <a href="?page=regulasi" class="btn btn-secondary">Kembali</a>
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

  if (tambah_regulasi($_POST) > 0) {
      echo "<script>alert('Data regulasi berhasil ditambah!');document.location='universitas.php?page=regulasi'</script>";
  } else {
      echo "<script>alert('Data regulasi gagal ditambah!');document.location='universitas.php?page=regulasi&action=tambah_regulasi'</script>";
  }
}

?>
<script>
document.getElementById('quickForm').addEventListener('submit', function(event) {
    // Mendapatkan elemen input
    let idRegulasi = document.getElementById('id_regulasi').value.trim();
    let judul = document.getElementById('judul').value.trim();
    let isiRegulasi = document.getElementById('isi_regulasi').value.trim();

    // Cek apakah ada input yang kosong
    if (!idRegulasi || !judul || !isiRegulasi) {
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
