<?php
$host = "sql100.infinityfree.com";  
$user = "if0_41497265";             
$password = "fI8f8odQ4YcJpz";        
$database = "if0_41497265_mess_db";

$conn = mysqli_connect($host, $user, $password, $database, 3306);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>