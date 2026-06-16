<?php
// Include koneksi.php dan fungsi.php
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

// Cek apakah user sudah login
if (empty($_SESSION['user_id'])) {
    echo "<script>alert('Anda Belum Login!');document.location='../index.html'</script>";
    exit();
}

// Inisialisasi variabel
$pdf_generated = false; // Inisialisasi flag untuk menandai apakah PDF sudah di-generate

// Query untuk mengambil semua data ruangan
$query = "SELECT * FROM ruangan";
$result = $conn->query($query);

// Hitung jumlah data ruangan
$total_ruangan = $result->num_rows;

// Memasukkan hasil query ke dalam array $ruangan
$ruangan = [];
while ($row = $result->fetch_assoc()) {
    $ruangan[] = $row;
}

// Proses untuk generate PDF jika tombol Generate PDF ditekan
if (isset($_POST['generate_pdf'])) {
    // Load library FPDF
    require('../fpdf/fpdf.php');

    // Membuat class PDF baru
    class PDF extends FPDF
    {
        private $ruangan;

        // Setter untuk ruangan
        public function setRuangan($ruangan)
        {
            $this->ruangan = $ruangan;
        }

        function Header()
        {
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Data Ruangan', 0, 1, 'C');
            $this->Ln(10);
        }

        function Footer()
        {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
        }

        function Content($ruangan)
        {
            $this->SetFont('Arial', '', 12);
            // Header tabel
            $this->SetFillColor(200, 220, 255);
            $this->SetTextColor(0);
            $this->SetDrawColor(0, 0, 0);
            $this->SetLineWidth(.3);
            $this->SetFont('', 'B');
            $header = array('No Ruangan', 'Gedung', 'Alamat', 'Kapasitas', 'Fasilitas', 'Admin');
            $w = array(30, 50, 50, 30, 40, 40);
            for ($i = 0; $i < count($header); $i++) {
                $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
            }
            $this->Ln();

            // Data ruangan
            $this->SetFont('Arial', '');
            foreach ($ruangan as $row) {
                $this->Cell($w[0], 6, $row['nomor_ruangan'], 'LR', 0, 'L');
                $this->Cell($w[1], 6, $row['nama_gedung'], 'LR', 0, 'L');
                $this->Cell($w[2], 6, $row['alamat_gedung'], 'LR', 0, 'L');
                $this->Cell($w[3], 6, $row['kapasitas'], 'LR', 0, 'L');
                $this->Cell($w[4], 6, $row['fasilitas'], 'LR', 0, 'L');
                $this->Cell($w[5], 6, $row['user_id'], 'LR', 0, 'L');
                $this->Ln();
            }
            $this->Cell(array_sum($w), 0, '', 'T');

            // Tambahkan total data ruangan di bagian bawah
            $this->Ln(10);
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, 'Total Data Ruangan: ' . count($ruangan), 0, 1, 'C');
        }
    }

    // Instansiasi objek PDF
    $pdf = new PDF();
    $pdf->setRuangan($ruangan);
    $pdf->AddPage();
    $pdf->Content($ruangan);

    // Simpan PDF ke server
    $file_name = 'Data_Ruangan_' . date('Y-m-d_H-i-s') . '.pdf';
    $file_path = '../surat/' . $file_name;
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
                    <h2>Data Ruangan</h2>

                    <hr>

                    <!-- Tampilkan data ruangan -->
                    <?php if (!empty($ruangan)) : ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No Ruangan</th>
                                    <th>Gedung</th>
                                    <th>Alamat</th>
                                    <th>Kapasitas</th>
                                    <th>Fasilitas</th>
                                    <th>Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ruangan as $row) : ?>
                                    <tr>
                                        <td><?php echo $row['nomor_ruangan']; ?></td>
                                        <td><?php echo $row['nama_gedung']; ?></td>
                                        <td><?php echo $row['alamat_gedung']; ?></td>
                                        <td><?php echo $row['kapasitas']; ?></td>
                                        <td><?php echo $row['fasilitas']; ?></td>
                                        <td><?php echo $row['user_id']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <!-- Tambahkan bagian footer untuk menampilkan total data ruangan -->
                            <tfoot>
                                <tr>
                                    <td colspan="6" class="text-right"><strong>Total Data Ruangan: <?php echo count($ruangan); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    <?php endif; ?>

                    <!-- Tampilkan tautan atau tombol untuk mengunduh PDF jika sudah di-generate -->
                    <?php if ($pdf_generated) : ?>
                        <div class="mt-3">
                            <a href="../surat/<?php echo $file_name; ?>" class="btn btn-info mb-3" download>Unduh PDF</a>
                        </div>
                    <?php else: ?>
                        <!-- Tombol Generate PDF -->
                        <form method="post" class="mt-3">
                            <button type="submit" name="generate_pdf" class="btn btn-success mb-3">Generate PDF</button>
                        </form>
                    <?php endif; ?>

                    <a href="?page=ruangan" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
