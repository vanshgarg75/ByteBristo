<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db.php';

if (isset($_POST['login'])) {

    $id = $_POST['id'];
    $password = $_POST['password'];

    // Contractor check
    $q1 = mysqli_query($conn, "SELECT * FROM contractor WHERE username='$id' AND password='$password'");

    if (mysqli_num_rows($q1) > 0) {

        $row = mysqli_fetch_assoc($q1);
        $_SESSION['user'] = $row['id'];   // ✅ SESSION SET

        header("Location: /contractor/dashboard.php"); // ✅ FIX PATH
        exit();
    }

    // Student check
    $q2 = mysqli_query($conn, "SELECT * FROM students WHERE id='$id' AND password='$password'");

    if (mysqli_num_rows($q2) > 0) {

        $row = mysqli_fetch_assoc($q2);
        $_SESSION['user'] = $row['id'];   // ✅ SESSION SET

        header("Location: /student/dashboard.php"); // ✅ FIX PATH
        exit();
    }

    header("Location: index.php?error=1");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mess Management System</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f5f5f5;
            margin: 0;
        }

        .container {
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        .logo {
            width: 320px;
            height: auto;
            margin-bottom: 25px;
        }
    
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- LOGO -->
    <img src="image/logo.png" class="logo">

    <!-- ✅ SHOW ERROR USING GET -->
    <?php
    if (isset($_GET['error'])) {
        echo "<p class='error'>Invalid Credentials!</p>";
    }
    ?>

    <form method="POST">
        <input type="text" name="id" placeholder="Enter ID / Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button name="login">Login</button>
    </form>

</div>

</body>
</html>