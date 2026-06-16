<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

$barber_id = $_GET['barber_id'];

// Fetch barber details from database
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $barber_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$barber = mysqli_fetch_assoc($result);

// Fetch services offered by the barber
$query_services = "SELECT * FROM services WHERE barber_id = ?";
$stmt_services = mysqli_prepare($conn, $query_services);
mysqli_stmt_bind_param($stmt_services, 'i', $barber_id);
mysqli_stmt_execute($stmt_services);
$result_services = mysqli_stmt_get_result($stmt_services);
$services = mysqli_fetch_all($result_services, MYSQLI_ASSOC);

mysqli_close($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch order details from POST request
    $user_id = $_SESSION['id'];
    $service_date = $_POST['service_date'];
    $service_time = $_POST['service_time'];
    $special_request = $_POST['special_request'];
    $location = $_POST['location'];

    require 'connect.php';
    $query = "INSERT INTO orders (barber_id, customer_id, service_date, service_time, special_request, location, amount) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    $amount = 0; // Placeholder for total amount calculation

    // Calculate the total amount
    foreach ($_POST['services'] as $service_id => $quantity) {
        if ($quantity > 0) {
            foreach ($services as $service) {
                if ($service['id'] == $service_id) {
                    $amount += $service['price'] * $quantity;
                }
            }
        }
    }

    mysqli_stmt_bind_param($stmt, 'iissssd', $barber_id, $user_id, $service_date, $service_time, $special_request, $location, $amount);
    if (mysqli_stmt_execute($stmt)) {
        $order_id = mysqli_insert_id($conn);
        
        // Insert each selected service into order_services
        foreach ($_POST['services'] as $service_id => $quantity) {
            if ($quantity > 0) {
                $query_service = "INSERT INTO order_services (order_id, service_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt_service = mysqli_prepare($conn, $query_service);
                foreach ($services as $service) {
                    if ($service['id'] == $service_id) {
                        $price = $service['price'];
                        break;
                    }
                }
                mysqli_stmt_bind_param($stmt_service, 'iiid', $order_id, $service_id, $quantity, $price);
                mysqli_stmt_execute($stmt_service);
            }
        }

        header('Location: order_confirmation.php?order_id=' . $order_id);
        exit();
    } else {
        $error_message = "Failed to place order. Please try again.";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        h1 {
            margin-left: 20px;
            margin-bottom: 40px;
        }
        .container {
            width: 50%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .barber-info {
            text-align: center;
        }
        .barber-info img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
            margin-left: 20px;
            margin-right: 30px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
            
        }
        .service-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 16px;
        }
        .service-group label {
            flex: 1;
        }
        .service-group input {
            width: 60px;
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
</head>
<body>
    <div class="container">
        
        <h1>Order Form</h1>
        <?php if (isset($error_message)) { echo '<p style="color:red;">' . $error_message . '</p>'; } ?>
        <div class="barber-info">
            <img src="barber/<?php echo htmlspecialchars($barber['profile_photo']); ?>" alt="Barber Photo">
            <h2><?php echo htmlspecialchars($barber['nama']); ?></h2>
            <p>Specialization: <?php echo htmlspecialchars($barber['special']); ?></p>
        </div>
        <form action="order_form.php?barber_id=<?php echo $barber_id; ?>" method="post">
            <div class="form-group">
                <label for="service_date">Service Date:</label>
                <input type="date" id="service_date" name="service_date" required>
            </div>
            <div class="form-group">
                <label for="service_time">Service Time:</label>
                <input type="time" id="service_time" name="service_time" required>
            </div>
            <div class="form-group">
                <label for="special_request">Special Requests:</label>
                <textarea id="special_request" name="special_request"></textarea>

                <label for="location">Location:</label>
                <textarea id="location" name="location"></textarea>
            </div>
            <div class="form-group">
                <label for="services">Select Services:</label>
                <?php foreach ($services as $service) { ?>
                <div class="service-group">
                    <label><?php echo htmlspecialchars($service['service_name']); ?> - Rp<?php echo htmlspecialchars($service['price']); ?></label>
                    <input type="number" name="services[<?php echo $service['id']; ?>]" min="0" value="0">
                </div>
                <?php } ?>
            </div>
            <button type="submit" class="btn" onclick="return confirm('Are you sure order this?');">Place Order</button>
            <a href="order.php" class="btn">Cancel</a>
            </form>
    </div>
</body>
</html>
