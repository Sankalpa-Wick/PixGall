<?php


include ("connection.php");

// Get data from POST
$name = $_POST['name'];
$mail = $_POST['mail'];

// Use prepared statements to prevent SQL injection
$stmt = $con->prepare("INSERT INTO user (user_name, email) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $mail);

if ($stmt->execute()) {
    session_start();
    $_SESSION['name'] = $name;
    
    
    // Redirect after success
    header("Location: signup1.html");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

// Close connections
$stmt->close();
$con->close();

?>