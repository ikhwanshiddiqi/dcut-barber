<?php
session_start();
require 'connect.php';

$barber_id = $_GET['barber_id'];

// Fetch barber details
$query = "SELECT * FROM barbers WHERE id = $barber_id";
$barber_result = mysqli_query($conn, $query);
$barber = mysqli_fetch_assoc($barber_result);

// Placeholder for order processing logic
// In real application, you would include form submission and processing logic here
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order <?php echo $barber['name']; ?></title>
    <style>
        /* CSS untuk halaman order barber */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .container img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .container h3 {
            color: #e25111;
            margin: 10px 0;
        }
        .container p {
            color: #333;
        }
        .container a {
            display: inline-block;
            background-color: #e25111;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
        }
        .container a:hover {
            background-color: #c0400c;
        }
    </style>
</head>
<body>
    <!-- Include the header -->
    <?php include 'header.php'; ?>

    <div class="container">
        <img src="<?php echo $barber['image']; ?>" alt="<?php echo $barber['name']; ?>">
        <h3><?php echo $barber['name']; ?></h3>
        <p><?php echo $barber['description']; ?></p>
        <a href="confirm_order.php?barber_id=<?php echo $barber['id']; ?>">Confirm Order</a>
    </div>
</body>
</html>
