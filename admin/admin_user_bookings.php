
<?php
session_start();
require_once "../config/db.php";

// Admin Session Verification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Get Guest ID
if (!isset($_GET['user_id'])) {
    header("Location: admin_users.php");
    exit();
}

$user_id = (int)$_GET['user_id'];

// Fetch Guest Details
$user_stmt = mysqli_prepare($conn, "
    SELECT full_name, email
    FROM users
    WHERE user_id = ? AND role = 'guest'
");

mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);

$user_result = mysqli_stmt_get_result($user_stmt);
$user = mysqli_fetch_assoc($user_result);

if (!$user) {
    die("Guest not found.");
}

// Fetch Guest Bookings
$stmt = mysqli_prepare($conn, "
    SELECT
        bookings.booking_id,
        bookings.check_in_date,
        bookings.check_out_date,
        bookings.total_price,
        bookings.booking_status,
        rooms.room_number,
        rooms.room_type
    FROM bookings
    INNER JOIN rooms ON bookings.room_id = rooms.room_id
    WHERE bookings.user_id = ?
    ORDER BY bookings.booking_id ASC
");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Bookings | LUXORA</title>
    <link rel="stylesheet" href="../style.css">

    <style>
        .booking-section {
            padding: 50px 7%;
            min-height: 75vh;
            background: #f8f6f2;
        }

        .booking-section h1 {
            text-align: center;
            color: #b18a45;
        }

        .guest-details {
            text-align: center;
            margin: 20px 0 30px;
            color: #555;
        }

        .booking-container {
            background: white;
            padding: 25px;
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
        }

        .booking-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            color: #444;
            text-align: center;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #b18a45;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
@media (max-width: 768px) {
    .booking-section {
        padding: 30px 12px;
    }

    .booking-section h1 {
        font-size: 24px;
    }

    .guest-details {
        margin: 15px 0 22px;
        overflow-wrap: anywhere;
    }

    .booking-container {
        padding: 10px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .booking-table {
        min-width: 750px;
    }

    .booking-table th,
    .booking-table td {
        padding: 10px;
        font-size: 12px;
        white-space: nowrap;
    }

    .back-btn {
        display: block;
        width: fit-content;
        margin: 20px auto;
    }
}

    </style>
</head>

<body>

<?php include "../includes/header.php"; ?>

<section class="booking-section">

    <h1>Guest Booking History</h1>

    <div class="guest-details">
        <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
        <p><?php echo htmlspecialchars($user['email']); ?></p>
    </div>

    <div class="booking-container">

        <table class="booking-table">

            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Room Number</th>
                    <th>Room Type</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($booking = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo (int)$booking['booking_id']; ?></td>
                        <td><?php echo htmlspecialchars($booking['room_number']); ?></td>
                        <td><?php echo htmlspecialchars($booking['room_type']); ?></td>
                        <td><?php echo htmlspecialchars($booking['check_in_date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['check_out_date']); ?></td>
                        <td>₹<?php echo number_format($booking['total_price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($booking['booking_status']); ?></td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7">No bookings found for this guest.</td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <a href="admin_users.php" class="back-btn">Back to Manage Users</a>

</section>

<?php include "../includes/footer.php"; ?>

</body>
</html>
