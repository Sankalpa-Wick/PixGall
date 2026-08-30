<?php

$db_server="localhost";
$db_user="root";
$db_pass="1234QW";
$db_name="pixdb";

$con=mysqli_connect($db_server,$db_user,$db_pass,$db_name);

if(!$con){
    echo "connection failed";
}

$sql ="SELECT * FROM user WHERE ";

?>