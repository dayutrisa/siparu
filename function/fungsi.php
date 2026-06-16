<?php
include '../koneksi/koneksi.php';

//menampilkan data
function tampil($query){
    $result = mysqli_query($GLOBALS['conn'], $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }

    return $rows;
}

function tambah_ruangan($data) {
    global $conn;

    $nomor_ruangan = htmlspecialchars($data['nomor_ruangan']);
    $nama_gedung = htmlspecialchars($data['nama_gedung']);
    $alamat_gedung = htmlspecialchars($data['alamat_gedung']);
    $kapasitas = htmlspecialchars($data['kapasitas']);
    $fasilitas = htmlspecialchars($data['fasilitas']);
    $user_id = htmlspecialchars($data['user_id']);

    $q_tambah = "INSERT INTO ruangan (nomor_ruangan, nama_gedung, alamat_gedung, kapasitas, fasilitas, user_id) 
                 VALUES ('$nomor_ruangan', '$nama_gedung', '$alamat_gedung', '$kapasitas', '$fasilitas', '$user_id')";

    $ex_tambah = mysqli_query($conn, $q_tambah);

    if ($ex_tambah) {
        return mysqli_affected_rows($conn); 
    } else {
        return 0; 
    }
}

function edit_ruangan($data){
    global $conn;

    $id_ruangan = $data['id']; // Ambil ID ruangan dari data yang diterima
    $nomor_ruangan = htmlspecialchars($data['nomor_ruangan']);
    $nama_gedung = htmlspecialchars($data['nama_gedung']);
    $alamat_gedung = htmlspecialchars($data['alamat_gedung']);
    $kapasitas = htmlspecialchars($data['kapasitas']);
    $fasilitas = htmlspecialchars($data['fasilitas']);
    $user_id = htmlspecialchars($data['user_id']);

    // Query SQL untuk melakukan update data ruangan
    $q_edit = "UPDATE ruangan SET nomor_ruangan='$nomor_ruangan', nama_gedung='$nama_gedung', alamat_gedung='$alamat_gedung', kapasitas='$kapasitas', fasilitas='$fasilitas', user_id='$user_id'  WHERE id_ruangan='$id_ruangan'";
    
    // Eksekusi query
    $ex_edit = mysqli_query($conn, $q_edit);

    // Periksa apakah query berhasil dieksekusi
    if ($ex_edit) {
        return mysqli_affected_rows($conn); // Mengembalikan jumlah baris yang terpengaruh
    } else {
        return 0; // Jika query gagal, mengembalikan 0
    }
}

function tambah_pengajuan($data) {
    global $conn;

    $id_ruangan = htmlspecialchars($data['id_ruangan']);
    $kegiatan = htmlspecialchars($data['kegiatan']);
    $waktu_peminjaman = htmlspecialchars($data['waktu_peminjaman']);
    $waktu_selesai = htmlspecialchars($data['waktu_selesai']);
    $status = htmlspecialchars($data['status']);
    $user_id = htmlspecialchars($data['user_id']);
    
    $surat_baru = null;


    $q_tambah = "INSERT INTO pengajuan (id_ruangan, kegiatan, waktu_peminjaman, waktu_selesai, surat, status, user_id) 
                 VALUES ('$id_ruangan', '$kegiatan', '$waktu_peminjaman', '$waktu_selesai', '$surat_baru', '$status', '$user_id')";

    $ex_tambah = mysqli_query($conn, $q_tambah);

    if ($ex_tambah) {
        return mysqli_affected_rows($conn); 
    } else {
        return 0; 
    }
}

function edit_pengajuan($data) {
    global $conn;

    $id_pengajuan = htmlspecialchars($data['id']); 
    $kegiatan = htmlspecialchars($data['kegiatan']);
    $waktu_peminjaman = htmlspecialchars($data['waktu_peminjaman']);
    $waktu_selesai = htmlspecialchars($data['waktu_selesai']);
    $status = htmlspecialchars($data['status']);

    // Query SQL untuk melakukan update data pengajuan
    $q_edit = "UPDATE pengajuan SET kegiatan='$kegiatan', waktu_peminjaman='$waktu_peminjaman', waktu_selesai='$waktu_selesai', status='$status' WHERE id_pengajuan='$id_pengajuan'";
    
    // Eksekusi query
    $ex_edit = mysqli_query($conn, $q_edit);

    // Periksa apakah query berhasil dieksekusi
    if ($ex_edit) {
        return ['status' => true, 'affected_rows' => mysqli_affected_rows($conn)];
    } else {
        return ['status' => false, 'error' => mysqli_error($conn)];
    }
}


