<?php
session_start();
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']);  // hashed password check

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<h3 style='color:red;text-align:center;'>Invalid username or password</h3>";
        echo "<p style='text-align:center;'><a href='admin_login.html'>Try Again</a></p>";
    }
}
$conn->close();
?>
