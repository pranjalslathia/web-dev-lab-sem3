<?php
$host = "127.0.0.1";
$port = 3307;
$user = "root";
$password = "";
$database = "college_db";

$conn = null;
$db_error = "";

if (!function_exists("mysqli_connect")) {
    $db_error = "PHP MySQLi extension is not installed or enabled (install php-mysql).";
} else {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_connect($host, $user, $password, $database, $port);

    if (!$conn) {
        $db_error = "Database connection failed: " . mysqli_connect_error();
        $conn = null;
    }
}
?>
