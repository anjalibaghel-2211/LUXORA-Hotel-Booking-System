<?php
session_start();
require_once "config/db.php";

// Fetch available rooms
$result = mysqli_query($conn, "
    SELECT * FROM rooms
    WHERE status = 'Available'
    ORDER BY room_id ASC
");

// Fetch latest guest reviews
$reviews_result = mysqli_query($conn, "
    SELECT reviews.rating,
           reviews.review,
           reviews.created_at,
           users.full_name
    FROM reviews
    INNER JOIN users ON reviews.user_id = users.user_id
    ORDER BY reviews.created_at DESC
    LIMIT 6
");

// Room images
$images = [
    'Single' => 'images/single.jpg',
    'Double' => 'images/double.jpg',
    'Deluxe' => 'images/deluxe.jpg',
    'Suite' => 'images/suite.jpg'
];
?>

<?php include "includes/header.php"; ?>


<!-- HERO VIDEO SECTION -->

<section class="hero">

    <video class="hero-video" autoplay muted loop playsinline>
        <source src="/hotel_booking/video/luxora.mp4" type="video/mp4">
    </video>

    <div class="hero-overlay"></div>

</section>


<!-- ROOMS SECTION -->

<section class="rooms-section">

    <div class="section-heading">

        <span>OUR ACCOMMODATIONS</span>

        <h2>Explore Our Beautiful Rooms</h2>

        <p>Discover comfort and luxury in every stay.</p>

    </div>


    <div class="rooms-container">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($room = mysqli_fetch_assoc($result)) {

                $type = $room['room_type'];

                $image = $images[$type] ?? 'images/single.jpg';

            ?>

                <div class="room-card">

                    <img
                        src="<?php echo htmlspecialchars($image); ?>"
                        alt="<?php echo htmlspecialchars($type); ?> Room"
                        class="room-image"
                    >

                    <div class="room-details">

                        <h3>
                            <?php echo htmlspecialchars($type); ?> Room
                        </h3>

                        <p class="room-description">
                            <?php echo htmlspecialchars($room['description']); ?>
                        </p>

                        <p class="room-price">
                            ₹<?php echo number_format($room['price_per_night'], 2); ?>
                            / Night
                        </p>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No rooms are currently available.</p>

        <?php } ?>

    </div>

</section>


<!-- ABOUT SECTION -->

<section class="about-section">

    <div class="section-heading">

        <span>ABOUT LUXORA</span>

        <h2>Experience Luxury Like Never Before</h2>

        <p>
            LUXORA offers a perfect combination of comfort,
            elegance and exceptional hospitality.
            Our goal is to make every stay memorable.
        </p>

    </div>

</section>


<!-- GUEST REVIEWS SECTION -->

<section class="guest-reviews-section">

    <div class="section-heading">
        <span>GUEST EXPERIENCES</span>
        <h2>What Our Guests Say</h2>
        <p>Real experiences shared by our valued guests.</p>
    </div>

    <div class="reviews-container">

        <?php if ($reviews_result && mysqli_num_rows($reviews_result) > 0) { ?>

            <?php while ($review = mysqli_fetch_assoc($reviews_result)) { ?>

                <div class="guest-review-card">

                    <div class="review-stars">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            echo $i <= (int)$review['rating'] ? '★' : '☆';
                        }
                        ?>
                    </div>

                    <p class="guest-review-text">
                        "<?php echo htmlspecialchars($review['review']); ?>"
                    </p>

                    <h3>
                        <?php echo htmlspecialchars($review['full_name']); ?>
                    </h3>

                    <span class="review-date">
                        <?php echo date('d M Y', strtotime($review['created_at'])); ?>
                    </span>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="no-reviews">
                Guest reviews will appear here soon.
            </p>

        <?php } ?>

    </div>

</section>


<!-- WHY CHOOSE US -->

<section class="why-choose-section">

    <div class="section-heading">

        <span>WHY CHOOSE US</span>

        <h2>Experience the LUXORA Difference</h2>

    </div>

    <div class="rooms-container">

        <div class="room-card">
            <div class="room-details">
                <h3>Luxury Comfort</h3>
                <p>Enjoy comfortable rooms and a relaxing atmosphere.</p>
            </div>
        </div>

        <div class="room-card">
            <div class="room-details">
                <h3>Quality Hospitality</h3>
                <p>Experience welcoming service throughout your stay.</p>
            </div>
        </div>

        <div class="room-card">
            <div class="room-details">
                <h3>Memorable Stay</h3>
                <p>Make every moment of your stay special with LUXORA.</p>
            </div>
        </div>

    </div>

</section>


<?php include "includes/footer.php"; ?>