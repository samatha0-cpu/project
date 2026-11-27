
<?php

require_once __DIR__ . '/../config/db.php';

// Check owner login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$owner_id = (int)$_SESSION['user_id'];

$message = "";
$message_type = "";

// Accept or Reject rental request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $request_id = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';

    if (!$request_id || !in_array($action, ['Accepted', 'Rejected'], true)) {

        $message = "Invalid request.";
        $message_type = "error";

    } else {

        // Update only requests belonging to this owner's properties
        $stmt = $conn->prepare(
            "UPDATE rental_requests
             SET status = ?
             WHERE id = ?
             AND status = 'Pending'
             AND property_id IN (
                 SELECT id FROM properties
                 WHERE owner_id = ?
             )"
        );

        $stmt->bind_param("sii", $action, $request_id, $owner_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {

            $message = "Rental request " . strtolower($action) . " successfully.";
            $message_type = "success";

        } else {

            $message = "Request could not be updated. It may already have been processed.";
            $message_type = "error";
        }

        $stmt->close();
    }
}

// Get requests received for this owner's houses
$stmt = $conn->prepare(
    "SELECT rental_requests.*,
            properties.house_name,
            properties.city,
            properties.location,
            users.name AS requester_name,
            users.email AS requester_email,
            users.phone AS requester_phone
     FROM rental_requests
     INNER JOIN properties
        ON rental_requests.property_id = properties.id
     INNER JOIN users
        ON rental_requests.user_id = users.id
     WHERE properties.owner_id = ?
     ORDER BY rental_requests.created_at DESC"
);

$stmt->bind_param("i", $owner_id);
$stmt->execute();

$result = $stmt->get_result();

include __DIR__ . '/../includes/header.php';

?>

<style>

.requests-container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.requests-container h2 {
    text-align: center;
    color: #5142c9;
    margin-bottom: 30px;
}

.request-card {
    background: white;
    padding: 22px;
    margin-bottom: 22px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
}

.request-card h3 {
    color: #5142c9;
    margin-top: 0;
}

.request-card p {
    color: #444;
    margin: 12px 0;
    overflow-wrap: anywhere;
}

.request-status {
    font-weight: bold;
}

.pending {
    color: #d18a00;
}

.accepted {
    color: #16834a;
}

.rejected {
    color: #d32f2f;
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 18px;
}

.accept-button,
.reject-button {
    padding: 10px 18px;
    border: none;
    border-radius: 5px;
    color: white;
    cursor: pointer;
}

.accept-button {
    background: #16834a;
}

.reject-button {
    background: #d32f2f;
}

.accept-button:hover {
    background: #116638;
}

.reject-button:hover {
    background: #a51e1e;
}

.notice {
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-weight: bold;
}

.success {
    color: #16834a;
    background: #e6f7ed;
}

.error {
    color: #c62828;
    background: #ffebee;
}

.no-requests {
    text-align: center;
    padding: 30px;
    background: #f5f5f5;
    border-radius: 8px;
}

.back-button {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 18px;
    background: #5142c9;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

@media(max-width: 600px) {
    .action-buttons {
        flex-direction: column;
    }
}

</style>

<div class="requests-container">

    <h2>Rental Requests Received</h2>

    <?php if ($message !== "") { ?>

        <div class="notice <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <?php if ($result && $result->num_rows > 0) { ?>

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

                <hr>

                <h3>Requester Information</h3>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($request['requester_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($request['requester_email']); ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?php echo htmlspecialchars($request['requester_phone'] ?? 'Not provided'); ?>
                </p>

                <p>
                    <strong>Message:</strong><br>
                    <?php echo nl2br(htmlspecialchars($request['message'])); ?>
                </p>

                <p>
                    <strong>Request Date:</strong>
                    <?php echo htmlspecialchars($request['created_at']); ?>
                </p>

                <p class="request-status">

                    <strong>Status:</strong>

                    <span class="<?php echo strtolower($request['status']); ?>">
                        <?php echo htmlspecialchars($request['status']); ?>
                    </span>

                </p>

                <?php if ($request['status'] === 'Pending') { ?>

                    <div class="action-buttons">

                        <form method="POST">

                            <input
                                type="hidden"
                                name="request_id"
                                value="<?php echo (int)$request['id']; ?>">

                            <button
                                type="submit"
                                name="action"
                                value="Accepted"
                                class="accept-button">
                                Accept
                            </button>

                        </form>

                        <form method="POST">

                            <input
                                type="hidden"
                                name="request_id"
                                value="<?php echo (int)$request['id']; ?>">

                            <button
                                type="submit"
                                name="action"
                                value="Rejected"
                                class="reject-button">
                                Reject
                            </button>

                        </form>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="no-requests">
            <h3>No Rental Requests Yet</h3>
            <p>You have not received any rental requests.</p>
        </div>

    <?php } ?>

    <a href="manage.php" class="back-button">
        Back to Manage Houses
    </a>

</div>

<?php
$stmt->close();
include __DIR__ . '/../includes/footer.php';
?>
