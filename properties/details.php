
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Validate house ID
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid house ID.");
}

$id = (int)$_GET['id'];

// Get house details and owner information
$stmt = $conn->prepare(
    "SELECT properties.*,
            users.name AS owner_name,
            users.phone AS owner_phone
     FROM properties
     JOIN users ON properties.owner_id = users.id
     WHERE properties.id = ?
     AND properties.status = 'Available'"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$house = $result->fetch_assoc();
$stmt->close();

if (!$house) {
    die("House not found or unavailable.");
}

$owner_id = (int)$house['owner_id'];

// Process rental request
$request_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['send_request'])) {

    $message = trim($_POST['message'] ?? '');

    if ($owner_id === $user_id) {

        $request_message = "You cannot request your own property.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM rental_requests
             WHERE property_id = ?
             AND user_id = ?
             AND status = 'Pending'"
        );

        $check->bind_param("ii", $id, $user_id);
        $check->execute();

        $existing = $check->get_result()->fetch_assoc();
        $check->close();

        if ($existing) {

            $request_message = "You already have a pending request for this house.";

        } else {

            $insert = $conn->prepare(
                "INSERT INTO rental_requests
                 (property_id, user_id, message)
                 VALUES (?, ?, ?)"
            );

            $insert->bind_param("iis", $id, $user_id, $message);

            if ($insert->execute()) {
                $insert->close();

                header("Location: details.php?id=" . $id . "&request=success");
                exit();
            } else {
                $request_message = "Unable to send request. Please try again.";
                $insert->close();
            }
        }
    }
}

// Get all house images
$images = [];

if (!empty($house['image'])) {
    $images[] = $house['image'];
}

$image_stmt = $conn->prepare(
    "SELECT image_name FROM property_images
     WHERE property_id = ?
     ORDER BY id ASC"
);

$image_stmt->bind_param("i", $id);
$image_stmt->execute();

$image_result = $image_stmt->get_result();

while ($image_row = $image_result->fetch_assoc()) {
    if (!empty($image_row['image_name'])) {
        $images[] = $image_row['image_name'];
    }
}

$image_stmt->close();

// Remove duplicate image names
$images = array_values(array_unique($images));

// Keep only existing image files
$valid_images = [];

foreach ($images as $image) {
    $safe_image = basename($image);
    $image_file = __DIR__ . '/../uploads/' . $safe_image;

    if (is_file($image_file)) {
        $valid_images[] = $safe_image;
    }
}

$images = $valid_images;

// Get review statistics
$review_stmt = $conn->prepare(
    "SELECT COUNT(*) AS total_reviews,
            AVG(rating) AS average_rating
     FROM property_reviews
     WHERE property_id = ?"
);

$review_stmt->bind_param("i", $id);
$review_stmt->execute();

$review_stats = $review_stmt->get_result()->fetch_assoc();
$review_stmt->close();

$total_reviews = (int)($review_stats['total_reviews'] ?? 0);
$average_rating = (float)($review_stats['average_rating'] ?? 0);

// Get all reviews with user names
$reviews_stmt = $conn->prepare(
    "SELECT property_reviews.*,
            users.name AS reviewer_name
     FROM property_reviews
     JOIN users ON property_reviews.user_id = users.id
     WHERE property_reviews.property_id = ?
     ORDER BY property_reviews.created_at DESC"
);

$reviews_stmt->bind_param("i", $id);
$reviews_stmt->execute();

$reviews_result = $reviews_stmt->get_result();

// Get current user's existing review
$my_review_stmt = $conn->prepare(
    "SELECT rating, review
     FROM property_reviews
     WHERE property_id = ? AND user_id = ?"
);

$my_review_stmt->bind_param("ii", $id, $user_id);
$my_review_stmt->execute();

$my_review = $my_review_stmt->get_result()->fetch_assoc();
$my_review_stmt->close();

// Include header
include __DIR__ . '/../includes/header.php';

?>

<style>

.details-container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
}

.house-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.house-heading h2 {
    color: #19395F;
    margin: 0;
    font-size: 30px;
}

.rent-badge {
    background: #087F70;
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 19px;
    font-weight: bold;
}

.gallery {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 30px;
}

.gallery img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 12px;
    cursor: zoom-in;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    transition: transform 0.2s;
}

.gallery img:hover {
    transform: scale(1.02);
}

