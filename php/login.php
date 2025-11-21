<?php session_start(); if (isset($_POST['login'])) { 

// Connect to the database 
$mysqli = new mysqli("localhost", "root", "", "bloodd"); 

// Check for errors 
if ($mysqli->connect_error) { die("Connection failed: " . $mysqli->connect_error); } 

$query = "select * from $_POST[donor]  where uid = '$_POST[uid]' and pw = '$_POST[pw]' ";

$result = $mysqli->query($query);
if( $_POST[donor]=='blood_donorreg' and $result->num_rows == 1){
    //login success $result->num_rows == 1
    header("location:donor.html");
    exit();

}
elseif ( $_POST[donor]=='blood_recipient' and $result->num_rows == 1 ){
    header ("location: recipient.html");
    exit();
}
else{
    header ("location: not.html");
    exit();

}



$mysqli->close();
}

?>


