<?php
// filepath: c:\wamp64\www\pix2\photo_up.php

if (
    isset($_FILES['image']) && $_FILES['image']['error'] == 0 &&
    !empty($_POST['title']) &&
    !empty($_FILES['image']['name'])
) {
    // (continue with insert)
} else {
    header("Location: photo_upload_error.html");
    exit();
}

include("connection.php");
session_start();
$name = $_SESSION['name'];

if (isset($_FILES['image']) && isset($_POST['title'])) {
    $imgName = $_FILES['image']['name'];
    $imgData = file_get_contents($_FILES['image']['tmp_name']); // No addslashes!
    $title = $_POST['title'];
    $description = $_POST['description'];
    $tags = $_POST['tags'];

    $uid_stmt = $con->prepare("SELECT u_id FROM user WHERE user_name = ?");
    $uid_stmt->bind_param("s", $name);
    $uid_stmt->execute();
    $uid_stmt->bind_result($u_id);
    $uid_stmt->fetch();
    $uid_stmt->close();

    // Bind image as blob
    $stmt = $con->prepare("INSERT INTO photo (p_name, img, title, dis, tag, u_id) VALUES (?, ?, ?, ?, ?, ?)");
    $null = NULL;
    $stmt->bind_param("sbssss", $imgName, $null, $title, $description, $tags, $u_id);
    $stmt->send_long_data(1, $imgData);

    if ($stmt->execute()) {
        header("Location: photo_upload_success.html");
    } else {
        header("Location: photo_upload_error.html");
    }
    $stmt->close();
}
?>