<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Connect to DB
    $conn = mysqli_connect('localhost', 'root', '', 'inventory_db');

    if (!$conn) {
        $error = 'Database connection failed. Please check XAMPP.';
    } else {

        // 1. Get user from DB
        $safeUser = mysqli_real_escape_string($conn, $username);
        $result   = mysqli_query($conn, "SELECT * FROM inventorys_tb WHERE username = '$safeUser'");

        // 2. Check if exists
        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            // 3. Verify password
            $valid_user = password_verify($password, $user['password']);

            // Also support plain text passwords
            if (!$valid_user && $password === $user['password']) {
                $valid_user = true;
            }

            if ($valid_user) {
                // 4. Create session
                $_SESSION['user']     = $user['username'];
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['logged_in'] = true;

                // 5. Redirect to dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Incorrect password.';
            }
        } else {
            $error = 'Username not found.';
        }

        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <svg class="logo" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <rect x="20" y="30" width="60" height="50" fill="none" stroke="#0d6efd" stroke-width="4"/>
                    <rect x="20" y="30" width="60" height="15" fill="none" stroke="#0d6efd" stroke-width="4"/>
                    <line x1="20" y1="30" x2="50" y2="10" stroke="#0d6efd" stroke-width="4"/>
                    <line x1="80" y1="30" x2="50" y2="10" stroke="#0d6efd" stroke-width="4"/>
                    <line x1="50" y1="10" x2="50" y2="25" stroke="#0d6efd" stroke-width="4"/>
                </svg>
                <h1>Inventory System</h1>
                <p>Small Retail Management</p>
            </div>

            <a href="index.html" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" id="username" name="username" placeholder="Enter username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password" placeholder="Enter password" required>
                        <span class="input-group-text" onclick="togglePassword('password', this)" style="cursor:pointer; border-left:1px solid #dee2e6;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="signup.html">Sign up here</a></p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId, btn) {
            const input = document.getElementById(fieldId);
            const icon  = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
