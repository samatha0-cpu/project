
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

// Search field values
$city = "";
$location = "";
$min_rent = "";
$max_rent = "";
$bedrooms = "";
$status = "Available";

$result = null;
$message = "";

if (isset($_GET['search'])) {

    $city = trim($_GET['city'] ?? "");
    $location = trim($_GET['location'] ?? "");
    $min_rent = trim($_GET['min_rent'] ?? "");
    $max_rent = trim($_GET['max_rent'] ?? "");
    $bedrooms = trim($_GET['bedrooms'] ?? "");
    $status = trim($_GET['status'] ?? "Available");

    // Validate property status
    $allowed_status = ['All', 'Available', 'Rented'];

    if (!in_array($status, $allowed_status, true)) {
        $status = "Available";
    }

    // Base SQL query
    $sql = "SELECT * FROM properties WHERE 1=1";

    $params = [];
    $types = "";

    // Status filter
    if ($status !== "All") {
        $sql .= " AND status = ?";
        $params[] = $status;
        $types .= "s";
    }

    // City filter
    if ($city !== "") {
        $sql .= " AND city LIKE ?";
        $params[] = "%" . $city . "%";
        $types .= "s";
    }

    // Location filter
    if ($location !== "") {
        $sql .= " AND location LIKE ?";
        $params[] = "%" . $location . "%";
        $types .= "s";
    }

    // Minimum rent filter
    if ($min_rent !== "" && is_numeric($min_rent) && $min_rent >= 0) {
        $sql .= " AND rent >= ?";
        $params[] = (float)$min_rent;
        $types .= "d";
    }

    // Maximum rent filter
    if ($max_rent !== "" && is_numeric($max_rent) && $max_rent >= 0) {
        $sql .= " AND rent <= ?";
        $params[] = (float)$max_rent;
        $types .= "d";
    }

    // Bedrooms filter
    if (
        $bedrooms !== "" &&
        filter_var($bedrooms, FILTER_VALIDATE_INT) !== false &&
        $bedrooms >= 1
    ) {
        $sql .= " AND bedrooms = ?";
        $params[] = (int)$bedrooms;
        $types .= "i";
    }

    // Latest properties first
    $sql .= " ORDER BY id DESC";

    // Prepare query
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {

        $bindParams = [];
        $bindParams[] = $types;

        foreach ($params as $key => $value) {
            $bindParams[] = &$params[$key];
        }

        call_user_func_array(
            [$stmt, 'bind_param'],
            $bindParams
        );
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $message = "No rental houses found. Try different search filters.";
    }

    $stmt->close();
}

include __DIR__ . '/../includes/header.php';

?>

<style>

.search-container {
    max-width: 1000px;
    margin: 35px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.search-container h2 {
    text-align: center;
    color: #5142c9;
    margin-bottom: 25px;
}

.search-form {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.10);

    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.search-form label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
}

.search-form input,
.search-form select {
    width: 100%;
    padding: 12px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.search-form button {
    grid-column: 1 / -1;
    padding: 13px;
    background: #5142c9;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.search-form button:hover {
    background: #3f32a5;
}

.property-card {
    background: white;
    padding: 20px;
    margin-top: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.10);
}

.property-card h3 {
    color: #5142c9;
}

.property-card p {
    margin: 8px 0;
}

.property-card a {
    display: inline-block;
    padding: 10px 15px;
    background: #5142c9;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 10px;
}

.no-result {
    text-align: center;
    color: #c62828;
    margin-top: 25px;
}

@media(max-width: 600px) {
    .search-form {
        grid-template-columns: 1fr;
    }
}

</style>

<div class="search-container">

    <h2>Search Rental Houses</h2>

    <form method="GET" class="search-form">

        <!-- City -->
        <div>
            <label>City</label>
            <input type="text"
                   name="city"
                   placeholder="Enter city"
                   value="<?php echo htmlspecialchars($city); ?>">
        </div>

        <!-- Location -->
        <div>
            <label>Location</label>
            <input type="text"
                   name="location"
                   placeholder="Enter location"
                   value="<?php echo htmlspecialchars($location); ?>">
        </div>

        <!-- Minimum Rent -->
        <div>
            <label>Minimum Rent (₹)</label>
            <input type="number"
                   name="min_rent"
                   min="0"
                   placeholder="Minimum rent"
                   value="<?php echo htmlspecialchars($min_rent); ?>">
        </div>

        <!-- Maximum Rent -->
        <div>
            <label>Maximum Rent (₹)</label>
            <input type="number"
                   name="max_rent"
                   min="0"
                   placeholder="Maximum rent"
                   value="<?php echo htmlspecialchars($max_rent); ?>">
        </div>

        <!-- Bedrooms -->
        <div>
            <label>Bedrooms</label>
            <input type="number"
                   name="bedrooms"
                   min="1"
                   placeholder="Number of bedrooms"
                   value="<?php echo htmlspecialchars($bedrooms); ?>">
        </div>

        <!-- Property Status -->
        <div>
            <label>Property Status</label>

            <select name="status">

                <option value="All"
                    <?php if ($status === "All") echo "selected"; ?>>
                    All Properties
                </option>

                <option value="Available"
                    <?php if ($status === "Available") echo "selected"; ?>>
                    Available
                </option>

                <option value="Rented"
                    <?php if ($status === "Rented") echo "selected"; ?>>
                    Rented
                </option>

            </select>
        </div>

        <!-- Search Button -->
        <button type="submit" name="search" value="1">
            Search Houses
        </button>

    </form>

    <?php if ($result !== null) { ?>

        <h2>Search Results</h2>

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
                        Monthly Rent:
                        ₹<?php echo number_format((float)$house['rent'], 2); ?>
                    </p>

                    <p>
                        Bedrooms:
                        <?php echo (int)$house['bedrooms']; ?>
                    </p>

                    <p>
                        Status:
                        <?php echo htmlspecialchars($house['status']); ?>
                    </p>

                    <a href="details.php?id=<?php echo (int)$house['id']; ?>">
                        View Details
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="no-result">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php } ?>

    <?php } ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
