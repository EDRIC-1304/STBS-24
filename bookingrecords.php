<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-compatible" content="IE=edge">
	<title>User Records</title>
	<link rel="stylesheet" type="text/css" href="records.css">
</head>
<body class="bg-dark">
	<div class="container">
		<div class="row mat-5">
			<div class="col">
				<div class="card mt-5">
					<div class="card-header">
						<a href="records.html">&lt;&lt;BACK</a>
						<h2 class="display-6 text-center">BOOKING RECORDS</h2>
						<?php
							$conn = mysqli_connect("localhost", "root", "", "stadiumbooking");
							
							if(!$conn){
								echo "Failed to connect to database";
								exit();
							}
							$query = "SELECT COUNT(book_id) as ctr FROM booking";
							$result = mysqli_query($conn, $query);
							
							$row = mysqli_fetch_assoc($result);
							echo "<h3>Bookings: ".$row['ctr']."</h3>";
							
							mysqli_close($conn);
						?>
					</div>
					<div class="card-body">
						<table border=2>
							<tr>
								<th>BOOKING ID</th>
								<th>USERNAME</th>
								<th>EMAIL</th>
								<th>PHONE</th>
								<th>SEAT</th>
								<th>DATE</th>
								<th>MATCH</th>
								<th></th>
							</tr>
							<?php
								$conn = mysqli_connect("localhost", "root", "", "stadiumbooking");
								
								if(!$conn){
									echo "Failed to connect to database";
									exit();
								}
								$query = "SELECT * FROM booking";
								$result = mysqli_query($conn, $query);
								while($row = mysqli_fetch_assoc($result))
								{
									$safeBookingID = str_replace('#', '', $row['book_id']);
									echo "<tr>
											<td>".$row['book_id']."</td>
											<td>".$row['username']."</td>
											<td>".$row['email']."</td>
											<td>".$row['phone']."</td>
											<td>".$row['seat']."</td>
											<td>".$row['match_date']."</td>
											<td>".$row['match_details']."</td>
											<td><button onclick=\"deleteBooking('$safeBookingID')\">DELETE</button></td>
										</tr>";
								}
								mysqli_close($conn);
							?>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		function deleteBooking(book_id) {
			fetch("deleteBooking.php", {
				method: "POST",
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({ bid: book_id }) // Ensure book_id is passed properly
			})
			.then(response => response.json())
			.then(data => {
				if (data.status === 'success') {
					alert(`Booking ${book_id} deleted.`);
					location.reload(); // Reload the page to reflect changes
				} else {
					alert("Failed to delete");
				}
			})
			.catch(error => {
				console.error("Error:", error);
				alert("An error occurred while deleting the booking.");
			});
		}
	</script>
</body>
</html>