function edit_pengajuan_univ($data) {
    global $conn;

    $id = htmlspecialchars($data['id']);
    $status = htmlspecialchars($data['status']);

    $q_edit = "UPDATE pengajuan SET status='$status' WHERE id_pengajuan='$id'";

    $ex_edit = mysqli_query($conn, $q_edit);

    if ($ex_edit) {
        return mysqli_affected_rows($conn); 
    } else {
        // Menampilkan pesan error jika query gagal
        echo "Error: " . mysqli_error($conn);
        return 0; 
    }
}


function tambah_regulasi($data) {
    global $conn;

    $id_regulasi = htmlspecialchars($data['id_regulasi']);
    $judul = htmlspecialchars($data['judul']);
    $isi_regulasi = htmlspecialchars($data['isi_regulasi']);
    $user_id = htmlspecialchars($data['user_id']);

    // Query SQL untuk menambah data ke tabel ruangan
    $q_tambah = "INSERT INTO regulasi (id_regulasi, judul, isi_regulasi, user_id) 
                 VALUES ('$id_regulasi', '$judul', '$isi_regulasi', '$user_id')";

    // Eksekusi query
    $ex_tambah = mysqli_query($conn, $q_tambah);

    // Periksa apakah query berhasil dieksekusi
    if ($ex_tambah) {
        return mysqli_affected_rows($conn); // Mengembalikan jumlah baris yang terpengaruh
    } else {
        return 0; // Jika query gagal, mengembalikan 0
    }
}

function edit_regulasi($data){
    global $conn;

    $id_regulasi = $data['id_regulasi']; // Ambil ID regulasi dari data yang diterima
    $judul = htmlspecialchars($data['judul']);
    $isi_regulasi = htmlspecialchars($data['isi_regulasi']);
    $user_id = htmlspecialchars($data['user_id']);

    // Query SQL untuk melakukan update data regulasi
    $q_edit = "UPDATE regulasi SET judul='$judul', isi_regulasi='$isi_regulasi', user_id='$user_id' WHERE id_regulasi='$id_regulasi'";
    
    // Eksekusi query
    $ex_edit = mysqli_query($conn, $q_edit);

    // Periksa apakah query berhasil dieksekusi
    if ($ex_edit) {
        return mysqli_affected_rows($conn);
    } else {
        return 0; 
    }
}

function tambah_pengguna($data) {
    global $conn;

    $user_id = htmlspecialchars($data['user_id']);
    $nama = htmlspecialchars($data['nama']);
    $email = htmlspecialchars($data['email']);
    $telepon = htmlspecialchars($data['telepon']);
    $prodi = htmlspecialchars($data['prodi']);
    $fakultas = htmlspecialchars($data['fakultas']);
    $password = md5(htmlspecialchars($data['password'])); // Menggunakan md5 untuk mengenkripsi password
    $role = htmlspecialchars($data['role']);

    // Query SQL untuk menambah data ke tabel pengguna
    $q_tambah = "INSERT INTO users (user_id, nama, email, telepon, prodi, fakultas, password, role) VALUES ('$user_id', '$nama', '$email', '$telepon', '$prodi', '$fakultas', '$password', '$role')";


    // Eksekusi query
    $ex_tambah = mysqli_query($conn, $q_tambah);


    if ($ex_tambah) {
        return mysqli_affected_rows($conn);
    } else {
        return 0; 
    }
}

function edit_pengguna($data){
    global $conn;

    $user_id = mysqli_real_escape_string($conn, $data['user_id']); // Ambil ID pengguna dari data yang diterima
    $nama = mysqli_real_escape_string($conn, $data['nama']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $telepon = mysqli_real_escape_string($conn, $data['telepon']);
    $prodi = mysqli_real_escape_string($conn, $data['prodi']);
    $fakultas = mysqli_real_escape_string($conn, $data['fakultas']);
    $password = md5(mysqli_real_escape_string($conn, $data['password'])); // Menggunakan md5 untuk mengenkripsi password
    $role = mysqli_real_escape_string($conn, $data['role']);


    // Query SQL untuk melakukan update data pengguna
    $q_edit = "UPDATE users SET nama='$nama', email='$email', telepon='$telepon', prodi='$prodi', fakultas='$fakultas', password='$password', role='$role' WHERE user_id='$user_id'";
    
    // Eksekusi query
    $ex_edit = mysqli_query($conn, $q_edit);


    // Periksa apakah query berhasil dieksekusi
    if ($ex_edit) {
        return mysqli_affected_rows($conn); 
    } else {
        return 0; 
    }
}

?>
