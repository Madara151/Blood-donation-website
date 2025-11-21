<?php 
$username = "root"; 
$password = ""; 
$database = "bloodd"; 
$mysqli = new mysqli("localhost", $username, $password, $database); 
$query = "UPDATE $_POST[donor] set fname = '$_POST[fname]' ,lname = '$_POST[lname]' , pno = '$_POST[pno]' ,pw = '$_POST[pw]'  , bt = '$_POST[bt]' , age = '$_POST[age]',mh = '$_POST[mh]'  WHERE UID = '$_POST[uid]'";
$result = $mysqli->query($query);

 



 if ($result = $mysqli->query($query) ){
	



echo "<br><br><br><br>
<br><br><br><br><br><br><br><br><html><body bgcolor='silver'><link rel='stylesheet' href='sty.css'>
<hr><br><b><center>
<h1></h1><br><br><h2><b>suucessfully update <u>$_POST[fname]</u> User ID = is $_POST[uid]   </b></h2></center><hr>

<br><br><hr><br>
<center><font color='black' face='courier new'><h1>Pleace check Your update done or not<br><br>
<a href='Donor.html'><input type='submit' value='check update successful or not'></input></a><br></center>
";


}
else{
    header ("location: not.html");
    exit();
}


?>


