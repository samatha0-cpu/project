
<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (
        $current_password === "" ||
        $new_password === "" ||
        $confirm_password === ""
    ) {
        $message = "Please fill all fields.";
    } elseif (strlen($new_password) < 8) {
        $message = "New password must contain at least 8 characters.";
    } elseif ($new_password !== $confirm_password) {
        $message = "New password and confirm password do not match.";
    } else {

        $stmt = $conn->prepare(
            "SELECT password FROM users WHERE id = ?"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify(
            $current_password,
            $user['password']
        )) {

            $hashed_password = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $update->bind_param(
                "si",
                $hashed_password,
                $user_id
            );

            if ($update->execute()) {
                $message = "Password changed successfully!";
                $success = true;
            } else {
                $message = "Unable to change password. Please try again.";
            }

            $update->close();

        } else {
            $message = "Current password is incorrect.";
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
.password-container {
    max-width: 500px;
    margin: 40px auto;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    font-family: Arial, sans-serif;
}

.password-container h2 {
    text-align: center;
    color: #5142c9;
}

.password-container label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

.password-container input {
    width: 100%;
    padding: 12px;
    margin-top: 7px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.password-container button {
    width: 100%;
    padding: 12px;
    margin-top: 22px;
    background: #5142c9;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.password-message {
    text-align: center;
    color: <?php echo $success ? 'green' : '#c62828'; ?>;
}
</style>

<div class="password-container">

    <h2>Change Password</h2>

    <?php if ($message !== "") { ?>
        <p class="password-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Current Password</label>
        <input type="password"
               name="current_password"
               required>

        <label>New Password</label>
        <input type="password"
               name="new_password"
               minlength="8"
               required>

        <label>Confirm New Password</label>
        <input type="password"
               name="confirm_password"
               minlength="8"
               required>

        <button type="submit">Change Password</button>

    </form>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
