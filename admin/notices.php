<?php
include("../auth/check.php");

if ($_POST) {
    $title = $conn->real_escape_string($_POST['t']);
    $msg = $conn->real_escape_string($_POST['m']);

    $conn->query("
        INSERT INTO notices (title, message)
        VALUES ('$title', '$msg')
    ");
    
    header("Location: notices.php");
    exit;
}

$r = $conn->query("SELECT * FROM notices ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Admin Panel</h3>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="flats.php" class="nav-link">
                        <i class="fas fa-door-open"></i> Flats
                    </a>
                </li>
                <li class="nav-item">
                    <a href="owners.php" class="nav-link">
                        <i class="fas fa-users"></i> Owners
                    </a>
                </li>
                <li class="nav-item">
                    <a href="notices.php" class="nav-link active">
                        <i class="fas fa-bullhorn"></i> Notices
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../auth/logout.php" class="nav-link" style="color: #ef4444;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="page-header">
                <h2><i class="fas fa-bullhorn"></i> Manage Notices</h2>
                <p>Post and manage society notices</p>
            </div>

            <div class="form-card">
                <h3><i class="fas fa-plus-circle"></i> Post New Notice</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Notice Title</label>
                        <input type="text" name="t" placeholder="Enter notice title" required>
                    </div>

                    <div class="form-group">
                        <label>Notice Message</label>
                        <textarea name="m" placeholder="Enter detailed message..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Post Notice
                    </button>
                </form>
            </div>

            <h3 style="font-size: 20px; margin: 30px 0 15px; color: var(--dark);">
                <i class="fas fa-list-alt"></i> Recent Notices
            </h3>

            <?php while ($n = $r->fetch_assoc()): ?>
            <div class="notice-item">
                <h4><?php echo $n['title']; ?></h4>
                <p><?php echo nl2br($n['message']); ?></p>
                <div class="date">
                    <i class="fas fa-calendar"></i> Posted on: <?php echo date('M d, Y h:i A', strtotime($n['created_at'])); ?>
                </div>
            </div>
            <?php endwhile; ?>
        </main>
    </div>
</body>
</html>
