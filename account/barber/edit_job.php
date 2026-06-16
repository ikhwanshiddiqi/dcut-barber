<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_name = trim($_POST['service_name']);
    $price = trim($_POST['price']);

    $updateQuery = "UPDATE services SET service_name = ?, price = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sdi', $service_name, $price, $id);
        $result = mysqli_stmt_execute($stmt);
        
        if ($result) {
            $_SESSION['success'] = 'Service updated successfully.';
            header('Location: job.php');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update service. Please try again.';
            header('Location: edit_job.php');
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['error'] = 'Database error: ' . mysqli_error($conn);
    }
}

$query = "SELECT * FROM services WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$service = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Service</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        h1 {
            margin-left: 15px;
        }
        .container {
            width: 50%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-left: 15px;
            margin-right: 30px;
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            margin-top: 10px;
            float: right;
            margin-right: 15px;
            display: inline-block;
            padding: 5px 10px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Service</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="service_name">Service Name:</label>
                <input type="text" name="service_name" id="service_name" value="<?php echo $service['service_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="price">Price (Rp):</label>
                <input type="number" name="price" id="price" value="<?php echo $service['price']; ?>" required>
            </div>
            <input type="submit" value="Save Changes" class="btn" onclick="return confirm('Are you sure you want to change?');">
            <a href="job.php" class="btn">Cancel</a><br><br>
        </form>
    </div>
</body>
</html>
