
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

// Validate property ID
if (!isset($_POST['property_id']) ||
    !filter_var($_POST['property_id'], FILTER_VALIDATE_INT)) {
    die("Invalid property ID.");
}

$property_id = (int)$_POST['property_id'];
$user_id = (int)$_SESSION['user_id'];

$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$review = trim($_POST['review'] ?? '');

// Validate rating
if ($rating < 1 || $rating > 5) {
    die("Please select a rating between 1 and 5.");
}

// Validate review
if (empty($review)) {
    die("Please write your review.");
}

if (strlen($review) > 1000) {
    die("Review must not exceed 1000 characters.");
}

// Check property and owner
$stmt = $conn->prepare(
    "SELECT owner_id FROM properties
     WHERE id = ? AND status = 'Available'"
);

$stmt->bind_param("i", $property_id);
$stmt->execute();

$result = $stmt->get_result();
$property = $result->fetch_assoc();
$stmt->close();

if (!$property) {
    die("Property not found or unavailable.");
}

// Prevent owner from reviewing their own property
if ((int)$property['owner_id'] === $user_id) {
    die("You cannot review your own property.");
}

// Insert a new review or update the user's existing review
$insert = $conn->prepare(
    "INSERT INTO property_reviews
     (property_id, user_id, rating, review)
     VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
     rating = VALUES(rating),
     review = VALUES(review),
     created_at = CURRENT_TIMESTAMP"
);

$insert->bind_param(
    "iiis",
    $property_id,
    $user_id,
    $rating,
    $review
);

if ($insert->execute()) {

    $insert->close();

    header("Location: details.php?id=" . $property_id . "&review=success");
    exit();

} else {

    $insert->close();
    die("Unable to submit review. Please try again.");

}

?>
