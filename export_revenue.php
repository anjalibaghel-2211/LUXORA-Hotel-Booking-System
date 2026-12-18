<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/db.php";

// Admin Session Verification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// CSV Download Headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=LUXORA_Revenue_Report.csv');

$output = fopen('php://output', 'w');

// Excel UTF-8 Support
fwrite($output, "\xEF\xBB\xBF");

// CSV Headings
fputcsv($output, ['Month', 'Total Bookings', 'Revenue']);

// Fetch Revenue Data
$result = mysqli_query($conn, "
    SELECT
        DATE_FORMAT(created_at, '%Y-%m') AS revenue_month,
        SUM(total_price) AS revenue,
        COUNT(*) AS total_bookings
    FROM bookings
    WHERE booking_status = 'Confirmed'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY revenue_month DESC
    LIMIT 12
");

// Add Rows
while ($row = mysqli_fetch_assoc($result)) {

    fputcsv($output, [
        date("F Y", strtotime($row['revenue_month'] . "-01")),
        $row['total_bookings'],
        $row['revenue']
    ]);
}

fclose($output);
exit();

?>