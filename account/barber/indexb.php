<?php
session_start();
require '../connect.php'; // Sesuaikan path dengan koneksi database Anda

// Pastikan pengguna yang mengakses halaman ini adalah barber
if (!isset($_SESSION['tipe_user']) || $_SESSION['tipe_user'] != 'Barber') {
    header('Location: ../login.php');
    exit();
}

// Mendapatkan ID barber dari sesi
$barber_id = $_SESSION['id'];


// Mendapatkan tanggal hari ini
$date_today = date('Y-m-d');

// Query untuk menghitung jumlah customer hari ini
$query_customer = "
    SELECT COUNT(*) AS total_customers 
    FROM orders 
    WHERE barber_id = '$barber_id' 
    AND DATE(order_date) = '$date_today' 
    AND status = 'Completed'
";
$result_customer = mysqli_query($conn, $query_customer);
$row_customer = mysqli_fetch_assoc($result_customer);
$total_customers = $row_customer['total_customers'];


// Query untuk menghitung total uang yang masuk hari ini
$query_revenue = "
    SELECT SUM(amount) AS total_revenue 
    FROM orders 
    WHERE barber_id = '$barber_id' 
    AND DATE(order_date) = '$date_today' 
    AND status = 'Completed'
";
$result_revenue = mysqli_query($conn, $query_revenue);
$row_revenue = mysqli_fetch_assoc($result_revenue);
$total_revenue = $row_revenue['total_revenue'];

// Query untuk menghitung rata-rata rating yang diterima oleh barber
$query_rating = "
    SELECT AVG(rating) AS average_rating 
    FROM orders 
    WHERE barber_id = '$barber_id' 
    AND rating IS NOT NULL
";
$result_rating = mysqli_query($conn, $query_rating);
$row_rating = mysqli_fetch_assoc($result_rating);
$average_rating = $row_rating['average_rating'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber Dashboard</title>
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
    <style>
        body {
            font-family: 'open_sansbold';
            background-color: #f0f0f0;
        }
        .container1 {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 200px; /* Menghindari tumpang tindih dengan header */
        }
        h1 {
            text-align: center;
            margin-bottom: 50px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap; /* Added to handle responsiveness */
        }
        .stat {
            padding: 20px;
            background-color: #e25111;
            color: #fff;
            border-radius: 8px;
            text-align: center;
            width: 30%; /* Adjusted to accommodate three stats */
            margin-bottom: 20px; /* Added margin to separate rows on smaller screens */
        }
        .stat h2 {
            margin: 0;
            font-size: 3em;
        }
        .stat p {
            margin: 0;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
<header id="main-navigation">
    <div id="navigation" data-spy="affix" data-offset-top="20">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav class="navbar navbar-default">
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#fixed-collapse-navbar" aria-expanded="false"> 
                                <span class="icon-bar top-bar"></span> 
                                <span class="icon-bar middle-bar"></span> 
                                <span class="icon-bar bottom-bar"></span> 
                            </button>
                            <div>
                                <a class="navbar-brand" href="indexb.php"><img src="images/dcutlogo.png" alt="logo" class="img-responsive"></a>
                            </div>
                        </div>
                        <div id="fixed-collapse-navbar" class="navbar-collapse collapse navbar-right">
                            <ul class="nav navbar-nav">
                                <li><a href="indexb.php">Home</a></li>
                                <li><a href="incoming_orders.php">Order In</a></li>
                                <li class="dropdown">
                                    <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">Profile <span class="caret"></span></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="settingb.php">Setting</a></li>
                                        <li><a href="history.php">History</a></li>
                                        <li><a href="logout.php">Log Out</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container1">
    <h1>Welcome, Barber</h1>
    <div class="stats">
        <div class="stat">
            <h2><?php echo $total_customers; ?></h2>
            <p>Customers Today</p>
        </div>
        <div class="stat">
            <h2>Rp<?php echo number_format($total_revenue); ?></h2>
            <p>Revenue Today</p>
        </div>
        <div class="stat">
            <h2><?php echo number_format($average_rating, 1); ?>/5</h2>
            <p>Your Rating</p>
        </div>
    </div>
</div>

<!-- Add jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</body>
</html>
