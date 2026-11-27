
<?php

require_once __DIR__ . '/../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (
        $name == "" ||
        $email == "" ||
        $phone == "" ||
        $password == ""
    ) {
        $message = "Please fill all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "Email is already registered.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users
                (name, email, phone, password)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $name,
                $email,
                $phone,
                $hashedPassword
            );

            if ($stmt->execute()) {

                header("Location: login.php?registered=1");
                exit();

            } else {

                $message = "Registration failed.";

            }

            $stmt->close();
        }

        $check->close();
    }
}

include __DIR__ . '/../includes/header.php';

?>

<style>

body {
    margin: 0;
}

/* Registration Background */

.register-page {
    min-height: 650px;
    padding: 50px 20px;
    display: flex;
    justify-content: center;
    align-items: center;

    background:
        linear-gradient(
            rgba(5, 20, 40, 0.55),
            rgba(5, 20, 40, 0.65)
        ),
        url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Glass Registration Form */

.form-container {
    width: 100%;
    max-width: 400px;
    padding: 30px;

    background: rgba(255, 255, 255, 0.88);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    border: 1px solid rgba(255,255,255,0.5);
    border-radius: 15px;

    box-shadow: 0 8px 30px rgba(0,0,0,0.3);

    text-align: left;
}

/* Heading */

.form-container h2 {
    text-align: center;
    color: #19395F;
    margin-bottom: 25px;
    font-size: 25px;
}

/* Labels */

.form-container label {
    display: block;
    margin-top: 15px;
    margin-bottom: 7px;
    font-weight: bold;
    color: #19395F;
}

/* Input Fields */

.form-container input {
    width: 100%;
    padding: 12px;
    box-sizing: border-box;

    border: 1px solid #cbd5e1;
    border-radius: 7px;

    background: rgba(255,255,255,0.9);

    font-size: 14px;
    outline: none;
}

.form-container input:focus {
    border-color: #19395F;
    box-shadow: 0 0 5px rgba(25,57,95,0.3);
}

/* Register Button */

.form-container button {
    width: 100%;
    padding: 13px;
    margin-top: 22px;

    background: #19395F;
    color: white;

    border: none;
    border-radius: 7px;

    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.form-container button:hover {
    background: #087F70;
}

/* Login Link */

.form-container p {
    text-align: center;
    color: #19395F;
    margin-top: 20px;
}

.form-container a {
    color: #087F70;
    font-weight: bold;
}

/* Error Message */

.message {
    color: #b42318 !important;
    font-weight: bold;
}

/* Mobile Responsive */

@media (max-width: 500px) {

    .register-page {
        padding: 30px 15px;
    }

    .form-container {
        padding: 22px;
    }

}

</style>

<div class="register-page">

    <div class="form-container">

        <h2>User Registration</h2>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST" action="">

            <label>Full Name</label>
            <input type="text"
                   name="name"
                   placeholder="Enter your name"
                   required>

            <label>Email Address</label>
            <input type="email"
                   name="email"
                   placeholder="Enter your email"
                   required>

            <label>Phone Number</label>
            <input type="tel"
                   name="phone"
                   placeholder="Enter your phone number"
                   required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Create a password"
                   minlength="8"
                   required>

            <button type="submit">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
