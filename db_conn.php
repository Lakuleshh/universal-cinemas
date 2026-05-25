<?php
// DB credentials — for local XAMPP use the defaults below.
// For deployment (e.g. InfinityFree), set DB_HOST/DB_USER/DB_PASS/DB_NAME env vars
// or edit this file directly with your host's values.

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_uname = getenv('DB_USER') ?: 'root';
$db_pwd   = getenv('DB_PASS') ?: '';
$db_name  = getenv('DB_NAME') ?: 'wayang_laku';

// Create connection
$conn = mysqli_connect($db_host, $db_uname, $db_pwd, $db_name);

// Check connection
if (!$conn) {
    die('DB connection failed: ' . mysqli_connect_error());
}
//echo "Sambungan ke DB berjaya";
?>
