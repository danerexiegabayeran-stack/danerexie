<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$loggedUser   = $_SESSION['user'];
$loggedUserId = $_SESSION['user_id'];

$conn = mysqli_connect('localhost', 'root', '', 'inventory_db');
$msg  = '';
$msgType = '';

// ── HANDLE EDIT ─────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id       = (int) $_POST['edit_id'];
    $username = mysqli_real_escape_string($conn, trim($_POST['edit_username']));
    $dob      = mysqli_real_escape_string($conn, trim($_POST['edit_dob']));

    // Check username not taken by someone else
    $check = mysqli_query($conn, "SELECT id FROM inventorys_tb WHERE username='$username' AND id != $id");
    if (mysqli_num_rows($check) > 0) {
        $msg = 'Username already taken by another user.';
        $msgType = 'danger';
    } else {
        $update = mysqli_query($conn, "UPDATE inventorys_tb SET username='$username', dateofbirth='$dob' WHERE id=$id");
        if ($update) {
            // Update session if editing own account
            if ($id == $loggedUserId) {
                $_SESSION['user'] = $username;
                $loggedUser = $username;
            }
            $msg = 'User updated successfully!';
            $msgType = 'success';
        } else {
            $msg = 'Error updating user: ' . mysqli_error($conn);
            $msgType = 'danger';
        }
    }
}

// ── HANDLE DELETE ────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int) $_POST['delete_id'];
    if ($id == $loggedUserId) {
        $msg = 'You cannot delete your own account while logged in.';
        $msgType = 'danger';
    } else {
        $delete = mysqli_query($conn, "DELETE FROM inventorys_tb WHERE id=$id");
        if ($delete) {
            $msg = 'User deleted successfully!';
            $msgType = 'success';
        } else {
            $msg = 'Error deleting user: ' . mysqli_error($conn);
            $msgType = 'danger';
        }
    }
}

// Fetch users
$users = [];
$totalUsers = 0;
if ($conn) {
    $result = mysqli_query($conn, "SELECT id, username, dateofbirth FROM inventorys_tb ORDER BY id ASC");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
        $totalUsers = count($users);
    }
    mysqli_close($conn);
}

