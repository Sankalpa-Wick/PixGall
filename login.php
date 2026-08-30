<?php

include("connection.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $pass = $_POST['pass'];

    // Join user and profile tables to check credentials
    $stmt = $con->prepare(
        "SELECT user.u_id, user.user_name 
         FROM user 
         JOIN profile ON user.u_id = profile.u_id 
         WHERE user.user_name = ? AND profile.password = ?"
    );
    $stmt->bind_param("ss", $name, $pass);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($u_id, $user_name);
        $stmt->fetch();
        $_SESSION['name'] = $user_name;
        $_SESSION['u_id'] = $u_id;
        header("Location: home.php");
        exit();
    } else {
        header("Location: login_error.html");
    }

    

    $stmt->close();
    $con->close();
}
?>