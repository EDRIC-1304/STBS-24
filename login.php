<?php

    $username = $_POST["username"];    
    $password = $_POST["password"];    
    $email = $_POST["email"]; 
    $conn = mysqli_connect("localhost", "root", "", "LOGIN");
    
    if($conn) {
        echo "<br>Connection is successful";
    } else {
        echo "Connection failed";
        exit();
    }
    
    $q1= "INSERT INTO signin(username, email, password) values ('$username', '$email', '$password')";
    $r1= mysqli_query($conn, $q1);
    
    if($r1){
        echo "<br>data inserted successfully";
    }
    else{
        echo "data insertion failed";
    }

     $selectQuery = "SELECT * FROM signin";
     $result = mysqli_query($conn, $selectQuery);
 
     if (mysqli_num_rows($result) > 0) {
         echo "<h3>details of user:</h3>";
         echo "<table border='1'><tr><th>Username</th><th>Email</th><th>Password</th></tr>";
         while ($row = mysqli_fetch_assoc($result)) {
             echo "<tr><td>{$row['username']}</td><td>{$row['email']}</td><td>{$row['password']}</td></tr>";
         }
         echo "</table>";
     } else {
         echo "No data found.";
     }
    
    
    mysqli_close($conn);

?>
