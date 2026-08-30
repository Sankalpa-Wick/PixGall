<?php


include("connection.php");
session_start();
$name = $_SESSION['name'];

if (isset($_SESSION['name'])) {
    $new_name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $bio = isset($_POST['bio']) ? trim($_POST['bio']) : '';
    $dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';

    $uid_stmt = $con->prepare("SELECT u_id FROM user WHERE user_name = ?");
    $uid_stmt->bind_param("s", $name);
    $uid_stmt->execute();
    $uid_stmt->bind_result($u_id);
    if (!$uid_stmt->fetch()) {
        // User not found
        echo "Error: " . $uid_stmt->error;
        exit;
    }
    $uid_stmt->close();

    // Update user_name if provided
    if (!empty($new_name)) {
        $user_update_stmt = $con->prepare("UPDATE user SET user_name = ? WHERE u_id = ?");
        $user_update_stmt->bind_param("si", $new_name, $u_id);
        if (!$user_update_stmt->execute()) {
            echo "Error updating user name: " . $user_update_stmt->error;
            exit;
        }
        $user_update_stmt->close();
    }

    // Build dynamic SQL for profile update
    $fields = [];
    $params = [];
    $types = '';

    if (!empty($bio)) {
        $fields[] = 'bio = ?';
        $params[] = $bio;
        $types .= 's';
    }
    if (!empty($dob)) {
        $fields[] = 'dob = ?';
        $params[] = $dob;
        $types .= 's';
    }
    if (!empty($new_name)) {
        $fields[] = 'p_name = ?';
        $params[] = $new_name;
        $types .= 's';
    }
    $hasImage = (isset($_FILES['image']) && $_FILES['image']['size'] > 0);
    if ($hasImage) {
        $imgData = file_get_contents($_FILES['image']['tmp_name']);
        $fields[] = 'p_img = ?';
        $params[] = $imgData;
        $types .= 's';
    }

    if (!empty($fields)) {
        $sql = "UPDATE profile SET " . implode(", ", $fields) . " WHERE u_id = ?";
        $params[] = $u_id;
        $types .= 'i';
        $stmt = $con->prepare($sql);
        $stmt->bind_param($types, ...$params);
        if ($hasImage) {
            $stmt->send_long_data(array_search($imgData, $params), $imgData);
        }
        if ($stmt->execute()) {
            header("Location: photo_upload_success.html");
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        // Nothing to update
        header("Location: photo_upload_success.html");
    }
}
?>