<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

$id = $_GET['id_ruangan']; //ambil data di URL
$ruangan = tampil("SELECT * FROM ruangan WHERE id_ruangan='$id'")[0];

if (isset($_POST['submit'])) {
    if (edit_ruangan($_POST)>0) {
        echo "<script>alert('Data ruangan berhasil diedit!');document.location='universitas.php?page=ruangan'</script>";
    } else {
        echo "<script>alert('Data ruangan gagal diedit!');document.location='universitas.php?page=ruangan&action=tambah_ruangan'</script>";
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
                            <h2 class="card-title">Edit Ruangan</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nomor_ruangan">Nomor Ruangan</label>
                                    <input type="text" name="nomor_ruangan" class="form-control" id="nomor_ruangan" value="<?php echo $ruangan['nomor_ruangan'] ?>">
                                </div>
                                <div class="form-group">
                                    <label for="nama_gedung">Nama Gedung</label>
                                    <input type="text" name="nama_gedung" class="form-control" id="nama_gedung" value="<?php echo $ruangan['nama_gedung'] ?>">
                                </div>
                                <div class="form-group">
                                    <label for="alamat_gedung">Alamat Gedung</label>
                                    <textarea name="alamat_gedung" class="form-control" id="alamat_gedung"><?php echo $ruangan['alamat_gedung']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="kapasitas">Kapasitas</label>
                                    <input type="text" name="kapasitas" class="form-control" id="kapasitas" value="<?php echo $ruangan['kapasitas']; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="fasilitas">Fasilitas</label>
                                    <textarea name="fasilitas" class="form-control" id="fasilitas"><?php echo $ruangan['fasilitas']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="user_id">User ID</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $ruangan['user_id']; ?>" readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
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