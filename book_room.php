
<?php
session_start();
require_once "config/db.php";

$message = "";

// Login Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check Guest Account Status
$user_id = $_SESSION['user_id'];

// Fetch Guest Details
$guest_stmt = mysqli_prepare($conn, "
    SELECT full_name, email
    FROM users
    WHERE user_id = ?
");

mysqli_stmt_bind_param($guest_stmt, "i", $user_id);
mysqli_stmt_execute($guest_stmt);

$guest_result = mysqli_stmt_get_result($guest_stmt);
$guest = mysqli_fetch_assoc($guest_result);

$status_stmt = mysqli_prepare($conn, "
    SELECT account_status
    FROM users
    WHERE user_id = ? AND role = 'guest'
");

mysqli_stmt_bind_param($status_stmt, "i", $user_id);
mysqli_stmt_execute($status_stmt);

$status_result = mysqli_stmt_get_result($status_stmt);
$user = mysqli_fetch_assoc($status_result);

if (!$user || $user['account_status'] !== 'Active') {
    unset($_SESSION['user_id'], $_SESSION['full_name']);

    die("Your account is inactive. Please contact the hotel administrator.");
}

// Required Details Check
if (
    !isset($_GET['room_id']) ||
    !isset($_GET['check_in_date']) ||
    !isset($_GET['check_out_date'])
) {
    header("Location: index.php");
    exit;
}

$room_id = (int) $_GET['room_id'];
$check_in = $_GET['check_in_date'];
$check_out = $_GET['check_out_date'];

// Validate Dates
$start = DateTime::createFromFormat('!Y-m-d', $check_in);
$end = DateTime::createFromFormat('!Y-m-d', $check_out);

if (
    !$start ||
    !$end ||
    $start->format('Y-m-d') !== $check_in ||
    $end->format('Y-m-d') !== $check_out ||
    $start < new DateTime('today') ||
    $end <= $start
) {
    die("Invalid dates. Please search again.");
}

// Fetch Room
$stmt = mysqli_prepare($conn, "
    SELECT * FROM rooms
    WHERE room_id = ? AND status = 'Available'
");

mysqli_stmt_bind_param($stmt, "i", $room_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$room = mysqli_fetch_assoc($result);

if (!$room) {
    die("Room not found or unavailable.");
}

// Calculate Price
$nights = $start->diff($end)->days;
$total_price = $nights * $room['price_per_night'];

// Check Existing Booking
$check = mysqli_prepare($conn, "
    SELECT booking_id
    FROM bookings
    WHERE room_id = ?
    AND booking_status = 'Confirmed'
    AND check_in_date < ?
    AND check_out_date > ?
");

mysqli_stmt_bind_param(
    $check,
    "iss",
    $room_id,
    $check_out,
    $check_in
);

mysqli_stmt_execute($check);
$check_result = mysqli_stmt_get_result($check);

$room_booked = mysqli_num_rows($check_result) > 0;

if ($room_booked) {
    $message = "Sorry! This room is already booked for these dates.";
}

// Confirm Booking
if (isset($_POST['confirm_booking']) && !$room_booked) {

    // Check Account Status Again Before Booking
    $status_stmt = mysqli_prepare($conn, "
        SELECT account_status
        FROM users
        WHERE user_id = ? AND role = 'guest'
    ");

    mysqli_stmt_bind_param($status_stmt, "i", $user_id);
    mysqli_stmt_execute($status_stmt);

    $status_result = mysqli_stmt_get_result($status_stmt);
    $user = mysqli_fetch_assoc($status_result);

    if (!$user || $user['account_status'] !== 'Active') {

        unset($_SESSION['user_id'], $_SESSION['full_name']);

        die("Your account is inactive. Please contact the hotel administrator.");

    } else {

        // Check Availability Again Before Booking
        $check = mysqli_prepare($conn, "
            SELECT booking_id
            FROM bookings
            WHERE room_id = ?
            AND booking_status = 'Confirmed'
            AND check_in_date < ?
            AND check_out_date > ?
        ");

        mysqli_stmt_bind_param(
            $check,
            "iss",
            $room_id,
            $check_out,
            $check_in
        );

        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Sorry! This room has already been booked.";

        } else {

            $stmt = mysqli_prepare($conn, "
                INSERT INTO bookings
                (user_id, room_id, check_in_date, check_out_date, total_price, booking_status)
                VALUES (?, ?, ?, ?, ?, 'Confirmed')
            ");

            mysqli_stmt_bind_param(
                $stmt,
                "iissd",
                $user_id,
                $room_id,
                $check_in,
                $check_out,
                $total_price
            );

if (mysqli_stmt_execute($stmt)) {

    $booking_id = mysqli_insert_id($conn);

    header("Location: invoice.php?booking_id=" . $booking_id);
    exit;

}

             else {

                $message = "Booking failed. Please try again.";

            }
        }
    }

}
include "includes/header.php";
?>

<section class="booking-confirm-page">

    <div class="booking-confirm-card">

        <h2>Confirm Your Booking</h2>

        <div class="booking-details">

<h3>Guest Details</h3>

<p>
    Guest Name:
    <?php echo htmlspecialchars($guest['full_name']); ?>
</p>

<p>
    Email:
    <?php echo htmlspecialchars($guest['email']); ?>
</p>

<hr>

<p>
    Room:
    <?php echo htmlspecialchars($room['room_number']); ?>
</p>

<p>
    Type:
    <?php echo htmlspecialchars($room['room_type']); ?>
</p>

<p>
    Check-in:
    <?php echo htmlspecialchars($check_in); ?>
</p>

<p>
    Check-out:
    <?php echo htmlspecialchars($check_out); ?>
</p>

<p>
    Nights:
    <?php echo $nights; ?>
</p>

<p>
    Price Per Night:
    ₹<?php echo number_format($room['price_per_night'], 2); ?>
</p>

<p>
    Total:
    ₹<?php echo number_format($total_price, 2); ?>
</p>

        <div class="refund-policy-box">

    <h3>Cancellation & Refund Policy</h3>

    <p>
        ✔ Cancellation at least 48 hours before check-in:
        <strong>Full Refund Eligible</strong>
    </p>

    <p>
        ✘ Cancellation within 48 hours of check-in:
        <strong>No Refund</strong>
    </p>

    <p class="refund-note">
        Please review our cancellation policy carefully before confirming your booking.
        Refund eligibility is calculated automatically at the time of cancellation.
    </p>

</div>

<?php if (!empty($message)) { ?>

    <p style="color:red;">
        <?php echo htmlspecialchars($message); ?>
    </p>

<?php } ?>

<?php if (!$room_booked) { ?>

    <form method="POST">

        <button type="submit" name="confirm_booking">
            Confirm Booking
        </button>

    </form>

<?php } ?>

<a href="index.php">Back to Home</a>

        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>
