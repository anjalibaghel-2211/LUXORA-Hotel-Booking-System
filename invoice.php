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
    : 0;

// Fetch Confirmed Booking and Guest Details
$stmt = mysqli_prepare($conn, "
    SELECT
        bookings.booking_id,
        bookings.check_in_date,
        bookings.check_out_date,
        bookings.total_price,
        bookings.booking_status,
        bookings.created_at,
        users.full_name,
        users.email,
        rooms.room_number,
        rooms.room_type,
        rooms.price_per_night
    FROM bookings
    INNER JOIN users ON bookings.user_id = users.user_id
    INNER JOIN rooms ON bookings.room_id = rooms.room_id
    WHERE bookings.booking_id = ?
    AND bookings.user_id = ?
");

mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking || $booking['booking_status'] != 'Confirmed') {
    die("Invoice not available.");
}

$start = new DateTime($booking['check_in_date']);
$end = new DateTime($booking['check_out_date']);

$nights = $start->diff($end)->days;

include "includes/header.php";
?>

<section class="invoice-section">

    <div class="invoice-actions">
        <button onclick="window.print()">Print Invoice</button>

        <button onclick="window.print()">Save as PDF</button>
    </div>

    <div class="invoice-card">

        <div class="invoice-header">
            <h1>LUXORA</h1>
            <p>STAY IN COMFORT. EXPERIENCE LUXURY.</p>
            <h2>BOOKING INVOICE</h2>
        </div>

        <hr>

        <div class="invoice-details">

            <div>
                <h3>Guest Details</h3>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($booking['full_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($booking['email']); ?>
                </p>
            </div>

            <div>
                <h3>Invoice Details</h3>

                <p>
                    <strong>Invoice No:</strong>
                    LUX-<?php echo $booking['booking_id']; ?>
                </p>

                <p>
                    <strong>Booking ID:</strong>
                    <?php echo $booking['booking_id']; ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?php echo htmlspecialchars($booking['booking_status']); ?>
                </p>

                <p>
                    <strong>Booking Date:</strong>
                    <?php echo date('d-m-Y', strtotime($booking['created_at'])); ?>
                </p>
            </div>

        </div>

        <h3>Stay Details</h3>

        <table class="invoice-table">

            <thead>
                <tr>
                    <th>Description</th>
                    <th>Details</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>Room Number</td>
                    <td><?php echo htmlspecialchars($booking['room_number']); ?></td>
                </tr>

                <tr>
                    <td>Room Type</td>
                    <td><?php echo htmlspecialchars($booking['room_type']); ?></td>
                </tr>

                <tr>
                    <td>Check-in</td>
                    <td><?php echo $booking['check_in_date']; ?></td>
                </tr>

                <tr>
                    <td>Check-out</td>
                    <td><?php echo $booking['check_out_date']; ?></td>
                </tr>

                <tr>
                    <td>Total Nights</td>
                    <td><?php echo $nights; ?></td>
                </tr>

                <tr>
                    <td>Price Per Night</td>
                    <td>₹<?php echo number_format($booking['price_per_night'], 2); ?></td>
                </tr>

                <tr class="invoice-total">
                    <td>Grand Total</td>
                    <td>₹<?php echo number_format($booking['total_price'], 2); ?></td>
                </tr>

            </tbody>

        </table>

        <div class="invoice-footer">
            <h3>Thank You for Choosing LUXORA!</h3>
            <p>We look forward to welcoming you.</p>
        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>