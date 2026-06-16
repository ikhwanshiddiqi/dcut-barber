<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

// Fetch user details
$id = $_SESSION['id'];
$query = "SELECT * FROM users WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['nama']);
    $phone = trim($_POST['telepon']);
    $email = trim($_POST['email']);

    // Update user data in the database
    $updateQuery = "UPDATE users SET nama = ?, telepon = ?, email = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sssi', $name, $phone, $email, $id);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            $_SESSION['success'] = 'Profile updated successfully.';
            header('Location: settingc.php');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update profile. Please try again.';
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['error'] = 'Database error: ' . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barber Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            width: 50%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .info {
            margin: 20px 0;
        }
        .info label {
            display: block;
            font-weight: bold;
        }
        .info input {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ccc;
            color: #000;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Profile</h1>
        <form action="settingclanjutan.php" method="post">
            <div class="info">
                <label for="nama">Name:</label>
                <input type="text" name="nama" id="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                <label for="telepon">Phone:</label>
                <input type="text" name="telepon" id="telepon" value="<?php echo htmlspecialchars($user['telepon']); ?>" required>
            </div>
            <input type="submit" value="Save Changes" class="btn" onclick="return confirm('Are you sure you want to save the changes?');">
            <a href="settingc.php" class="back-btn">Cancel</a>
        </form>
    </div>
</body>
</html>
