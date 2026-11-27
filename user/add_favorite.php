
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../properties/view.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$property_id = filter_input(INPUT_POST, 'property_id', FILTER_VALIDATE_INT);

if (!$property_id) {
    die("Invalid property ID.");
}

// Check whether property exists
$check = $conn->prepare(
    "SELECT id FROM properties WHERE id = ?"
);
$check->bind_param("i", $property_id);
$check->execute();

if ($check->get_result()->num_rows === 0) {
    die("Property not found.");
}

// Check whether already added
$checkFav = $conn->prepare(
    "SELECT id FROM favorites WHERE user_id = ? AND property_id = ?"
);
$checkFav->bind_param("ii", $user_id, $property_id);
$checkFav->execute();

if ($checkFav->get_result()->num_rows > 0) {
    header("Location: ../properties/view.php?favorite=exists");
    exit();
}

// Insert favorite
$stmt = $conn->prepare(
    "INSERT INTO favorites (user_id, property_id) VALUES (?, ?)"
);
$stmt->bind_param("ii", $user_id, $property_id);

if ($stmt->execute()) {
    header("Location: ../properties/view.php?favorite=added");
    exit();
}

die("Unable to add favorite. Please try again.");

?>
