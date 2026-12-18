<?php
session_start();
require_once "../config/db.php";

// Admin Session Verification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// Activate / Deactivate Guest Account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {

    $user_id = (int)$_POST['user_id'];
    $new_status = $_POST['new_status'];

    if ($user_id > 0 && in_array($new_status, ['Active', 'Inactive'], true)) {

        $stmt = mysqli_prepare($conn, "
            UPDATE users
            SET account_status = ?
            WHERE user_id = ? AND role = 'guest'
        ");

        mysqli_stmt_bind_param($stmt, "si", $new_status, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Guest account status updated successfully!";
        } else {
            $message = "Unable to update account status.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Fetch Guest Users
$sql = "SELECT user_id, full_name, email, account_status
        FROM users
        WHERE role = 'guest'
        ORDER BY user_id ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users | LUXORA</title>

    <link rel="stylesheet" href="../style.css">

    <style>
        .users-section {
            padding: 50px 7%;
            min-height: 75vh;
            background: #f8f6f2;
        }

        .users-section h1 {
            text-align: center;
            color: #b18a45;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 35px;
        }

        .users-table-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .users-table th {
            background: #b18a45;
            color: white;
            padding: 15px;
        }

        .users-table td {
            padding: 14px 15px;
            border-bottom: 1px solid #eee;
            color: #444;
        }

        .users-table tr:hover {
            background: #faf8f4;
        }

        .user-count {
            margin-bottom: 18px;
            color: #555;
            font-weight: bold;
        }

        .status-active {
            color: green;
            font-weight: bold;
        }

        .status-inactive {
            color: #c0392b;
            font-weight: bold;
        }

        .status-btn {
            padding: 9px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .deactivate-btn {
            background: #c0392b;
        }

        .activate-btn {
            background: #218838;
        }

        .status-btn:hover {
            opacity: 0.85;
        }

        .message {
            text-align: center;
            color: #218838;
            margin-bottom: 20px;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            .users-section {
                padding: 30px 4%;
            }

            .users-table-container {
                padding: 12px;
            }
        }

        @media (max-width: 768px) {
    .users-section {
        padding: 30px 4%;
    }

    .users-section h1 {
        font-size: 24px;
    }

    .subtitle {
        font-size: 14px;
        margin-bottom: 22px;
    }

    .users-table-container {
        padding: 12px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .users-table {
        min-width: 750px;
    }

    .users-table th,
    .users-table td {
        padding: 10px;
        font-size: 12px;
        white-space: nowrap;
    }

    .status-btn {
        padding: 8px 10px;
        font-size: 12px;
    }
}

        
    </style>
</head>

<body>

<?php include "../includes/header.php"; ?>

<section class="users-section">

    <h1>Manage Users</h1>

    <p class="subtitle">
        View and manage registered LUXORA guests.
    </p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div class="users-table-container">

        <p class="user-count">
            Total Registered Guests:
            <?php echo mysqli_num_rows($result); ?>
        </p>

        <table class="users-table">

            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Guest Name</th>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th>Action</th>
                    <th>Bookings</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($user = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?php echo (int)$user['user_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['email']); ?>
                        </td>

                        <td>
                            <?php if ($user['account_status'] === 'Active') { ?>

                                <span class="status-active">Active</span>

                            <?php } else { ?>

                                <span class="status-inactive">Inactive</span>

                            <?php } ?>
                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden"
                                       name="user_id"
                                       value="<?php echo (int)$user['user_id']; ?>">

                                <?php if ($user['account_status'] === 'Active') { ?>

                                    <input type="hidden"
                                           name="new_status"
                                           value="Inactive">

                                    <button type="submit"
                                            name="change_status"
                                            class="status-btn deactivate-btn">
                                        Deactivate
                                    </button>

                                <?php } else { ?>

                                    <input type="hidden"
                                           name="new_status"
                                           value="Active">

                                    <button type="submit"
                                            name="change_status"
                                            class="status-btn activate-btn">
                                        Activate
                                    </button>

                                <?php } ?>

                            </form>

                        </td>
<td>
    <a href="admin_user_bookings.php?user_id=<?php echo (int)$user['user_id']; ?>"
       class="status-btn"
       style="background:#b18a45; text-decoration:none; display:inline-block;">
        View Bookings
    </a>
</td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6" style="text-align:center;">
                        No registered guests found.
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</section>

<?php include "../includes/footer.php"; ?>

</body>
</html>