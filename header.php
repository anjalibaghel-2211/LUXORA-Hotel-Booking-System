<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUXORA | Luxury Hotel Booking</title>
    <link rel="stylesheet" href="/hotel_booking/style.css">
</head>
<body>

<header class="main-header">

    <div class="brand">
        <h1 class="brand-name">LUXORA<span>.</span></h1>
        <p class="brand-tagline">STAY IN COMFORT. EXPERIENCE LUXURY.</p>
    </div>

    <nav>

        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) { ?>
    <a href="/hotel_booking/admin/admin_dashboard.php">Home</a>

    <a href="/hotel_booking/admin/admin_rooms.php">Manage Rooms</a>

    <a href="/hotel_booking/admin/admin_bookings.php">Bookings</a>

    <a href="/hotel_booking/admin/admin_logout.php">Logout</a>

<?php } else { ?>

            <!-- GUEST NAVIGATION -->

            <a href="/hotel_booking/index.php">Home</a>

            <a href="/hotel_booking/book_your_stay.php">Book Your Stay</a>

            <a href="/hotel_booking/food_menu.php">Food Menu</a>

            <a href="/hotel_booking/cart.php">My Cart</a>

            <?php if (isset($_SESSION['user_id'])) { ?>

                <a href="/hotel_booking/my_bookings.php">My Bookings</a>

                <a href="/hotel_booking/logout.php">Logout</a>

            <?php } else { ?>

                <a href="/hotel_booking/login.php">Login</a>

                <a href="/hotel_booking/register.php">Register</a>

            <?php } ?>

            <!-- ADMIN BUTTON -->

          <a href="/hotel_booking/admin/admin_login.php">Admin</a>

        <?php } ?>

    </nav>

</header>

<main>