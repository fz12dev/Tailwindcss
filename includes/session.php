<?php
session_start();

// cart init
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
hjc