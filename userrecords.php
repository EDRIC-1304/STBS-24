<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-compatible" content="IE=edge">
	<link rel="stylesheet" type="text/css" href="records.css">
	<title>user records</title>
</head>
<body class="bg-dark">
	<div class="container">
	<div class="row mat-5">
	<div class="col">
	<div class="card mt-5">
	<div class="card-header">
	<a href="records.html">&lt;&lt;BACK</a>
	<h2 class="display-6 text center">USER RECORDS</h2>
	</div>
	<div class="card-body">
	<table border=2>
	<tr>
		<td>USERNAME</td>
		<td>EMAIL</td>
		<td>PASSWORD</td>
		<td>GENDER</td>
		<td>USERID</td>
		<td>FIRSTNAME</td>
		<td>LASTNAME</td>
	</tr>
	<?php
		$conn = mysqli_connect("localhost", "root", "", "stadiumbooking");
		
		if(!$conn){
			echo "Failed to connect to database";
			exit();
		}
		$query = "SELECT * FROM user";
		$result = mysqli_query($conn, $query);
		while($row=mysqli_fetch_assoc($result))
		{
			echo "<tr>
					<td>".$row['username']."</td>
					<td>".$row['email']."</td>
					<td>".$row['password']."</td>
					<td>".$row['gender']."</td>
					<td>".$row['userid']."</td>
					<td>".$row['firstName']."</td>
					<td>".$row['lastName']."</td>
				</tr>";
		}
	?>
	</table>
	</div>
	</div>
	</div>
	</div>
</body>
</html>