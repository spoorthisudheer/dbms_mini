<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get current page name for active navigation styling
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Service Booking System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-logo">
            <i class="fa-solid fa-car-wrench"></i> AutoCare
        </a>
        
        <div class="nav-toggle" id="nav-toggle">
            <i class="fa-solid fa-bars"></i>
        </div>
        
        <ul class="nav-menu" id="nav-menu">
            <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">About Us</a></li>
            
            <?php if(isset($_SESSION['customer_id'])): ?>
                <li><a href="book_service.php" class="<?= $current_page == 'book_service.php' ? 'active' : '' ?>">Book Service</a></li>
                <li><a href="my_bookings.php" class="<?= $current_page == 'my_bookings.php' ? 'active' : '' ?>">My Bookings</a></li>
                <li class="nav-user-info">Hi, <?= htmlspecialchars($_SESSION['customer_name']); ?></li>
                <li><a href="logout.php" class="btn btn-outline">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="<?= $current_page == 'login.php' ? 'active' : '' ?>">Login</a></li>
                <li><a href="register.php" class="btn btn-primary <?= $current_page == 'register.php' ? 'active' : '' ?>">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<main class="main-content">
