
<?php

require_once __DIR__ . '/../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get registered users
$sql = "
    SELECT id, name, email, phone, created_at
    FROM users
    WHERE role = 'user'
    ORDER BY id DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registered Users | Admin</title>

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
        linear-gradient(135deg, #dceeff, #e9e5ff, #d9f5f0);

    padding: 35px 25px;
}

/* MAIN CONTAINER */

.container {
    max-width: 1250px;
    margin: auto;
}

/* HEADER */

.page-header {
    background: linear-gradient(120deg, #17395f, #087f91, #3764a0);
    color: white;

    padding: 30px;
    border-radius: 13px;

    margin-bottom: 28px;

    box-shadow: 0 6px 18px rgba(20, 50, 90, 0.15);
}

.page-header h1 {
    font-size: 28px;
    margin-bottom: 9px;
}

.page-header p {
    font-size: 14px;
    color: #e4f3ff;
}

/* USER COUNT */

.user-count {
    display: inline-block;

    background: white;
    color: #19395f;

    padding: 12px 20px;
    border-radius: 8px;

    margin-bottom: 20px;

    font-size: 14px;
    font-weight: bold;

    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

/* TABLE CONTAINER */

.table-container {
    background: white;

    padding: 20px;
    border-radius: 12px;

    box-shadow: 0 5px 20px rgba(0,0,0,0.08);

    overflow-x: auto;
}

/* TABLE */

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

thead {
    background: linear-gradient(90deg, #19395f, #087f91);
    color: white;
}

th {
    padding: 16px 12px;
    font-size: 14px;
    text-align: center;
}

td {
    padding: 15px 12px;
    text-align: center;
    font-size: 13px;
    color: #34465a;

    border-bottom: 1px solid #e7edf4;
}

/* ALTERNATE ROW COLORS */

tbody tr:nth-child(even) {
    background: #f1f7fc;
}

tbody tr:nth-child(odd) {
    background: #ffffff;
}

tbody tr:hover {
    background: #dff2f7;
    transition: 0.2s;
}

/* SERIAL NUMBER */

.serial-number {
    font-weight: bold;
    color: #087f91;
}

/* NAME */

.user-name {
    font-weight: bold;
    color: #19395f;
}

/* EMAIL */

.email {
    color: #2765a0;
}

/* DATE */

.date {
    color: #64748b;
    white-space: nowrap;
}

/* BACK BUTTON */

.back-button {
    display: inline-block;

    margin-top: 22px;

    background: #19395f;
    color: white;

    text-decoration: none;

    padding: 12px 22px;
    border-radius: 7px;

    font-size: 13px;
    font-weight: bold;

    transition: 0.3s;
}

.back-button:hover {
    background: #087f91;
    transform: translateY(-2px);
}

/* EMPTY MESSAGE */

.empty-message {
    text-align: center;
    padding: 30px;
    color: #718096;
    font-size: 15px;
}

/* RESPONSIVE */

@media(max-width: 600px) {

    body {
        padding: 15px 10px;
    }

    .page-header {
        padding: 22px;
    }

    .page-header h1 {
        font-size: 22px;
    }

    .table-container {
        padding: 10px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- PAGE HEADER -->

    <div class="page-header">

        <h1>Registered Users</h1>

        <p>
            View all users registered on City Rental House Finder.
        </p>

    </div>


    <!-- USER COUNT -->

    <div class="user-count">

        Total Registered Users:

        <?php echo $result ? $result->num_rows : 0; ?>

    </div>


    <!-- USERS TABLE -->

    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th>S.No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registration Date</th>
                </tr>

            </thead>

            <tbody>

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php $serialNumber = 1; ?>

                    <?php while ($user = $result->fetch_assoc()): ?>

                        <tr>

                            <td class="serial-number">
                                <?php echo $serialNumber++; ?>
                            </td>

                            <td class="user-name">
                                <?php echo htmlspecialchars($user['name']); ?>
                            </td>

                            <td class="email">
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user['phone']); ?>
                            </td>

                            <td class="date">
                                <?php echo htmlspecialchars($user['created_at']); ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty-message">
                            No registered users found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- BACK BUTTON -->

    <a href="dashboard.php" class="back-button">
        Back to Dashboard
    </a>

</div>

</body>

</html>
