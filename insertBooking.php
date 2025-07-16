<?php
// insertBooking.php
header('Content-Type: application/json');

// Capture raw POST data
$data = file_get_contents("php://input");
$data = json_decode($data, true);

if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid JSON input',
    ]);
    exit;
}

// Extract values from the decoded JSON
$seats = $data['seats'] ?? null;
$method = $data['method'] ?? null;
$username = $data['username'] ?? null;
$email = $data['email'] ?? null;
$phone = $data['phone'] ?? null;
$date = $data['match_date'] ?? null;
$details = $data['match_details'] ?? null;
$bid = $data['bid'] ?? null;

// Database connection
$conn = mysqli_connect("localhost", "root", "", "stadiumbooking");

if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed',
    ]);
    exit();
}

$query = "INSERT INTO booking VALUES('$method', '$seats', '$username', '$email', '$phone', '$date', '$details', '$bid')";

if (mysqli_query($conn, $query)) {
    $response = [
        'status' => 'success',
        'message' => 'Data inserted successfully',
        'received_data' => [
            'seats' => $seats,
            'method' => $method,
            'username' => $username,
            'email' => $email,
            'phone' => $phone,
            'match_date' => $date,
            'match_details' => $details,
        ],
    ];
} else {
    $response = [
        'status' => 'error',
        'message' => 'Data insertion failed',
        'error' => mysqli_error($conn),
    ];
}

// Send JSON response and close connection
echo json_encode($response);
mysqli_close($conn);
?>
