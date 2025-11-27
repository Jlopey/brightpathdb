<?php
// db.php - points to the test database
// Edit these values to match your local test DB credentials
$DB_HOST = "localhost";
$DB_PORT = "5432";
$DB_NAME = "brightpathdb";    // <--- test DB
$DB_USER = "postgres";
$DB_PASS = "2004";

$connection_string = "host={$DB_HOST} port={$DB_PORT} dbname={$DB_NAME} user={$DB_USER} password={$DB_PASS}";
$dbconn = pg_connect($connection_string);

if (!$dbconn) {
    // For testing it's fine to show this; remove/limit in production
    die("Error: Unable to connect to test database. " . pg_last_error());
}
?>
