
<?php

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT 
        properties.*,
        favorites.created_at AS favorite_date
    FROM favorites
    INNER JOIN properties
        ON favorites.property_id = properties.id
    WHERE favorites.user_id = ?
    ORDER BY favorites.created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

include __DIR__ . '/../includes/header.php';

?>

<style>
.favorites-container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.favorites-container h2 {
    text-align: center;
    color: #19395f;
    margin-bottom: 30px;
}

.favorite-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.favorite-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.10);
}

.favorite-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 8px;
}

.favorite-card h3 {
    color: #19395f;
}

.favorite-card p {
    color: #444;
    margin: 9px 0;
}

.favorite-card a,
.favorite-card button,
.back-button {
    display: inline-block;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    cursor: pointer;
    font-weight: bold;
    margin-top: 10px;
}

.details-button {
    background: #7061ed;
}

.remove-button {
    background: #dc3545;
}

.back-button {
    background: #19395f;
    margin-top: 25px;
}

.no-favorites {
    text-align: center;
    background: white;
    padding: 25px;
    border-radius: 10px;
}

@media(max-width: 650px) {
    .favorite-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="favorites-container">

    <h2>My Favorite Rental Houses ❤️</h2>

    <?php if ($result->num_rows > 0) { ?>

        <div class="favorite-grid">

            <?php while ($house = $result->fetch_assoc()) { ?>

                <div class="favorite-card">

                    <?php if (!empty($house['image'])) { ?>

                        <img
                            src="../uploads/<?php echo htmlspecialchars($house['image']); ?>"
                            alt="Rental House"
                        >

                    <?php } else { ?>

                        <p>No Image Available</p>

                    <?php } ?>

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

                    <p>
                        <strong>Rent:</strong>
                        ₹<?php echo htmlspecialchars($house['rent']); ?>
                    </p>

                    <p>
                        <strong>Bedrooms:</strong>
                        <?php echo htmlspecialchars($house['bedrooms']); ?>
                    </p>

                    <a
                        href="../properties/details.php?id=<?php echo (int)$house['id']; ?>"
                        class="details-button"
                    >
                        View Details
                    </a>

                    <form
                        action="remove_favorite.php"
                        method="POST"
                        style="display:inline;"
                        onsubmit="return confirm('Remove this house from Favorites?');"
                    >

                        <input
                            type="hidden"
                            name="property_id"
                            value="<?php echo (int)$house['id']; ?>"
                        >

                        <button type="submit" class="remove-button">
                            Remove ❤️
                        </button>

                    </form>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="no-favorites">
            <h3>No Favorite Houses Yet!</h3>
            <p>Browse rental houses and save your favourites.</p>
        </div>

    <?php } ?>

    <a href="dashboard.php" class="back-button">
        Back to Dashboard
    </a>

</div>

<?php
$stmt->close();
include __DIR__ . '/../includes/footer.php';
?>
