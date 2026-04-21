<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Shop</title>
    <link href="./assets/css/output.css" rel="stylesheet">
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
</head>
<body class="bg-gray-100">

<header class="bg-white shadow p-4 flex justify-between">
    <h1 class="text-xl font-bold">My Shop</h1>
    <a href="pages/cart.php">Cart (<?php echo count($_SESSION['cart']); ?>)</a>
</header>