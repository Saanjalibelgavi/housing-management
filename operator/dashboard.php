<?php include("../auth/check.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>Operator Panel</h3>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="bills.php" class="nav-link">
                        <i class="fas fa-file-invoice-dollar"></i> Bills
                    </a>
                </li>
                <li class="nav-item">
                    <a href="visitors.php" class="nav-link">
                        <i class="fas fa-user-check"></i> Visitors
                    </a>
                </li>
                <li class="nav-item">
                    <a href="services.php" class="nav-link">
                        <i class="fas fa-cogs"></i> Services
                    </a>
                </li>
                <li class="nav-item">
                    <a href="complaints.php" class="nav-link">
                        <i class="fas fa-exclamation-triangle"></i> Complaints
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../auth/logout.php" class="nav-link" style="color: #ef4444;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <h2><i class="fas fa-chart-line"></i> Operator Dashboard</h2>
                <p>Welcome back, <?php echo $_SESSION['user']['name']; ?>!</p>
            </div>

            <?php
            $total_visitors = $conn->query("SELECT COUNT(*) as count FROM visitors")->fetch_assoc()['count'];
            $open_complaints = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status='open'")->fetch_assoc()['count'];
            $total_bills = $conn->query("SELECT COUNT(*) as count FROM bills")->fetch_assoc()['count'];
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Visitors</h3>
                    <div class="value"><?php echo $total_visitors; ?></div>
                    <div class="label">Registered Entries</div>
                </div>

                <div class="stat-card orange">
                    <h3>Open Complaints</h3>
                    <div class="value"><?php echo $open_complaints; ?></div>
                    <div class="label">Pending Resolution</div>
                </div>

                <div class="stat-card green">
                    <h3>Bills Generated</h3>
                    <div class="value"><?php echo $total_bills; ?></div>
                    <div class="label">Total Bills</div>
                </div>
            </div>

            <h3 style="font-size: 20px; margin: 30px 0 15px; color: var(--dark);">
                <i class="fas fa-tasks"></i> Quick Actions
            </h3>

            <div class="stats-grid">
                <a href="bills.php" style="text-decoration: none;">
                    <div class="stat-card">
                        <h3><i class="fas fa-file-invoice"></i></h3>
                        <div class="label">Generate Bills</div>
                    </div>
                </a>

                <a href="visitors.php" style="text-decoration: none;">
                    <div class="stat-card green">
                        <h3><i class="fas fa-user-plus"></i></h3>
                        <div class="label">Add Visitor</div>
                    </div>
                </a>

                <a href="complaints.php" style="text-decoration: none;">
                    <div class="stat-card orange">
                        <h3><i class="fas fa-clipboard-check"></i></h3>
                        <div class="label">Manage Complaints</div>
                    </div>
                </a>
            </div>
        </main>
    </div>
</body>
</html>
