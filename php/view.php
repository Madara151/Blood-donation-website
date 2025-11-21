<?php 
$username = "root"; 
$password = ""; 
$database = "bloodd"; 
$mysqli = new mysqli("localhost", $username, $password, $database); 
$query = "SELECT * FROM $_POST[type] where   uid = '$_POST[uid]' and pw = '$_POST[pw]' ";

$result = $mysqli->query($query);

 echo "<html>
        <head>
        <link rel='stylesheet' href='sty.css'>
        </head>
        <body background='qq.png'>
            


            <br><br><center><table   > 
            <center><caption>Your Details</caption></center><br>
      <tr> 
      <thead>
          <th > first name</h1> </th> 
          <th > last name</h1> </th> 
          <th > phone number </h1> </th> 
          <th > user ID</h1> </th> 
          <th > Password</h1> </th>
          <th > Blood Type</h1> </th> 
          <th > Age</h1> </th>  
          <th > Medical History</h1> </th> 
      </thead>    
      </tr>";

if ($result = $mysqli->query($query) and $result->num_rows == 1) {
    while ($row = $result->fetch_assoc()) {
        $id = $row["fname"];
        $password = $row["lname"];
        $name = $row["pno"];
        $dob = $row["uid"];
        $email = $row["pw"];
        $emai = $row["bt"];
        $date = $row["age"];
        $payment = $row["mh"];
        

       

        echo '<tr> 
                  <td><h3>'.$id.'</h3></td> 
                  <td><h3>'.$password.'</h3></td>
                  <td><h3>'.$name.'</h3></td> 
                  <td><h3>'.$dob.'</h3></td>
                  <td><h3>'.$email.'</h3></td> 
                  <td><h3>'.$emai.'</h3></td> 
                  <td><h3>'.$date.'</h3></td>  
                  <td ><h3>'.$payment.'</h3></td>  
                 
              </tr></table>

              <tr><form action="update.php" method="post">

                        <td><input type="text" name="fname" placeholder="current or new name" required></td>
                        <td><input type="text" name="lname" placeholder="current or new name" required></td>
                        <td><input type="text" name="pno" placeholder="current or new phone number" required></td>
                        <td><input type="text" name="pw" placeholder="current or new password" required></td>
                        
                        <td><input type="text" name="bt" placeholder="current or new Blood Type" required></td>
                        <td><input type="text" name="age" placeholder="current or new Age" required></td>
                        <td><input type="text" name="mh" placeholder="current or new Medical History" required></td><hr>
                        <br><br>
                        <v><td><input type="text" name="uid" placeholder="User ID" required></td></v>
                        <div class="box">
                        <select name="donor" >
                            <option value="blood_donorreg">Blood Donor</option>
                            <option value="blood_recipient">Blood Recipient</option>
            
                        </select><br><br>
                    </div>
              
                        <input type="submit" value="update">
              
              
              
              
              </form>
                    
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              <br><br><br><br>
              
              <a href="donor.html"><input type="submit" value="back"></a>'
              
              
              
              ;
    }
}
    else{
        header ("location: not.html");
        exit();
    }
    
    $result->free();

?>