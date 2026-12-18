<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/db.php";

// Admin Login Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// Add Food Item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_food'])) {

    $food_name = trim($_POST['food_name']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $food_type = $_POST['food_type'];
    $price = (float) $_POST['price'];
    $image = trim($_POST['image']);

    if ($food_name === "" || $price <= 0) {
        $message = "Please enter a valid food name and price.";
    } else {

        $stmt = mysqli_prepare($conn, "
            INSERT INTO food_items
            (food_name, description, category, food_type, price, image)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "ssssds",
            $food_name,
            $description,
            $category,
            $food_type,
            $price,
            $image
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin_food.php?success=1");
            exit();
        } else {
            $message = "Unable to add food item.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Update Food Item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_food'])) {

    $food_id = (int) $_POST['food_id'];
    $food_name = trim($_POST['food_name']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $food_type = $_POST['food_type'];
    $price = (float) $_POST['price'];
    $image = trim($_POST['image']);

    if ($food_id <= 0 || $food_name === "" || $price <= 0) {
        $message = "Please enter valid food details.";
    } else {

        $stmt = mysqli_prepare($conn, "
            UPDATE food_items
            SET food_name = ?,
                description = ?,
                category = ?,
                food_type = ?,
                price = ?,
                image = ?
            WHERE food_id = ?
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "ssssdsi",
            $food_name,
            $description,
            $category,
            $food_type,
            $price,
            $image,
            $food_id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin_food.php?updated=1");
            exit();
        } else {
            $message = "Unable to update food item.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Delete Food Item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_food'])) {

    $food_id = (int) $_POST['food_id'];

    $stmt = mysqli_prepare($conn, "
        DELETE FROM food_items WHERE food_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $food_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_food.php?deleted=1");
        exit();
    } else {
        $message = "Unable to delete food item.";
    }

    mysqli_stmt_close($stmt);
}

// Change Food Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {

    $food_id = (int) $_POST['food_id'];

    $stmt = mysqli_prepare($conn, "
        UPDATE food_items
        SET status = CASE
            WHEN status = 'Available' THEN 'Unavailable'
            ELSE 'Available'
        END
        WHERE food_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $food_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_food.php?status=1");
        exit();
    } else {
        $message = "Unable to change food status.";
    }

    mysqli_stmt_close($stmt);
}

// Success Messages
if (isset($_GET['success'])) {
    $message = "Food item added successfully!";
}

if (isset($_GET['updated'])) {
    $message = "Food item updated successfully!";
}

if (isset($_GET['deleted'])) {
    $message = "Food item deleted successfully!";
}

if (isset($_GET['status'])) {
    $message = "Food status updated successfully!";
}

// Fetch Food Item for Editing
$edit_food = null;

if (isset($_GET['edit'])) {

    $edit_id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn, "
        SELECT * FROM food_items WHERE food_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $edit_food = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
}

// Fetch Food Items
$foods = mysqli_query($conn, "
    SELECT * FROM food_items
    ORDER BY food_id ASC
");

include '../includes/header.php';
?>

<section class="admin-stats">

    <h2>Restaurant Food Management</h2>

    <?php if ($message !== "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <h3>
        <?php echo $edit_food ? "Edit Food Item" : "Add New Food Item"; ?>
    </h3>

    <form method="POST">

        <?php if ($edit_food) { ?>
            <input type="hidden" name="food_id"
                   value="<?php echo $edit_food['food_id']; ?>">
        <?php } ?>

        <input type="text" name="food_name"
               placeholder="Food Name"
               value="<?php echo htmlspecialchars($edit_food['food_name'] ?? ''); ?>"
               required>

        <textarea name="description"
                  placeholder="Food Description"><?php
            echo htmlspecialchars($edit_food['description'] ?? '');
        ?></textarea>

        <select name="category" required>
            <option value="">Select Category</option>

            <?php
            $categories = ['Breakfast', 'Lunch', 'Dinner', 'Snacks','Beverages'];

            foreach ($categories as $category) {
                $selected = (($edit_food['category'] ?? '') === $category)
                    ? 'selected' : '';

                echo "<option value=\"$category\" $selected>$category</option>";
            }
            ?>
        </select>

        <select name="food_type" required>
            <option value="">Select Food Type</option>

            <option value="Veg"
                <?php echo (($edit_food['food_type'] ?? '') === 'Veg') ? 'selected' : ''; ?>>
                Vegetarian
            </option>

            <option value="Non-Veg"
                <?php echo (($edit_food['food_type'] ?? '') === 'Non-Veg') ? 'selected' : ''; ?>>
                Non-Vegetarian
            </option>
        </select>

        <input type="number" name="price"
               placeholder="Price"
               min="1" step="0.01"
               value="<?php echo htmlspecialchars($edit_food['price'] ?? ''); ?>"
               required>

        <input type="text" name="image"
               placeholder="Image path (optional)"
               value="<?php echo htmlspecialchars($edit_food['image'] ?? ''); ?>">

        <?php if ($edit_food) { ?>

            <button type="submit" name="update_food">
                Update Food Item
            </button>

            <a href="admin_food.php">Cancel Edit</a>

        <?php } else { ?>

            <button type="submit" name="add_food">
                Add Food Item
            </button>

        <?php } ?>

    </form>

    <h3>Food Items Management</h3>

    <div class="table-container">

        <table>

            <tr>
                <th>ID</th>
                <th>Food Name</th>
                <th>Category</th>
                <th>Food Type</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php if (mysqli_num_rows($foods) > 0) { ?>

                <?php while ($food = mysqli_fetch_assoc($foods)) { ?>

                    <tr>

                        <td><?php echo $food['food_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($food['food_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($food['category']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($food['food_type']); ?>
                        </td>

                        <td>
                            ₹<?php echo number_format($food['price'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($food['status']); ?>
                        </td>

                        <td>

                            <a href="admin_food.php?edit=<?php echo $food['food_id']; ?>">
                                Edit
                            </a>

                            <form method="POST" style="display:inline;">

                                <input type="hidden" name="food_id"
                                       value="<?php echo $food['food_id']; ?>">

                                <button type="submit" name="toggle_status">
                                    <?php
                                    echo ($food['status'] === 'Available')
                                        ? 'Deactivate' : 'Activate';
                                    ?>
                                </button>

                            </form>

                            <form method="POST" style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this food item?');">

                                <input type="hidden" name="food_id"
                                       value="<?php echo $food['food_id']; ?>">

                                <button type="submit" name="delete_food">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7">No food items added yet.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</section>

<style>
@media (max-width: 768px) {
    .admin-stats {
        padding: 20px 12px;
        width: 100%;
        overflow: hidden;
    }

    .admin-stats h2 {
        font-size: 23px;
        text-align: center;
    }

    .admin-stats h3 {
        font-size: 18px;
        margin: 20px 0 12px;
    }

    .admin-stats form:not([style]) {
        width: 100%;
    }

    .admin-stats input,
    .admin-stats textarea,
    .admin-stats select {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        margin-bottom: 10px;
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-container table {
        min-width: 750px;
    }

    .table-container th,
    .table-container td {
        padding: 9px;
        font-size: 12px;
        white-space: nowrap;
    }
}
</style>
<style>
@media (max-width: 768px) {
    .admin-stats {
        width: 100%;
        padding: 22px 12px;
        box-sizing: border-box;
    }

    .admin-stats h2 {
        font-size: 24px;
    }

    .admin-stats h3 {
        font-size: 19px;
        margin-top: 22px;
    }

    .admin-stats form:not([style]) {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .admin-stats input,
    .admin-stats textarea,
    .admin-stats select,
    .admin-stats button {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-container table {
        min-width: 700px;
    }

    .table-container th,
    .table-container td {
        white-space: nowrap;
        padding: 10px;
        font-size: 13px;
    }
}
</style>

<?php include '../includes/footer.php'; ?>