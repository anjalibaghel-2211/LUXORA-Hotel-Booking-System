<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$booking_id = isset($_GET['booking_id'])
    ? (int) $_GET['booking_id']
    : (int) ($_POST['booking_id'] ?? 0);

$message = "";

// Verify booking
$stmt = mysqli_prepare($conn, "
    SELECT booking_id, check_out_date, booking_status
    FROM bookings
    WHERE booking_id = ? AND user_id = ?
");

mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);

$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (
    !$booking ||
    $booking['booking_status'] !== 'Confirmed' ||
    $booking['check_out_date'] > date('Y-m-d')
) {
    die("You are not eligible to review this booking.");
}

// Check existing review
$stmt = mysqli_prepare($conn, "
    SELECT review_id FROM reviews
    WHERE booking_id = ? AND user_id = ?
");

mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);

$existing_review = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($existing_review) {
    die("You have already submitted a review for this booking.");
}

// Submit review
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $rating = (int) ($_POST['rating'] ?? 0);
    $review = trim($_POST['review'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $message = "Please select a star rating.";
    } elseif ($review === '') {
        $message = "Please write your review.";
    } else {

        $stmt = mysqli_prepare($conn, "
            INSERT INTO reviews (user_id, booking_id, rating, review)
            VALUES (?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iiis",
            $user_id,
            $booking_id,
            $rating,
            $review
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: my_bookings.php?review=success");
            exit;
        } else {
            $message = "Unable to submit review. Please try again.";
        }
    }
}

include "includes/header.php";
?>

<section class="review-section">

    <div class="review-card">

        <h2>Share Your Experience</h2>

        <p>We would love to hear about your stay at LUXORA.</p>

        <?php if ($message !== "") { ?>
            <p class="review-message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST" action="review.php">

            <input type="hidden" name="booking_id"
                   value="<?php echo $booking_id; ?>">

            <label>Rate Your Stay</label>

            <div class="star-rating">

                <input type="radio" name="rating" id="star5" value="5">
                <label for="star5">★</label>

                <input type="radio" name="rating" id="star4" value="4">
                <label for="star4">★</label>

                <input type="radio" name="rating" id="star3" value="3">
                <label for="star3">★</label>

                <input type="radio" name="rating" id="star2" value="2">
                <label for="star2">★</label>

                <input type="radio" name="rating" id="star1" value="1">
                <label for="star1">★</label>

            </div>

            <label>Write Your Review</label>

            <textarea
                name="review"
                rows="5"
                placeholder="Share your experience..."
                required
            ></textarea>

            <button type="submit">Submit Review</button>

        </form>

    </div>

</section>

<?php include "includes/footer.php"; ?>