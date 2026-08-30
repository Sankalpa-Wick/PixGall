<?php


include ("connection.php");
session_start();
$name = $_SESSION['name'];

// Get data from POST
$pass = $_POST['password'];
$bio = $_POST['bio'];
$dob = $_POST['dob'];



$uid_stmt = $con->prepare("SELECT u_id FROM user WHERE user_name = ?");
$uid_stmt->bind_param("s", $name);
$uid_stmt->execute();
$uid_stmt->bind_result($u_id);
$uid_stmt->fetch();
$uid_stmt->close();

// Use prepared statements to prevent SQL injection
$stmt = $con->prepare("INSERT INTO profile ( password ,u_id, bio, dob) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $pass, $u_id, $bio, $dob);

if ($stmt->execute()) {
    $_SESSION['u_id'] = $u_id;
    header("Location: singup_done.html");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$con->close();

?>