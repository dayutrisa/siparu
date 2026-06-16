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
$start_date = '';
$end_date = '';
$peminjaman = [];
$pdf_generated = false;
$total_peminjaman = 0;

// Proses form jika ada data POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai tanggal dari form
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Query untuk mengambil data peminjaman berdasarkan tanggal
    $query = "SELECT user_id, id_ruangan, kegiatan, waktu_peminjaman, waktu_selesai FROM pengajuan WHERE waktu_peminjaman BETWEEN '$start_date' AND '$end_date'";
    $peminjaman = tampil($query);

    // Hitung jumlah data peminjaman yang ditampilkan
    $total_peminjaman = count($peminjaman);
}

// Proses untuk generate PDF jika tombol Generate PDF ditekan
if (isset($_POST['generate_pdf'])) {
    // Load library FPDF
    require('../fpdf/fpdf.php');

    // Membuat class PDF baru
    class PDF extends FPDF
    {
        private $total_peminjaman;
        private $start_date; // Tambahkan variabel untuk start_date
        private $end_date;   // Tambahkan variabel untuk end_date

        // Setter untuk total_peminjaman
        public function setTotalPeminjaman($total_peminjaman)
        {
            $this->total_peminjaman = $total_peminjaman;
        }

        // Setter untuk start_date dan end_date
        public function setDateRange($start_date, $end_date)
        {
            $this->start_date = $start_date;
            $this->end_date = $end_date;
        }

        function Header()
        {
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Data Peminjaman', 0, 1, 'C');
            $this->Ln(10);

            $this->SetFont('Arial', '', 12);
            $this->Cell(0, 10, 'Rentang Tanggal: ' . $this->start_date . ' s/d ' . $this->end_date, 0, 1, 'C');
            $this->Ln(5);
        }

        function Footer()
        {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
        }

        function Content($peminjaman)
        {
            $this->SetFont('Arial', '', 12);
            // Header tabel
            $this->SetFillColor(200, 220, 255);
            $this->SetTextColor(0);
            $this->SetDrawColor(0, 0, 0);
            $this->SetLineWidth(.3);
            $this->SetFont('', 'B');
            $header = array('Peminjam', 'ID Ruangan', 'Kegiatan', 'Waktu Peminjaman', 'Waktu Selesai');
            $w = array(30, 30, 60, 40, 40);
            for ($i = 0; $i < count($header); $i++) {
                $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
            }
            $this->Ln();

            // Data peminjaman
            $this->SetFont('Arial', '');
            foreach ($peminjaman as $row) {
                $this->Cell($w[0], 6, $row['user_id'], 'LR', 0, 'L');
                $this->Cell($w[1], 6, $row['id_ruangan'], 'LR', 0, 'L');
                $this->Cell($w[2], 6, $row['kegiatan'], 'LR', 0, 'L');
                $this->Cell($w[3], 6, $row['waktu_peminjaman'], 'LR', 0, 'L');
                $this->Cell($w[4], 6, $row['waktu_selesai'], 'LR', 0, 'L');
                $this->Ln();
            }
            $this->Cell(array_sum($w), 0, '', 'T');

            // Tambahkan total data peminjaman di bagian bawah
            $this->Ln(10);
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Total Data Peminjaman: ' . $this->total_peminjaman, 0, 1, 'C');
        }
    }

    // Instansiasi objek PDF
    $pdf = new PDF();
    $pdf->setTotalPeminjaman($total_peminjaman);
    $pdf->setDateRange($start_date, $end_date); // Set rentang tanggal
    $pdf->AddPage();
    $pdf->Content($peminjaman);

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
                    <h2>Data Peminjaman Berdasarkan Tanggal</h2>

                    <!-- Form untuk memilih tanggal -->
                    <form method="post">
                        <div class="form-group">
                            <label for="start_date">Tanggal Mulai:</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_date">Tanggal Selesai:</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <button type="submit" name="generate_data" class="btn btn-primary">Generate Data</button>
                        <button type="submit" name="generate_pdf" class="btn btn-success">Generate PDF</button>
                    </form>

                    <hr>

                    <!-- Tampilkan data peminjaman jika sudah dipilih tanggal dan ada data -->
                    <?php if (!empty($peminjaman)) : ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>User ID</th>
                                    <th>ID Ruangan</th>
                                    <th>Kegiatan</th>
                                    <th>Waktu Peminjaman</th>
                                    <th>Waktu Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($peminjaman as $row) : ?>
                                    <tr>
                                        <td><?php echo $row['user_id']; ?></td>
                                        <td><?php echo $row['id_ruangan']; ?></td>
                                        <td><?php echo $row['kegiatan']; ?></td>
                                        <td><?php echo $row['waktu_peminjaman']; ?></td>
                                        <td><?php echo $row['waktu_selesai']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <!-- Tambahkan bagian footer untuk menampilkan total data -->
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right"><strong>Total Data Peminjaman: <?php echo $total_peminjaman; ?></strong></td>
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
