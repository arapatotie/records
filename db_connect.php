<?php
$servername = "sql206.infinityfree.com";  
$username = "if0_40319412";               
$password = "Grcara01234";                
$database = "if0_40319412_student_actdb";           

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

