<?php
session_start();
require_once "config/db.php";

// Login Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "
    SELECT *
    FROM food_orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$orders = mysqli_stmt_get_result($stmt);

include "includes/header.php";
?>

<section class="cart-page">

    <h1>My Food Orders</h1>

    <?php if (isset($_GET['success'])) { ?>
        <p class="success-message">
            Your food order has been placed successfully!
        </p>
    <?php } ?>

    <?php if (mysqli_num_rows($orders) === 0) { ?>

        <p>You haven't placed any food orders yet.</p>
        <a href="food_menu.php">Explore Food Menu</a>

    <?php } else { ?>

        <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

            <div class="food-order-card">

                <h2>Order #<?php echo $order['order_id']; ?></h2>

                <p>
                    <strong>Order Type:</strong>
                    <?php echo htmlspecialchars($order['order_type']); ?>
                </p>

                <?php if ($order['order_type'] === 'Room Service') { ?>
                    <p>
                        <strong>Room ID:</strong>
                        <?php echo (int)$order['room_id']; ?>
                    </p>
                <?php } else { ?>
                    <p>
                        <strong>Table Number:</strong>
                        <?php echo htmlspecialchars($order['table_number']); ?>
                    </p>
                <?php } ?>

                <p>
                    <strong>Order Date:</strong>
                    <?php echo htmlspecialchars($order['created_at']); ?>
                </p>

                <h3>Ordered Items</h3>

                <?php
                $order_id = (int)$order['order_id'];

                $item_stmt = mysqli_prepare($conn, "
                    SELECT food_name, quantity, price
                    FROM food_order_items
                    WHERE order_id = ?
                ");

                mysqli_stmt_bind_param($item_stmt, "i", $order_id);
                mysqli_stmt_execute($item_stmt);

                $items = mysqli_stmt_get_result($item_stmt);

                while ($item = mysqli_fetch_assoc($items)) {
                ?>

                    <p>
                        <?php echo htmlspecialchars($item['food_name']); ?>
                        × <?php echo (int)$item['quantity']; ?>

                        — ₹<?php
                        echo number_format(
                            $item['price'] * $item['quantity'],
                            2
                        );
                        ?>
                    </p>

                <?php } ?>

                <h3>
                    Total: ₹<?php echo number_format($order['total_amount'], 2); ?>
                </h3>

                <p>
                    <strong>Status:</strong>
                    <?php echo htmlspecialchars($order['order_status']); ?>
                </p>

            </div>

        <?php } ?>

    <?php } ?>

</section>

<?php include "includes/footer.php"; ?>