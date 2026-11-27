
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$sql = "
    SELECT
        bookings.id AS booking_id,
        bookings.booking_status,
        bookings.booking_date,
        properties.house_name,
        properties.city,
        properties.location,
        properties.rent,
        properties.image
    FROM bookings
    JOIN properties
        ON bookings.property_id = properties.id
    WHERE bookings.user_id = ?
    ORDER BY bookings.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

include __DIR__ . '/../includes/header.php';

?>

<style>

.bookings-container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

.bookings-container h2 {
    text-align: center;
    color: #19395F;
    margin-bottom: 25px;
}

.booking-card {
    display: flex;
    gap: 20px;
    background: white;
    padding: 18px;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.booking-card img {
    width: 200px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
}

.booking-info {
    flex: 1;
}

.booking-info h3 {
    color: #19395F;
}

.booking-info p {
    margin: 8px 0;
}

.booking-status {
    color: #087F70;
    font-weight: bold;
}

.empty-bookings {
    text-align: center;
    padding: 30px;
    background: #f1f5f9;
    border-radius: 10px;
}

@media(max-width: 600px) {
    .booking-card {
        flex-direction: column;
    }

    .booking-card img {
        width: 100%;
    }
}

</style>

<div class="bookings-container">

    <h2>My Bookings</h2>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($booking = $result->fetch_assoc()): ?>

            <div class="booking-card">

                <?php
                $image_name = basename($booking['image'] ?? '');
                $image_path = __DIR__ . '/../uploads/' . $image_name;
                ?>

                <?php if (
                    !empty($image_name) &&
                    is_file($image_path)
                ): ?>

                    <img
                        src="<?php echo BASE_URL . '/uploads/' . rawurlencode($image_name); ?>"
                        alt="House Image"
                    >

                <?php else: ?>

                    <div>No Image Available</div>

                <?php endif; ?>

                <div class="booking-info">

                    <h3>
                        <?php echo htmlspecialchars($booking['house_name']); ?>
                    </h3>

                    <p>
                        <strong>Booking ID:</strong>
                        <?php echo (int)$booking['booking_id']; ?>
                    </p>

                    <p>
                        <strong>City:</strong>
                        <?php echo htmlspecialchars($booking['city']); ?>
                    </p>

                    <p>
                        <strong>Location:</strong>
                        <?php echo htmlspecialchars($booking['location']); ?>
                    </p>

                    <p>
                        <strong>Monthly Rent:</strong>
                        ₹<?php echo number_format((float)$booking['rent']); ?>
                    </p>

                    <p>
                        <strong>Booking Date:</strong>
                        <?php echo htmlspecialchars($booking['booking_date']); ?>
                    </p>

                    <p class="booking-status">
                        Status:
                        <?php echo htmlspecialchars($booking['booking_status']); ?>
                    </p>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty-bookings">
            <h3>No Bookings Yet</h3>
            <p>Your confirmed rental bookings will appear here.</p>
        </div>

    <?php endif; ?>

</div>

<?php

$stmt->close();

include __DIR__ . '/../includes/footer.php';

?>
