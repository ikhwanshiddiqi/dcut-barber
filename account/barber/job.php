<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$barber_id = $_SESSION['id']; // Gunakan barber_id dari sesi
$query = "SELECT * FROM services WHERE barber_id = '$barber_id'";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Services</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
            
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            margin-right: 10px;
        }
        .btn-edit {
            background: #007bff;
        }
        .btn-delete {
            background: #dc3545;
        }
        .add {
            display: inline-block;
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            margin-right: 50px;
            margin-top: 10px;
            float: right;
            
        }
    </style>
</head>
<body>
    <div class="container">
    <a href="settingb.php" class="btn">Back</a>
        <h1>Manage Services</h1>
        <table>
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Price (Rp)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['service_name']; ?></td>
                    <td><?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit_job.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                        
                        <a href="delete_job.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this service?');">Delete</a>
                        
                    </td>
                </tr>
                
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <a href="joblanjutan.php" class="add">Add</a><br><br>
    </div>
</body>
</html>
