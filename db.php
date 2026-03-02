<?php
$host = "localhost";
$username= "test_db";
$password = "test_123@";
$dbname = "test_user";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error){
    die('Connection Failed'. $conn->connect_error);
}

else{
    // print "Connection Successful";
}

?>