<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit();
}

require 'connect.php'; // Koneksi ke database

// Fetch barbers from database
$query = "SELECT * FROM users WHERE tipe_user = 'Barber'";
$result = mysqli_query($conn, $query);
$barbers = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="css/bistro-icons.css">
<link rel="stylesheet" type="text/css" href="css/animate.min.css">
<link rel="stylesheet" type="text/css" href="css/settings.css">
<link rel="stylesheet" type="text/css" href="css/navigation.css">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.css">
<link rel="stylesheet" type="text/css" href="css/owl.transitions.css">
<link rel="stylesheet" type="text/css" href="css/jquery.fancybox.css">
<link rel="stylesheet" type="text/css" href="css/zerogrid.css">
<link rel="stylesheet" type="text/css" href="css/style.css">
<link rel="stylesheet" type="text/css" href="css/loader.css">
<link rel="shortcut icon" href="images/dcutlogo.png">
    <title>Order Now</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container1 h2 {
            color: black;
            text-align: center;
            font-size: 35px;
            margin-bottom: 30px;
        }
        .container1 h3 {
            margin-bottom: 10px;
        }
        .container1 {
            width: 80%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 150px;
        }
        .barber-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        .barber {
            flex: 0 1 calc(33.333% - 10px);
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .status-indicator {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            position: absolute;
            top: 10px;
            right: 10px;
            border: 2px solid white;
        }
        .status-online {
            background-color: green;
        }
        .status-offline {
            background-color: red;
        }
        .barber img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .barber-info {
            text-align: center;
            flex: 1;
        }
        .order-btn {
            padding: 10px 20px;
            background: #e25111;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            display: inline-block;
            margin-bottom: 10px;
        }
        .order-btn.disabled {
            background: #ccc;
            pointer-events: none;
        }
    </style>
    <?php include 'header.php'; ?>
</head>
<body>

    <div class="container1">
        <h2>Check your Barber!</h2>
        <div class="barber-container">
            <?php foreach ($barbers as $barber) { ?>
            <div class="barber">
                <img src="barber/<?php echo htmlspecialchars($barber['profile_photo']); ?>" alt="Barber Photo">
                <span class="status-indicator <?php echo $barber['status'] == 'Online' ? 'status-online' : 'status-offline'; ?>"></span>
                <div class="barber-info">
                    <h3><?php echo htmlspecialchars($barber['nama']); ?></h3>
                    <p>Specialization: <br><?php echo htmlspecialchars($barber['special']); ?></p>
                </div>
                <?php if ($barber['status'] == 'Online') { ?>
                <a href="order_form.php?barber_id=<?php echo $barber['id']; ?>" class="order-btn">Order Now</a>
                <?php } else { ?>
                <span class="order-btn disabled">Offline</span>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    </div>

</body>
</html>
