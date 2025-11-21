<?php

$con = mysql_connect("localhost","root","");

if (!$con){
	die('Could not connect: ' . mysql_error());
	}


mysql_select_db("bloodd", $con);

$sql="INSERT INTO `givenblood` 
values ('$_POST[uid]',
'$_POST[type]',
'$_POST[det]',
'$_POST[add]'
);";
 

if (!mysql_query($sql,$con)){
	die('Error: ' . mysql_error());
}

echo "<br><br><br><br>
<br><br><br><br><br><br><br><br><html><body bgcolor='silver'><hr><br><b><center>
<font color='black' face='courier new'><h1>User ID='$_POST[uid]'</h1><br><br><h1></h1>
<h1></h1><br><br><h2><b>suucessfully given the blood donate details to Peradeniya Blood Bank </b></h2><br>
			<h1>Thank you</h1>								
</center><hr>";


 
mysql_close($con);

?>


