<?php

// --- Database credentials for local XAMPP environment ---
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "1stops";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>