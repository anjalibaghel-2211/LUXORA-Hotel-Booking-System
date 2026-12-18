
<?php
session_start();
include '../config/db.php';

// Admin Session Verification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['add_room'])) {

    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $price = $_POST['price_per_night'];
    $description = $_POST['description'];

    $sql = "INSERT INTO rooms
            (room_number, room_type, price_per_night, description)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssds",
        $room_number,
        $room_type,
        $price,
        $description
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Room added successfully!";
    } else {
        $message = "Error: Room number may already exist.";
    }
}
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = mysqli_prepare($conn, "DELETE FROM rooms WHERE room_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: admin_rooms.php");
    exit;
}
    // Edit Room
if (isset($_POST['update_room'])) {

    $id = $_POST['room_id'];
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $price = $_POST['price_per_night'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $sql = "UPDATE rooms SET
            room_number = ?,
            room_type = ?,
            price_per_night = ?,
            description = ?,
            status = ?
            WHERE room_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssdssi",
        $room_number,
        $room_type,
        $price,
        $description,
        $status,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Room updated successfully!";
    } else {
        $message = "Error updating room.";
    }
}

$editData = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM rooms WHERE room_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $editResult = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($editResult);
}

$result = mysqli_query($conn, "SELECT * FROM rooms");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Room Management</title>
    <link rel="stylesheet" href="../style.css">

<style>
@media (max-width: 768px) {
    body {
        padding: 15px;
        overflow-x: hidden;
    }

    h1 {
        font-size: 25px;
        text-align: center;
    }

    h2 {
        font-size: 20px;
    }

    form {
        width: 100%;
        box-sizing: border-box;
    }

    form input,
    form select,
    form textarea,
    form button {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        margin-bottom: 12px;
    }

    table {
        display: block;
        width: 100%;
        overflow-x: auto;
        white-space: nowrap;
        font-size: 13px;
    }

    th, td {
        padding: 8px;
    }
}
</style>


</head>

<body>

<h1>Admin Room Management</h1>

<p><?php echo $message; ?></p>

<h2>Add New Room</h2>

<form method="POST">

    <label>Room Number:</label>
    <input type="text" name="room_number"
value="<?php echo $editData['room_number'] ?? ''; ?>" required>

    <label>Room Type:</label>
    <select name="room_type" required>
    <option value="Single" <?php if(($editData['room_type'] ?? '') == 'Single') echo 'selected'; ?>>Single</option>

    <option value="Double" <?php if(($editData['room_type'] ?? '') == 'Double') echo 'selected'; ?>>Double</option>

    <option value="Suite" <?php if(($editData['room_type'] ?? '') == 'Suite') echo 'selected'; ?>>Suite</option>

    <option value="Deluxe" <?php if(($editData['room_type'] ?? '') == 'Deluxe') echo 'selected'; ?>>Deluxe</option>
</select>

    <label>Price Per Night:</label>
   <input type="number" name="price_per_night"
value="<?php echo $editData['price_per_night'] ?? ''; ?>"
step="0.01" required>

    <label>Description:</label>
    <textarea name="description"><?php echo $editData['description'] ?? ''; ?></textarea>
    <label>Status:</label>
<select name="status">
    <option value="Available"
        <?php if(($editData['status'] ?? '') == 'Available') echo 'selected'; ?>>
        Available
    </option>

    <option value="Maintenance"
        <?php if(($editData['status'] ?? '') == 'Maintenance') echo 'selected'; ?>>
        Maintenance
    </option>
</select>
   <?php if ($editData) { ?>

    <input type="hidden" name="room_id"
           value="<?php echo $editData['room_id']; ?>">

    <button type="submit" name="update_room">Update Room</button>

<?php } else { ?>

    <button type="submit" name="add_room">Add Room</button>

<?php } ?>
</form>

<h2>All Rooms</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Room Number</th>
    <th>Room Type</th>
    <th>Price</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($room = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $room['room_id']; ?></td>
    <td><?php echo $room['room_number']; ?></td>
    <td><?php echo $room['room_type']; ?></td>
    <td>₹<?php echo $room['price_per_night']; ?></td>
    <td><?php echo $room['status']; ?></td>
<td>
    <a href="admin_rooms.php?edit=<?php echo $room['room_id']; ?>">
        Edit
    </a>

    |

    <a href="admin_rooms.php?delete=<?php echo $room['room_id']; ?>"
       onclick="return confirm('Are you sure you want to delete this room?')">
        Delete
    </a>
</td>
</tr>

<?php } ?>

</table>

<br>

<a href="../index.php">Back to Home</a>

<style>
@media (max-width: 768px) {
    body {
        padding: 15px;
        overflow-x: hidden;
    }

    form {
        width: 100%;
    }

    input, select, textarea, button {
        max-width: 100%;
        box-sizing: border-box;
    }

    table {
        display: block;
        width: 100%;
        overflow-x: auto;
        white-space: nowrap;
    }
}
</style>

</body>
</html>