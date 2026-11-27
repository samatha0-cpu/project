
<?php
require_once __DIR__ . '/../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Allow deletion only through POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: properties.php");
    exit();
}

if (!isset($_POST['id']) || !filter_var($_POST['id'], FILTER_VALIDATE_INT)) {
    header("Location: properties.php");
    exit();
}

$id = (int) $_POST['id'];

// Get property image
$stmt = $conn->prepare(
    "SELECT image FROM properties WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $property = $result->fetch_assoc();
    $images = [];

    if (!empty($property['image'])) {
        $images[] = $property['image'];
    }

    // Get gallery images
    $gallery = $conn->prepare(
        "SELECT image_name FROM property_images WHERE property_id = ?"
    );
    $gallery->bind_param("i", $id);
    $gallery->execute();
    $galleryResult = $gallery->get_result();

    while ($row = $galleryResult->fetch_assoc()) {
        $images[] = $row['image_name'];
    }

    $gallery->close();

    // Delete property from database
    $delete = $conn->prepare(
        "DELETE FROM properties WHERE id = ?"
    );
    $delete->bind_param("i", $id);

    if ($delete->execute()) {

        // Delete associated uploaded image files
        foreach ($images as $image) {
            $filename = basename($image);
            $path = __DIR__ . '/../uploads/' . $filename;

            if (is_file($path)) {
                unlink($path);
            }
        }

        $delete->close();
        $stmt->close();

        header("Location: properties.php?deleted=1");
        exit();

    } else {
        $delete->close();
        $stmt->close();
        die("Unable to delete property.");
    }

} else {
    $stmt->close();
    header("Location: properties.php");
    exit();
}
?>
