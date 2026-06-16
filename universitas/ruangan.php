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
                <h3 class="card-title">Data Ruangan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <a href="?page=ruangan&action=tambah_ruangan" class="btn btn-dark btn-tambah-data mb-3">Tambah Data</a>
                  <a href="?page=ruangan&action=generate_ruangan" class="btn btn-dark btn-tambah-data mb-3 ml-3">Cetak Data</a>
                  <tr>
                    <th>No Ruangan</th>
                    <th>Gedung</th>
                    <th>Alamat</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Admin</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                <?php
                include '../function/fungsi.php';
                $ruangan = tampil("SELECT * FROM ruangan");
                foreach ($ruangan as $rows) {
                ?>
                  <tr>
                  <td><?php echo $rows['nomor_ruangan'] ?></td>
                  <td><?php echo $rows['nama_gedung'] ?></td>
                  <td><?php echo $rows['alamat_gedung'] ?></td>
                  <td><?php echo $rows['kapasitas'] ?></td>
                  <td><?php echo $rows['fasilitas'] ?></td>
                  <td><?php echo $rows['user_id'] ?></td>
                    <td>
                          <a href="?page=ruangan&action=detail_ruangan&id_ruangan=<?php echo $rows['id_ruangan'] ?>" class="btn btn-primary btn-sm" href="#">
                              <i class="fas fa-folder">
                              </i>
                          </a>
                          <a href="?page=ruangan&action=edit_ruangan&id_ruangan=<?php echo $rows['id_ruangan'] ?>" class="btn btn-info btn-sm" href="#">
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
