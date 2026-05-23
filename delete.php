<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
include 'db.php';
$matric = $_GET['matric'];
$sql = "DELETE FROM users WHERE matric = '$matric'";
mysqli_query($conn, $sql);
header("Location: read.php");
exit();
?>
