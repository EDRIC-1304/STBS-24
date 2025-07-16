<?php
session_start();

$username = $_POST["un"];
$password = $_POST["pw"];    
$email = $_POST["em"]; 

$conn = mysqli_connect('localhost', 'root', '', 'try');
if (!$conn) {
    die("Error in connection: " . mysqli_connect_error());
}

$q1 = "SELECT firstName, lastName, password FROM user WHERE email = '$email'";
$result = mysqli_query($conn, $q1);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    if ($password== $row['password']) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['firstName'] = $row['firstName'];
        header("Location: home.html");
        exit;
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No user found with this email.";
}

mysqli_close($conn);
?>