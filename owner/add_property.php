
<?php
require_once __DIR__ . '/../config/db.php';

// Only logged-in users can add properties
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $house_name = trim($_POST['house_name']);
    $city = trim($_POST['city']);
    $location = trim($_POST['location']);
    $rent = $_POST['rent'];
    $bedrooms = $_POST['bedrooms'];
    $description = trim($_POST['description']);

    $uploaded_images = [];

    if (
        $house_name == "" ||
        $city == "" ||
        $location == "" ||
        $rent == "" ||
        $bedrooms == ""
    ) {
        $message = "Please fill all required fields.";

    } elseif (
        !is_numeric($rent) || $rent <= 0 ||
        filter_var($bedrooms, FILTER_VALIDATE_INT) === false ||
        $bedrooms < 1
    ) {
        $message = "Please enter valid rent and bedroom details.";

    } else {

        // Process multiple images
        if (isset($_FILES['property_images'])) {

            $files = $_FILES['property_images'];

            $allowed_types = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $upload_folder = __DIR__ . '/../uploads/';

            if (!is_dir($upload_folder)) {
                mkdir($upload_folder, 0755, true);
            }

            $total_images = count($files['name']);

            if ($total_images > 8) {
                $message = "You can upload a maximum of 8 images.";

            } else {

                for ($i = 0; $i < $total_images; $i++) {

                    if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }

                    if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                        $message = "One of the image uploads failed.";
                        break;
                    }

                    if ($files['size'][$i] > 5 * 1024 * 1024) {
                        $message = "Each image must be smaller than 5 MB.";
                        break;
                    }

                    $image_type = mime_content_type(
                        $files['tmp_name'][$i]
                    );

                    if (!isset($allowed_types[$image_type])) {
                        $message = "Only JPG, PNG and WEBP images are allowed.";
                        break;
                    }

                    $image_name = uniqid('house_', true) . '.' .
                                  $allowed_types[$image_type];

                    $uploaded_images[] = [
                        'tmp_name' => $files['tmp_name'][$i],
                        'image_name' => $image_name
                    ];
                }
            }
        }

        // Save property and images
        if ($message == "") {

            $owner_id = $_SESSION['user_id'];

            // First image becomes the main property image
            $main_image = "";

            if (count($uploaded_images) > 0) {
                $main_image = $uploaded_images[0]['image_name'];
            }

            $stmt = $conn->prepare(
                "INSERT INTO properties
                (owner_id, house_name, city, location, rent,
                 bedrooms, description, image)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isssdiss",
                $owner_id,
                $house_name,
                $city,
                $location,
                $rent,
                $bedrooms,
                $description,
                $main_image
            );

            if ($stmt->execute()) {

                $property_id = $conn->insert_id;
                $upload_success = true;
                $moved_files = [];

                // Save every image in uploads folder
                $image_stmt = $conn->prepare(
                    "INSERT INTO property_images
                    (property_id, image_name)
                    VALUES (?, ?)"
                );

                foreach ($uploaded_images as $image) {

                    $image_path = $upload_folder .
                                  $image['image_name'];

                    if (!move_uploaded_file(
                        $image['tmp_name'],
                        $image_path
                    )) {
                        $upload_success = false;
                        break;
                    }

                    $moved_files[] = $image_path;

                    $image_stmt->bind_param(
                        "is",
                        $property_id,
                        $image['image_name']
                    );

                    if (!$image_stmt->execute()) {
                        $upload_success = false;
                        break;
                    }
                }

                $image_stmt->close();

                if ($upload_success) {
                    $message = "Rental house added successfully!";

                } else {

                    // Remove uploaded files if saving fails
                    foreach ($moved_files as $file) {
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }

                    // Remove incomplete property record
                    $delete_stmt = $conn->prepare(
                        "DELETE FROM properties WHERE id = ?"
                    );

                    $delete_stmt->bind_param("i", $property_id);
                    $delete_stmt->execute();
                    $delete_stmt->close();

                    $message = "Unable to save property images. Please try again.";
                }

            } else {
                $message = "Database error: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
.add-house {
    max-width: 850px;
    margin: 40px auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.10);
    overflow: hidden;
    font-family: Arial, sans-serif;
}

.add-house h2 {
    background: #7061ed;
    color: white;
    text-align: center;
    padding: 18px;
    margin: 0;
}

.add-house form {
    padding: 30px;
}

.house-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.house-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.house-field label {
    font-weight: bold;
    color: #263653;
}

.house-field input,
.house-field textarea {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
    width: 100%;
}

.house-field textarea {
    resize: vertical;
    min-height: 45px;
}

.house-upload {
    margin-top: 25px;
    padding: 20px;
    background: #f7f6ff;
    border: 1px dashed #7061ed;
    border-radius: 7px;
}

.house-upload input {
    margin-top: 12px;
}

.house-button {
    display: block;
    margin: 25px 0 0 auto;
    padding: 13px 28px;
    background: #7061ed;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}

.house-message {
    text-align: center;
    color: green;
    padding: 10px;
}

@media(max-width: 600px) {
    .house-grid {
        grid-template-columns: 1fr;
    }

    .add-house form {
        padding: 20px;
    }
}
</style>

<div class="add-house">

    <h2>Add Rental House</h2>

    <?php if ($message != "") { ?>
        <p class="house-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="house-grid">

            <div class="house-field">
                <label>House Name</label>
                <input type="text" name="house_name"
                       placeholder="Enter house name" required>
            </div>

            <div class="house-field">
                <label>City</label>
                <input type="text" name="city"
                       placeholder="Enter city" required>
            </div>

            <div class="house-field">
                <label>Monthly Rent (₹)</label>
                <input type="number" name="rent"
                       min="1" step="0.01" required>
            </div>

            <div class="house-field">
                <label>Location / Area</label>
                <input type="text" name="location"
                       placeholder="Enter location" required>
            </div>

            <div class="house-field">
                <label>Number of Bedrooms</label>
                <input type="number" name="bedrooms"
                       min="1" required>
            </div>

            <div class="house-field">
                <label>Description</label>
                <textarea name="description"
                          placeholder="Describe the house"></textarea>
            </div>

        </div>

        <div class="house-upload">
            <label><b>Upload House Images (Maximum 8 images, 5 MB each)</b></label>

            <input type="file"
                   name="property_images[]"
                   accept=".jpg,.jpeg,.png,.webp"
                   multiple>
        </div>

        <button type="submit" class="house-button">
            Save Listing
        </button>

    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
