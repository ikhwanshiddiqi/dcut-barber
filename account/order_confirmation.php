<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$order_id = $_GET['order_id'];

// Fetch order details
$query_order = "SELECT * FROM orders WHERE order_id = ?";
$stmt_order = mysqli_prepare($conn, $query_order);
mysqli_stmt_bind_param($stmt_order, 'i', $order_id);
mysqli_stmt_execute($stmt_order);
$result_order = mysqli_stmt_get_result($stmt_order);
$order = mysqli_fetch_assoc($result_order);

// Fetch barber details
$query_barber = "SELECT * FROM users WHERE id = ?";
$stmt_barber = mysqli_prepare($conn, $query_barber);
mysqli_stmt_bind_param($stmt_barber, 'i', $order['barber_id']);
mysqli_stmt_execute($stmt_barber);
$result_barber = mysqli_stmt_get_result($stmt_barber);
$barber = mysqli_fetch_assoc($result_barber);

// Fetch customer details
$query_customer = "SELECT * FROM users WHERE id = ?";
$stmt_customer = mysqli_prepare($conn, $query_customer);
mysqli_stmt_bind_param($stmt_customer, 'i', $order['customer_id']);
mysqli_stmt_execute($stmt_customer);
$result_customer = mysqli_stmt_get_result($stmt_customer);
$customer = mysqli_fetch_assoc($result_customer);

// Fetch ordered services
$query_services = "SELECT os.*, s.service_name, s.price FROM order_services os 
                   JOIN services s ON os.service_id = s.id WHERE os.order_id = ?";
$stmt_services = mysqli_prepare($conn, $query_services);
mysqli_stmt_bind_param($stmt_services, 'i', $order_id);
mysqli_stmt_execute($stmt_services);
$result_services = mysqli_stmt_get_result($stmt_services);
$ordered_services = mysqli_fetch_all($result_services, MYSQLI_ASSOC);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            width: 55%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        
        .barber-info, .customer-info, .order-info {
            margin-bottom: 20px;
            margin-left: 20px;
            margin-right: 30px;
        }
        .barber-info img, .customer-info img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .order-summary {
            margin-top: 20px;
            margin-left: 20px;
            margin-right: 30px;
        }
        .order-summary h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .order-summary table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-summary table, th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .order-summary th {
            background-color: #f4f4f4;
        }
        .total-amount {
            text-align: right;
            font-weight: bold;
            margin-top: 10px;
        }
        .btn {
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            float: right;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Order Confirmation</h1>
        <div class="barber-info">
            <h2>Barber Information</h2>
            <img src="barber/<?php echo htmlspecialchars($barber['profile_photo']); ?>" alt="Barber Photo">
            <p>Name: <?php echo htmlspecialchars($barber['nama']); ?></p>
        </div>
        <div class="customer-info">
            <h2>Customer Information</h2>
            <p>Name: <?php echo htmlspecialchars($customer['nama']); ?></p>
            <p>Email: <?php echo htmlspecialchars($customer['email']); ?></p>
            <p>Phone: <?php echo htmlspecialchars($customer['telepon']); ?></p>
            <p>Location: <?php echo htmlspecialchars($order['location']); ?></p>
        </div>
        <div class="order-info">
            <h2>Order Information</h2>
            <p>Order Date: <?php echo htmlspecialchars($order['service_date']); ?></p>
            <p>Order Time: <?php echo htmlspecialchars($order['service_time']); ?></p>
            <p>Special Requests: <?php echo htmlspecialchars($order['special_request']); ?></p>
        </div>
        <div class="order-summary">
            <h2>Ordered Services</h2>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_amount = 0;
                    foreach ($ordered_services as $service) { 
                        $service_total = $service['price'] * $service['quantity'];
                        $total_amount += $service_total;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                        <td><?php echo htmlspecialchars($service['quantity']); ?></td>
                        <td>Rp<?php echo htmlspecialchars($service['price']); ?></td>
                        <td>Rp<?php echo htmlspecialchars($service_total); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <p class="total-amount">Total Amount: Rp<?php echo htmlspecialchars($total_amount); ?></p><br>
            <a href="order.php" class="btn">Back</a><br><br>
        </div>
    </div>
</body>
</html>
