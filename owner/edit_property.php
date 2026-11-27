
<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$owner_id = (int)$_SESSION['user_id'];
$message = "";

// Get property ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid property ID.");
}

$id = (int)$_GET['id'];

// Get only this owner's property
$stmt = $conn->prepare(
    "SELECT * FROM properties WHERE id = ? AND owner_id = ?"
);
$stmt->bind_param("ii", $id, $owner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Property not found or access denied.");
}

$house = $result->fetch_assoc();
$stmt->close();

// Update property
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $house_name = trim($_POST['house_name']);
    $city = trim($_POST['city']);
    $location = trim($_POST['location']);
    $rent = (float)$_POST['rent'];
    $bedrooms = (int)$_POST['bedrooms'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    $image_name = $house['image'];

    if (
        $house_name == "" ||
        $city == "" ||
        $location == "" ||
        $rent <= 0 ||
        $bedrooms < 1 ||
        !in_array($status, ['Available', 'Rented'])
    ) {
        $message = "Please enter valid property details.";
    } else {

        // Optional new main image
        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {

                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                $extension = strtolower(
                    pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION)
                );

                if (
                    !in_array($extension, $allowed) ||
                    $_FILES['image']['size'] > 5 * 1024 * 1024
                ) {
                    $message = "Use JPG, PNG or WEBP image up to 5 MB.";
                } else {
                    $upload_dir = __DIR__ . '/../uploads/';

                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    $new_image = uniqid('house_', true) . '.' . $extension;

                    if (
                        move_uploaded_file(
                            $_FILES['image']['tmp_name'],
                            $upload_dir . $new_image
                        )
                    ) {
                        $image_name = $new_image;
                    } else {
                        $message = "Image upload failed.";
                    }
                }
            } else {
                $message = "Image upload error.";
            }
        }

        if ($message == "") {

            $update = $conn->prepare(
                "UPDATE properties
                 SET house_name = ?, city = ?, location = ?,
                     rent = ?, bedrooms = ?, description = ?,
                     status = ?, image = ?
                 WHERE id = ? AND owner_id = ?"
            );

            $update->bind_param(
                "sssdisssii",
                $house_name,
                $city,
                $location,
                $rent,
                $bedrooms,
                $description,
                $status,
                $image_name,
                $id,
                $owner_id
            );

            if ($update->execute()) {
                $update->close();
                header("Location: manage.php?updated=1");
                exit();
            } else {
                $message = "Unable to update property.";
            }

            $update->close();
        }
    }

    // Keep entered values in the form
    $house['house_name'] = $house_name;
    $house['city'] = $city;
    $house['location'] = $location;
    $house['rent'] = $rent;
    $house['bedrooms'] = $bedrooms;
    $house['description'] = $description;
    $house['status'] = $status;
    $house['image'] = $image_name;
}

include __DIR__ . '/../includes/header.php';
?>

<style>
.edit-container {
    max-width: 650px;
    margin: 35px auto;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    font-family: Arial, sans-serif;
}

.edit-container h2 {
    text-align: center;
    color: #5142c9;
}

.edit-container label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

.edit-container input,
.edit-container textarea,
.edit-container select {
    width: 100%;
    padding: 11px;
    margin-top: 7px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.edit-container button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #5142c9;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.message {
    color: #c62828;
    text-align: center;
}

.current-image {
    max-width: 180px;
    display: block;
    margin-top: 10px;
    border-radius: 8px;
}
</style>

<div class="edit-container">

    <h2>Edit Rental House</h2>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>House Name</label>
        <input type="text" name="house_name"
               value="<?php echo htmlspecialchars($house['house_name']); ?>"
               required>

        <label>City</label>
        <input type="text" name="city"
               value="<?php echo htmlspecialchars($house['city']); ?>"
               required>

        <label>Location</label>
        <input type="text" name="location"
               value="<?php echo htmlspecialchars($house['location']); ?>"
               required>

        <label>Monthly Rent</label>
        <input type="number" name="rent" min="1" step="0.01"
               value="<?php echo htmlspecialchars($house['rent']); ?>"
               required>

        <label>Bedrooms</label>
        <input type="number" name="bedrooms" min="1"
               value="<?php echo htmlspecialchars($house['bedrooms']); ?>"
               required>

        <label>Description</label>
        <textarea name="description" rows="4"><?php
            echo htmlspecialchars($house['description']);
        ?></textarea>

        <label>Property Status</label>
        <select name="status">
            <option value="Available"
                <?php if ($house['status'] == 'Available') echo 'selected'; ?>>
                Available
            </option>

            <option value="Rented"
                <?php if ($house['status'] == 'Rented') echo 'selected'; ?>>
                Rented
            </option>
        </select>

        <label>Current Main Image</label>

        <?php if (!empty($house['image'])) { ?>
            <img class="current-image"
                 src="../uploads/<?php echo rawurlencode($house['image']); ?>"
                 alt="Current house image">
        <?php } ?>

        <label>Upload New Main Image (Optional)</label>
        <input type="file" name="image"
               accept=".jpg,.jpeg,.png,.webp">

        <button type="submit">Update Property</button>

    </form>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
