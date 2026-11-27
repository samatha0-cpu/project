
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Get selected property IDs
$selected_ids = [];

if (isset($_GET['ids'])) {
    $selected_ids = array_unique(
        array_filter(
            array_map('intval', explode(',', $_GET['ids'])),
            function ($id) {
                return $id > 0;
            }
        )
    );
}

$selected_ids = array_slice($selected_ids, 0, 3);

$houses = [];

if (!empty($selected_ids)) {

    $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));
    $types = str_repeat('i', count($selected_ids));

    $sql = "
        SELECT
            properties.*,
            users.name AS owner_name,
            COALESCE(AVG(property_reviews.rating), 0) AS average_rating,
            COUNT(property_reviews.id) AS total_reviews
        FROM properties
        JOIN users ON properties.owner_id = users.id
        LEFT JOIN property_reviews
            ON properties.id = property_reviews.property_id
        WHERE properties.status = 'Available'
        AND properties.id IN ($placeholders)
        GROUP BY properties.id
        ORDER BY properties.id DESC
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param($types, ...$selected_ids);

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $houses[] = $row;
    }

    $stmt->close();
}

include __DIR__ . '/../includes/header.php';

?>

<style>

.compare-container {
    max-width: 1150px;
    margin: 40px auto;
    padding: 20px;
}

.compare-container h2 {
    text-align: center;
    color: #19395F;
    margin-bottom: 25px;
}

.compare-table-wrapper {
    overflow-x: auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.compare-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.compare-table th,
.compare-table td {
    padding: 16px;
    text-align: center;
    border: 1px solid #e5e9ef;
}

.compare-table th {
    background: #19395F;
    color: white;
}

.compare-table td:first-child {
    font-weight: bold;
    color: #19395F;
    background: #f3f6fa;
}

.compare-table img {
    width: 180px;
    height: 130px;
    object-fit: cover;
    border-radius: 8px;
}

.rating-stars {
    color: #f2a900;
    font-size: 20px;
}

.compare-button {
    display: inline-block;
    background: #087F70;
    color: white;
    padding: 11px 20px;
    border-radius: 7px;
    text-decoration: none;
    margin-top: 20px;
}

.empty-message {
    background: #f5f8fb;
    padding: 25px;
    text-align: center;
    border-radius: 10px;
}

@media(max-width: 700px) {
    .compare-container {
        padding: 10px;
    }
}

</style>

<div class="compare-container">

    <h2>Compare Rental Houses</h2>

    <?php if (empty($houses)): ?>

        <div class="empty-message">

            <h3>No Houses Selected</h3>

            <p>
                Please go to Rental Houses and select properties
                to compare.
            </p>

            <a href="view.php" class="compare-button">
                View Rental Houses
            </a>

        </div>

    <?php else: ?>

        <div class="compare-table-wrapper">

            <table class="compare-table">

                <tr>
                    <th>House Details</th>

                    <?php foreach ($houses as $house): ?>

                        <th>
                            <?php echo htmlspecialchars($house['house_name']); ?>
                        </th>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>House Image</td>

                    <?php foreach ($houses as $house): ?>

                        <td>

                            <?php if (!empty($house['image']) &&
                                is_file(__DIR__ . '/../uploads/' . basename($house['image']))): ?>

                                <img
                                    src="<?php echo BASE_URL . '/uploads/' . rawurlencode(basename($house['image'])); ?>"
                                    alt="House Image"
                                >

                            <?php else: ?>

                                No Image

                            <?php endif; ?>

                        </td>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>City</td>

                    <?php foreach ($houses as $house): ?>

                        <td>
                            <?php echo htmlspecialchars($house['city']); ?>
                        </td>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>Location</td>

                    <?php foreach ($houses as $house): ?>

                        <td>
                            <?php echo htmlspecialchars($house['location']); ?>
                        </td>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>Monthly Rent</td>

                    <?php foreach ($houses as $house): ?>

                        <td>
                            ₹<?php echo number_format((float)$house['rent']); ?>
                        </td>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>Bedrooms</td>

                    <?php foreach ($houses as $house): ?>

                        <td>
                            <?php echo (int)$house['bedrooms']; ?>
                        </td>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>Owner</td>

                    <?php foreach ($houses as $house): ?>

                        <td>
                            <?php echo htmlspecialchars($house['owner_name']); ?>
                        </td>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>Average Rating</td>

                    <?php foreach ($houses as $house): ?>

                        <td>

                            <span class="rating-stars">

                                <?php
                                $rating = (int)round((float)$house['average_rating']);

                                echo str_repeat("★", $rating);
                                echo str_repeat("☆", 5 - $rating);
                                ?>

                            </span>

                            <br>

                            <?php echo number_format((float)$house['average_rating'], 1); ?>
                            / 5

                            <br>

                            <?php echo (int)$house['total_reviews']; ?> Reviews

                        </td>

                    <?php endforeach; ?>

                </tr>

                <tr>
                    <td>View Details</td>

                    <?php foreach ($houses as $house): ?>

                        <td>

                            <a
                                href="details.php?id=<?php echo (int)$house['id']; ?>"
                                class="compare-button"
                            >
                                View Details
                            </a>

                        </td>

                    <?php endforeach; ?>

                </tr>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