.no-image {
    background: #edf1f5;
    padding: 50px;
    text-align: center;
    border-radius: 12px;
    color: #555;
}

.info-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.info-card h3 {
    color: #19395F;
    margin-top: 0;
    margin-bottom: 20px;
    border-bottom: 2px solid #e7edf3;
    padding-bottom: 12px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.info-item {
    padding: 12px;
    background: #f5f8fb;
    border-radius: 8px;
}

.info-item strong {
    display: block;
    color: #19395F;
    margin-bottom: 5px;
}

.description {
    line-height: 1.7;
    color: #444;
    white-space: pre-wrap;
}

.owner-card {
    background: #eef6ff;
    border-left: 5px solid #19395F;
}

.owner-card p {
    margin: 12px 0;
}

.action-button {
    display: inline-block;
    padding: 12px 20px;
    border: none;
    border-radius: 7px;
    text-decoration: none;
    color: white;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}

.call-button {
    background: #087F70;
}

.request-section textarea {
    width: 100%;
    min-height: 100px;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
    resize: vertical;
}

.request-section textarea:focus {
    outline: none;
    border-color: #19395F;
}

.request-button {
    background: #19395F;
}

.back-button {
    background: #555;
    margin-bottom: 30px;
}

.success-message {
    background: #e4f7e9;
    color: #176b32;
    padding: 13px;
    border-radius: 7px;
    margin-bottom: 15px;
}

.error-message {
    background: #ffe9e9;
    color: #a12626;
    padding: 13px;
    border-radius: 7px;
    margin-bottom: 15px;
}

/* Reviews section */

.reviews-section {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.reviews-section h3 {
    color: #19395F;
    margin-top: 0;
    border-bottom: 2px solid #e7edf3;
    padding-bottom: 12px;
}

.rating-summary {
    background: #f5f8fb;
    padding: 18px;
    border-radius: 8px;
    margin-bottom: 22px;
}

.average-rating {
    font-size: 30px;
    font-weight: bold;
    color: #19395F;
}

.stars {
    color: #f2a900;
    font-size: 22px;
    letter-spacing: 2px;
}

.review-form {
    background: #f5f8fb;
    padding: 20px;
    border-radius: 9px;
    margin-bottom: 25px;
}

.review-form label {
    display: block;
    margin: 12px 0 7px;
    font-weight: bold;
    color: #19395F;
}

.review-form select,
.review-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

.review-form textarea {
    min-height: 100px;
    resize: vertical;
}

.review-submit {
    background: #087F70;
    margin-top: 15px;
}

.review-item {
    border-bottom: 1px solid #e2e7ec;
    padding: 18px 0;
}

.review-item:last-child {
    border-bottom: none;
}

.review-item h4 {
    margin: 0 0 7px;
    color: #19395F;
}

.review-date {
    color: #777;
    font-size: 13px;
}

.review-text {
    line-height: 1.6;
    color: #444;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.no-reviews {
    color: #666;
    padding: 15px 0;
}

/* Image popup and slider */

.image-popup {
    display: none;
    position: fixed;
    z-index: 9999;
    inset: 0;
    background: rgba(0,0,0,0.93);
    justify-content: center;
    align-items: center;
}

.image-popup img {
    max-width: 85%;
    max-height: 82%;
    object-fit: contain;
    border-radius: 8px;
}

.close-popup {
    position: absolute;
    top: 20px;
    right: 35px;
    color: white;
    font-size: 42px;
    cursor: pointer;
}

.slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255,255,255,0.2);
    color: white;
    border: none;
    font-size: 35px;
    padding: 10px 18px;
    cursor: pointer;
    border-radius: 6px;
}

.prev-arrow {
    left: 20px;
}

.next-arrow {
    right: 20px;
}

.image-counter {
    position: absolute;
    bottom: 20px;
    color: white;
    font-size: 16px;
}

