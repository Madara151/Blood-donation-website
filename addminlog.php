<?php session_start(); if (isset($_POST['login'])) { 

// Connect to the database 
$mysqli = new mysqli("localhost", "root", "", "bloodd"); 

// Check for errors 
if ($mysqli->connect_error) { die("Connection failed: " . $mysqli->connect_error); } 

$query = "select * from addmin where uid = '$_POST[uid]' and pw = '$_POST[pw]' ";

$result = $mysqli->query($query);
if( $result->num_rows == 1){
    //login success $result->num_rows == 1
    header("location:control.html");
    exit();

}

else{
    header ("location:php/not.html");
    exit();

}



$mysqli->close();
}

?>


