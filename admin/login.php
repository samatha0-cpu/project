
<?php

require_once __DIR__ . '/../config/db.php';

// Already logged-in admin
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

// Process login
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, role
             FROM users
             WHERE email = ? AND role = 'admin'
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];

                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Invalid email or password.";

            }

        } else {

            $error = "Invalid email or password.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | City Rental House Finder</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;

    background:
        linear-gradient(
            rgba(12, 35, 62, 0.78),
            rgba(12, 35, 62, 0.78)
        ),
        url('../assets/images/house-bg.jpg');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 25px;
}

/* MAIN CONTAINER */

.login-container {
    width: 100%;
    max-width: 950px;
    min-height: 540px;

    display: grid;
    grid-template-columns: 1fr 1fr;

    background: white;
    border-radius: 16px;
    overflow: hidden;

    box-shadow: 0 15px 45px rgba(0,0,0,0.25);
}

/* LEFT INFORMATION PANEL */

.login-info {
    background:
        linear-gradient(
            145deg,
            rgba(20, 54, 91, 0.96),
            rgba(14, 135, 151, 0.91)
        ),
        url('../assets/images/house-bg.jpg');

    background-size: cover;
    background-position: center;

    color: white;

    display: flex;
    flex-direction: column;
    justify-content: center;

    padding: 45px;
}

.brand-name {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 65px;
}

.brand-name span {
    display: block;
    font-size: 13px;
    font-weight: normal;
    margin-top: 7px;
    color: #d9eaf2;
}

.login-info h1 {
    font-size: 34px;
    line-height: 1.3;
    margin-bottom: 18px;
}

.login-info p {
    font-size: 15px;
    line-height: 1.8;
    color: #e4edf5;
}

.info-line {
    width: 65px;
    height: 4px;
    background: #27c2bd;
    border-radius: 5px;
    margin-bottom: 25px;
}

.info-footer {
    margin-top: 65px;
    font-size: 12px;
    color: #d4e4ed;
}

/* RIGHT LOGIN PANEL */

.login-form-section {
    padding: 55px 45px;

    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-heading {
    margin-bottom: 32px;
}

.login-heading h2 {
    color: #19395f;
    font-size: 29px;
    margin-bottom: 10px;
}

.login-heading p {
    color: #78889b;
    font-size: 14px;
    line-height: 1.5;
}

/* ERROR MESSAGE */

.error-message {
    background: #fff0f0;
    color: #c0392b;
    border-left: 4px solid #e74c3c;
    padding: 12px;
    border-radius: 5px;
    font-size: 13px;
    margin-bottom: 20px;
}

/* FORM */

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    color: #263b55;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 9px;
}

.form-group input {
    width: 100%;
    height: 48px;

    border: 1px solid #d5dce5;
    border-radius: 7px;

    padding: 0 14px;

    font-size: 14px;
    outline: none;

    transition: 0.3s;
}

.form-group input:focus {
    border-color: #1598aa;
    box-shadow: 0 0 0 3px rgba(21,152,170,0.12);
}

/* PASSWORD FIELD */

.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 65px;
}

.show-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);

    border: none;
    background: none;

    color: #1598aa;
    font-size: 12px;
    font-weight: bold;

    cursor: pointer;
}

/* LOGIN BUTTON */

.login-button {
    width: 100%;
    height: 49px;

    background: #19395f;
    color: white;

    border: none;
    border-radius: 7px;

    font-size: 15px;
    font-weight: bold;

    cursor: pointer;
    transition: 0.3s;

    margin-top: 5px;
}

.login-button:hover {
    background: #1598aa;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(21,152,170,0.2);
}

/* HOME LINK */

.home-link {
    display: block;
    text-align: center;

    margin-top: 25px;

    color: #19395f;
    font-size: 13px;
    text-decoration: none;
    font-weight: bold;
}

.home-link:hover {
    color: #1598aa;
}

/* SECURITY TEXT */

.security-text {
    text-align: center;
    margin-top: 35px;

    color: #96a2b0;
    font-size: 11px;
}

/* RESPONSIVE DESIGN */

@media(max-width: 750px) {

    .login-container {
        max-width: 480px;
        grid-template-columns: 1fr;
    }

    .login-info {
        min-height: 230px;
        padding: 30px;
    }

    .brand-name {
        margin-bottom: 25px;
    }

    .login-info h1 {
        font-size: 26px;
    }

    .info-footer {
        margin-top: 25px;
    }

    .login-form-section {
        padding: 38px 30px;
    }

}

@media(max-width: 400px) {

    body {
        padding: 12px;
    }

    .login-info,
    .login-form-section {
        padding: 25px 20px;
    }

    .login-heading h2 {
        font-size: 25px;
    }

}

</style>

</head>

<body>

<div class="login-container">

    <!-- LEFT INFORMATION PANEL -->

    <div class="login-info">

        <div class="brand-name">

            City Rental House Finder

            <span>Property Management Portal</span>

        </div>

        <div class="info-line"></div>

        <h1>Welcome Back, Admin</h1>

        <p>
            Manage registered users, rental properties
            and bookings through your administration portal.
            Access your dashboard securely and manage
            your rental house platform.
        </p>

        <div class="info-footer">
            City Rental House Finder | Administration
        </div>

    </div>


    <!-- RIGHT LOGIN FORM -->

    <div class="login-form-section">

        <div class="login-heading">

            <h2>Admin Login</h2>

            <p>
                Sign in with your administrator account
                to continue.
            </p>

        </div>


        <?php if (!empty($error)): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="">

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter admin email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter admin password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()"
                    >
                        Show
                    </button>

                </div>

            </div>


            <button type="submit" class="login-button">
                Login to Dashboard
            </button>

        </form>


        <a href="../index.php" class="home-link">
            Back to Home Page
        </a>


        <div class="security-text">
            Administrator access only
        </div>

    </div>

</div>


<script>

function togglePassword() {

    const password = document.getElementById("password");
    const button = document.querySelector(".show-password");

    if (password.type === "password") {

        password.type = "text";
        button.textContent = "Hide";

    } else {

        password.type = "password";
        button.textContent = "Show";

    }

}

</script>

</body>
</html>
