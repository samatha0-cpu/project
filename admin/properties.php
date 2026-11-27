
<?php
require_once __DIR__ . '/../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";

// Delete property
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {

    $id = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT);

    if ($id) {

        $stmt = $conn->prepare(
            "SELECT image FROM properties WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($property = $result->fetch_assoc()) {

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

            // Delete property
            $delete = $conn->prepare(
                "DELETE FROM properties WHERE id = ?"
            );

            $delete->bind_param("i", $id);

            if ($delete->execute()) {

                // Delete uploaded image files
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

                $error = "Unable to delete property.";
                $delete->close();
                $stmt->close();
            }

        } else {

            $error = "Property not found.";
            $stmt->close();
        }

    } else {

        $error = "Invalid property ID.";
    }
}

// Fetch all properties
$sql = "
    SELECT
        p.id,
        p.house_name,
        p.city,
        p.location,
        p.rent,
        p.bedrooms,
        p.status,
        u.name AS owner_name
    FROM properties p
    LEFT JOIN users u ON p.owner_id = u.id
    ORDER BY p.id DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Rental Properties</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;
    padding: 35px 25px;

    background: linear-gradient(
        135deg,
        #dceeff,
        #e9e5ff,
        #d9f5f0
    );
}

/* MAIN CONTAINER */

.main-container {
    max-width: 1400px;
    margin: auto;
}

/* PAGE HEADER */

.page-header {
    background: linear-gradient(
        120deg,
        #19395f,
        #087f91
    );

    color: white;
    padding: 28px;
    border-radius: 12px;
    margin-bottom: 25px;

    box-shadow: 0 5px 15px rgba(0,0,0,0.10);
}

.page-header h2 {
    font-size: 27px;
    margin-bottom: 8px;
}

.page-header p {
    font-size: 14px;
    color: #e2f3f8;
}

/* MESSAGES */

.success,
.error {
    text-align: center;
    font-weight: bold;
    padding: 13px;
    margin-bottom: 18px;
    border-radius: 7px;
}

.success {
    background: #e0f7e9;
    color: #18783b;
}

.error {
    background: #ffe7e7;
    color: #c62828;
}

/* TABLE CONTAINER */

.table-container {
    background: white;
    padding: 20px;
    border-radius: 12px;

    box-shadow: 0 5px 20px rgba(0,0,0,0.08);

    overflow-x: auto;
}

/* TABLE */

table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
    background: white;
}

th {
    background: linear-gradient(
        90deg,
        #19395f,
        #087f91
    );

    color: white;
    padding: 16px 12px;
    font-size: 14px;
    white-space: nowrap;
}

td {
    padding: 14px 12px;
    text-align: center;
    color: #34465a;
    font-size: 13px;
    border-bottom: 1px solid #e5edf5;
}

tbody tr:nth-child(even) {
    background: #f1f7fc;
}

tbody tr:hover {
    background: #dff2f7;
}

/* STATUS */

.status {
    font-weight: bold;
}

.available {
    color: #16834b;
}

.rented {
    color: #d17a16;
}

/* EDIT BUTTON */

.edit-btn {
    display: inline-block;
    background: #1976d2;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.edit-btn:hover {
    background: #0d47a1;
}

/* DELETE BUTTON */

.delete-btn {
    background: #d93025;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.delete-btn:hover {
    background: #a82018;
}

form {
    margin: 0;
}

/* BACK BUTTON */

.back-btn {
    display: inline-block;
    margin-top: 22px;
    padding: 12px 22px;

    background: #19395f;
    color: white;

    text-decoration: none;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
    transition: 0.3s;
}

.back-btn:hover {
    background: #087f91;
}

/* EMPTY MESSAGE */

.empty-message {
    padding: 25px;
    text-align: center;
    color: #718096;
}

/* RESPONSIVE */

@media(max-width: 600px) {

    body {
        padding: 18px 10px;
    }

    .page-header {
        padding: 22px;
    }

    .page-header h2 {
        font-size: 22px;
    }

    .table-container {
        padding: 10px;
    }
}

</style>

</head>

<body>

<div class="main-container">

    <!-- PAGE HEADER -->

    <div class="page-header">

        <h2>Manage Rental Properties</h2>

        <p>
            View, edit and manage all rental properties
            registered on City Rental House Finder.
        </p>

    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if (isset($_GET['deleted'])) { ?>

        <p class="success">
            Property deleted successfully!
        </p>

    <?php } ?>


    <?php if (isset($_GET['updated'])) { ?>

        <p class="success">
            Property updated successfully!
        </p>

    <?php } ?>


    <!-- ERROR MESSAGE -->

    <?php if (!empty($error)) { ?>

        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>


    <!-- PROPERTY TABLE -->

    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>House Name</th>
                    <th>City</th>
                    <th>Location</th>
                    <th>Rent</th>
                    <th>Bedrooms</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>

            </thead>

            <tbody>

                <?php if ($result && $result->num_rows > 0) { ?>

                    <?php while ($property = $result->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($property['id']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($property['house_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($property['city']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($property['location']); ?>
                            </td>

                            <td>
                                ₹<?php echo number_format((float)$property['rent'], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($property['bedrooms']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($property['owner_name'] ?? 'Unknown'); ?>
                            </td>

                            <td class="status <?php echo $property['status'] === 'Available' ? 'available' : 'rented'; ?>">
                                <?php echo htmlspecialchars($property['status']); ?>
                            </td>

                            <!-- EDIT -->

                            <td>

                                <a
                                    href="edit_property.php?id=<?php echo (int)$property['id']; ?>"
                                    class="edit-btn"
                                >
                                    Edit
                                </a>

                            </td>

                            <!-- DELETE -->

                            <td>

                                <form
                                    method="POST"
                                    action="properties.php"
                                    onsubmit="return confirm('Are you sure you want to delete this property?');"
                                >

                                    <input
                                        type="hidden"
                                        name="delete_id"
                                        value="<?php echo (int)$property['id']; ?>"
                                    >

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="10" class="empty-message">
                            No rental properties found.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>


    <!-- BACK BUTTON -->

    <a href="dashboard.php" class="back-btn">
        Back to Dashboard
    </a>

</div>

</body>

</html>
