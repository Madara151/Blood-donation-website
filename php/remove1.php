<?php

$con = mysql_connect("localhost","root","");

if (!$con){
	die('Could not connect: ' . mysql_error());
	}


mysql_select_db("bloodd", $con);

 

$sql="delete from blood_donorreg where uid='$_POST[uid]'";

 

if (!mysql_query($sql,$con)){
	die('Error: ' . mysql_error());
}

echo "<br><br><br><br>
<br><br><br><br><br><br><br><br><html><body bgcolor='silver'><hr><br><b><center><font color='black' face='courier new'><h1>Username = '$_POST[username]'</h1><br><br><h2><b>suucessfully Remove Deliver Person  </b></h2></center><hr>";

 
mysql_close($con);

?>