
<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";

$stmt = $conn->prepare(
    "SELECT name, email, phone FROM users WHERE id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if ($name === "" || $phone === "") {
        $message = "Please fill all fields.";
    } else {

        $update = $conn->prepare(
            "UPDATE users SET name = ?, phone = ? WHERE id = ?"
        );

        $update->bind_param("ssi", $name, $phone, $user_id);

        if ($update->execute()) {
            $_SESSION['user_name'] = $name;
            $message = "Profile updated successfully!";
            $user['name'] = $name;
            $user['phone'] = $phone;
        } else {
            $message = "Unable to update profile.";
        }

        $update->close();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
.profile-container {
    max-width: 550px;
    margin: 40px auto;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    font-family: Arial, sans-serif;
}

.profile-container h2 {
    text-align: center;
    color: #5142c9;
}

.profile-container label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

.profile-container input {
    width: 100%;
    padding: 12px;
    margin-top: 7px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.profile-container button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #5142c9;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.profile-message {
    text-align: center;
    color: green;
}
</style>

<div class="profile-container">

    <h2>My Profile</h2>

    <?php if ($message !== "") { ?>
        <p class="profile-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($user['name']); ?>"
               required>

        <label>Email Address</label>
        <input type="email"
               value="<?php echo htmlspecialchars($user['email']); ?>"
               readonly>

        <label>Phone Number</label>
        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($user['phone']); ?>"
               required>

        <button type="submit">Update Profile</button>

    </form>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
