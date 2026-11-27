
<?php
require_once __DIR__ . '/../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Validate property ID
if (!isset($_GET['id']) ||
    !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid property ID.");
}

$id = (int) $_GET['id'];
$message = "";

// Update property details
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $house_name = trim($_POST['house_name']);
    $city = trim($_POST['city']);
    $location = trim($_POST['location']);
    $rent = (float) $_POST['rent'];
    $bedrooms = (int) $_POST['bedrooms'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    if (
        $house_name === "" ||
        $city === "" ||
        $location === "" ||
        $rent < 0 ||
        $bedrooms < 0 ||
        !in_array($status, ['Available', 'Rented'], true)
    ) {
        $message = "Please enter valid property details.";
    } else {

        $stmt = $conn->prepare(
            "UPDATE properties
             SET house_name = ?, city = ?, location = ?,
                 rent = ?, bedrooms = ?, description = ?, status = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssdissi",
            $house_name,
            $city,
            $location,
            $rent,
            $bedrooms,
            $description,
            $status,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: properties.php?updated=1");
            exit();
        } else {
            $message = "Unable to update property.";
            $stmt->close();
        }
    }
}

// Get existing property details
$stmt = $conn->prepare(
    "SELECT * FROM properties WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$property = $result->fetch_assoc();
$stmt->close();

if (!$property) {
    die("Property not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Rental Property</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }

        .container {
            width: 450px;
            max-width: 100%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-sizing: border-box;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #222;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            color: red;
            text-align: center;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Rental Property</h2>

    <?php if ($message !== "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>House Name</label>
        <input type="text" name="house_name"
               value="<?php echo htmlspecialchars($property['house_name']); ?>"
               required>

        <label>City</label>
        <input type="text" name="city"
               value="<?php echo htmlspecialchars($property['city']); ?>"
               required>

        <label>Location</label>
        <input type="text" name="location"
               value="<?php echo htmlspecialchars($property['location']); ?>"
               required>

        <label>Monthly Rent</label>
        <input type="number" name="rent" min="0" step="0.01"
               value="<?php echo htmlspecialchars($property['rent']); ?>"
               required>

        <label>Bedrooms</label>
        <input type="number" name="bedrooms" min="0"
               value="<?php echo htmlspecialchars($property['bedrooms']); ?>"
               required>

        <label>Description</label>
        <textarea name="description" rows="4"><?php
            echo htmlspecialchars($property['description']);
        ?></textarea>

        <label>Property Status</label>
        <select name="status" required>
            <option value="Available"
                <?php if ($property['status'] === 'Available') echo 'selected'; ?>>
                Available
            </option>

            <option value="Rented"
                <?php if ($property['status'] === 'Rented') echo 'selected'; ?>>
                Rented
            </option>
        </select>

        <button type="submit">Update Property</button>

    </form>

    <a class="back" href="properties.php">Back to Properties</a>

</div>

</body>
</html>
