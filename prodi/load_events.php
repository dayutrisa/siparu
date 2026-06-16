<?php
include '../koneksi/koneksi.php';

// Query untuk mengambil data acara
$query = "SELECT kegiatan AS title, waktu_peminjaman AS start, waktu_selesai AS end FROM pengajuan WHERE status='Disetujui'";
$result = mysqli_query($conn, $query);

$events = array();

while ($row = mysqli_fetch_assoc($result)) {
    $events[] = $row;
}

// Mengembalikan data dalam format JSON
echo json_encode($events);
?>
