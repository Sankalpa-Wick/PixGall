<?php


include ("connection.php");
session_start();
$name = $_SESSION['name'];

// Get data from POST
$natucher = $_POST['Natucher'];
$landscape = $_POST['Landscape'];
$architectuer = $_POST['Architectuer'];
$portrait = $_POST['Portrait'];
$creative = $_POST['Creative'];
$fashion = $_POST['Fashion'];
$macro = $_POST['Macro'];
$street = $_POST['Street'];
$food = $_POST['Food'];
$travel = $_POST['Travel'];
$wedding = $_POST['Wedding'];
$astro = $_POST['Astro'];









/*$uid_stmt = $con->prepare("SELECT u_id FROM user WHERE user_name = ?");
$uid_stmt->bind_param("s", $name);
$uid_stmt->execute();
$uid_stmt->bind_result($u_id);
$uid_stmt->fetch();
$uid_stmt->close();

// Use prepared statements to prevent SQL injection
$stmt = $con->prepare("INSERT INTO profile ( password ,u_id, bio, dob) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $pass, $u_id, $bio, $dob);

if ($stmt->execute()) {
    // Redirect after success
    header("Location: signup2.html");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();*/
$con->close();

?>