<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIxGall</title>
    <link rel="stylesheet" type="text/css" href="profile.css">
    <link rel="icon" type="image/png" href="images/pix.png">
    <style>
        :root {
        --gray-color: rgb(244, 242, 242);
        --frame-color: rgba(224, 222, 222, 1);
        }
        .profile{
            background-color: var(--gray-color);
            
        }

        .left-tab{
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
    <!---------------------------left tab-------------------------------->
        <div class="left-tab">

            <div class="logo-box"><img src="images/pix.png" class="logo"></div>
            <br>

            <a href="home.php">
                <div class="butt">
                    <div class="icon-box">
                        <img src="images/home.png" class="icon">
                    </div>
                </div>
            </a>
            <a href="photoup.html">
                <div class="butt">
                    <div class="icon-box">
                        <img src="images/add.png" class="icon">
                    </div>
                </div>
            </a>

            <a href="logout.html">
                <div class="butt">
                    <div class="icon-box">
                        <img src="images/logout.png" class="icon">
                    </div>
                </div>
            </a>

        </div>
        <div class="under-left-tab"></div>

        <div class="top-wall">
    <!---------------------------top tab-------------------------------->
            <div class="top">
               
                <div class="back-box">
                    <a href="#" onclick="history.back(); return false;"><img src="images/back.png" class="back"></a>
                </div>


    <!----profile image------------------------------------------------>
                 <?php
                    session_start();
                        if (isset($_SESSION['u_id'])) {
                            $u_id = $_SESSION['u_id'];
                        } else {
                            header("Location: index.html");
                        }
                        
                        include("connection.php");

                        echo "<div class='profile'>";
                            $query = "SELECT p_img FROM profile WHERE u_id = ?";
                            $stmt = $con->prepare($query);
                            $stmt->bind_param("i", $u_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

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
                        echo "</div>";


                


                echo "<div class='edit-box'>";
                    echo "<a href='profile-update.html'><img src='images/edit.png' class='edit'></a>";
                echo "</div>";

           echo"</div>";

            echo"<div class='under-top'>";
                echo"<div class='name-box'>";

                    $query = "SELECT user_name FROM user WHERE u_id = ?";
                        $stmt = $con->prepare($query);
                        $stmt->bind_param("i", $u_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($row = $result->fetch_assoc()) {
                            $u_name = $row['user_name'];
                            echo"<h1>$u_name</h1>";
                        }
                        $stmt->close();

                echo"</div>";

                echo"<div class='bio-box'>";

                    $query = "SELECT bio FROM profile WHERE u_id = ?";
                        $stmt = $con->prepare($query);
                        $stmt->bind_param("i", $u_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($row = $result->fetch_assoc()) {
                            $bio = $row['bio'];
                            echo"<h4>$bio</h4>";
                        }
                        $stmt->close();
                    
                echo"</div>";
            echo"</div>";



            ?>
    <!---------------------------wall-------------------------------->
            <div class="wall">

                <?php
                    
                    if (isset($_SESSION['u_id'])) {
                        $u_id = $_SESSION['u_id'];
                    } else {
                        header("Location: index.html");
                    }
                    
                    include("connection.php");

                    // Only get photos for this user
                    $query = "SELECT p_id FROM photo WHERE u_id = ?";
                    $stmt = $con->prepare($query);
                    $stmt->bind_param("i", $u_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    $poses = ['s-pose', 'm-pose', 'l-pose'];
                    $i = 0;

                    while ($row = $result->fetch_assoc()) {
                        $p_id = $row['p_id'];
                        $pose_class = $poses[$i % 3];
                        echo "<div class='pose $pose_class' id='$p_id'>";
                        echo "<a href='user_photo.php?p_id=$p_id'><img src='show_image.php?p_id=$p_id' class='image'></a>";
                        echo "</div>";
                        $i++;
                    }
                    $stmt->close();
                ?>

            </div>

        </div>
    </div>
    
</body>
</html>