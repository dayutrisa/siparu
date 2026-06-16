<?php
include '../koneksi/koneksi.php';

// Pastikan user sudah login
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../index.html'</script>";
    exit; // Menghentikan eksekusi jika user belum login
}

?>
 
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card mt-3">
            <div class="card-header">
              <h3 class="card-title">History Pengajuan</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <a href="?page=history&action=generate_peminjaman" class="btn btn-dark btn-tambah-data mb-3">Cetak Data</a>
                  <tr>
                    <th>No</th>
                    <th>Ruangan</th>
                    <th>Kegiatan</th>
                    <th>Waktu Peminjaman</th>
                    <th>Waktu Selesai</th>
                    <th>Status</th>
                    <th>Surat</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  include '../function/fungsi.php';
                  $ruangan = tampil("SELECT pengajuan.*, ruangan.nomor_ruangan, surat.nama_file, surat.path_file 
                                    FROM pengajuan 
                                    JOIN ruangan ON pengajuan.id_ruangan = ruangan.id_ruangan 
                                    JOIN surat ON pengajuan.id_pengajuan = surat.id_pengajuan 
                                    WHERE pengajuan.status = 'disetujui'");
                  foreach ($ruangan as $rows) {
                      // Construct the file name
                      $surat_filename = "Surat_Pengajuan_" . $rows['id_pengajuan'];
                      // Check if 'path_file' index exists in $rows
                      $surat_url = isset($rows['path_file']) ? $rows['path_file'] : '';
                  ?>
                    <tr>
                      <td><?php echo $no++ ?></td>
                      <td><?php echo $rows['nomor_ruangan'] ?></td>
                      <td><?php echo $rows['kegiatan'] ?></td>
                      <td><?php echo $rows['waktu_peminjaman'] ?></td>
                      <td><?php echo $rows['waktu_selesai'] ?></td>
                      <td><?php echo $rows['status'] ?></td>
                      <td>
                        <?php if (!empty($surat_url)): ?>
                          <a href="<?php echo $surat_url; ?>" target="_blank"><i class="fas fa-file-alt"></i></a>
                        <?php else: ?>
                          <i class="fas fa-times"></i>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>

<?php
// Pastikan untuk membersihkan hasil set (result set) jika diperlukan
// dan menutup koneksi dengan database setelah selesai menggunakan mysqli
?>