@media (max-width: 700px) {

    .details-container {
        padding: 12px;
    }

    .house-heading h2 {
        font-size: 23px;
    }

    .gallery {
        grid-template-columns: 1fr;
    }

    .gallery img {
        height: 230px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    .image-popup img {
        max-width: 90%;
        max-height: 70%;
    }

    .prev-arrow {
        left: 5px;
    }

    .next-arrow {
        right: 5px;
    }
}

</style>

<div class="details-container">

    <div class="house-heading">
        <h2><?php echo htmlspecialchars($house['house_name']); ?></h2>

        <div class="rent-badge">
            ₹<?php echo number_format((float)$house['rent']); ?> / Month
        </div>
    </div>

    <!-- House Image Gallery -->

    <div class="gallery">

        <?php if (!empty($images)): ?>

            <?php foreach ($images as $index => $image): ?>

                <img
                    src="<?php echo BASE_URL . '/uploads/' . rawurlencode($image); ?>"
                    alt="House Image"
                    onclick="openImagePopup(<?php echo $index; ?>)"
                >

            <?php endforeach; ?>

        <?php else: ?>

            <div class="no-image">
                No house images available.
            </div>

        <?php endif; ?>

    </div>

    <!-- House Information -->

    <div class="info-card">

        <h3>House Information</h3>

        <div class="info-grid">

            <div class="info-item">
                <strong>House Name</strong>
                <?php echo htmlspecialchars($house['house_name']); ?>
            </div>

            <div class="info-item">
                <strong>City</strong>
                <?php echo htmlspecialchars($house['city']); ?>
            </div>

            <div class="info-item">
                <strong>Location</strong>
                <?php echo htmlspecialchars($house['location']); ?>
            </div>

            <div class="info-item">
                <strong>Monthly Rent</strong>
                ₹<?php echo number_format((float)$house['rent']); ?>
            </div>

            <div class="info-item">
                <strong>Bedrooms</strong>
                <?php echo (int)$house['bedrooms']; ?>
            </div>

            <div class="info-item">
                <strong>Status</strong>
                <?php echo htmlspecialchars($house['status']); ?>
            </div>

        </div>

        <h3 style="margin-top:25px;">Description</h3>

        <div class="description">
            <?php echo htmlspecialchars($house['description']); ?>
        </div>

    </div>

    <!-- Owner Contact Information -->

    <div class="info-card owner-card">

        <h3>Owner Contact Information</h3>

        <p>
            <strong>Owner Name:</strong>
            <?php echo htmlspecialchars($house['owner_name']); ?>
        </p>

        <p>
            <strong>Phone Number:</strong>
            <?php echo htmlspecialchars($house['owner_phone']); ?>
        </p>

        <?php if (!empty($house['owner_phone'])): ?>

            <a
                class="action-button call-button"
                href="tel:<?php echo htmlspecialchars($house['owner_phone']); ?>"
            >
                Call Owner
            </a>

        <?php endif; ?>

    </div>

    <!-- Rental Request Section -->

    <?php if ($owner_id !== $user_id): ?>

        <div class="info-card request-section">

            <h3>Send Rental Request</h3>

            <?php if (isset($_GET['request']) && $_GET['request'] === 'success'): ?>

                <div class="success-message">
                    Your rental request has been sent successfully!

                </div>

            <?php else: ?>

                <?php if (!empty($request_message)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($request_message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="details.php?id=<?php echo $id; ?>">

                    <label for="message"><strong>Message to Owner</strong></label>

                    <textarea
                        name="message"
                        id="message"
                        placeholder="Write your message to the owner..."
                    ></textarea>

                    <button
                        type="submit"
                        name="send_request"
                        class="action-button request-button"
                    >
                        Send Rental Request
                    </button>

                </form>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <!-- Reviews and Ratings -->

    <div class="reviews-section">

        <h3>Property Reviews and Ratings</h3>

        <div class="rating-summary">

            <div class="average-rating">
                <?php echo number_format($average_rating, 1); ?> / 5
            </div>

            <div class="stars">
                <?php
                $rounded_rating = (int)round($average_rating);
                echo str_repeat("★", $rounded_rating);
                echo str_repeat("☆", 5 - $rounded_rating);
                ?>
            </div>

            <p>
                <?php echo $total_reviews; ?> customer review(s)
            </p>

        </div>

        <!-- Review Form -->

        <?php if ($owner_id !== $user_id): ?>

            <form
                method="POST"
                action="submit_review.php"
                class="review-form"
            >

                <h3>
                    <?php echo $my_review ? "Update Your Review" : "Write a Review"; ?>
                </h3>

                <input
                    type="hidden"
                    name="property_id"
                    value="<?php echo $id; ?>"
                >

                <label for="rating">Select Rating</label>

                <select name="rating" id="rating" required>

                    <option value="">Choose Rating</option>

                    <?php for ($i = 5; $i >= 1; $i--): ?>

                        <option
                            value="<?php echo $i; ?>"
                            <?php
                            if ($my_review && (int)$my_review['rating'] === $i) {
                                echo "selected";
                            }
                            ?>
                        >
                            <?php echo $i; ?> Star(s)
                        </option>

                    <?php endfor; ?>

                </select>

                <label for="review">Write Your Review</label>

                <textarea
                    name="review"
                    id="review"
                    maxlength="1000"
                    placeholder="Share your experience about this house..."
                    required
                ><?php echo htmlspecialchars($my_review['review'] ?? ''); ?></textarea>

                <button
                    type="submit"
                    class="action-button review-submit"
                >
                    <?php echo $my_review ? "Update Review" : "Submit Review"; ?>
                </button>

            </form>

        <?php endif; ?>

        <!-- Display Reviews -->

        <h3>Customer Reviews</h3>

        <?php if ($reviews_result->num_rows > 0): ?>

            <?php while ($review_row = $reviews_result->fetch_assoc()): ?>

                <div class="review-item">

                    <h4>
                        <?php echo htmlspecialchars($review_row['reviewer_name']); ?>
                    </h4>

                    <div class="stars">
                        <?php
                        $user_rating = (int)$review_row['rating'];
                        echo str_repeat("★", $user_rating);
                        echo str_repeat("☆", 5 - $user_rating);
                        ?>
                    </div>

                    <p class="review-text">
                        <?php echo htmlspecialchars($review_row['review']); ?>
                    </p>

                    <div class="review-date">
                        <?php
                        echo date(
                            "d M Y",
                            strtotime($review_row['created_at'])
                        );
                        ?>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p class="no-reviews">
                No reviews yet. Be the first to review this house!
            </p>

        <?php endif; ?>

    </div>

    <!-- Back Button -->

    <a href="view.php" class="action-button back-button">
        Back to Rental Houses
    </a>

</div>

<!-- Image Zoom and Slider Popup -->

<?php if (!empty($images)): ?>

    <div class="image-popup" id="imagePopup">

        <span class="close-popup" onclick="closeImagePopup()">
            &times;
        </span>

        <button
            type="button"
            class="slider-arrow prev-arrow"
            onclick="changeImage(-1)"
        >
            &#10094;
        </button>

        <img id="popupImage" src="" alt="Large House Image">

        <button
            type="button"
            class="slider-arrow next-arrow"
            onclick="changeImage(1)"
        >
            &#10095;
        </button>

        <div class="image-counter" id="imageCounter"></div>

    </div>

<?php endif; ?>

<script>

const galleryImages = Array.from(
    document.querySelectorAll(".gallery img")
);

let currentImageIndex = 0;

function openImagePopup(index) {

    if (galleryImages.length === 0) {
        return;
    }

    currentImageIndex = index;

    showCurrentImage();

    document.getElementById("imagePopup").style.display = "flex";
}

function showCurrentImage() {

    const popupImage = document.getElementById("popupImage");

    popupImage.src = galleryImages[currentImageIndex].src;

    document.getElementById("imageCounter").textContent =
        (currentImageIndex + 1) + " / " + galleryImages.length;
}

function changeImage(direction) {

    if (galleryImages.length === 0) {
        return;
    }

    currentImageIndex += direction;

    if (currentImageIndex >= galleryImages.length) {
        currentImageIndex = 0;
    }

    if (currentImageIndex < 0) {
        currentImageIndex = galleryImages.length - 1;
    }

    showCurrentImage();
}

function closeImagePopup() {

    const popup = document.getElementById("imagePopup");

    if (popup) {
        popup.style.display = "none";
    }
}

const imagePopup = document.getElementById("imagePopup");

if (imagePopup) {

    imagePopup.addEventListener("click", function(event) {

        if (event.target === imagePopup) {
            closeImagePopup();
        }

    });

}

document.addEventListener("keydown", function(event) {

    if (!imagePopup || imagePopup.style.display !== "flex") {
        return;
    }

    if (event.key === "Escape") {
        closeImagePopup();
    }

    if (event.key === "ArrowRight") {
        changeImage(1);
    }

    if (event.key === "ArrowLeft") {
        changeImage(-1);
    }

});

</script>

<?php

$reviews_stmt->close();

include __DIR__ . '/../includes/footer.php';

?>
