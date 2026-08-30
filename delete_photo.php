<?php
    include("connection.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $p_id = $_POST['p_id'];

        // Prepare delete statement
        $delete_stmt = $con->prepare("DELETE FROM photo WHERE p_id = ?");
        $delete_stmt->bind_param("s", $p_id);

        if ($delete_stmt->execute()) {
            header("Location: delete_succusful.html");
        } else {
            echo "Error deleting photo: " . $con->error;
        }

        $delete_stmt->close();
    }

    $con->close();
?>