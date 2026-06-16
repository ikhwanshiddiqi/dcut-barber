<?php
session_start();
require 'connect.php'; // Pastikan untuk menyesuaikan ini dengan koneksi database Anda

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Query untuk memeriksa email
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Login berhasil, arahkan ke halaman index
        $_SESSION['id'] = $user['id']; // Menyimpan user_id dalam sesi
        $_SESSION['email'] = $email;
        $_SESSION['tipe_user'] = $user['tipe_user']; // Menyimpan peran pengguna di sesi
        if ($user['tipe_user'] == 'Barber') {
            header('Location: barber/indexb.php');
        } else if ($user['tipe_user'] == 'Customer') {
            header('Location: indexc.html');
        }
        exit();
    } else {
        // Login gagal, simpan pesan kesalahan dan arahkan kembali ke login
        $_SESSION['error'] = 'Email atau password salah';
        header('Location: login.php');
        exit();
    }
}
?>
