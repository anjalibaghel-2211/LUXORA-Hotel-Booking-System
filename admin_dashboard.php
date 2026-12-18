
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../config/db.php";
// Admin Session Verification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

include '../includes/header.php';
// Dashboard Statistics

$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bookings"
))['total'];

$confirmed_bookings = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE booking_status = 'Confirmed'"
))['total'];

$cancelled_bookings = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE booking_status = 'Cancelled'"
))['total'];

$total_revenue = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(total_price) AS revenue FROM bookings WHERE booking_status = 'Confirmed'"
))['revenue'] ?? 0;

// Refund Statistics

$total_refund_cases = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bookings
     WHERE booking_status = 'Cancelled'"
))['total'];

$refund_pending = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bookings
     WHERE refund_status = 'Full Refund Eligible'"
))['total'];

$refund_processed = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bookings
     WHERE refund_status = 'Refund Processed'"
))['total'];

$refund_not_eligible = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bookings
     WHERE booking_status = 'Cancelled'
     AND refund_status = 'Not Eligible'"
))['total'];

// Monthly Revenue Report

$monthly_revenue = mysqli_query($conn, "
    SELECT
        DATE_FORMAT(created_at, '%Y-%m') AS revenue_month,
        SUM(total_price) AS revenue,
        COUNT(*) AS total_bookings
    FROM bookings
    WHERE booking_status = 'Confirmed'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY revenue_month ASC
    LIMIT 12
");

?>

<!-- ADMIN HOME VIDEO -->

<section class="hero">

    <video class="hero-video" autoplay muted loop playsinline>
        <source src="/hotel_booking/video/luxora.mp4" type="video/mp4">
    </video>

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <span class="hero-tag">WELCOME BACK, ADMIN</span>

        <h2>Your Hotel.<br>Your Control.</h2>

        <p>Manage LUXORA with ease and excellence.</p>

    </div>

</section>
<section class="admin-stats">

    <h2>Booking Overview</h2>

    <div class="stats-container">

        <div class="stat-card">
            <h3>Total Bookings</h3>
            <p><?php echo $total_bookings; ?></p>
        </div>

        <div class="stat-card">
            <h3>Confirmed Bookings</h3>
            <p><?php echo $confirmed_bookings; ?></p>
        </div>

        <div class="stat-card">
            <h3>Cancelled Bookings</h3>
            <p><?php echo $cancelled_bookings; ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p>₹<?php echo number_format((float)$total_revenue, 2); ?></p>
        </div>

    </div>

</section>

<section class="admin-stats">
    <h2>Refund Overview</h2>

    <div class="stats-container">

        <div class="stat-card">
            <h3>Total Refund Cases</h3>
            <p><?php echo $total_refund_cases; ?></p>
        </div>

        <div class="stat-card">
            <h3>Refund Pending</h3>
            <p><?php echo $refund_pending; ?></p>
        </div>

        <div class="stat-card">
            <h3>Refund Processed</h3>
            <p><?php echo $refund_processed; ?></p>
        </div>

        <div class="stat-card">
            <h3>Not Eligible</h3>
            <p><?php echo $refund_not_eligible; ?></p>
        </div>

    </div>
</section>

<section class="admin-stats">

    <h2>Monthly Revenue Report</h2>

<div style="text-align: right; margin: 15px 3%;">
    <a href="export_revenue.php" class="export-btn">
        Export Revenue Report (CSV)
    </a>
</div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Total Bookings</th>
                    <th>Revenue</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($monthly_revenue) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($monthly_revenue)) { ?>
                        <tr>
                            <td>
                                <?php
                                echo date("F Y", strtotime($row['revenue_month'] . "-01"));
                                ?>
                            </td>

                            <td>
                                <?php echo $row['total_bookings']; ?>
                            </td>

                            <td>
                                ₹<?php echo number_format((float)$row['revenue'], 2); ?>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="3">No revenue records available.</td>
                    </tr>

                <?php } ?>
            </tbody>
        </table>
    </div>

</section>

<section class="admin-options">

    <h2>Hotel Management</h2>
    <p>Manage all your hotel activities from one place.</p>

    <div class="admin-card-container">

        <div class="admin-card">
            <h3>Manage Rooms</h3>
            <p>Add new rooms, update room details and manage availability.</p>
            <a href="admin_rooms.php">Manage Rooms</a>
        </div>

<div class="admin-card">
    <h3>Manage Reviews</h3>
    <p>View guest feedback, ratings and manage submitted reviews.</p>
    <a href="admin_reviews.php">Manage Reviews</a>
</div>

        <div class="admin-card">
            <h3>Manage Bookings</h3>
            <p>View guest bookings and manage booking status.</p>
            <a href="admin_bookings.php">View Bookings</a>
        </div>

        
<div class="admin-card">
    <h3>Manage Users</h3>
    <p>View guest accounts, manage account status and check booking history.</p>
    <a href="admin_users.php">Manage Users</a>
</div>



<div class="admin-card">
    <h3>Manage Food Menu</h3>
    <p>Add food items and manage the restaurant menu.</p>
    <a href="admin_food.php">Manage Food</a>
</div>


<div class="admin-card">
    <h3>Manage Food Orders</h3>
    <p>View guest food orders and update their status.</p>
    <a href="admin_food_orders.php" class="admin-btn">
        Manage Orders
    </a>
</div>

    </div>

</section>
<?php include '../includes/footer.php'; ?>
