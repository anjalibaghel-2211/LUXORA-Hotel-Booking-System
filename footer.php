<?php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
?>

<footer class="luxora-footer">

    <div class="footer-main">

        <!-- About -->
        <div class="footer-about">
            <h2>LUXORA</h2>
            <p class="footer-tagline">Stay in Comfort. Experience Luxury.</p>

            <p>
                Experience a perfect blend of comfort, elegance and
                exceptional hospitality. At LUXORA, every stay is
                designed to make you feel special.
            </p>

        </div>

        <!-- Useful Links -->
        <div class="footer-links">
            <h3>Useful Links</h3>
            <a href="index.php">Home</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>

        <!-- Room Links -->
        <div class="footer-links">
            <h3>Our Rooms</h3>
            <a href="index.php#rooms">Single Room</a>
            <a href="index.php#rooms">Double Room</a>
            <a href="index.php#rooms">Deluxe Room</a>
            <a href="index.php#rooms">Suite Room</a>
        </div>

        <!-- Contact -->
        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p>📍 Vijay Nagar, Indore, Madhya Pradesh</p>
            <p>📞 +91 8675748384</p>
            <p>✉️ info@luxora.com</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 LUXORA Luxury Hotel. All Rights Reserved.</p>
    </div>

</footer>

<?php
}
?>