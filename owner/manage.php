
<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$owner_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT * FROM properties WHERE owner_id = ? ORDER BY id DESC"
);

$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();

include __DIR__ . '/../includes/header.php';
?>

<style>
.manage-container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
    box-sizing: border-box;
}

.manage-container h2 {
    text-align: center;
    color: #5142c9;
    margin-bottom: 25px;
}

.property-card {
    width: 100%;
    box-sizing: border-box;
    background: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.10);
}

.property-card h3 {
    color: #5142c9;
    margin-top: 0;
}

.property-card p {
    margin: 6px 0;
}

/* Arrange buttons left and right */
.property-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}

.right-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.property-actions form {
    margin: 0;
}

.property-actions a,
.property-actions button {
    display: inline-block;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    font-size: 14px;
    cursor: pointer;
    white-space: nowrap;
}

.view {
    background: #5142c9;
}

.edit {
    background: #5142c9;
}

.delete {
    background: #c62828;
}

@media (max-width: 600px) {
    .property-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .right-actions {
        justify-content: flex-end;
        flex-wrap: wrap;
    }
}
</style>

<div class="manage-container">

    <h2>Manage My Rental Houses</h2>

    <?php if ($result->num_rows > 0) { ?>

        <?php while ($house = $result->fetch_assoc()) { ?>

            <div class="property-card">

                <h3>
                    <?php echo htmlspecialchars($house['house_name']); ?>
                </h3>

                <p>
                    City:
                    <?php echo htmlspecialchars($house['city']); ?>
                </p>

                <p>
                    Location:
                    <?php echo htmlspecialchars($house['location']); ?>
                </p>

                <p>
                    Rent:
                    ₹<?php echo number_format((float)$house['rent'], 2); ?>
                </p>

                <p>
                    Status:
                    <?php echo htmlspecialchars($house['status']); ?>
                </p>

                <div class="property-actions">

                    <!-- Left side -->
                    <a class="view"
                       href="../properties/details.php?id=<?php echo (int)$house['id']; ?>">
                        View Details
                    </a>

                    <!-- Right side -->
                    <div class="right-actions">

                        <a class="edit"
                           href="edit_property.php?id=<?php echo (int)$house['id']; ?>">
                            Edit Property
                        </a>

                        <form method="POST"
                              action="delete_property.php"
                              onsubmit="return confirm('Are you sure you want to delete this house?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo (int)$house['id']; ?>">

                            <button type="submit" class="delete">
                                Delete Property
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>You have not added any rental houses yet.</p>

    <?php } ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
