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
                <h3 class="card-title">Data Pengguna</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <a href="?page=pengguna&action=tambah_pengguna" class="btn btn-dark btn-tambah-data mb-3">Tambah Data</a>
                  <a href="?page=pengguna&action=generate_pengguna" class="btn btn-dark btn-tambah-data mb-3 ml-3">Cetak Data</a>
                  <tr>
                    <th>NIM/NIP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Program Studi</th>
                    <th>Fakultas</th>
                    <th>Peran</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                <?php
                include '../function/fungsi.php';
                $users = tampil("SELECT * FROM users");
                foreach ($users as $rows) {
                ?>
                  <tr>
                  <td><?php echo $rows['user_id'] ?></td>
                  <td><?php echo $rows['nama'] ?></td>
                  <td><?php echo $rows['email'] ?></td>
                  <td><?php echo $rows['telepon'] ?></td>
                  <td><?php echo $rows['prodi'] ?></td>
                  <td><?php echo $rows['fakultas'] ?></td>
                  <td><?php echo $rows['role'] ?></td>
                    <td>
                          <a href="?page=pengguna&action=detail_pengguna&user_id=<?php echo $rows['user_id'] ?>" class="btn btn-primary btn-sm" href="#">
                              <i class="fas fa-folder">
                              </i>
                          </a>
                          <a href="?page=pengguna&action=edit_pengguna&user_id=<?php echo $rows['user_id'] ?>" class="btn btn-info btn-sm" href="#">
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
    <!-- /.content -->
  </div>
