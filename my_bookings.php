<?php
session_start();
require_once "config/db.php";

// Guest Login Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";




   
// Cancel Booking with 48-Hour Refund Policy
if (isset($_GET['cancel'])) {

    $booking_id = (int) $_GET['cancel'];

    // Fetch booking details
    $check_stmt = mysqli_prepare($conn, "
        SELECT check_in_date, booking_status
        FROM bookings
        WHERE booking_id = ? AND user_id = ?
    ");

    mysqli_stmt_bind_param($check_stmt, "ii", $booking_id, $user_id);
    mysqli_stmt_execute($check_stmt);

    $booking_result = mysqli_stmt_get_result($check_stmt);
    $cancel_booking = mysqli_fetch_assoc($booking_result);

    if ($cancel_booking && $cancel_booking['booking_status'] == 'Confirmed') {

        $check_in_time = new DateTime($cancel_booking['check_in_date']);
        $now = new DateTime();

        $hours_left = ($check_in_time->getTimestamp() - $now->getTimestamp()) / 3600;

        if ($hours_left >= 48) {
            $refund_status = 'Full Refund Eligible';
        } else {
            $refund_status = 'Not Eligible';
        }

        $cancel_stmt = mysqli_prepare($conn, "
            UPDATE bookings
            SET booking_status = 'Cancelled',
                refund_status = ?
            WHERE booking_id = ?
            AND user_id = ?
            AND booking_status = 'Confirmed'
        ");

        mysqli_stmt_bind_param(
            $cancel_stmt,
            "sii",
            $refund_status,
            $booking_id,
            $user_id
        );

        mysqli_stmt_execute($cancel_stmt);
        mysqli_stmt_close($cancel_stmt);
    }

    mysqli_stmt_close($check_stmt);

    header("Location: my_bookings.php");
    exit;
}

// Fetch Guest Bookings
$stmt = mysqli_prepare($conn, "
    SELECT
        bookings.booking_id,
        bookings.check_in_date,
        bookings.check_out_date,
        bookings.total_price,
        bookings.booking_status,
        bookings.refund_status,
        rooms.room_number,
        rooms.room_type
    FROM bookings
    INNER JOIN rooms ON bookings.room_id = rooms.room_id
    WHERE bookings.user_id = ?
    ORDER BY bookings.created_at ASC
");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

include "includes/header.php";
?>

<section class="my-bookings-section">

    <h2>My Bookings</h2>

    <?php if (isset($_GET['review']) && $_GET['review'] == 'success') { ?>
        <p class="success-message">
            Your review has been submitted successfully!
        </p>
    <?php } ?>
<div class="table-responsive">

    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($booking = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>
                        <?php echo $booking['booking_id']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($booking['room_number']); ?>
                        (<?php echo htmlspecialchars($booking['room_type']); ?>)
                    </td>

                    <td>
                        <?php echo $booking['check_in_date']; ?>
                    </td>

                    <td>
                        <?php echo $booking['check_out_date']; ?>
                    </td>

                    <td>
                        ₹<?php echo $booking['total_price']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($booking['booking_status']); ?>
                    </td>

                    <td>

                        <?php if ($booking['booking_status'] == 'Confirmed') { ?>

                            <a href="my_bookings.php?cancel=<?php echo $booking['booking_id']; ?>"
                               onclick="return confirm('Are you sure you want to cancel this booking?')">
                                Cancel
                            </a>

                    <?php } elseif ($booking['booking_status'] == 'Cancelled') { ?>

    Cancelled
    <br><br>

    <strong>Refund Status:</strong>
    <?php echo htmlspecialchars($booking['refund_status']); ?>

<?php } ?>


                        <?php if ($booking['booking_status'] == 'Confirmed') { ?>

    <br><br>

    <a href="invoice.php?booking_id=<?php echo $booking['booking_id']; ?>"
       class="view-invoice-btn">
        View Invoice
    </a>

<?php } ?>

                        <?php
                        // Check whether review already exists
                        $review_check = mysqli_prepare($conn, "
                            SELECT review_id
                            FROM reviews
                            WHERE booking_id = ?
                            AND user_id = ?
                        ");

                        mysqli_stmt_bind_param(
                            $review_check,
                            "ii",
                            $booking['booking_id'],
                            $user_id
                        );

                        mysqli_stmt_execute($review_check);

                        $review_result = mysqli_stmt_get_result($review_check);

                        $review_exists = mysqli_num_rows($review_result) > 0;

                        mysqli_stmt_close($review_check);
                        ?>

                        <?php
                        if (
                            $booking['booking_status'] == 'Confirmed' &&
                            $booking['check_out_date'] <= date('Y-m-d')
                        ) {
                        ?>

                            <br><br>

                            <?php if ($review_exists) { ?>

                                <span>Review Submitted</span>

                            <?php } else { ?>

                                <a href="review.php?booking_id=<?php echo $booking['booking_id']; ?>">
                                    Write Review
                                </a>

                            <?php } ?>

                        <?php } ?>

                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="7">No bookings found.</td>
            </tr>

        <?php } ?>

        </tbody>
    </table>
</div>

</section>

<?php
mysqli_stmt_close($stmt);
include "includes/footer.php";
?>