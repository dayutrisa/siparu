<?php
include '../koneksi/koneksi.php';
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../index.html'</script>";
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
                <h3 class="card-title">Data Pengajuan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <a href="?page=pengajuan&action=tambah_pengajuan" class="btn btn-dark btn-tambah-data mb-3">Tambah Data</a>
                  <tr>
                    <th>No</th>
                    <th>Ruangan</th>
                    <th>Kegiatan</th>
                    <th>Waktu Peminjaman</th>
                    <th>Waktu Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                <?php
                $no = 1;
                include '../function/fungsi.php';
                $user_id = $_SESSION['user_id'];
                $ruangan = tampil("SELECT pengajuan.*, ruangan.nomor_ruangan FROM pengajuan JOIN ruangan ON pengajuan.id_ruangan = ruangan.id_ruangan WHERE pengajuan.user_id = '$user_id' AND pengajuan.status IN ('Belum Disetujui', 'Sedang Diajukan', 'Diproses')");
                foreach ($ruangan as $rows) {
                ?>
                  <tr>
                  <td><?php echo $no++ ?></td>
                  <td><?php echo $rows['nomor_ruangan'] ?></td>
                  <td><?php echo $rows['kegiatan'] ?></td>
                  <td><?php echo $rows['waktu_peminjaman'] ?></td>
                  <td><?php echo $rows['waktu_selesai'] ?></td>
                  <td><?php echo $rows['status'] ?></td>
                    <td>
                          <a href="?page=pengajuan&action=detail_pengajuan&id_pengajuan=<?php echo $rows['id_pengajuan'] ?>" class="btn btn-primary btn-sm">
                              <i class="fas fa-folder">
                              </i>
                          </a>
                          <a href="?page=pengajuan&action=edit_pengajuan&id_pengajuan=<?php echo $rows['id_pengajuan'] ?>" class="btn btn-info btn-sm">
                              <i class="fas fa-pencil-alt">
                              </i>
                          </a>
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
