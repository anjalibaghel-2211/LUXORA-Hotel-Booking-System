<?php
session_start();
require_once "../config/db.php";

// Admin Login Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Update Order Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {

    $order_id = (int)$_POST['order_id'];
    $status = $_POST['order_status'];

    $allowed_statuses = [
        'Pending',
        'Preparing',
        'Ready',
        'Completed',
        'Cancelled'
    ];

    if (in_array($status, $allowed_statuses, true)) {

        $update = mysqli_prepare($conn, "
            UPDATE food_orders
            SET order_status = ?
            WHERE order_id = ?
        ");

        mysqli_stmt_bind_param($update, "si", $status, $order_id);
        mysqli_stmt_execute($update);
    }

    header("Location: admin_food_orders.php");
    exit;
}

// Fetch Food Orders
$orders = mysqli_query($conn, "
    SELECT fo.*, u.full_name, u.email, r.room_number
    FROM food_orders fo
    JOIN users u ON fo.user_id = u.user_id
    LEFT JOIN rooms r ON fo.room_id = r.room_id
    ORDER BY fo.created_at DESC
");

include "../includes/header.php";
?>

<section class="admin-section">

    <h1>Manage Food Orders</h1>

    <?php if (mysqli_num_rows($orders) === 0) { ?>

        <p>No food orders available yet.</p>

    <?php } else { ?>

        <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

            <div class="food-order-card">

                <h2>Order #<?php echo $order['order_id']; ?></h2>

                <p>
                    <strong>Guest:</strong>
                    <?php echo htmlspecialchars($order['full_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($order['email']); ?>
                </p>

                <p>
                    <strong>Order Type:</strong>
                    <?php echo htmlspecialchars($order['order_type']); ?>
                </p>

                <p>
                    <strong>Room / Table:</strong>
                    <?php
                    echo $order['order_type'] === 'Room Service'
                        ? htmlspecialchars($order['room_number'] ?? 'N/A')
                        : htmlspecialchars($order['table_number'] ?? 'N/A');
                    ?>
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
                        — ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </p>

                <?php } ?>

                <h3>
                    Total: ₹<?php echo number_format($order['total_amount'], 2); ?>
                </h3>

                <p>
                    <strong>Order Date:</strong>
                    <?php echo htmlspecialchars($order['created_at']); ?>
                </p>

                <form method="POST">

                    <input type="hidden" name="order_id"
                           value="<?php echo (int)$order['order_id']; ?>">

                    <label>Update Order Status:</label>

                    <select name="order_status">
                        <?php
                        $statuses = [
                            'Pending',
                            'Preparing',
                            'Ready',
                            'Completed',
                            'Cancelled'
                        ];

                        foreach ($statuses as $status) {
                        ?>
                            <option value="<?php echo $status; ?>"
                                <?php echo $order['order_status'] === $status ? 'selected' : ''; ?>>
                                <?php echo $status; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <button type="submit" name="update_status">
                        Update Status
                    </button>

                </form>

            </div>

        <?php } ?>

    <?php } ?>

</section>

<style>
@media (max-width: 768px) {
    .admin-section {
        padding: 20px 12px;
    }

    .admin-section > h1 {
        font-size: 24px;
        text-align: center;
    }

    .food-order-card {
        padding: 15px;
        margin: 15px 0;
        width: 100%;
        box-sizing: border-box;
    }

    .food-order-card h2 {
        font-size: 19px;
    }

    .food-order-card h3 {
        font-size: 16px;
    }

    .food-order-card p {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .food-order-card form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .food-order-card select,
    .food-order-card button {
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
    }
}
</style>
<style>
@media (max-width: 768px) {
    .admin-section {
        width: 100%;
        padding: 20px 12px;
        box-sizing: border-box;
    }

    .admin-section h1 {
        font-size: 25px;
    }

    .food-order-card {
        width: 100%;
        max-width: 100%;
        padding: 18px;
        margin-bottom: 18px;
        box-sizing: border-box;
    }

    .food-order-card h2 {
        font-size: 21px;
    }

    .food-order-card p {
        overflow-wrap: anywhere;
        font-size: 14px;
    }

    .food-order-card form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .food-order-card select,
    .food-order-card button {
        width: 100%;
        min-height: 42px;
        box-sizing: border-box;
    }
}
</style>
<?php include "../includes/footer.php"; ?>