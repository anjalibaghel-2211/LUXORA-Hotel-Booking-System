
<?php
session_start();
require_once "config/db.php";

// Fetch available food items
$query = mysqli_query($conn, "
    SELECT *
    FROM food_items
    WHERE status = 'Available'
    ORDER BY FIELD(category, 'Breakfast', 'Lunch', 'Dinner', 'Snacks', 'Beverages'), food_name ASC
");

if (!$query) {
    die("Unable to load food menu.");
}

// Food image mapping
$food_images = [
    'Paneer Butter Masala' => 'paneer-butter-masala.jpg',
    'Masala Dosa' => 'masala-dosa.jpg',
    'Aloo Paratha' => 'aloo-paratha.jpg',
    'Paneer Paratha' => 'paneer-paratha.jpg',
    'Idli Sambhar' => 'idli-sambhar.jpg',
    'Veg Sandwich' => 'veg-sandwich.jpg',
    'Poha' => 'poha.jpg',
    'Dal Makhani' => 'dal-makhani.jpg',
    'Shahi Paneer' => 'shahi-paneer.jpg',
    'Veg Biryani' => 'veg-biryani.jpg',
    'Butter Naan' => 'butter-naan.jpg',
    'Chicken Biryani' => 'chicken-biryani.jpg',
    'Kadai Paneer' => 'kadai-paneer.jpg',
    'Mix Veg' => 'mix-veg.jpg',
    'Dal Tadka' => 'dal-tadka.jpg',
    'Chicken Curry' => 'chicken-curry.jpg',
    'Tandoori Roti' => 'tandoori-roti.jpg',
    'Jeera Rice' => 'jeera-rice.jpg',
    'Veg Steamed Momos' => 'veg-momos.jpg',
    'Paneer Momos' => 'paneer-momos.jpg',
    'Chicken Momos' => 'chicken-momos.jpg',
    'French Fries' => 'french-fries.jpg',
    'Veg Spring Roll' => 'veg-spring-roll.jpg',
    'Cheese Sandwich' => 'cheese-sandwich.jpg',
    'Hakka Noodles' => 'hakka-noodles.jpg',
    'Tea' => 'tea.jpg',
    'Coffee' => 'coffee.jpg',
    'Cold Coffee' => 'cold-coffee.jpg',
    'Fresh Lime Soda' => 'fresh-lime-soda.jpg',
    'Mango Shake' => 'mango-shake.jpg'
];

// Add Food to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    $food_id = (int) $_POST['food_id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $check = mysqli_prepare($conn, "
        SELECT food_id FROM food_items
        WHERE food_id = ? AND status = 'Available'
    ");

    mysqli_stmt_bind_param($check, "i", $food_id);
    mysqli_stmt_execute($check);

    if (mysqli_stmt_get_result($check)->num_rows > 0) {
        $_SESSION['cart'][$food_id] =
            ($_SESSION['cart'][$food_id] ?? 0) + 1;
    }

    header("Location: food_menu.php");
    exit;
}

// Add Food to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    $food_id = (int) $_POST['food_id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $check = mysqli_prepare($conn, "
        SELECT food_id FROM food_items
        WHERE food_id = ? AND status = 'Available'
    ");

    mysqli_stmt_bind_param($check, "i", $food_id);
    mysqli_stmt_execute($check);

    $result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['cart'][$food_id] =
            ($_SESSION['cart'][$food_id] ?? 0) + 1;
    }

    header("Location: food_menu.php");
    exit;
}

$foods = [];
while ($row = mysqli_fetch_assoc($query)) {
    $foods[] = $row;
}

include "includes/header.php";
?>

<section class="food-menu-page">
    <div class="food-menu-heading">
        <h1>Explore Our Food Menu</h1>
        <p>Delicious flavours, freshly prepared for you.</p>
    </div>

    <?php
    $categories = ['Breakfast', 'Lunch', 'Dinner', 'Snacks', 'Beverages'];

    foreach ($categories as $category) {
        $category_foods = array_filter($foods, function ($food) use ($category) {
            return $food['category'] === $category;
        });

        if (empty($category_foods)) {
            continue;
        }
    ?>

        <div class="food-category-section">
            <h2><?php echo htmlspecialchars($category); ?></h2>

            <div class="food-menu-grid">

                <?php foreach ($category_foods as $food) {
                    $food_name = $food['food_name'];

                    $image = $food_images[$food_name] ?? '';

             $image_path = $image
    ? "images/food/" . $image
    : "";

                    $image_exists = $image &&
                        file_exists(__DIR__ . "/images/food/" . $image);
                ?>

                    <div class="food-menu-card">

                        <?php if ($image_exists) { ?>
                            <img
                                src="<?php echo htmlspecialchars($image_path); ?>"
                                alt="<?php echo htmlspecialchars($food_name); ?>"
                            >
                        <?php } else { ?>
                            <div class="food-image-placeholder">
                                🍽️
                            </div>
                        <?php } ?>

                        <div class="food-menu-details">

                            <span class="food-type-badge <?php echo strtolower($food['food_type']); ?>">
                                <?php echo htmlspecialchars($food['food_type']); ?>
                            </span>

                            <h3><?php echo htmlspecialchars($food_name); ?></h3>

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    $food['description'] ?: 'Freshly prepared with quality ingredients.'
                                );
                                ?>
                            </p>

                            <div class="food-menu-bottom">
                                <strong>₹<?php echo number_format((float)$food['price'], 2); ?></strong>
                                <span>Available</span>

<form method="POST" action="food_menu.php">
    <input type="hidden" name="food_id"
           value="<?php echo (int)$food['food_id']; ?>">

    <button type="submit" name="add_to_cart" class="add-cart-btn">
        + Add to Cart
    </button>
</form>

                            </div>



                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>

    <?php } ?>

</section>

<?php include "includes/footer.php"; ?>