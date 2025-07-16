<?php
header('Content-Type: application/json');

// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "stadiumbooking");

if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Failed to connect to database"]);
    exit();
}

// Get raw POST data
$data = file_get_contents("php://input");
$data = json_decode($data, true);

if (isset($data['bid'])) {
    $bookingId = "#".$data['bid'];

    // SQL query to delete the booking
    $query = "DELETE FROM booking WHERE book_id = '$bookingId'";

    $result = mysqli_query($conn, $query);
	
	$query = "DELETE FROM services WHERE book_id = '$bookingId'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        // Send a success response
        echo json_encode(["status" => "success", "message" => "Booking deleted successfully"]);
    } else {
        // Send a failure response if the query fails
        echo json_encode(["status" => "error", "message" => "Failed to delete booking"]);
    }
} else {
    // If 'bid' is not provided in the request
    echo json_encode(["status" => "error", "message" => "Invalid booking ID"]);
}

mysqli_close($conn);
?>
