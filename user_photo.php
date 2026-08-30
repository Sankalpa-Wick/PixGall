<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixGall</title>
    <link rel="stylesheet" type="text/css" href="photo.css">
    <link rel="icon" type="image/png" href="images/pix.png">
    <style>
        :root {
        --gray-color: rgb(244, 242, 242);
        --frame-color: rgba(224, 222, 222, 1);
        }
        .photo-data {
            background-color: var(--frame-color);
        }
        .image {
            width: 100%;
            height: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 16px;
        }

        .profile-image {
            width: 100%;
            height: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>

</head>
<body>

    <div class="main">

<!----------------------------------tab------------------------------- -->

        <div class="tab">

            <a href="home.php"><div class="back-butt"><img src="images/back.png" class="back"></div></a>

            <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
            
            <form action="delete_photo.php" method="POST">
                
                <input type="hidden" name="p_id" value="<?php echo htmlspecialchars($_GET['p_id']); ?>">
                
                <button type="submit">
                    <div class="delete-butt"><img src="images/delete.png" class="back"></div>
                </button>

            </form>

        </div>

        
            
        

<!----------------------------------face------------------------------- -->

        <div class="face">


            <div class="photo-box"><!--photo------- -->
                <?php    
                    include("connection.php");

                    // Get all images from the table
                    $query = "SELECT p_id FROM photo";
                    $result = mysqli_query($con, $query);
                    $p_id=$_GET['p_id'];

                    echo "<img src='show_image.php?p_id=$p_id' class='image'>";
                ?>        
            </div>

            

            <div class="photo-data"><!--photo data------- -->
                <div class="profile-and-like">


                <?php
                    include("connection.php");

                     // Get u_id from photo table
                                $uid_stmt = $con->prepare("SELECT u_id FROM photo WHERE p_id = ?");
                                $uid_stmt->bind_param("s", $p_id);
                                $uid_stmt->execute();
                                $uid_stmt->bind_result($u_id);
                                $uid_stmt->fetch();
                                $uid_stmt->close();
                        
                        

                echo "<a href='outher_profile.php?u_id=$u_id'><div class='profile'>";
                        $query = "SELECT p_img FROM profile WHERE u_id = ?";
                        $stmt = $con->prepare($query);
                        $stmt->bind_param("i", $u_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        $default_img = 'images/pix.png'; // Path to default image
                        if ($row = $result->fetch_assoc()) {
                            $p_img = $row['p_img'];
                            if (!empty($p_img)) {
                                echo "<img src='data:image/jpeg;base64," . base64_encode($p_img) . "' class='profile-image'>";
                            } else {
                                echo "<img src='images/non_icon.png' class='profile-image'>";
                            }
                        } else {
                            echo "<img src='images/non_icon.png' class='profile-image'>";
                        }
                        $stmt->close();
                echo "</div></a>";

            ?>

                    



                    <div class="name">
                        <h2>

                            <?php
                            
                                include("connection.php");

                                // Get u_id from photo table
                                $uid_stmt = $con->prepare("SELECT u_id FROM photo WHERE p_id = ?");
                                $uid_stmt->bind_param("s", $p_id);
                                $uid_stmt->execute();
                                $uid_stmt->bind_result($u_id);
                                $uid_stmt->fetch();
                                $uid_stmt->close();

                                // Get user_name from user table
                                $uname_stmt = $con->prepare("SELECT user_name FROM user WHERE u_id = ?");
                                $uname_stmt->bind_param("s", $u_id);
                                $uname_stmt->execute();
                                $uname_stmt->bind_result($user_name);
                                $uname_stmt->fetch();
                                $uname_stmt->close();

                                echo htmlspecialchars($user_name);
                            ?>

                        </h2>
                    </div>
                    
                </div>
                <div class="title">
                    <h4>About<h4>
                </div>
                <div class="dis">
                    <p>
                       <?php
                            include("connection.php");

                            // Get p_id from URL
                            $p_id = $_GET['p_id'];

                            // Prepare statement
                            $desc_stmt = $con->prepare("SELECT dis FROM photo WHERE p_id = ?");
                            if (!$desc_stmt) {
                                die("Prepare failed: " . $con->error);
                            }

                            $desc_stmt->bind_param("s", $p_id);
                            $desc_stmt->execute();
                            $desc_stmt->bind_result($description);
                            $desc_stmt->fetch();
                            $desc_stmt->close();

                            echo htmlspecialchars($description);
                        ?>
                    </p>
                </div>
                
            </div>

        </div>
    </div>

    
</body>
</html>