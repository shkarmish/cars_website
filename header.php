<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cars Dealer</title>
<link rel="stylesheet" href="css/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script/script.js"></script>
</head>
<body>

<header class="header">

    <div class="header-top">
        <div class="container">
            <div class="logo">
                <h1><a href="index.php">Cars Dealer</a></h1>
            </div>
            <nav class="desktop-menu">
                <a href="index.php">Home</a>
                <a href="search.php">Inventory</a>
                <a href="contact-us.php">Contact Us</a>
            </nav>

            <!-- Mobile Hamburger -->
            <div class="mobile-toggle">☰</div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <nav class="mobile-menu">
        <a href="index.php">Home</a>
        <a href="search.php">Inventory</a>
        <a href="contact-us.php">Contact Us</a>
    </nav>

</header>