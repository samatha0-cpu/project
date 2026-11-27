
<?php

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$message = "";

// Process booking confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['confirm_booking'])) {

    $request_id = filter_var(
        $_POST['request_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (!$request_id || $request_id <= 0) {
        $message = "Invalid rental request.";
    } else {

        // Check whether request belongs to user and is accepted
        $check = $conn->prepare("
            SELECT id, property_id
            FROM rental_requests
            WHERE id = ?
            AND user_id = ?
            AND status = 'Accepted'
        ");

        $check->bind_param("ii", $request_id, $user_id);
        $check->execute();

        $request_result = $check->get_result();

        if ($request_result->num_rows === 1) {

            $request = $request_result->fetch_assoc();

            // Save confirmed booking
            $insert = $conn->prepare("
                INSERT INTO bookings
                    (property_id, user_id, request_id)
                VALUES (?, ?, ?)
            ");

            $insert->bind_param(
                "iii",
                $request['property_id'],
                $user_id,
                $request_id
            );

            if ($insert->execute()) {
                header("Location: my_bookings.php?confirmed=1");
                exit();
            } else {

                if ($conn->errno === 1062) {
                    $message = "This rental request is already booked.";
                } else {
                    $message = "Unable to confirm booking. Please try again.";
                }
            }

            $insert->close();

        } else {
            $message = "Only accepted rental requests can be booked.";
        }

        $check->close();
    }
}

// Get user's rental requests and booking information
$stmt = $conn->prepare("
    SELECT
        rental_requests.id,
        rental_requests.message,
        rental_requests.status,
        rental_requests.created_at,
        properties.house_name,
        properties.city,
        properties.location,
        properties.rent,
        bookings.id AS booking_id,
        bookings.booking_status
    FROM rental_requests
    INNER JOIN properties
        ON rental_requests.property_id = properties.id
    LEFT JOIN bookings
        ON rental_requests.id = bookings.request_id
        AND bookings.user_id = ?
    WHERE rental_requests.user_id = ?
    ORDER BY rental_requests.created_at DESC
");

$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

include __DIR__ . '/../includes/header.php';

?>

<style>

.requests-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 25px;
    font-family: Arial, sans-serif;
}

.requests-container h2 {
    text-align: center;
    color: #19395f;
    margin-bottom: 25px;
}

.request-card {
    background: white;
    padding: 22px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.10);
}

.request-card h3 {
    color: #19395f;
    margin-bottom: 12px;
}

.request-card p {
    margin: 9px 0;
    color: #444;
}

.status {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 5px;
    font-weight: bold;
}

.Pending {
    background: #fff3cd;
    color: #856404;
}

.Accepted {
    background: #d4edda;
    color: #155724;
}

.Rejected {
    background: #f8d7da;
    color: #721c24;
}

.booking-button {
    display: inline-block;
    margin-top: 12px;
    padding: 10px 18px;
    background: #087F70;
    color: white;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
}

.booking-button:hover {
    background: #065e53;
}

.booking-confirmed {
    color: #087F70;
    font-weight: bold;
    margin-top: 12px;
}

.back-button {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 20px;
    background: #7061ed;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

.no-requests {
    text-align: center;
    background: white;
    padding: 25px;
    border-radius: 10px;
}

.message-box {
    background: #f1f5f9;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 7px;
}

</style>

<div class="requests-container">

    <h2>My Rental Request Status</h2>

    <?php if (!empty($message)): ?>

        <div class="message-box">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <?php if ($result->num_rows > 0) { ?>

        <?php while ($request = $result->fetch_assoc()) { ?>

            <div class="request-card">

                <h3>
                    <?php echo htmlspecialchars($request['house_name']); ?>
                </h3>

                <p>
                    <strong>City:</strong>
                    <?php echo htmlspecialchars($request['city']); ?>
                </p>

                <p>
                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($request['location']); ?>
                </p>

                <p>
                    <strong>Rent:</strong>
                    ₹<?php echo number_format((float)$request['rent']); ?>
                </p>

                <p>
                    <strong>Your Message:</strong>
                    <?php echo nl2br(htmlspecialchars($request['message'])); ?>
                </p>

                <p>
                    <strong>Request Date:</strong>
                    <?php echo htmlspecialchars($request['created_at']); ?>
                </p>

                <p>
                    <strong>Request Status:</strong>

                    <span class="status <?php echo htmlspecialchars($request['status']); ?>">
                        <?php echo htmlspecialchars($request['status']); ?>
                    </span>
                </p>

                <?php if ($request['booking_id']): ?>

                    <p class="booking-confirmed">
                        Booking Confirmed!
                    </p>

                    <a href="my_bookings.php" class="booking-button">
                        View My Booking
                    </a>

                <?php elseif ($request['status'] === 'Accepted'): ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="request_id"
                            value="<?php echo (int)$request['id']; ?>"
                        >

                        <button
                            type="submit"
                            name="confirm_booking"
                            class="booking-button"
                            onclick="return confirm('Are you sure you want to confirm this booking?');"
                        >
                            Confirm Booking
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="no-requests">
            <h3>No Rental Requests Found</h3>
            <p>You have not sent any rental requests yet.</p>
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
