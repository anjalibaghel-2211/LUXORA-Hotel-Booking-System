<?php
session_start();
require_once "config/db.php";

// Guest Login Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$message = "";

// Fetch cart items
$ids = array_map('intval', array_keys($cart));
$id_list = implode(',', $ids);

$result = mysqli_query($conn, "
    SELECT * FROM food_items
    WHERE food_id IN ($id_list)
    AND status = 'Available'
");

$foods = [];
$total = 0;

while ($food = mysqli_fetch_assoc($result)) {
    $food['quantity'] = (int)$cart[$food['food_id']];
    $food['subtotal'] = $food['price'] * $food['quantity'];
    $total += $food['subtotal'];
    $foods[] = $food;
}

if (empty($foods)) {
    header("Location: cart.php");
    exit;
}

// Place Order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {

    $order_type = $_POST['order_type'] ?? '';

    $room_id = null;
    $table_number = null;

    if (!in_array($order_type, ['Room Service', 'Restaurant Dine-in'], true)) {
        $message = "Please select a valid order type.";
    } elseif ($order_type === 'Room Service') {

        $room_id = (int)($_POST['room_id'] ?? 0);

        $room_check = mysqli_prepare($conn, "
            SELECT room_id FROM bookings
            WHERE user_id = ?
            AND room_id = ?
            AND booking_status = 'Confirmed'
            AND check_out_date > CURDATE()
            LIMIT 1
        ");

        mysqli_stmt_bind_param($room_check, "ii", $_SESSION['user_id'], $room_id);
        mysqli_stmt_execute($room_check);

        if (mysqli_stmt_get_result($room_check)->num_rows === 0) {
            $message = "Please select a room with an active booking.";
        }

    } else {
        $table_number = trim($_POST['table_number'] ?? '');

        if ($table_number === '') {
            $message = "Please enter your restaurant table number.";
        }
    }

    if ($message === "") {

        mysqli_begin_transaction($conn);

        try {

            $user_id = (int)$_SESSION['user_id'];

            $stmt = mysqli_prepare($conn, "
                INSERT INTO food_orders
                (user_id, order_type, room_id, table_number, total_amount)
                VALUES (?, ?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $stmt,
                "isiss",
                $user_id,
                $order_type,
                $room_id,
                $table_number,
                $total
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Order could not be saved.");
            }

            $order_id = mysqli_insert_id($conn);

            $item_stmt = mysqli_prepare($conn, "
                INSERT INTO food_order_items
                (order_id, food_id, food_name, quantity, price)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($foods as $food) {

                $food_id = (int)$food['food_id'];
                $food_name = $food['food_name'];
                $quantity = (int)$food['quantity'];
                $price = (float)$food['price'];

                mysqli_stmt_bind_param(
                    $item_stmt,
                    "iisid",
                    $order_id,
                    $food_id,
                    $food_name,
                    $quantity,
                    $price
                );

                if (!mysqli_stmt_execute($item_stmt)) {
                    throw new Exception("Order item could not be saved.");
                }
            }

            mysqli_commit($conn);

            unset($_SESSION['cart']);

            header("Location: my_food_orders.php?success=1");
            exit;

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = "Order failed. Please try again.";
        }
    }
}

// Fetch guest's active rooms
$room_stmt = mysqli_prepare($conn, "
    SELECT DISTINCT r.room_id, r.room_number, r.room_type
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id = ?
    AND b.booking_status = 'Confirmed'
    AND b.check_out_date > CURDATE()
");

mysqli_stmt_bind_param($room_stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($room_stmt);
$rooms = mysqli_stmt_get_result($room_stmt);

include "includes/header.php";
?>

<section class="cart-page food-checkout-page">

    <h1>Food Order Checkout</h1>

    <?php if ($message !== "") { ?>
        <p class="error-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <h2>Order Summary</h2>

    <?php foreach ($foods as $food) { ?>
        <p>
            <?php echo htmlspecialchars($food['food_name']); ?>
            × <?php echo $food['quantity']; ?>
            — ₹<?php echo number_format($food['subtotal'], 2); ?>
        </p>
    <?php } ?>

    <h2>Total: ₹<?php echo number_format($total, 2); ?></h2>

    <form method="POST">

        <label>Order Type</label>

        <select name="order_type" id="order_type" required>
            <option value="">Select Order Type</option>
            <option value="Room Service">Room Service</option>
            <option value="Restaurant Dine-in">Restaurant Dine-in</option>
        </select>

        <div id="room_field" style="display:none;">
            <label>Select Your Room</label>

            <select name="room_id">
                <option value="">Select Room</option>

                <?php while ($room = mysqli_fetch_assoc($rooms)) { ?>
                    <option value="<?php echo $room['room_id']; ?>">
                        Room <?php echo htmlspecialchars($room['room_number']); ?>
                        (<?php echo htmlspecialchars($room['room_type']); ?>)
                    </option>
                <?php } ?>

            </select>
        </div>

        <div id="table_field" style="display:none;">
            <label>Restaurant Table Number</label>
            <input type="text" name="table_number">
        </div>

        <button type="submit" name="place_order">
            Place Order
        </button>

    </form>

</section>

<script>
document.getElementById('order_type').addEventListener('change', function () {

    document.getElementById('room_field').style.display =
        this.value === 'Room Service' ? 'block' : 'none';

    document.getElementById('table_field').style.display =
        this.value === 'Restaurant Dine-in' ? 'block' : 'none';

});
</script>

<?php include "includes/footer.php"; ?>