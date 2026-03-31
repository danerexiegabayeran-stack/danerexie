<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System - Small Retail Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">
            <i class="fas fa-cube"></i>
            Inventory System
        </a>
        <ul class="navbar-nav">
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="inventory.php"><i class="fas fa-box"></i> Inventory</a></li>
            <li><a href="suppliers.php"><i class="fas fa-truck"></i> Suppliers</a></li>
            <li><a href="sales.php"><i class="fas fa-shopping-cart"></i> Sales</a></li>
            <li><a href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li>
        </ul>
        <div class="navbar-nav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Small Retail Inventory<br>Management System</h1>
        <p>Manage your inventory, track sales, and get smart reorder alerts all in one place. Perfect for small retail businesses.</p>
        <a href="login.php" class="btn btn-primary">
            <i class="fas fa-sign-in-alt"></i> Get Started
        </a>
    </section>

    <!-- Features Section -->
    <section class="features">
        <h2>Key Features</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <i class="fas fa-cube" style="color: #0d6efd;"></i>
                <h3>Inventory Management</h3>
                <p>Track stock levels, manage products, and organize your inventory efficiently.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-bell" style="color: #ffc107;"></i>
                <h3>Smart Reorder Alerts</h3>
                <p>Get notified when stock runs low and never miss a reorder opportunity.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shopping-cart" style="color: #198754;"></i>
                <h3>Sales Tracking</h3>
                <p>Monitor sales performance and analyze trends to grow your business.</p>
            </div>
        </div>
    </section>

</body>
</html>
