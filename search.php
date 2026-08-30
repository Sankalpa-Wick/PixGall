<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIxGall</title>
    <link rel="stylesheet" type="text/css" href="home.css">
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

        </div>
        <div class="under-left-tab"></div>

        <div class="top-wall">
    <!---------------------------top tab-------------------------------->
            <div class="top">

                <div class="search-box"><!-----search box------->
                    <form action="search.php" method="post" id="myForm">
                        <input type="text" placeholder="Search" class="search" id="myInput" name="search">
                    </form>
                </div>

                <script>
                    document.getElementById("myForm").addEventListener("submit", function(event) {
                        event.preventDefault(); // prevent actual form submission
                        const query = document.getElementById("myInput").value.trim();
                        if (query !== "") {
                        const url = "search.php?query=" + encodeURIComponent(query);
                        window.open(url, "_self");
                        }
                    });
                </script>

                    <!-----profile icon ------->

                <?php
                    session_start();
                        if (isset($_SESSION['u_id'])) {
                            $u_id = $_SESSION['u_id'];
                        } else {
                            header("Location: index.html");
                        }
                        
                        include("connection.php");

                echo "<a href='profile.php'><div class='profile'>";
                        $query = "SELECT p_img FROM profile WHERE u_id = ?";
                        $stmt = $con->prepare($query);
                        $stmt->bind_param("i", $u_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($row = $result->fetch_assoc()) {
                            $p_img = $row['p_img'];
                            echo "<img src='data:image/jpeg;base64," . base64_encode($p_img) . "' class='profile-image'>";
                           
                        } 
                        $stmt->close();
                echo "</div></a>";
                ?>
                

            </div>
            <div class="under-top"></div>
    <!---------------------------wall-------------------------------->
            <div class="wall">

               
                <?php
                    include("connection.php");

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $search_query = $_POST['search'];
                        // Perform search in the database
                        $query = "SELECT p_id FROM photo WHERE dis LIKE ? OR title LIKE ? OR tag LIKE ?";
                        $stmt = $con->prepare($query);
                        $search_param = "%" . $search_query . "%";
                        $stmt->bind_param("sss", $search_param, $search_param, $search_param);
                        $stmt->execute();
                        $result = $stmt->get_result();
                    } else {
                        // Get all images from the table
                        $query = "SELECT p_id FROM photo";
                        $result = mysqli_query($con, $query);
                    }

                    $poses = ['s-pose', 'm-pose', 'l-pose'];
                    $i = 0;
                                    
                    while ($row = mysqli_fetch_assoc($result)) {
                        $p_id = $row['p_id'];
                        $pose_class = $poses[$i % 3];
                        echo "<div class='pose $pose_class' id='$p_id'>";
                        // Pass p_id as a query parameter in the link
                        echo "<a href='photo.php?p_id=$p_id'><img src='show_image.php?p_id=$p_id' class='image'></a>";
                        echo "</div>";
                        $i++;
                    }
                ?>

            </div>

        </div>
    </div>
    
</body>
</html>