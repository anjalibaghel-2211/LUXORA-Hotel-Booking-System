<?php

$conn = mysqli_connect("localhost", "root", "", "hotel_management_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>