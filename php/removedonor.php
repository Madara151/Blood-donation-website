<?php 
$username = "root"; 
$password = ""; 
$database = "bloodd"; 
$mysqli = new mysqli("localhost", $username, $password, $database); 
$query = "SELECT * FROM blood_donorreg;  ";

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
          <th > F name</h1> </th> 
          <th > L name</h1> </th> 
          <th > Contact </h1> </th> 
          <th > user ID</h1> </th> 
          <th > Password</h1> </th>
          <th > Blood Type</h1> </th> 
          <th > Age</h1> </th>  
          <th > Medical History</h1> </th> 
      </thead>    
      </tr>";

if ($result = $mysqli->query($query) ) {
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
                  <td><h3>'.$payment.'</h3></td>  
                 
              </tr></table>

              <form action="remove1.php" method="post">

                        <td><input type="text" name="uid" placeholder="user id" required></td><br><br>
                      
              
                        <input type="submit" value="Remove">
              
                    </form>
              
              
                    ';
              
              
              
              
              
              
              
         
    }
}

    
    $result->free();

?>