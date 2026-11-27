
<?php

require_once __DIR__ . '/../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Update Booking Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_booking'])) {

    $booking_id = filter_var(
        $_POST['booking_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $new_status = $_POST['booking_status'] ?? '';

    if (
        $booking_id &&
        in_array($new_status, ['Confirmed', 'Cancelled'], true)
    ) {

        $update = $conn->prepare("
            UPDATE bookings
            SET booking_status = ?
            WHERE id = ?
        ");

        $update->bind_param("si", $new_status, $booking_id);

        if ($update->execute()) {
            $update->close();

            header("Location: manage_bookings.php?updated=1");
            exit();

        } else {
            $update->close();
            $error_message = "Unable to update booking status.";
        }

    } else {
        $error_message = "Invalid booking details.";
    }
}

// Get all bookings
$sql = "
    SELECT
        bookings.id AS booking_id,
        bookings.booking_status,
        bookings.booking_date,
        properties.house_name,
        properties.city,
        properties.location,
        properties.rent,
        users.name AS user_name,
        users.email AS user_email,
        users.phone AS user_phone,
        owners.name AS owner_name
    FROM bookings
    INNER JOIN properties
        ON bookings.property_id = properties.id
    INNER JOIN users
        ON bookings.user_id = users.id
    INNER JOIN users AS owners
        ON properties.owner_id = owners.id
    ORDER BY bookings.id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

include __DIR__ . '/../includes/header.php';

?>

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;
    margin: 0;

    background: linear-gradient(
        135deg,
        #dceeff,
        #e9e5ff,
        #d9f5f0
    );
}

/* MAIN CONTAINER */

.booking-container {
    max-width: 1400px;
    margin: 35px auto;
    padding: 20px;
}

/* PAGE HEADER */

.booking-header {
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

.booking-header h2 {
    font-size: 27px;
    margin: 0 0 8px;
}

.booking-header p {
    font-size: 14px;
    color: #e2f3f8;
    margin: 0;
}

/* MESSAGES */

.message {
    text-align: center;
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-weight: bold;
}

.success-message {
    background: #e0f7e9;
    color: #18783b;
}

.error-message {
    background: #ffe7e7;
    color: #c62828;
}

/* TABLE WRAPPER */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    background: white;
    padding: 20px;
    border-radius: 12px;

    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

/* TABLE */

table {
    width: 100%;
    min-width: 1250px;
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
    text-align: center;
    font-size: 13px;
    white-space: nowrap;
}

td {
    padding: 14px 10px;
    text-align: center;
    border-bottom: 1px solid #e5edf5;
    font-size: 13px;
    color: #34465a;
}

tbody tr:nth-child(even) {
    background: #f1f7fc;
}

tbody tr:hover {
    background: #dff2f7;
}

/* BOOKING STATUS */

.status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 12px;
    white-space: nowrap;
}

.confirmed {
    background: #e0f7e9;
    color: #18783b;
}

.cancelled {
    background: #ffe7e7;
    color: #c62828;
}

/* STATUS FORM */

.status-form {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.status-form select {
    padding: 8px;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    cursor: pointer;
    background: white;
    color: #34465a;
}

/* UPDATE BUTTON */

.update-btn {
    background: #19395f;
    color: white;
    border: none;
    padding: 9px 16px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    font-size: 12px;
    transition: 0.3s;
}

.update-btn:hover {
    background: #087f91;
}

/* EMPTY MESSAGE */

.no-bookings {
    text-align: center;
    padding: 30px;
    color: #718096;
    font-size: 15px;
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

/* RESPONSIVE */

@media(max-width: 600px) {

    .booking-container {
        padding: 12px;
        margin: 15px auto;
    }

    .booking-header {
        padding: 22px;
    }

    .booking-header h2 {
        font-size: 22px;
    }

    .table-wrapper {
        padding: 10px;
    }
}

</style>


<div class="booking-container">

    <!-- PAGE HEADER -->

    <div class="booking-header">

        <h2>Manage All Bookings</h2>

        <p>
            View booking information and manage booking status
            on City Rental House Finder.
        </p>

    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if (isset($_GET['updated'])) { ?>

        <div class="message success-message">
            Booking status updated successfully!
        </div>

    <?php } ?>


    <!-- ERROR MESSAGE -->

    <?php if (isset($error_message)) { ?>

        <div class="message error-message">
            <?php echo htmlspecialchars($error_message); ?>
        </div>

    <?php } ?>


    <!-- BOOKINGS TABLE -->

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Booking ID</th>
                    <th>House Name</th>
                    <th>City</th>
                    <th>Rent</th>
                    <th>User Name</th>
                    <th>User Email</th>
                    <th>User Phone</th>
                    <th>Owner Name</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>

            </thead>

            <tbody>

                <?php if ($result->num_rows > 0) { ?>

                    <?php $serialNumber = 1; ?>

                    <?php while ($booking = $result->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?php echo $serialNumber++; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($booking['house_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($booking['city']); ?>
                            </td>

                            <td>
                                ₹<?php echo number_format((float)$booking['rent']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($booking['user_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($booking['user_email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($booking['user_phone'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($booking['owner_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($booking['booking_date']); ?>
                            </td>

                            <td>

                                <?php if ($booking['booking_status'] === 'Confirmed') { ?>

                                    <span class="status confirmed">
                                        Confirmed
                                    </span>

                                <?php } else { ?>

                                    <span class="status cancelled">
                                        Cancelled
                                    </span>

                                <?php } ?>

                            </td>

                            <!-- UPDATE STATUS -->

                            <td>

                                <form method="POST" class="status-form">

                                    <input
                                        type="hidden"
                                        name="booking_id"
                                        value="<?php echo (int)$booking['booking_id']; ?>"
                                    >

                                    <select name="booking_status" required>

                                        <option
                                            value="Confirmed"
                                            <?php echo $booking['booking_status'] === 'Confirmed' ? 'selected' : ''; ?>
                                        >
                                            Confirmed
                                        </option>

                                        <option
                                            value="Cancelled"
                                            <?php echo $booking['booking_status'] === 'Cancelled' ? 'selected' : ''; ?>
                                        >
                                            Cancelled
                                        </option>

                                    </select>

                                    <button
                                        type="submit"
                                        name="update_booking"
                                        class="update-btn"
                                    >
                                        Update
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="11" class="no-bookings">
                            No bookings found.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>


    <!-- BACK BUTTON -->

    <a href="dashboard.php" class="back-btn">
        Back to Admin Dashboard
    </a>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
