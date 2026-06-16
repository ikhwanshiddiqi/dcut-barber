<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $barber_id = $_SESSION['id']; // Ambil ID barber dari sesi

    // Prepare statement for inserting services
    $insertQuery = "INSERT INTO services (barber_id, service_name, price) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertQuery);

    if ($stmt) {
        $services = $_POST['service_name'];
        $prices = $_POST['price'];
        
        foreach ($services as $index => $service_name) {
            $price = $prices[$index];
            mysqli_stmt_bind_param($stmt, 'isd', $barber_id, $service_name, $price);
            $result = mysqli_stmt_execute($stmt);

            if (!$result) {
                $_SESSION['error'] = 'Failed to register some services. Please try again.';
                header('Location: joblanjutan.php');
                exit();
            }
        }

        $_SESSION['success'] = 'Services registered successfully.';
        header('Location: job.php');
        exit();
        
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
    <title>Register Services</title>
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
        .info {
            margin: 20px 0;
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
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
        }
        .service-group {
            margin-bottom: 20px;
        }
        .service-group label {
            display: inline-block;
            margin-right: 10px;
            
        }
        .remove-btn {
            margin-left: 10px;
            font-size: 13px;
            display: inline-block;
            padding: 6px 12px;
            background: #ff4d4d;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Register Services</h1>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success">
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="message error">
                <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>
        <form action="" method="post">
            <div id="service-container">
                <div class="service-group">
                    <label for="service_name[]">Service Name:</label>
                    <input type="text" name="service_name[]" required>
                    <label for="price[]">Price:</label>
                    <input type="text" name="price[]" required>
                    <span class="remove-btn" onclick="removeService(this)">Remove</span>
                </div>
            </div>
            <button type="button" onclick="addService()">Add More Service</button>
            <br><br>
            <input type="submit" value="Register" class="btn">
            <a href="job.php" class="back-btn">Back</a>
        </form>
    </div>

    <script>
        function addService() {
            var container = document.getElementById('service-container');
            var newService = document.createElement('div');
            newService.className = 'service-group';
            newService.innerHTML = `
                <label for="service_name[]">Service Name:</label>
                <input type="text" name="service_name[]" required>
                <label for="price[]">Price:</label>
                <input type="text" name="price[]" required>
                <span class="remove-btn" onclick="removeService(this)">Remove</span>
            `;
            container.appendChild(newService);
        }

        function removeService(element) {
            var container = document.getElementById('service-container');
            container.removeChild(element.parentElement);
        }
    </script>
</body>
</html>
