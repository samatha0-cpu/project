
<?php

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: favorites.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$property_id = filter_input(INPUT_POST, 'property_id', FILTER_VALIDATE_INT);

if (!$property_id) {
    die("Invalid property ID.");
}

$stmt = $conn->prepare(
    "DELETE FROM favorites
     WHERE user_id = ? AND property_id = ?"
);

$stmt->bind_param("ii", $user_id, $property_id);

if ($stmt->execute()) {
    header("Location: favorites.php?removed=1");
    exit();
}

echo "Unable to remove favorite.";

?>
