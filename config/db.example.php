<?php
// Copy this file to config/db.php and put your own database details inside.
// config/db.php is NOT uploaded to GitHub (see .gitignore), so passwords stay private.
//
// XAMPP (your computer):  host 'localhost', user 'root', password '', database 'duka_plus'
// InfinityFree (online):  use the 4 values shown in your MySQL Databases page
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect('localhost', 'root', '', 'dukaridedb');
    mysqli_set_charset($conn, 'utf8mb4');
} catch (Exception $ex) {
    die('Could not connect to the database. Is MySQL running and did you import sql/database.sql?');
}