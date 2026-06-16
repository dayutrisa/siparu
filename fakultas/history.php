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
                <h3 class="card-title">History Pengajuan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>Ruangan</th>
                    <th>Kegiatan</th>
                    <th>Waktu Peminjaman</th>
                    <th>Waktu Selesai</th>
                    <th>Status</th>
                  </tr>
                  </thead>
                  <tbody>
                <?php
                $no = 1;
                include '../function/fungsi.php';
                $ruangan = tampil("SELECT pengajuan.*, ruangan.nomor_ruangan FROM pengajuan JOIN ruangan ON pengajuan.id_ruangan = ruangan.id_ruangan  WHERE pengajuan.status IN ('Diproses')");
                foreach ($ruangan as $rows) {
                ?>
                  <tr>
                    <td><?php echo $no++ ?></td>
                    <td><?php echo $rows['nomor_ruangan'] ?></td>
                    <td><?php echo $rows['kegiatan'] ?></td>
                    <td><?php echo $rows['waktu_peminjaman'] ?></td>
                    <td><?php echo $rows['waktu_selesai'] ?></td>
                    <td><?php echo $rows['status'] ?></td>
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
