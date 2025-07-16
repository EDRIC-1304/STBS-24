<?php
header('Content-Type: application/json');

// Access the parameters from the GET request
$bookingId = isset($_GET['price'])?"#".$_GET['bid']: null;
$price = $_GET['price'] ?? null;
$food = $_GET['food'] ?? null;

error_log("$bookingId, $price, $food");
// Check for missing parameters
if (!$bookingId || !$price || !$food) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing required parameters',
    ]);
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "stadiumbooking");
if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed',
    ]);
    exit;
}

$query = "INSERT INTO services (book_id, price, food) VALUES ('$bookingId', '$price', '$food')";
$result = mysqli_query($conn, $query);

if ($result) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Service data inserted successfully',
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data insertion failed',
        'error' => mysqli_error($conn),
    ]);
}

mysqli_close($conn);
?>
