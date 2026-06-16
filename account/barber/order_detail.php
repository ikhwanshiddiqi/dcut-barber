<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$order_id = $_GET['order_id'];

// Fetch order details from database
$query = "
    SELECT o.*, u.nama as customer_name
    FROM orders o
    JOIN users u ON o.customer_id = u.id
    WHERE o.order_id = ?
";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

// Fetch ordered services details from database
$query_services = "
    SELECT os.*, s.service_name, s.price
    FROM order_services os
    JOIN services s ON os.service_id = s.id
    WHERE os.order_id = ?
";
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
    <title>Order Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .order-details {
            margin-top: 20px;
        }
        .order-details img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .order-details h2 {
            margin-bottom: 20px;
        }
        .order-services {
            margin-top: 20px;
        }
        .order-services table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-services th, .order-services td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
        .order-services th {
            background-color: #f2f2f2;
        }
        .btn {
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            display: inline-block;
            margin-top: 20px;
        }
        .rating-group {
            margin-top: 20px;
        }
        .rating-group label {
            font-weight: bold;
        }
        .rating-group input {
            margin-top: 10px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Order Details</h1>
        <?php if (isset($error_message)) { echo '<p style="color:red;">' . $error_message . '</p>'; } ?>
        <?php if (isset($success_message)) { echo '<p style="color:green;">' . $success_message . '</p>'; } ?>
        <div class="order-details">
            <div style="text-align:center;">
                
                <h2><?php echo htmlspecialchars($order['customer_name']); ?></h2>
                <p>Order Date: <?php echo htmlspecialchars($order['order_date']); ?></p>
                <p>Service Date: <?php echo htmlspecialchars($order['service_date']); ?></p>
                <p>Service Time: <?php echo htmlspecialchars($order['service_time']); ?></p>
                <p>Total Amount: Rp<?php echo htmlspecialchars($order['amount']); ?></p>
                <p>Special Requests: <?php echo htmlspecialchars($order['special_request']); ?></p>
                <p>Location: <?php echo htmlspecialchars($order['location']); ?></p>
                <p>Status: <?php echo htmlspecialchars($order['status']); ?></p>
            </div>
        </div>
        <div class="order-services">
            <h2>Ordered Services</h2>
            <table>
                <thead>
                    <tr>
                        <th>Service Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ordered_services as $service) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                            <td>Rp<?php echo htmlspecialchars($service['price']); ?></td>
                            <td><?php echo htmlspecialchars($service['quantity']); ?></td>
                            <td>Rp<?php echo htmlspecialchars($service['price'] * $service['quantity']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <p style="text-align:right; margin-right:50px;">Total Amount: Rp<?php echo htmlspecialchars($order['amount']); ?></p>
        </div>
        <?php if ($order['status'] == 'Accepted') { ?>
    <form action="order_details.php?order_id=<?php echo $order_id; ?>" method="post">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
        <button type="submit" class="btn" name="complete_order">Completed</button>
    </form>
<?php } ?>
        <a href="history.php" class="btn">Back to History</a>
    </div>
</body>
</html>
