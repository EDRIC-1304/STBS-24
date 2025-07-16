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
	<h2 class="display-6 text center">SERVICES RECORDS</h2>
	</div>
	<div class="card-body">
	<table border=2>
	<tr>
		<th>BOOKING ID</th>
		<th>FOOD</th>
		<th>PRICE</th>
	</tr>
	<?php
		$conn = mysqli_connect("localhost", "root", "", "stadiumbooking");
		
		if(!$conn){
			echo "Failed to connect to database";
			exit();
		}
		$query = "SELECT * FROM services";
		$result = mysqli_query($conn, $query);
		while($row=mysqli_fetch_assoc($result))
		{
			echo "<tr>
					<td>".$row['book_id']."</td>
					<td>".$row['food']."</td>
					<td>".$row['price']."</td>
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