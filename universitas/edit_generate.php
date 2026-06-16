<?php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

$id = $_GET['id_pengajuan']; // Ambil data di URL
$pengajuan = tampil("SELECT * FROM pengajuan WHERE id_pengajuan='$id'")[0];

$id_ruangan = $pengajuan['id_ruangan'];
$ruangan = tampil("SELECT * FROM ruangan WHERE id_ruangan='$id_ruangan'")[0];

if (isset($_POST['submit'])) {
    // Lakukan proses edit pengajuan dengan fungsi yang relevan
    if (edit_pengajuan($_POST) > 0) {
        echo "<script>alert('Data pengajuan berhasil diedit!'); document.location='universitas.php?page=pengajuan'</script>";
    } else {
        echo "<script>alert('Data pengajuan gagal diedit!'); document.location='universitas.php?page=pengajuan&action=edit_pengajuan&id_pengajuan=$id'</script>";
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
                            <h2 class="card-title">Detail Pengajuan</h2>
                        </div>
                        <!-- form start -->
                        <form id="quickForm" method="POST">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nomor_ruangan">Nomor Ruangan</label>
                                    <input type="text" name="nomor_ruangan" class="form-control" id="nomor_ruangan" value="<?php echo $ruangan['nomor_ruangan'] . ' - ' . $ruangan['nama_gedung']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="kegiatan">Kegiatan</label>
                                    <input type="text" name="kegiatan" class="form-control" id="kegiatan" value="<?php echo $pengajuan['kegiatan']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="waktu_peminjaman">Waktu Peminjaman</label>
                                    <input type="datetime-local" name="waktu_peminjaman" class="form-control" id="waktu_peminjaman" value="<?php echo $pengajuan['waktu_peminjaman']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="waktu_selesai">Waktu Selesai</label>
                                    <input type="datetime-local" name="waktu_selesai" class="form-control" id="waktu_selesai" value="<?php echo $pengajuan['waktu_selesai']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control" id="status">
                                        <option value="Diproses" <?php echo $pengajuan['status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                        <option value="Disetujui" <?php echo $pengajuan['status'] == 'Disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                                        <option value="Ditolak" <?php echo $pengajuan['status'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                    </select>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                <a href="universitas.php?page=pengajuan" class="btn btn-secondary">Kembali</a>
                                <a href="generate_surat.php?id_pengajuan=<?php echo $id; ?>" class="btn btn-success">Generate Surat</a>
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
