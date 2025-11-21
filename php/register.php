<?php

$con = mysql_connect("localhost","root","");

if (!$con){
	die('Could not connect: ' . mysql_error());
	}


mysql_select_db("bloodd", $con);

$sql="insert into $_POST[donor] 
values ('$_POST[name]',
'$_POST[lname]',
'$_POST[pno]',
'$_POST[uid]',
'$_POST[pw]',
'$_POST[bt]',
'$_POST[age]',
'$_POST[mh]');";
 

if (!mysql_query($sql,$con)){
	die('Error: ' . mysql_error());
}

echo "<br><br><br><br>
<br><br><br><br><br><br><br><br><html><body bgcolor='silver'><hr><br><b><center>
<font color='black' face='courier new'><h1>User ID='$_POST[uid]'</h1><br><br><h1>Password='$_POST[pw]'</h1>
<h1></h1><br><br><h2><b>suucessfully register to Peradeniya Blood Bank </b></h2><br>
			<h1>Thank you '$_POST[name]' '$_POST[lname]' </h1>								
</center><hr>";

 
mysql_close($con);

?>


