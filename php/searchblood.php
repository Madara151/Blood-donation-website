<?php 
$username = "root"; 
$password = ""; 
$database = "bloodd"; 
$mysqli = new mysqli("localhost", $username, $password, $database); 
$query = "SELECT * FROM givenblood where bt= '$_POST[type]' ";


echo "<html>
        <head>
        <link rel='stylesheet' href='sty.css'>
        </head>
        <body background='qq.png'>
            


            <br><br><center><table>
            <center><caption>Your orders</caption></center><br>
      <tr> 
      <thead>
          <th > Blood donor user ID</h1> </th> 
          <th > Blood Type</h1> </th> 
          <th > Blood Donation Details</h1> </th> 
          <th > Address</h1> </th> 
         
      </thead>    
      </tr>";

if ($result = $mysqli->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $id = $row["uid"];
        $password = $row["bt"];
        $name = $row["avai_datetime"];
        $dob = $row["address"];
      ;
        

       

        echo '
        
      
                  <td><h3>'.$id.'</h3></td> 
                  <td><h3>'.$password.'</h3></td>
                  <td><h3>'.$name.'</h3></td> 
                  <td><h3>'.$dob.'</h3></td>
               
                 
              </tr>

              <tr>
              <th colspan="4">END RESULT</th>
              </tr>
        
        <tr> 
        </table><br><br>



        <form action="request.php" method="post">

        <input type="text" name="uid" placeholder="Please enter correct ID" required><labe>User Id</lable><br>


        <div class="box">
        <select name="type">
            <option value="A">A-</option>
            <option value="A+">A+</option>
            <option value="AB-">AB-</option>
            <option value="AB+">AB+</option>
            <option value="B-">B-</option>
            <option value="B+">B+</option>
            <option value="O">O-</option>
            <option value="O+">O+</option>
            
            
         </select>
        <center><label>Select your Blood Group</label></center> <br><br>



        <input type="text" name="mh" placeholder="Medical history" required><label>Medical history</label><br>
        <br><br><br><br>
      
       

        <input type="submit" value="Request BLood">




</form>
              
              ';
    }
    $result->free();
} 
?>