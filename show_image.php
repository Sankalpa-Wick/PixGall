<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


// filepath: c:\wamp64\www\pix2\show_image.php
include("connection.php");

if (isset($_GET['p_id'])) {
    $id = $_GET['p_id'];
    $query = "SELECT img FROM photo WHERE p_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($img);
    if ($stmt->fetch()) {
        header("Content-Type: image/jpeg");
        echo $img;
        header("Content-Type: image/jpeg");
        echo $img;
        exit;
    }
    $stmt->close();
}
$con->close();
?>