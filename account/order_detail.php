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
    SELECT o.*, u.nama as barber_name, u.profile_photo as barber_photo, u.special as barber_special
    FROM orders o
    JOIN users u ON o.barber_id = u.id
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'connect.php';

    if (isset($_POST['complete_order'])) {
        // Cek apakah status pesanan adalah 'Accepted'
        if ($order['status'] == 'Accepted') {
            $query = "UPDATE orders SET status = 'Completed' WHERE order_id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, 'i', $order_id);
            if (mysqli_stmt_execute($stmt)) {
                $success_message = "Order marked as completed successfully.";
            } else {
                $error_message = "Failed to update order. Please try again.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Order status must be 'Accepted' to mark as completed.";
        }
    } elseif (isset($_POST['rate_order'])) {
        // Logika untuk menyimpan rating
        $rating = $_POST['rating'];
        $query = "UPDATE orders SET rating = ? WHERE order_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ii', $rating, $order_id);
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Rating submitted successfully.";
        } else {
            $error_message = "Failed to submit rating. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
}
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
                <img src="barber/<?php echo htmlspecialchars($order['barber_photo']); ?>" alt="Barber Photo">
                <h2><?php echo htmlspecialchars($order['barber_name']); ?></h2>
                <p>Specialization: <?php echo htmlspecialchars($order['barber_special']); ?></p>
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
            <form action="order_detail.php?order_id=<?php echo $order_id; ?>" method="post">
                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                <button type="submit" class="btn" name="complete_order">Completed</button>
            </form>
        <?php } ?>

        <?php if ($order['status'] == 'Completed' && is_null($order['rating'])) { ?>
            <div class="rating-group">
                <form action="order_detail.php?order_id=<?php echo $order_id; ?>" method="post">
                    <label for="rating">Rate this service:</label>
                    <select name="rating" id="rating" required>
                        <option value="">Select rating</option>
                        <option value="1">1 - Poor</option>
                        <option value="2">2 - Fair</option>
                        <option value="3">3 - Good</option>
                        <option value="4">4 - Very Good</option>
                        <option value="5">5 - Excellent</option>
                    </select>
                    <button type="submit" class="btn" name="rate_order">Submit Rating</button>
                </form>
            </div>
        <?php } ?>

        <a href="history.php" class="btn">Back to History</a>
    </div>
</body>
</html>
