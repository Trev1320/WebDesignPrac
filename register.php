<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = ""; // Default XAMPP password
$dbname = "portfolio_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$age = $_POST['age'];
$gender = $_POST['gender'];

// Validate data (server-side validation)
$errors = [];

if (empty($firstName) || !preg_match("/^[a-zA-Z]+$/", $firstName)) {
    $errors[] = "Invalid first name";
}

if (empty($lastName) || !preg_match("/^[a-zA-Z]+$/", $lastName)) {
    $errors[] = "Invalid last name";
}

if (empty($age) || $age < 1 || $age > 120) {
    $errors[] = "Invalid age";
}

if (empty($gender) || !in_array($gender, ['Male', 'Female'])) {
    $errors[] = "Invalid gender";
}

// If there are errors, return error response
if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO users (firstname, lastname, age, gender) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $firstName, $lastName, $age, $gender);

// Execute the statement
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User registered successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

// Close connections
$stmt->close();
$conn->close();
?>