<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

$id_regulasi = $_GET['id_regulasi'] ?? '';
$regulasi = tampil("SELECT * FROM regulasi WHERE id_regulasi='$id_regulasi'")[0] ?? [];

if (isset($_POST['submit'])) {
    if (edit_regulasi($_POST) > 0) {
        echo "<script>alert('Data regulasi berhasil diedit!');document.location='universitas.php?page=regulasi'</script>";
    } else {
        echo "<script>alert('Data regulasi gagal diedit!');document.location='universitas.php?page=regulasi&action=tambah_regulasi'</script>";
    }
}
?>
<div class="wrapper">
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
                            <h2 class="card-title">Edit Regulasi</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="judul">Judul</label>
                                    <input type="text" name="judul" class="form-control" id="judul" value="<?php echo $regulasi['judul'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="isi_regulasi">Isi Regulasi</label>
                                    <textarea name="isi_regulasi" class="form-control" id="isi_regulasi"><?php echo $regulasi['isi_regulasi'] ?? ''; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="user_id">User ID</label>
                                    <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $regulasi['user_id'] ?? ''; ?>" readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                <a href="?page=regulasi&action=data_regulasi" class="btn btn-secondary">Kembali</a>
                            </div>
                            <input type="hidden" name="id_regulasi" value="<?php echo $id_regulasi; ?>">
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
