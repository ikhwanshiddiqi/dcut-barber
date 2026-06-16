<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$user_id = $_SESSION['id'];

// Fetch order history for the logged-in user
$query = "
    SELECT o.*, u.nama as barber_name, u.profile_photo as barber_photo
    FROM orders o
    JOIN users u ON o.barber_id = u.id
    WHERE o.customer_id = ?
    ORDER BY o.order_date DESC
";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container1 {
            width: 80%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 200px;
        }
        .container1 h2 {
            color: black;
            text-align: center;
            font-size: 30px;
            margin-bottom: 20px;
        }
        .order {
            
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
            display: flex;
            align-items: center;
        }
        .order img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 20px;
        }
        .order-info {
            flex: 1;
        }
        .order-info h3 {
            margin: 0 0 5px 0;
            font-size: 18px;
        }
        .order-info p {
            margin: 10px;
        }
        .btn {
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
        }
    </style>
    <?php include 'header.php'; ?>
</head>
<body>
    <div class="container1">
        <h2>Order History</h2>
        <?php if (count($orders) > 0) { ?>
            <?php foreach ($orders as $order) { ?>
                <div class="order">
                    <img src="barber/<?php echo htmlspecialchars($order['barber_photo']); ?>" alt="Barber Photo">
                    <div class="order-info">
                        <h3><?php echo htmlspecialchars($order['barber_name']); ?></h3>
                        <p>Order Date: <?php echo htmlspecialchars($order['order_date']); ?></p>
                        <p>Service Date: <?php echo htmlspecialchars($order['service_date']); ?></p>
                        <p>Service Time: <?php echo htmlspecialchars($order['service_time']); ?></p>
                        <p>Total Amount: Rp<?php echo htmlspecialchars($order['amount']); ?></p>
                        <p>Status: <?php echo htmlspecialchars($order['status']); ?></p>
                    </div>
                    <a href="order_detail.php?order_id=<?php echo $order['order_id']; ?>" class="btn">View Details</a>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p>You have no order history.</p>
        <?php } ?>
    </div>
</body>
</html>
