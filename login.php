<?php
include 'koneksi/koneksi.php';
session_start();
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT user_id, nama, password, role FROM users WHERE user_id='$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($password == $row['password']) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];
            if ($row['role'] == 'univ') {
                header("Location: universitas/universitas.php?page=home");
            } elseif ($row['role'] == 'fakultas') {
                header("Location: fakultas/fakultas.php?page=home");
            } elseif ($row['role'] == 'prodi') {
                header("Location: prodi/prodi.php?page=home");
            } else {
                header("Location: mahasiswa/mahasiswa.php?page=kalender");
            }
            exit();
        } else {
            echo "Password salah.";
        }
    } else {
        echo "NIM/NIP tidak ditemukan.";
    }
}

$conn->close();
?>
