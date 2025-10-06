<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}

include 'dbconnect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM registrations WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Record deleted successfully!');
                window.location.href='admin_dashboard.php';
              </script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>
