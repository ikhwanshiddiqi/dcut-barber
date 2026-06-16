<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        /* CSS untuk halaman login */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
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
        .container h2 {
            color: #e25111;
            margin-bottom: 20px;
        }
        .container input[type="text"], .container input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .container input[type="submit"] {
            background-color: #e25111;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .container input[type="submit"]:hover {
            background-color: #c0400c;
        }
        .container a {
            color: #e25111;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        .container a:hover {
            text-decoration: underline;
        }
        .container p {
            font-size: 13px;
        }
        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form action="login_process.php" method="POST">
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <p>Belum punya akun? <a href="register.html">Register</a></p>
        <?php
        if (isset($_SESSION['error'])) {
            echo '<p class="error">'.$_SESSION['error'].'</p>';
            unset($_SESSION['error']);
        }
        ?>
    </div>
</body>
</html>
