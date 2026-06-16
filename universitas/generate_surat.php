<?php
require('../fpdf/fpdf.php');
include '../koneksi/koneksi.php';
include '../function/fungsi.php';

$id = $_GET['id_pengajuan'];
$pengajuan = tampil("SELECT * FROM pengajuan WHERE id_pengajuan='$id'")[0];
$id_ruangan = $pengajuan['id_ruangan'];
$ruangan = tampil("SELECT * FROM ruangan WHERE id_ruangan='$id_ruangan'")[0];

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Surat Pengajuan Peminjaman Ruangan', 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    function Content($pengajuan, $ruangan)
    {
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, 'Nomor Ruangan: ' . $ruangan['nomor_ruangan'] . ' - ' . $ruangan['nama_gedung'], 0, 1);
        $this->Cell(0, 10, 'Kegiatan: ' . $pengajuan['kegiatan'], 0, 1);
        $this->Cell(0, 10, 'Waktu Peminjaman: ' . $pengajuan['waktu_peminjaman'], 0, 1);
        $this->Cell(0, 10, 'Waktu Selesai: ' . $pengajuan['waktu_selesai'], 0, 1);
        $this->Cell(0, 10, 'Status: ' . $pengajuan['status'], 0, 1);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->Content($pengajuan, $ruangan);

// Menyimpan PDF ke server
$file_name = 'Surat_Pengajuan_' . $id . '.pdf';
$file_path = '../surat/' . $file_name;
$pdf->Output('F', $file_path);

// Menyimpan informasi file PDF ke database
$query = "INSERT INTO surat (id_pengajuan, nama_file, path_file) VALUES ('$id', '$file_name', '$file_path')";
mysqli_query($conn, $query);

// Redirect atau menampilkan pesan sukses
echo "<script>alert('Surat berhasil dihasilkan dan disimpan ke database!'); document.location='universitas.php?page=pengajuan'</script>";
?>
