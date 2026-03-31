<?php
$mysql = mysqli_connect("localhost", "root", "", "project");

if (!$mysql) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
