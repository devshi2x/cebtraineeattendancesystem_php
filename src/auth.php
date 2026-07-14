<?php
session_start();

if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !isset($_SESSION['admin_id'])
) {
    header("Location: ../index.php");
    exit();
}
?>