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

?>
<!DOCTYPE html>
<html>
<head>
    <title>Barber Settings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            
        }
        h1{
            font-size: 30px;
            margin-left: 15px;
        }
        .container {
            width: 60%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            
        }
        .profile-pic {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-pic img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
        }
        .info {
            margin: 20px 0;
            margin-left: 30px;
            margin-right: 30px;


        }
        .info label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .info p {
            margin: 5px 0 15px 0;
            padding: 10px;
            background-color: #eaeaea;
            border-radius: 4px;
            font-size: 13px;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
            margin-left: 15px;
            cursor: pointer;
            border: none;
            
        }
        .btn:hover {
            background: #d0490f;
        }
        .action-buttons {
            text-align: right;
            margin-right: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="indexb.php" class="btn">Back</a>
        <h1>Settings</h1>
        <div class="profile-pic">
            <img src="<?php echo $user['profile_photo']; ?>" alt="Profile Picture">
        </div>
        <div class="info">
            <label>Name:</label>
            <p><?php echo $user['nama']; ?></p>
            
            <label>Email:</label>
            <p><?php echo $user['email']; ?></p>
            
            <label>Phone:</label>
            <p><?php echo $user['telepon']; ?></p>
            
            <label>Specialist:</label>
            <p><?php echo $user['special']; ?></p>

            <label>Status:</label>
            <?php
// Sesuaikan sesuai kebutuhan Anda
$statusColor = $user['status'] == 'Online' ? '#28a745' : '#dc3545';
$statusText = $user['status'] == 'Online' ? 'Online' : 'Offline';
?>
<span style="color: <?php echo $statusColor; ?>; font-weight: bold;">
    <span style="display: inline-block; width: 10px; height: 10px; background-color: <?php echo $statusColor; ?>; border-radius: 50%; margin-right: 5px;"></span>
    <?php echo $statusText; ?>
</span>

        </div>
        <div class="action-buttons">
        <?php
// Sesuaikan sesuai kebutuhan Anda
$buttonColor = $user['status'] == 'Online' ? '#28a745' : '#dc3545';
?>
<?php
// Sesuaikan sesuai kebutuhan Anda
$buttonColor = $user['status'] == 'Online' ? '#dc3545': '#28a745';
$newStatus = $user['status'] == 'Online' ? 'Offline' : 'Online';
$newButtonText = $user['status'] == 'Online' ? 'Go Offline' : 'Go Online';
?>
<form action="change_status.php" method="post" style="display:inline;" onclick="return confirm('Are you sure?');">
    <input type="hidden" name="status" value="<?php echo $newStatus; ?>">
    <input type="submit" value="<?php echo $newButtonText; ?>" class="btn" style="background-color: <?php echo $buttonColor; ?>">
</form>


            <a href="settingblanjutan.php" class="btn">Edit Profile</a>
            <a href="job.php" class="btn">Job</a>
        </div>
    </div>
</body>
</html>
