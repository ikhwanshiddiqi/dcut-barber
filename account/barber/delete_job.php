<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$id = $_GET['id'];
$barber_id = $_SESSION['id']; // Gunakan barber_id dari sesi

$query = "DELETE FROM services WHERE id = ? AND barber_id = ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'ii', $id, $barber_id);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        $_SESSION['success'] = 'Service deleted successfully.';
    } else {
        $_SESSION['error'] = 'Failed to delete service. Please try again.';
    }

    mysqli_stmt_close($stmt);
} else {
    $_SESSION['error'] = 'Database error: ' . mysqli_error($conn);
}

header('Location: job.php');
exit();
?>
