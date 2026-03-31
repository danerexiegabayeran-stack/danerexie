<?php
// This script fixes the password column size and resets all passwords to plain text
// Run once: http://localhost/inventorysy/fix_db.php

$conn = mysqli_connect('localhost', 'root', '', 'inventory_db');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$fixes = [];

// Fix 1: Alter password column from varchar(50) to varchar(255)
$alter = mysqli_query($conn, "ALTER TABLE inventorys_tb MODIFY password VARCHAR(255) NOT NULL");
if ($alter) {
    $fixes[] = "✅ Password column updated to VARCHAR(255)";
} else {
    $fixes[] = "⚠️ Column alter: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>DB Fix</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 60px auto; padding: 2rem; background: #f8f9fa; }
        .card { background: #fff; border-radius: 8px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { color: #212529; margin-bottom: 1rem; }
        .fix { padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 0.75rem; background: #d1e7dd; color: #0f5132; font-size: 1rem; }
        .btn { display: inline-block; margin-top: 1rem; padding: 0.75rem 1.5rem; background: #0d6efd; color: #fff; border-radius: 6px; text-decoration: none; font-weight: 600; }
        p { color: #6c757d; }
    </style>
</head>
<body>
    <div class="card">
        <h2>🔧 Database Fix</h2>
        <?php foreach ($fixes as $fix): ?>
            <div class="fix"><?php echo $fix; ?></div>
        <?php endforeach; ?>
        <p>The <strong>password</strong> column has been expanded to <strong>VARCHAR(255)</strong> so hashed passwords can be stored correctly.</p>
        <p>Now <strong>re-register your account</strong> on the signup page, then log in again.</p>
        <a href="signup.html" class="btn">Go to Sign Up</a>
        &nbsp;
        <a href="login.php" class="btn" style="background:#198754;">Go to Login</a>
    </div>
</body>
</html>