$currentDate = date('l, F j, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f3f5; }
        .navbar { position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .navbar-nav a.active { color: #fff; font-weight: 600; border-bottom: 2px solid #0d6efd; }

        .page-wrapper { max-width: 1300px; margin: 0 auto; padding: 2rem 1.5rem; }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #0d6efd, #0a4fbf);
            color: #fff;
            border-radius: 0.75rem;
            padding: 2rem 2.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .welcome-banner h1 { font-size: 1.75rem; margin-bottom: 0.25rem; }
        .welcome-banner p  { opacity: 0.85; margin: 0; }
        .welcome-banner .date-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1.25rem;
            border-radius: 2rem;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
        .stat-icon {
            width: 58px; height: 58px;
            border-radius: 0.6rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; flex-shrink: 0;
        }
        .stat-icon.blue   { background: #cfe2ff; color: #0d6efd; }
        .stat-icon.green  { background: #d1e7dd; color: #198754; }
        .stat-icon.yellow { background: #fff3cd; color: #e6a817; }
        .stat-icon.red    { background: #f8d7da; color: #dc3545; }
        .stat-info h3 { font-size: 1.85rem; margin: 0 0 0.15rem; color: #212529; }
        .stat-info p  { margin: 0; color: #6c757d; font-size: 0.9rem; }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Quick Actions */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .action-card {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .action-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
        .action-card i { font-size: 2rem; margin-bottom: 0.75rem; display: block; }
        .action-card h4 { margin: 0 0 0.25rem; font-size: 1rem; color: #212529; }
        .action-card p  { margin: 0; font-size: 0.85rem; color: #6c757d; }

        /* Table Card */
        .card {
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        .card-header {
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h3 { margin: 0; font-size: 1.05rem; color: #212529; }

        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 0.875rem 1.25rem; text-align: left; border-bottom: 1px solid #f0f0f0; }
        .table th { background: #f8f9fa; color: #495057; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .table tbody tr:hover { background: #f8f9fa; }
        .table tbody tr:last-child td { border-bottom: none; }
        .table .current-user { background: #e8f4fd; }

        .badge-active {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.8rem;
            font-weight: 500;
            background: #d1e7dd;
            color: #0f5132;
        }
        .badge-you {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.8rem;
            font-weight: 500;
            background: #cfe2ff;
            color: #0a4fbf;
            margin-left: 0.5rem;
        }

        /* Logout btn */
        .btn-logout {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.4);
            padding: 0.45rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.28); color: #fff; }

        /* Action buttons */
        .btn-edit {
            background: #fff3cd; color: #856404;
            border: 1px solid #ffc107;
            padding: 0.3rem 0.7rem;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.8rem;
            margin-right: 0.35rem;
            transition: background 0.2s;
        }
        .btn-edit:hover { background: #ffc107; color: #fff; }
        .btn-delete {
            background: #f8d7da; color: #842029;
            border: 1px solid #dc3545;
            padding: 0.3rem 0.7rem;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.8rem;
            transition: background 0.2s;
        }
        .btn-delete:hover { background: #dc3545; color: #fff; }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: #fff;
            border-radius: 0.75rem;
            padding: 2rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.2);
        }
        .modal-box h3 { margin: 0 0 1.5rem; font-size: 1.2rem; color: #212529; }
        .modal-box .form-group { margin-bottom: 1rem; }
        .modal-box label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.4rem; color: #495057; }
        .modal-box input {
            width: 100%; padding: 0.65rem 0.9rem;
            border: 1px solid #dee2e6; border-radius: 0.375rem;
            font-size: 0.95rem; box-sizing: border-box;
        }
        .modal-box input:focus { outline: none; border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
        .modal-footer { display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem; }
        .btn-save {
            background: #0d6efd; color: #fff;
            border: none; padding: 0.65rem 1.5rem;
            border-radius: 0.375rem; cursor: pointer;
            font-size: 0.95rem; font-weight: 600;
        }
        .btn-save:hover { background: #0b5ed7; }
        .btn-cancel {
            background: #f8f9fa; color: #495057;
            border: 1px solid #dee2e6; padding: 0.65rem 1.25rem;
            border-radius: 0.375rem; cursor: pointer;
            font-size: 0.95rem;
        }
        .btn-cancel:hover { background: #e9ecef; }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.html" class="navbar-brand">
            <i class="fas fa-cube"></i> Inventory System
        </a>
        <ul class="navbar-nav">
            <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="#"><i class="fas fa-box"></i> Inventory</a></li>
            <li><a href="#"><i class="fas fa-truck"></i> Suppliers</a></li>
            <li><a href="#"><i class="fas fa-shopping-cart"></i> Sales</a></li>
            <li><a href="#"><i class="fas fa-chart-line"></i> Reports</a></li>
        </ul>
        <div style="display:flex; align-items:center; gap:1rem;">
            <span style="color:rgba(255,255,255,0.8); font-size:0.9rem;">
                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($loggedUser); ?>
            </span>
            <a href="api/logout_process.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="page-wrapper">

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars($loggedUser); ?>! 👋</h1>
                <p>Here's what's happening with your inventory today.</p>
            </div>
            <div class="date-badge">
                <i class="fas fa-calendar-alt"></i> <?php echo $currentDate; ?>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-box"></i></div>
                <div class="stat-info">
                    <h3>0</h3>
                    <p>Total Products</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fas fa-bell"></i></div>
                <div class="stat-info">
                    <h3>0</h3>
                    <p>Low Stock Alerts</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-info">
                    <h3>0</h3>
                    <p>Total Sales</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3><?php echo $totalUsers; ?></h3>
                    <p>Registered Users</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <p class="section-title"><i class="fas fa-bolt" style="color:#ffc107;"></i> Quick Actions</p>
        <div class="actions-grid">
            <a href="#" class="action-card">
                <i class="fas fa-plus-circle" style="color:#198754;"></i>
                <h4>Add Product</h4>
                <p>Add new items to inventory</p>
            </a>
            <a href="#" class="action-card">
                <i class="fas fa-cash-register" style="color:#0d6efd;"></i>
                <h4>Record Sale</h4>
                <p>Log a new sale transaction</p>
            </a>
            <a href="#" class="action-card">
                <i class="fas fa-truck" style="color:#6f42c1;"></i>
                <h4>Add Supplier</h4>
                <p>Register a new supplier</p>
            </a>
            <a href="#" class="action-card">
                <i class="fas fa-chart-bar" style="color:#fd7e14;"></i>
                <h4>View Reports</h4>
                <p>Analyze sales &amp; inventory</p>
            </a>
        </div>

        <!-- Registered Users Table -->
        <p class="section-title"><i class="fas fa-users" style="color:#0d6efd;"></i> Registered Users</p>

        <?php if ($msg): ?>
            <div class="alert alert-<?php echo $msgType; ?>" style="margin-bottom:1rem;">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-table"></i> inventorys_tb &mdash; inventory_db</h3>
                <span style="font-size:0.85rem; color:#6c757d;"><?php echo $totalUsers; ?> user(s)</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Date of Birth</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding:2rem; color:#6c757d;">
                                    No users found in database.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr class="<?php echo ($user['username'] === $loggedUser) ? 'current-user' : ''; ?>">
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td>
                                        <i class="fas fa-user-circle" style="color:#0d6efd; margin-right:0.4rem;"></i>
                                        <?php echo htmlspecialchars($user['username']); ?>
                                        <?php if ($user['username'] === $loggedUser): ?>
                                            <span class="badge-you">You</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['dateofbirth']); ?></td>
                                    <td><span class="badge-active"><i class="fas fa-check-circle"></i> Active</span></td>
                                    <td>
                                        <!-- Edit Button -->
                                        <button class="btn-edit" onclick="openEdit(
                                            '<?php echo $user['id']; ?>',
                                            '<?php echo htmlspecialchars($user['username'], ENT_QUOTES); ?>',
                                            '<?php echo htmlspecialchars($user['dateofbirth'], ENT_QUOTES); ?>'
                                        )">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <!-- Delete Button -->
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete user: <?php echo htmlspecialchars($user['username'], ENT_QUOTES); ?>?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn-delete">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- end page-wrapper -->

    <!-- Edit Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal-box">
            <h3><i class="fas fa-user-edit" style="color:#0d6efd;"></i> Edit User</h3>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="edit_id" id="edit_id">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="edit_username" id="edit_username" required>
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="edit_dob" id="edit_dob" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEdit()">Cancel</button>
                    <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEdit(id, username, dob) {
            document.getElementById('edit_id').value       = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_dob').value      = dob;
            document.getElementById('editModal').classList.add('show');
        }
        function closeEdit() {
            document.getElementById('editModal').classList.remove('show');
        }
        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeEdit();
        });
    </script>

</body>
</html>
