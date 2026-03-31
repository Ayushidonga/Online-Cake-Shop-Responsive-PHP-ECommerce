<?php
require 'db.php';

if (isset($_GET['cid'])) {
    $cid = $_GET['cid'];
    $q = "DELETE FROM cakeinfo WHERE `Cake Id` = '$cid'";
    if (mysqli_query($mysql, $q)) {
        header("Location: viewProduct.php");
        exit;
    } else {
        die("Delete Failed: " . mysqli_error($mysql));
    }
}
?>
