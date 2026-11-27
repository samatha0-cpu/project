
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Get available rental houses
$sql = "
    SELECT
        p.*,
        u.name AS owner_name,
        COALESCE(AVG(r.rating), 0) AS average_rating,
        COUNT(r.id) AS total_reviews
    FROM properties p
    JOIN users u ON p.owner_id = u.id
    LEFT JOIN property_reviews r ON p.id = r.property_id
    WHERE p.status = 'Available'
    GROUP BY p.id
    ORDER BY p.id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Error loading rental houses: " . $conn->error);
}

include __DIR__ . '/../includes/header.php';

?>

<style>

.houses-container {
    max-width: 1200px;
    margin: 35px auto;
    padding: 20px;
}

.page-title {
    text-align: center;
    color: #19395F;
    margin-bottom: 10px;
}

.page-description {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
}

.house-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.house-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.10);
    padding-bottom: 18px;
    transition: 0.3s;
}

.house-card:hover {
    transform: translateY(-5px);
}

.house-image {
    width: 100%;
    height: 210px;
    object-fit: cover;
}

.no-image {
    height: 210px;
    background: #e9eef4;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
}

.house-content {
    padding: 16px;
}

.house-content h3 {
    color: #19395F;
    margin-bottom: 12px;
}

.house-content p {
    margin: 8px 0;
    color: #555;
}

.rent {
    color: #087F70 !important;
    font-size: 20px;
    font-weight: bold;
}

.rating {
    color: #e6a400;
    font-size: 18px;
}

.compare-select {
    padding: 12px 16px;
    background: #f1f5f9;
    border-radius: 8px;
    margin-bottom: 12px;
    color: #19395F;
    font-weight: bold;
}

.compare-select input {
    margin-right: 7px;
    transform: scale(1.2);
}


.house-actions {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 0 10px;
    flex-wrap: wrap;
}

.house-btn {
    display: inline-block;
    width: auto;
    min-width: 105px;
    text-align: center;
    padding: 8px 10px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 11px;
    box-sizing: border-box;
}

.details-btn {
    background: #19395F;
}

.request-btn {
    background: #087F70;
}

.favorite-btn {
    background: #A92F59;
    width: auto;
}

.house-actions form {
    margin: 0;
}



.compare-main-btn {
    display: block;
    margin: 30px auto;
    padding: 13px 25px;
    background: #19395F;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}

.compare-main-btn:hover {
    background: #087F70;
}

.empty-message {
    text-align: center;
    background: #f1f5f9;
    padding: 35px;
    border-radius: 10px;
}

@media(max-width: 600px) {
    .houses-container {
        padding: 12px;
    }
}

</style>

<div class="houses-container">

    <h2 class="page-title">Available Rental Houses</h2>

    <p class="page-description">
        Find and compare your preferred rental houses.
    </p>

    <?php if ($result->num_rows > 0): ?>

        <div class="house-grid">

            <?php while ($house = $result->fetch_assoc()): ?>

                <?php
                    $image_name = basename($house['image'] ?? '');

                    $image_path = __DIR__ . '/../uploads/' . $image_name;

                    $is_owner = ((int)$house['owner_id'] === $user_id);

                    $average = (float)$house['average_rating'];
                    $rounded_rating = (int)round($average);
                ?>

                <div class="house-card">

                    <label class="compare-select">

                        <input
                            type="checkbox"
                            class="compare-checkbox"
                            value="<?php echo (int)$house['id']; ?>"
                        >

                        Select to Compare

                    </label>

                    <?php if (
                        !empty($image_name) &&
                        is_file($image_path)
                    ): ?>

                        <img
                            src="<?php echo BASE_URL . '/uploads/' . rawurlencode($image_name); ?>"
                            class="house-image"
                            alt="Rental House"
                        >

                    <?php else: ?>

                        <div class="no-image">
                            No Image Available
                        </div>

                    <?php endif; ?>

                    <div class="house-content">

                        <h3>
                            <?php echo htmlspecialchars($house['house_name']); ?>
                        </h3>

                        <p>
                            <strong>City:</strong>
                            <?php echo htmlspecialchars($house['city']); ?>
                        </p>

                        <p>
                            <strong>Location:</strong>
                            <?php echo htmlspecialchars($house['location']); ?>
                        </p>

                        <p class="rent">
                            ₹<?php echo number_format((float)$house['rent']); ?>
                            / Month
                        </p>

                        <p>
                            <strong>Bedrooms:</strong>
                            <?php echo (int)$house['bedrooms']; ?>
                        </p>

                        <p>
                            <strong>Owner:</strong>
                            <?php echo htmlspecialchars($house['owner_name']); ?>
                        </p>

                        <p>
                            <strong>Rating:</strong>

                            <span class="rating">
                                <?php
                                    echo str_repeat("★", $rounded_rating);
                                    echo str_repeat("☆", 5 - $rounded_rating);
                                ?>
                            </span>

                            (<?php echo number_format($average, 1); ?>/5)

                        </p>

                        <p>
                            <strong>Reviews:</strong>
                            <?php echo (int)$house['total_reviews']; ?>
                        </p>

                    </div>

                    <div class="house-actions">

                        <a
                            href="details.php?id=<?php echo (int)$house['id']; ?>"
                            class="house-btn details-btn"
                        >
                            View Details
                        </a>

                        <?php if (!$is_owner): ?>

                            <a
                                href="details.php?id=<?php echo (int)$house['id']; ?>"
                                class="house-btn request-btn"
                            >
                                Send Rental Request
                            </a>

                        <?php endif; ?>

                        <form
                            action="../user/add_favorite.php"
                            method="POST"
                        >

                            <input
                                type="hidden"
                                name="property_id"
                                value="<?php echo (int)$house['id']; ?>"
                            >

                            <button
                                type="submit"
                                class="house-btn favorite-btn"
                            >
                                Add to Favorites
                            </button>

                        </form>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

        <button
            type="button"
            class="compare-main-btn"
            onclick="compareSelectedHouses()"
        >
            Compare Selected Houses
        </button>

    <?php else: ?>

        <div class="empty-message">
            <h3>No Rental Houses Available</h3>
            <p>Please check again later.</p>
        </div>

    <?php endif; ?>

</div>

<script>

function compareSelectedHouses() {

    const selected = document.querySelectorAll(
        '.compare-checkbox:checked'
    );

    const ids = Array.from(selected).map(
        checkbox => checkbox.value
    );

    if (ids.length < 2) {
        alert("Please select at least 2 houses to compare.");
        return;
    }

    if (ids.length > 3) {
        alert("You can compare a maximum of 3 houses.");
        return;
    }

    window.location.href =
        "compare.php?ids=" + ids.join(",");

}

</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
