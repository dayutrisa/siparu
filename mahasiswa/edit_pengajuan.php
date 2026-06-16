<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

$id = $_GET['id_pengajuan']; // Ambil data di URL
$pengajuan = tampil("SELECT * FROM pengajuan WHERE id_pengajuan='$id'")[0];

$id_ruangan = $pengajuan['id_ruangan'];
$ruangan = tampil("SELECT * FROM ruangan WHERE id_ruangan='$id_ruangan'")[0];

// Validasi hanya dapat diedit jika status masih "belum disetujui"
if ($pengajuan['status'] !== 'Belum Disetujui') {
    echo "<script>alert('Pengajuan tidak dapat diubah karena sudah diproses'); document.location='mahasiswa.php?page=pengajuan'</script>";
    exit;
}

if (isset($_POST['submit'])) {
    // Lakukan proses edit pengajuan dengan fungsi yang relevan
    if (edit_pengajuan($_POST) > 0) {
        echo "<script>alert('Data pengajuan berhasil diedit!'); document.location='mahasiswa.php?page=pengajuan'</script>";
    } else {
        echo "<script>alert('Data pengajuan gagal diedit!'); document.location='mahasiswa.php?page=pengajuan&action=edit_pengajuan&id_pengajuan=$id'</script>";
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
                            <h2 class="card-title">Edit Pengajuan</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="id_ruangan">Pilih Ruangan</label>
                                    <select name="id_ruangan" class="form-control" id="id_ruangan">
                                        <!-- Opsi ruangan yang saat ini dipilih -->
                                        <option value="<?php echo $pengajuan['id_ruangan']; ?>"><?php echo $ruangan['nomor_ruangan'] . ' - ' . $ruangan['nama_gedung']; ?></option>
                                        <!-- Opsi ruangan lainnya -->
                                        <?php
                                        $ruanganList = tampil("SELECT id_ruangan, nomor_ruangan, nama_gedung FROM ruangan WHERE id_ruangan != '".$pengajuan['id_ruangan']."'");
                                        foreach ($ruanganList as $row) {
                                            echo "<option value='" . $row['id_ruangan'] . "'>" . $row['nomor_ruangan'] . " - " . $row['nama_gedung'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="kegiatan">Kegiatan</label>
                                    <input type="text" name="kegiatan" class="form-control" id="kegiatan" value="<?php echo $pengajuan['kegiatan']; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="waktu_peminjaman">Waktu Peminjaman</label>
                                    <input type="datetime-local" name="waktu_peminjaman" class="form-control" id="waktu_peminjaman" value="<?php echo $pengajuan['waktu_peminjaman']; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="waktu_selesai">Waktu Selesai</label>
                                    <input type="datetime-local" name="waktu_selesai" class="form-control" id="waktu_selesai" value="<?php echo $pengajuan['waktu_selesai']; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <input type="text" name="status" class="form-control" id="status" value="<?php echo $pengajuan['status']; ?>" readonly>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                <a href="mahasiswa.php?page=pengajuan" class="btn btn-secondary">Kembali</a>
                            </div>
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
