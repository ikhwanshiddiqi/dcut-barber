<?php
// Aktifkan pelaporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Konfigurasi database
session_start();
$servername = "127.0.0.1";
$server_user = "root";
$server_pass = "";
$dbname = "dcut";
$conn = new mysqli($servername, $server_user, $server_pass, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mendapatkan data dari form
$nama = $_POST['nama'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Menggunakan hashing untuk password
$telepon = $_POST['telepon'];
$tipe_user = $_POST['tipe_user'];

// Menyiapkan statement SQL untuk memasukkan data
$stmt = $conn->prepare("INSERT INTO users (nama, email, password, telepon, tipe_user) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama, $email, $password, $telepon, $tipe_user);

// Mengeksekusi statement
if ($stmt->execute()) {
    header("Location: login.php");
    exit();
} else {
    echo "Terjadi kesalahan: " . $stmt->error;
}

// Menutup statement dan koneksi
$stmt->close();
$conn->close();
?>
