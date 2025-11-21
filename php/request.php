<?php

$con = mysql_connect("localhost","root","");

if (!$con){
	die('Could not connect: ' . mysql_error());
	}


mysql_select_db("bloodd", $con);

$sql="INSERT INTO `request`(`uid`, `bt`, `mh`)  
values ('$_POST[uid]',
'$_POST[type]',
'$_POST[mh]')

;";
 

if (!mysql_query($sql,$con)){
	die('Error: ' . mysql_error());
}

echo "<br><br><br><br>
<br><br><br><br><br><br><br><br><html><body background='qq.png'><hr><br><b><center>
<font color='black' face='courier new'><h1>User ID='$_POST[uid]'</h1><br><br><h1></h1>
<h1></h1><br><br><h2><b>suucessfully Request  </b></h2><br>
			<h1>Your medical History '$_POST[mh]' Your blood type '$_POST[type]' </h1>								
</center><hr>";

 
mysql_close($con);

?>


