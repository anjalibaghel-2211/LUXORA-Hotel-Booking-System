
<?php
session_start();
require_once "../config/db.php";

// Admin Session Verification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Admin Cancel Booking with Refund Policy
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {

    $booking_id = (int) $_POST['booking_id'];

    $check_stmt = mysqli_prepare($conn, "
        SELECT check_in_date, booking_status
        FROM bookings
        WHERE booking_id = ?
    ");

    mysqli_stmt_bind_param($check_stmt, "i", $booking_id);
    mysqli_stmt_execute($check_stmt);

    $check_result = mysqli_stmt_get_result($check_stmt);
    $booking_data = mysqli_fetch_assoc($check_result);

    if ($booking_data && in_array($booking_data['booking_status'], ['Confirmed', 'Pending'])) {

        $check_in = new DateTime($booking_data['check_in_date']);
        $now = new DateTime();

        $hours_left = ($check_in->getTimestamp() - $now->getTimestamp()) / 3600;

        $refund_status = ($hours_left >= 48)
            ? 'Full Refund Eligible'
            : 'Not Eligible';

        $cancel_stmt = mysqli_prepare($conn, "
            UPDATE bookings
            SET booking_status = 'Cancelled',
                refund_status = ?
            WHERE booking_id = ?
        ");

        mysqli_stmt_bind_param($cancel_stmt, "si", $refund_status, $booking_id);
        mysqli_stmt_execute($cancel_stmt);
        mysqli_stmt_close($cancel_stmt);
    }

    mysqli_stmt_close($check_stmt);

    header("Location: admin_bookings.php");
    exit;
}

// Admin Mark Refund as Processed
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_refund'])) {

    $booking_id = (int) $_POST['booking_id'];

    $refund_stmt = mysqli_prepare($conn, "
        UPDATE bookings
        SET refund_status = 'Refund Processed'
        WHERE booking_id = ?
        AND booking_status = 'Cancelled'
        AND refund_status = 'Full Refund Eligible'
    ");

    mysqli_stmt_bind_param($refund_stmt, "i", $booking_id);
    mysqli_stmt_execute($refund_stmt);
    mysqli_stmt_close($refund_stmt);

    header("Location: admin_bookings.php");
    exit;
}

// Search bookings
$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT bookings.*,
           users.full_name,
           users.email,
           rooms.room_number,
           rooms.room_type
    FROM bookings
    LEFT JOIN users ON bookings.user_id = users.user_id
    LEFT JOIN rooms ON bookings.room_id = rooms.room_id
";

if ($search !== '') {
    $sql .= "
        WHERE CAST(bookings.booking_id AS CHAR) LIKE ?
        OR users.full_name LIKE ?
        OR users.email LIKE ?
    ";
}

$sql .= " ORDER BY bookings.created_at ASC";

$stmt = mysqli_prepare($conn, $sql);

if ($search !== '') {
    $search_term = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "sss", $search_term, $search_term, $search_term);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);


include "../includes/header.php";
?>

<style>
.booking-section {
    padding: 45px 6%;
    min-height: 75vh;
    background: #f8f6f2;
}

.booking-section h2 {
    text-align: center;
    color: #b18a45;
    margin-bottom: 30px;
}

.booking-table-container {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    overflow-x: auto;
}

.booking-table {
    width: 100%;
    border-collapse: collapse;
}

.booking-table th {
    background: #b18a45;
    color: white;
    padding: 14px;
    white-space: nowrap;
}

.booking-table td {
    padding: 13px;
    text-align: center;
    border-bottom: 1px solid #eee;
    color: #444;
}

.booking-table tr:hover {
    background: #faf8f4;
}

.booking-table button {
    background: #c0392b;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 5px;
    cursor: pointer;
}

.booking-table button:hover {
    opacity: 0.85;
}
.booking-status {
    display: inline-block;
    padding: 6px 13px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.booking-status.confirmed {
    background: #e3f5e8;
    color: #238443;
}

.booking-status.pending {
    background: #fff3d6;
    color: #a87513;
}

.booking-status.cancelled {
    background: #fde5e5;
    color: #c0392b;
}
.cancel-btn {
    background: #c0392b;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: 0.3s;
}

.cancel-btn:hover {
    background: #962d22;
}

.booking-search {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin: 25px auto;
    flex-wrap: wrap;
}

.booking-search input {
    width: 350px;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
}

.booking-search input:focus {
    border-color: #b18a45;
}

.booking-search button {
    background: #b18a45;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 6px;
    cursor: pointer;
}

.booking-search a {
    background: #555;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 6px;
}

@media (max-width: 768px) {

    .booking-section {
        padding: 25px 12px;
    }

    .booking-section h2 {
        font-size: 23px;
        margin-bottom: 20px;
    }

    .booking-search {
        flex-direction: column;
        width: 100%;
        gap: 10px;
        padding: 0 5px;
    }

    .booking-search input,
    .booking-search button,
    .booking-search a {
        width: 100%;
        box-sizing: border-box;
        text-align: center;
    }

    .booking-table-container {
        padding: 10px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .booking-table {
        min-width: 950px;
    }

    .booking-table th,
    .booking-table td {
        padding: 10px;
        font-size: 12px;
        white-space: nowrap;
    }

    .cancel-btn {
        padding: 8px 10px;
        font-size: 12px;
    }
}

@media (max-width: 400px) {

    .booking-section h2 {
        font-size: 20px;
    }

    .booking-table-container {
        padding: 6px;
    }
}

</style>

<section class="booking-section">

<h2>All Bookings</h2>

<form method="GET" class="booking-search">
    <input
        type="text"
        name="search"
        placeholder="Search by Booking ID, Guest Name or Email"
        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
    >
    <button type="submit">Search</button>
    <a href="admin_bookings.php">Reset</a>
</form>

<div class="booking-table-container">

<table class="booking-table">
    <tr>
        <th>Booking ID</th>
        <th>Guest</th>
        <th>Email</th>
        <th>Room</th>
        <th>Check In</th>
        <th>Check Out</th>
        <th>Total Price</th>
        <th>Status</th>
        <th>Refund Status</th>
        <th>Action</th>
    </tr>

    <?php
if (mysqli_num_rows($result) === 0) {
    echo '<tr><td colspan="10" style="text-align:center; padding:25px;">
    No bookings found.
    </td></tr>';
}
?>

    <?php while ($booking = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $booking['booking_id']; ?></td>

        <td><?php echo htmlspecialchars($booking['full_name'] ?? ''); ?></td>
        <td>
    <?php echo htmlspecialchars($booking['email'] ?? ''); ?>
</td>
        <td>
            <?php echo htmlspecialchars($booking['room_number'] ?? ''); ?>
            (<?php echo htmlspecialchars($booking['room_type'] ?? ''); ?>)
        </td>

        <td><?php echo $booking['check_in_date']; ?></td>

        <td><?php echo $booking['check_out_date']; ?></td>

        <td>₹<?php echo $booking['total_price']; ?></td>

       <td>
    <span class="booking-status <?php echo strtolower($booking['booking_status']); ?>">
        <?php echo htmlspecialchars($booking['booking_status']); ?>
    </span>
</td>

        <td>
    <?php echo htmlspecialchars($booking['refund_status'] ?? 'Not Eligible'); ?>
</td>

        <td>
            <?php if ($booking['booking_status'] !== 'Cancelled') { ?>

                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                    <input type="hidden" name="booking_id"
                    value="<?php echo $booking['booking_id']; ?>">

<button type="submit" name="cancel_booking" class="cancel-btn"
        onclick="return confirm('Are you sure you want to cancel this booking?');">
    Cancel
</button>

                </form>

            <?php } else { ?>

    Already Cancelled

    <?php if ($booking['refund_status'] == 'Full Refund Eligible') { ?>

        <br><br>

        <form method="POST"
              onsubmit="return confirm('Mark this refund as processed?');">

            <input type="hidden" name="booking_id"
                   value="<?php echo $booking['booking_id']; ?>">

            <button type="submit"
                    name="process_refund"
                    class="cancel-btn"
                    style="background:#238443;">
                Process Refund
            </button>

        </form>

    <?php } ?>

<?php } ?>

        </td>
    </tr>
    <?php } ?>

</table>
</div>
</section>

<?php include "../includes/footer.php"; ?>
