<?php 
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$is_admin = $_SESSION['is_admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">User Management</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm-custom">
                    <div class="card-body text-center">
                        <h1 class="display-4 text-gradient mb-3">Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
                        <p class="lead text-muted">You are successfully logged into the User Management System</p>
                    </div>
                </div>
            </div>
        </div>
        <?php if($is_admin): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Admin Panel</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">As an administrator, you have access to manage all users in the system.</p>
                        <a href="all_users.php" class="btn btn-primary">
                            <i class="fas fa-users"></i> Manage Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">User Panel</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">You are logged in as a regular user. Contact an administrator for additional privileges.</p>
                        <button class="btn btn-info" onclick="showUserList()">
                            <i class="fas fa-list"></i> View User List
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Your Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
                        <p><strong>Role:</strong> <?php echo $is_admin ? 'Administrator' : 'User'; ?></p>
                        <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="logout.php" class="btn btn-outline-danger me-2">Logout</a>
                        <?php if($is_admin): ?>
                        <a href="all_users.php" class="btn btn-outline-primary">Manage Users</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    <script src="scripts/script.js"></script>
    <script src="scripts/swal.js"></script>
</body>
</html>