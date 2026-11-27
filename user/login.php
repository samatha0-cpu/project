
<?php

require_once __DIR__ . '/../config/db.php';

$message = "";

// Registration success message
if (isset($_GET['registered'])) {
    $message = "Registration successful! Please login.";
}

// Login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, name, email, password
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Invalid email or password.";
        }

    } else {
        $message = "Invalid email or password.";
    }

    $stmt->close();
}

include __DIR__ . '/../includes/header.php';

?>

<style>

/* Login Background */
.login-page {
    min-height: 650px;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 50px 20px;
    box-sizing: border-box;

    background:
        linear-gradient(
            rgba(8, 25, 45, 0.35),
            rgba(8, 25, 45, 0.55)
        ),
        url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c')
        center center / cover no-repeat;
}

/* Glass Login Box */
.form-container {
    width: 380px;
    max-width: 100%;

    padding: 35px;

    background: rgba(255, 255, 255, 0.18);

    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 18px;

    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);

    text-align: center;
    box-sizing: border-box;
}

/* Heading */
.form-container h2 {
    color: white;
    font-size: 30px;
    margin-bottom: 25px;
    text-shadow: 1px 2px 5px rgba(0,0,0,0.4);
}

/* Labels */
.form-container label {
    display: block;
    text-align: left;

    color: white;
    font-weight: bold;

    margin-bottom: 8px;
}

/* Input Fields */
.form-container input {
    width: 100%;
    box-sizing: border-box;

    padding: 13px;
    margin-bottom: 20px;

    border: 1px solid rgba(255,255,255,0.7);
    border-radius: 8px;

    background: rgba(255,255,255,0.85);

    font-size: 15px;
    outline: none;
}

.form-container input:focus {
    border-color: #36d1c4;
    box-shadow: 0 0 8px rgba(54,209,196,0.6);
}

/* Password Wrapper */
.password-wrapper {
    position: relative;
    width: 100%;
}

/* Password Input */
.password-wrapper input {
    padding-right: 45px;
}

/* Show/Hide Password Button */
.form-container .toggle-password {
    position: absolute;
    right: 12px;
    top: 38%;
    transform: translateY(-50%);

    width: auto;
    padding: 5px;
    margin: 0;

    background: transparent;
    color: #19395F;

    border: none;

    font-size: 20px;
    cursor: pointer;
}

.form-container .toggle-password:hover {
    background: transparent;
    transform: translateY(-50%);
}

/* Login Button */
.form-container button.login-button {
    width: 100%;
    padding: 14px;

    background: #19395F;
    color: white;

    border: none;
    border-radius: 8px;

    font-size: 17px;
    font-weight: bold;

    cursor: pointer;
    transition: 0.3s;
}

.form-container button.login-button:hover {
    background: #087F70;
    transform: translateY(-2px);
}

/* Register Text */
.form-container p {
    color: white;
    margin-top: 22px;
}

.form-container a {
    color: #ffffff;
    font-weight: bold;
    text-decoration: underline;
}

/* Message */
.form-container .message {
    background: rgba(225,255,235,0.95);
    color: #176b3a;

    padding: 11px;
    border-radius: 7px;

    margin-bottom: 20px;
}

/* Mobile Responsive */
@media(max-width: 500px) {

    .login-page {
        min-height: 550px;
        padding: 30px 15px;
    }

    .form-container {
        padding: 25px;
    }

    .form-container h2 {
        font-size: 25px;
    }
}

</style>


<!-- Login Background Section -->
<div class="login-page">

    <!-- Glass Login Form -->
    <div class="form-container">

        <h2>User Login</h2>

        <?php if ($message != "") { ?>

            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php } ?>

        <form method="POST" action="">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label>Password</label>

            <!-- Password Field with Eye Button -->
            <div class="password-wrapper">

                <input
                    type="password"
                    name="password"
                    id="userPassword"
                    placeholder="Enter your password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    id="togglePassword"
                    onclick="togglePasswordVisibility()"
                    aria-label="Show password"
                    aria-pressed="false"
                >👁</button>

            </div>

            <button type="submit" class="login-button">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>

</div>

<script>

// Show and Hide Password
function togglePasswordVisibility() {

    const password = document.getElementById("userPassword");
    const eye = document.getElementById("togglePassword");

    if (password.type === "password") {

        password.type = "text";
        eye.textContent = "🙈";
        eye.setAttribute("aria-label", "Hide password");
        eye.setAttribute("aria-pressed", "true");

    } else {

        password.type = "password";
        eye.textContent = "👁";
        eye.setAttribute("aria-label", "Show password");
        eye.setAttribute("aria-pressed", "false");

    }
}

</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
