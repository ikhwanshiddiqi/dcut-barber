<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['tipe_user'] !== 'Barber') {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$barber_id = $_SESSION['id'];

// Fetch pending orders for the barber
$query = "
    SELECT o.*, u.nama as customer_name
    FROM orders o
    JOIN users u ON o.customer_id = u.id
    WHERE o.barber_id = ? AND o.status = 'Pending'
";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $barber_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_close($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $action = $_POST['action'];

    require 'connect.php';
    if ($action === 'accept') {
        $query = "UPDATE orders SET status = 'Accepted' WHERE order_id = ?";
    } elseif ($action === 'reject') {
        $query = "UPDATE orders SET status = 'Rejected' WHERE order_id = ?";
    }
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $order_id);
    if (mysqli_stmt_execute($stmt)) {
        $success_message = ucfirst($action) . "ed order successfully.";
    } else {
        $error_message = "Failed to " . $action . " order. Please try again.";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Refresh the page to update the order list
    header("Location: incoming_orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Incoming Orders</title>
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
        .order-list {
            margin-top: 20px;
        }
        .order-list table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-list th, .order-list td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
        .order-list th {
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
        }
    </style>
    <?php include 'header.php'; ?>
</head>
<body>
    <div class="container1">
        <h2>Incoming Orders</h2>
        <?php if (isset($error_message)) { echo '<p style="color:red;">' . $error_message . '</p>'; } ?>
        <?php if (isset($success_message)) { echo '<p style="color:green;">' . $success_message . '</p>'; } ?>
        <div class="order-list">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Order Date</th>
                        <th>Service Date</th>
                        <th>Service Time</th>
                        <th>Special Requests</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                            <td><?php echo htmlspecialchars($order['service_date']); ?></td>
                            <td><?php echo htmlspecialchars($order['service_time']); ?></td>
                            <td><?php echo htmlspecialchars($order['special_request']); ?></td>
                            <td><?php echo htmlspecialchars($order['location']); ?></td>
                            <td>
                                <form action="incoming_orders.php" method="post" style="display:inline;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                    <input type="hidden" name="action" value="accept">
                                    <button type="submit" class="btn">Accept</button>
                                </form>
                                <form action="incoming_orders.php" method="post" style="display:inline;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn" style="background-color:red;">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
