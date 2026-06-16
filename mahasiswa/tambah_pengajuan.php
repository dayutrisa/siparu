<?php
include '../koneksi/koneksi.php';
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../index.html'</script>";
    exit();
}

include '../function/fungsi.php';

if (isset($_POST['submit'])) {
    // Lakukan proses tambah pengajuan dengan fungsi yang relevan
    if (tambah_pengajuan($_POST) > 0) {
        echo "<script>alert('Data pengajuan berhasil ditambah!');document.location='mahasiswa.php?page=pengajuan'</script>";
    } else {
        echo "<script>alert('Data pengajuan gagal ditambah!');document.location='mahasiswa.php?page=pengajuan&action=tambah_pengajuan'</script>";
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
                            <h2 class="card-title">Tambah Pengajuan</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" action="" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="id_ruangan">Pilih Ruangan</label>
                                    <select name="id_ruangan" class="form-control" id="id_ruangan">
                                        <option value="">Pilih Ruangan</option>
                                        <?php
                                        $ruangan = tampil("SELECT id_ruangan, nomor_ruangan, nama_gedung FROM ruangan");
                                        foreach ($ruangan as $row) {
                                            echo "<option value='" . $row['id_ruangan'] . "'>" . $row['nomor_ruangan'] . " - " . $row['nama_gedung'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="kegiatan">Kegiatan</label>
                                    <input type="text" name="kegiatan" class="form-control" id="kegiatan" placeholder="Masukkan Kegiatan">
                                </div>
                                <div class="form-group">
                                    <label for="waktu_peminjaman">Waktu Peminjaman</label>
                                    <input type="datetime-local" name="waktu_peminjaman" class="form-control" id="waktu_peminjaman">
                                </div>
                                <div class="form-group">
                                    <label for="waktu_selesai">Waktu Selesai</label>
                                    <input type="datetime-local" name="waktu_selesai" class="form-control" id="waktu_selesai">
                                </div>
                                <div class="form-group">
                                    <input type="hidden" name="status" id="status" value="Belum Disetujui">
                                </div>
                                <!-- Input Hidden untuk User ID -->
                                <input type="hidden" name="user_id" id="user_id" value="<?php echo $_SESSION['user_id']; ?>">
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                <a href="universitas.php?page=pengajuan" class="btn btn-secondary">Kembali</a>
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

<!-- Validation Script -->
<script>
document.getElementById('quickForm').addEventListener('submit', function(event) {
    // Mendapatkan elemen input
    let kegiatan = document.getElementById('kegiatan').value.trim();
    let waktuPeminjaman = document.getElementById('waktu_peminjaman').value.trim();
    let waktuSelesai = document.getElementById('waktu_selesai').value.trim();
    let idRuangan = document.getElementById('id_ruangan').value.trim();

    // Cek apakah ada input yang kosong
    if (!kegiatan || !waktuPeminjaman || !waktuSelesai || !idRuangan) {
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
