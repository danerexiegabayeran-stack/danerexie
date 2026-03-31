<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';
$users = [];

// Fetch existing users for the table
$conn = getDBConnection();
$result = $conn->query("SELECT id, username, created_at FROM signin_tb ORDER BY id DESC LIMIT 10");
if ($result) {
    $users = $result->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($username) || empty($password) || empty($confirmPassword)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM signin_tb WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = 'Username already exists. Please choose another.';
        } else {
            // Hash password and insert
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $conn->prepare("INSERT INTO signin_tb (username, password) VALUES (?, ?)");
            $insertStmt->bind_param("ss", $username, $hashedPassword);
            
            if ($insertStmt->execute()) {
                $success = 'Account created successfully! You can now <a href="login.php">login</a>.';
                // Refresh user list
                $result = $conn->query("SELECT id, username, created_at FROM signin_tb ORDER BY id DESC LIMIT 10");
                $users = $result->fetch_all(MYSQLI_ASSOC);
            } else {
                $error = 'Error creating account. Please try again.';
            }
            $insertStmt->close();
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Inventory System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="signup-split">
        <!-- Left Side - Form -->
        <div class="signup-form-section">
            <div class="auth-box" style="max-width: 400px;">
                <div class="auth-header">
                    <svg class="logo" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <rect x="20" y="30" width="60" height="50" fill="none" stroke="#0d6efd" stroke-width="4"/>
                        <rect x="20" y="30" width="60" height="15" fill="none" stroke="#0d6efd" stroke-width="4"/>
                        <line x1="20" y1="30" x2="50" y2="10" stroke="#0d6efd" stroke-width="4"/>
                        <line x1="80" y1="30" x2="50" y2="10" stroke="#0d6efd" stroke-width="4"/>
                        <line x1="50" y1="10" x2="50" y2="25" stroke="#0d6efd" stroke-width="4"/>
                    </svg>
                    <h1>Create Account</h1>
                    <p>Sign up for Inventory System</p>
                </div>

                <a href="index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="signup.php" id="signupForm">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" id="username" name="username" placeholder="Choose a username" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" id="password" name="password" placeholder="Create a password" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </button>
                </form>

                <div class="auth-footer">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>

        <!-- Right Side - Database Table -->
        <div class="signup-data-section">
            <div class="data-table-container">
                <h3><i class="fas fa-table"></i> signin_tb - Database Table</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="4" class="empty-message">
                                    <i class="fas fa-exclamation-triangle"></i> Cannot load data. Please check if XAMPP is running.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td>********</td>
                                    <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="info-message">
                                <i class="fas fa-info-circle"></i> Showing users from database (db_inventory)
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/auth.js"></script>
</body>
</html>
