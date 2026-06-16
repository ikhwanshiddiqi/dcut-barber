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
    $special = trim($_POST['special']);
    
    // Handle file upload if a new file is uploaded
    if ($_FILES['profile_photo']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $uniqueFileName = $uploadDir . uniqid() . '-' . basename($_FILES['profile_photo']['name']);

        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $uniqueFileName)) {
            $profilePic = $uniqueFileName;
        } else {
            $_SESSION['error'] = 'Failed to upload profile picture.';
            exit();
        }
    } else {
        $profilePic = $user['profile_photo'];
    }

    // Update user data in the database
    $updateQuery = "UPDATE users SET nama = ?, telepon = ?, email = ?, special = ?, profile_photo = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sssssi', $name, $phone, $email, $special, $profilePic, $id);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            $_SESSION['success'] = 'Profile updated successfully.';
            header('Location: settingb.php');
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
        .profile-pic {
            text-align: center;
        }
        .profile-pic img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
        }
        .info {
            margin: 20px 0;
            margin-left:20px;
            margin-right:35px;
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
            margin-left:20px;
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
        <div class="profile-pic">
            <img src="<?php echo htmlspecialchars($user['profile_photo']); ?>" alt="Profile Picture">
        </div>
        <form action="settingblanjutan.php" method="post" enctype="multipart/form-data">
            <div class="info">
                <label for="nama">Name:</label>
                <input type="text" name="nama" id="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                <label for="telepon">Phone:</label>
                <input type="text" name="telepon" id="telepon" value="<?php echo htmlspecialchars($user['telepon']); ?>" required>
                
                <label for="telepon">Specialist:</label>
                <input type="text" name="special" id="special" value="<?php echo htmlspecialchars($user['special']); ?>" required>
                
                <label for="profile_photo">Profile Picture:</label>
                <input type="file" name="profile_photo" id="profile_photo">
            </div>
            <input type="submit" value="Save Changes" class="btn" onclick="return confirm('Are you sure you want to save the changes?');">
            <a href="settingb.php" class="back-btn">Cancel</a>
        </form>
    </div>
</body>
</html>
