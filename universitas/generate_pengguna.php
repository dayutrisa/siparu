<?php
// Include file koneksi.php dan fungsi.php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

// Cek apakah user sudah login
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../index.html'</script>";
    exit();
}

// Inisialisasi variabel
$role = ''; // Variabel untuk menyimpan peran yang dipilih
$users = []; // Array untuk menyimpan data pengguna
$pdf_generated = false; // Flag untuk menandai apakah PDF sudah di-generate
$total_users = 0; // Inisialisasi total data pengguna

// Proses form jika ada data POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai peran (role) dari form
    $role = $_POST['role'];

    // Query untuk mengambil data pengguna berdasarkan peran (role) yang dipilih
    $users = tampil("SELECT * FROM users WHERE role = '$role'");

    // Hitung jumlah data pengguna yang ditampilkan
    $total_users = count($users);
}

// Proses untuk generate PDF jika tombol Generate PDF ditekan
if (isset($_POST['generate_pdf'])) {
    // Load library FPDF
    require('../fpdf/fpdf.php');

    // Membuat class PDF baru
    class PDF extends FPDF
    {
        private $total_users;

        // Setter untuk total_users
        public function setTotalUsers($total_users)
        {
            $this->total_users = $total_users;
        }

        function Header()
        {
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Data Pengguna ', 0, 1, 'C');
            $this->Ln(10);
        }

        function Footer()
        {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
        }

        function Content($users)
        {
            $this->SetFont('Arial', '', 12);
            // Header tabel
            $this->SetFillColor(200, 220, 255);
            $this->SetTextColor(0);
            $this->SetDrawColor(0, 0, 0);
            $this->SetLineWidth(.3);
            $this->SetFont('', 'B');
            $header = array('NIM/NIP', 'Nama', 'Email', 'Telepon', 'Program Studi', 'Fakultas');
            $w = array(30, 50, 50, 30, 40, 40);
            for ($i = 0; $i < count($header); $i++) {
                $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
            }
            $this->Ln();

            // Data pengguna
            $this->SetFont('Arial', '');
            foreach ($users as $row) {
                $this->Cell($w[0], 6, $row['user_id'], 'LR', 0, 'L');
                $this->Cell($w[1], 6, $row['nama'], 'LR', 0, 'L');
                $this->Cell($w[2], 6, $row['email'], 'LR', 0, 'L');
                $this->Cell($w[3], 6, $row['telepon'], 'LR', 0, 'L');
                $this->Cell($w[4], 6, $row['prodi'], 'LR', 0, 'L');
                $this->Cell($w[5], 6, $row['fakultas'], 'LR', 0, 'L');
                $this->Ln();
            }
            $this->Cell(array_sum($w), 0, '', 'T');

            // Tambahkan total data pengguna di bagian bawah
            $this->Ln(10);
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Total Data Pengguna: ' . $this->total_users, 0, 1, 'C');
        }
    }

    // Instansiasi objek PDF
    $pdf = new PDF();
    $pdf->setTotalUsers($total_users);
    $pdf->AddPage();
    $pdf->Content($users);

    // Simpan PDF ke server dengan nama file unik berdasarkan tanggal dan waktu
    $file_name = 'Data_Peminjaman_' . date('Y-m-d_H-i-s') . '.pdf';
    $file_path = '../surat/' . $file_name;

    // Output PDF langsung untuk di-download
    $pdf->Output('F', $file_path);

    // Tandai bahwa PDF sudah di-generate
    $pdf_generated = true;
}
?>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2>Data Pengguna Berdasarkan Peran (Role)</h2>

                    <!-- Form untuk memilih role -->
                    <form method="post">
                        <div class="form-group">
                            <label for="role">Pilih Peran (Role):</label>
                            <select class="form-control" id="role" name="role">
                                <option value="univ" <?php echo ($role == 'univ') ? 'selected' : ''; ?>>Universitas</option>
                                <option value="prodi" <?php echo ($role == 'prodi') ? 'selected' : ''; ?>>Program Studi</option>
                                <option value="fakultas" <?php echo ($role == 'fakultas') ? 'selected' : ''; ?>>Fakultas</option>
                                <option value="mahasiswa" <?php echo ($role == 'mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                                <!-- Tambahkan opsi sesuai dengan peran (role) yang ada di database -->
                            </select>
                        </div>
                        <button type="submit" name="generate_data" class="btn btn-primary">Generate Data</button>
                        <button type="submit" name="generate_pdf" class="btn btn-success">Generate PDF</button>
                    </form>

                    <hr>

                    <!-- Tampilkan data pengguna jika sudah dipilih role dan ada data -->
                    <?php if (!empty($users)) : ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>NIM/NIP</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Program Studi</th>
                                    <th>Fakultas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $row) : ?>
                                    <tr>
                                        <td><?php echo $row['user_id']; ?></td>
                                        <td><?php echo $row['nama']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['telepon']; ?></td>
                                        <td><?php echo $row['prodi']; ?></td>
                                        <td><?php echo $row['fakultas']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <!-- Tambahkan bagian footer untuk menampilkan total data -->
                            <tfoot>
                                <tr>
                                    <td colspan="6" class="text-right"><strong>Total Data Pengguna: <?php echo $total_users; ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    <?php endif; ?>

                    <!-- Tampilkan tautan atau tombol untuk mengunduh PDF jika sudah di-generate -->
                    <?php if ($pdf_generated) : ?>
                        <div class="mt-3">
                            <a href="../surat/<?php echo $file_name; ?>" class="btn btn-info" download>Unduh PDF</a>
                        </div>
                    <?php endif; ?>

                    <a href="?page=pengguna" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
