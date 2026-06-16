<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

// Fetch user details
$email = $_SESSION['email'];
$query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Mendapatkan status baru yang akan diubah
$newStatus = $_POST['status'];

// Mengupdate status di database
$updateQuery = "UPDATE users SET status = '$newStatus' WHERE email = '$email'";
$updateResult = mysqli_query($conn, $updateQuery);

if ($updateResult) {
    $_SESSION['success'] = 'Status updated successfully.';
} else {
    $_SESSION['error'] = 'Failed to update status. Please try again.';
}

header('Location: settingb.php');
exit();
?>
