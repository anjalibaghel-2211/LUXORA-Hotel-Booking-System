<?php
session_start();
require_once "config/db.php";

// Remove item
if (isset($_GET['remove'])) {
    $food_id = (int) $_GET['remove'];
    unset($_SESSION['cart'][$food_id]);

    header("Location: cart.php");
    exit;
}

// Update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {

    foreach ($_POST['quantity'] as $food_id => $quantity) {

        $food_id = (int) $food_id;
        $quantity = (int) $quantity;

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$food_id]);
        } else {
            $_SESSION['cart'][$food_id] = min($quantity, 20);
        }
    }

    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$foods = [];
$total = 0;

if (!empty($cart)) {

    $ids = array_map('intval', array_keys($cart));
    $id_list = implode(',', $ids);

    $result = mysqli_query($conn, "
        SELECT * FROM food_items
        WHERE food_id IN ($id_list)
        AND status = 'Available'
    ");

    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $cart[$row['food_id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];

        $total += $row['subtotal'];
        $foods[] = $row;
    }
}

include "includes/header.php";
?>

<section class="cart-page">

    <h1>My Shopping Cart</h1>

    <?php if (empty($foods)) { ?>

        <p>Your cart is empty.</p>
        <a href="food_menu.php">Explore Food Menu</a>

    <?php } else { ?>

        <form method="POST">
<div class="cart-table-wrapper">
            <table class="cart-table">
                <tr>
                    <th>Food Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($foods as $food) { ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($food['food_name']); ?>
                        </td>

                        <td>₹<?php echo number_format($food['price'], 2); ?></td>

                        <td>
                            <input type="number"
                                   name="quantity[<?php echo $food['food_id']; ?>]"
                                   value="<?php echo $food['quantity']; ?>"
                                   min="0"
                                   max="20">
                        </td>

                        <td>₹<?php echo number_format($food['subtotal'], 2); ?></td>

                        <td>
                            <a href="cart.php?remove=<?php echo $food['food_id']; ?>">
                                Remove
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            </table>
</div>
            <h2>Total: ₹<?php echo number_format($total, 2); ?></h2>

            <button type="submit" name="update_cart">
                Update Cart
            </button>
            <a href="place_food_order.php" class="checkout-btn">
    Proceed to Checkout
</a>

        </form>

    <?php } ?>

</section>

<?php include "includes/footer.php"; ?>