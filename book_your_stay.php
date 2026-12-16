<?php
session_start();
require_once "config/db.php";

$message = "";
$check_in = "";
$check_out = "";
$dates_valid = false;

// Check dates
if (isset($_GET['check_in_date'], $_GET['check_out_date'])) {

    $check_in = $_GET['check_in_date'];
    $check_out = $_GET['check_out_date'];

    $start = DateTime::createFromFormat('!Y-m-d', $check_in);
    $end = DateTime::createFromFormat('!Y-m-d', $check_out);

    if (
        $start &&
        $end &&
        $start->format('Y-m-d') === $check_in &&
        $end->format('Y-m-d') === $check_out &&
        $start >= new DateTime('today') &&
        $end > $start
    ) {
        $dates_valid = true;
    } else {
        $message = "Please select valid check-in and check-out dates.";
    }
}

// Selected Room Type
$room_type = $_GET['room_type'] ?? 'Any Room';

$allowed_types = [
    'Any Room',
    'Single',
    'Double',
    'Deluxe',
    'Suite'
];

if (!in_array($room_type, $allowed_types, true)) {
    $room_type = 'Any Room';
}

// Fetch matching available rooms
$sql = "
    SELECT r.*
    FROM rooms r
    WHERE r.status = 'Available'
";

if ($room_type !== 'Any Room') {
    $sql .= " AND r.room_type = ?";
}

if ($dates_valid) {
    $sql .= "
        AND NOT EXISTS (
            SELECT 1
            FROM bookings b
            WHERE b.room_id = r.room_id
            AND b.booking_status = 'Confirmed'
            AND b.check_in_date < ?
            AND b.check_out_date > ?
        )
    ";
}

$sql .= " ORDER BY r.room_id ASC";

$stmt = mysqli_prepare($conn, $sql);

if ($dates_valid && $room_type !== 'Any Room') {

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $room_type,
        $check_out,
        $check_in
    );

} elseif ($dates_valid) {

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $check_out,
        $check_in
    );

} elseif ($room_type !== 'Any Room') {

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $room_type
    );
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$images = [
    'Single' => 'images/single.jpg',
    'Double' => 'images/double.jpg',
    'Deluxe' => 'images/deluxe.jpg',
    'Suite' => 'images/suite.jpg'
];

include "includes/header.php";
?>

<section class="stay-page">

    <div class="stay-heading">
        <h1>Book Your Stay</h1>
        <p>Choose your perfect room and enjoy a luxurious experience at LUXORA.</p>
    </div>

    <!-- DATE SEARCH -->

    <div class="stay-search" id="booking-dates">

        <h2>Check Room Availability</h2>

      <form method="GET">

    

    <div>
        <label>Check-in Date</label>
        <input type="date"
               name="check_in_date"
               min="<?php echo date('Y-m-d'); ?>"
               value="<?php echo htmlspecialchars($check_in); ?>"
               required>
    </div>

    <div>
        <label>Check-out Date</label>
        <input type="date"
               name="check_out_date"
               min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
               value="<?php echo htmlspecialchars($check_out); ?>"
               required>
    </div>

<div>
    <label>Room Type</label>

   <select name="room_type">

    <option value="Any Room"
        <?php if ($room_type == 'Any Room') echo 'selected'; ?>>
        Any Room
    </option>

    <option value="Single"
        <?php if ($room_type == 'Single') echo 'selected'; ?>>
        Single Room
    </option>

    <option value="Double"
        <?php if ($room_type == 'Double') echo 'selected'; ?>>
        Double Room
    </option>

    <option value="Deluxe"
        <?php if ($room_type == 'Deluxe') echo 'selected'; ?>>
        Deluxe Room
    </option>

    <option value="Suite"
        <?php if ($room_type == 'Suite') echo 'selected'; ?>>
        Suite Room
    </option>

</select>

</div>


    <button type="submit">Search Rooms</button>

</form>

        <?php if ($message !== "") { ?>
            <p class="stay-message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

    </div>

    <!-- ROOM CARDS -->

    <div class="stay-rooms">

        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

            <?php while ($room = mysqli_fetch_assoc($result)) { ?>

                <?php
                $room_type = $room['room_type'];
                $image = 'images/single.jpg';

                foreach ($images as $key => $path) {
                    if (stripos($room_type, $key) !== false) {
                        $image = $path;
                        break;
                    }
                }
                ?>

                <div class="stay-room-card">

                    <img src="<?php echo htmlspecialchars($image); ?>"
                         alt="<?php echo htmlspecialchars($room_type); ?>">

                    <div class="stay-room-content">

                        <h2>
                            <?php echo htmlspecialchars($room_type); ?>
                        </h2>

                        <p class="room-number">
                            Room No. <?php echo htmlspecialchars($room['room_number']); ?>
                        </p>

                <?php

$room_facilities = [

    1 => [
        'Single Comfortable Bed',
        'Ceiling Fan',
        'Free Wi-Fi',
        'Attached Bathroom'
    ],

    // Premium Double Room - 105 (₹3,000)
6 => [
    'Queen Size Bed',
    'Air Conditioning',
    'Smart LED TV',
    'High-Speed Wi-Fi',
    'Mini Refrigerator',
    'Tea & Coffee Maker',
    'Premium Bathroom',
    'Room Service'
],

    2 => [
        'Double Bed',
        'Air Conditioning',
        'Free Wi-Fi',
        'Attached Bathroom',
        'Wardrobe'
    ],

    // Premium Double Room - 105 (₹3,000)

    7 => [
        'Single Comfortable Bed',
        'Air Conditioning',
        'Free Wi-Fi',
        'Smart TV',
        'Attached Bathroom'
    ],

    4 => [
        'Premium King Size Bed',
        'Air Conditioning',
        'Smart TV',
        'Mini Refrigerator',
        'Tea & Coffee Maker',
        'Premium Bathroom'
    ],

    3 => [
        'Luxury King Size Bed',
        'Separate Living Area',
        'Premium Smart TV',
        'Mini Bar',
        'Luxury Bathroom',
        'Complimentary Breakfast',
        '24/7 Room Service'
    ]

];

$facilities = $room_facilities[$room['room_id']] ?? [];

?>    

<div class="room-facilities">

    <h4>Room Facilities</h4>

    <ul>
        <?php foreach ($facilities as $facility) { ?>
            <li>✓ <?php echo htmlspecialchars($facility); ?></li>
        <?php } ?>
    </ul>

</div>

                        <h3>
                            ₹<?php echo number_format($room['price_per_night'], 2); ?>
                            <span>/ Night</span>
                        </h3>

                        <?php if ($dates_valid) { ?>

                            <?php
                            $booking_url = "book_room.php?room_id=" .
                                $room['room_id'] .
                                "&check_in_date=" . urlencode($check_in) .
                                "&check_out_date=" . urlencode($check_out);
                            ?>

                            <?php if (isset($_SESSION['user_id'])) { ?>

                                <a class="stay-book-btn"
                                   href="<?php echo htmlspecialchars($booking_url); ?>">
                                    Book Now
                                </a>

                            <?php } else { ?>

                                <a class="stay-book-btn"
                                   href="login.php"
                                   onclick="alert('Please login first to book your stay.');">
                                    Book Now
                                </a>

                            <?php } ?>

                        <?php } else { ?>

                            <a class="stay-book-btn"
                               href="#booking-dates">
                                Select Dates to Book
                            </a>

                        <?php } ?>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No rooms are currently available.</p>

        <?php } ?>

    </div>

</section>

<?php include "includes/footer.php"; ?>