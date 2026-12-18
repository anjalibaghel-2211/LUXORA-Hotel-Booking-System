
<?php
session_start();
require_once "../config/db.php";

// Admin Session Verification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

// DELETE REVIEW
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review'])) {

    $review_id = (int) $_POST['review_id'];

    $stmt = mysqli_prepare($conn, "
        DELETE FROM reviews
        WHERE review_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $review_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_reviews.php?deleted=1");
        exit;
    } else {
        $message = "Unable to delete review.";
    }
}

if (isset($_GET['deleted'])) {
    $message = "Review deleted successfully.";
}

// FETCH ALL REVIEWS
$result = mysqli_query($conn, "
    SELECT
        reviews.review_id,
        reviews.rating,
        reviews.review,
        reviews.created_at,
        users.full_name,
        users.email,
        bookings.booking_id
    FROM reviews
    LEFT JOIN users
        ON reviews.user_id = users.user_id
    LEFT JOIN bookings
        ON reviews.booking_id = bookings.booking_id
    ORDER BY reviews.created_at ASC
");

include "../includes/header.php";
?>

<style>
.admin-reviews {
    padding: 50px 7%;
    background: #f8f6f2;
    min-height: 70vh;
}

.admin-reviews h2 {
    text-align: center;
    color: #b18a45;
    margin-bottom: 30px;
}

.review-table-container {
    overflow-x: auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.07);
}

.review-table {
    width: 100%;
    border-collapse: collapse;
}

.review-table th {
    background: #b18a45;
    color: white;
    padding: 14px;
    white-space: nowrap;
}

.review-table td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.review-table tr:hover {
    background: #faf8f4;
}

.review-rating {
    color: #d5a23e;
    font-size: 18px;
    white-space: nowrap;
}

.delete-review-btn {
    background: #c0392b;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
}

.delete-review-btn:hover {
    background: #962d22;
}

.review-message {
    text-align: center;
    color: #238443;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .admin-reviews {
        padding: 30px 12px;
    }

    .admin-reviews h2 {
        font-size: 23px;
        margin-bottom: 20px;
    }

    .review-table-container {
        padding: 10px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .review-table {
        min-width: 900px;
    }

    .review-table th,
    .review-table td {
        padding: 10px;
        font-size: 12px;
    }

    .delete-review-btn {
        padding: 8px 12px;
        font-size: 12px;
    }
}

</style>

<section class="admin-reviews">

    <h2>Guest Reviews</h2>

    <?php if ($message !== "") { ?>
        <p class="review-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div class="review-table-container">

        <table class="review-table">

            <thead>
                <tr>
                    <th>Review ID</th>
                    <th>Guest Name</th>
                    <th>Email</th>
                    <th>Booking ID</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                  <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                    <?php while ($review = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>
                                <?php echo (int)$review['review_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($review['full_name'] ?? 'Unknown'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($review['email'] ?? ''); ?>
                            </td>

                            <td>
                                <?php echo (int)$review['booking_id']; ?>
                            </td>

                            <td class="review-rating">
                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    echo ($i <= (int)$review['rating']) ? '★' : '☆';
                                }
                                ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($review['review']); ?>
                            </td>

                            <td>
                                <?php
                                echo date(
                                    'd M Y',
                                    strtotime($review['created_at'])
                                );
                                ?>
                            </td>

                            <td>
                                <form method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this review?');">

                                    <input
                                        type="hidden"
                                        name="review_id"
                                        value="<?php echo (int)$review['review_id']; ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="delete_review"
                                        class="delete-review-btn"
                                    >
                                        Delete
                                    </button>

                                </form>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="8">
                            No reviews submitted yet.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</section>

<?php include "../includes/footer.php"; ?>