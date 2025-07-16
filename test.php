<?php
	        echo "Connection failed";

 

    $conn = mysqli_connect("localhost", "root", "", "stadiumbooking");
    
    if($conn) {
        echo "<br>Connection is successful";
    } else {
        echo "Connection failed";
        exit();
    }
	
	$q1=insert into * from user values();
    $r1= mysqli_query($conn, $q1);
    
    if($r1){
        echo "<br>data inserted successfully";
		        header("Location: signin.html");

    }
    else{
        echo "data insertion failed";
    }

     $selectQuery = "SELECT * FROM user";
     $result = mysqli_query($conn, $selectQuery);
 
     if (mysqli_num_rows($result) > 0) {
         echo "<h3>User details:</h3>";
         echo "<table border='1'><tr><th>Username</th><th>Email</th><th>Gender</th><th>UserID</th><th>Password</th></tr>";
         while ($row = mysqli_fetch_assoc($result)) {
             echo "<tr><td>{$row['username']}</td><td>{$row['email']}</td><td>{$row['gender']}</td><td>{$row['uniqueID']}</td><td>{$row['password']}</td></tr>";
         }
         echo "</table>";
     } else {
         echo "No data found.";
     }
    
    
    mysqli_close($conn);

?>
