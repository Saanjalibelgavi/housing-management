<?php include("../auth/check.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-user"></i>
                </div>
                <h3>Resident Portal</h3>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="view_bills.php" class="nav-link">
                        <i class="fas fa-file-invoice"></i> My Bills
                    </a>
                </li>
                <li class="nav-item">
                    <a href="complaints.php" class="nav-link">
                        <i class="fas fa-comment-dots"></i> Complaints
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
                <h2><i class="fas fa-home"></i> Welcome Home!</h2>
                <p>Hello, <?php echo $_SESSION['user']['name']; ?></p>
            </div>

            <?php
            $flat_id = $_SESSION['user']['flat_id'];
            $flat_info = $conn->query("SELECT * FROM flats WHERE id='$flat_id'")->fetch_assoc();
            $unpaid_bills = $conn->query("SELECT COUNT(*) as count FROM bills WHERE flat_id='$flat_id' AND status='unpaid'")->fetch_assoc()['count'];
            $total_bills = $conn->query("SELECT COUNT(*) as count FROM bills WHERE flat_id='$flat_id'")->fetch_assoc()['count'];
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>My Flat</h3>
                    <div class="value"><?php echo $flat_info['flat_no']; ?></div>
                    <div class="label">Your Apartment</div>
                </div>

                <div class="stat-card red">
                    <h3>Unpaid Bills</h3>
                    <div class="value"><?php echo $unpaid_bills; ?></div>
                    <div class="label">Pending Payments</div>
                </div>

                <div class="stat-card green">
                    <h3>Total Bills</h3>
                    <div class="value"><?php echo $total_bills; ?></div>
                    <div class="label">All Time</div>
                </div>
            </div>

            <h3 style="font-size: 20px; margin: 30px 0 15px; color: var(--dark);">
                <i class="fas fa-bullhorn"></i> Society Notices
            </h3>

            <?php
            $notices = $conn->query("SELECT * FROM notices ORDER BY id DESC LIMIT 5");
            while ($n = $notices->fetch_assoc()):
            ?>
            <div class="notice-item">
                <h4><?php echo $n['title']; ?></h4>
                <p><?php echo nl2br($n['message']); ?></p>
                <div class="date">
                    <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($n['created_at'])); ?>
                </div>
            </div>
            <?php endwhile; ?>
        </main>
    </div>
</body>
</html>
