
<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage.php");
    exit();
}

$owner_id = (int)$_SESSION['user_id'];
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid property ID.");
}

$stmt = $conn->prepare(
    "DELETE FROM properties WHERE id = ? AND owner_id = ?"
);

$stmt->bind_param("ii", $id, $owner_id);

if ($stmt->execute()) {
    header("Location: manage.php");
    exit();
}

echo "Unable to delete property. Please try again.";
?>
