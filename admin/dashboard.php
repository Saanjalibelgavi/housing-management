<?php include("../auth/check.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                    <a href="dashboard.php" class="nav-link active">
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
                    <a href="notices.php" class="nav-link">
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
                <h2><i class="fas fa-chart-line"></i> Dashboard Overview</h2>
                <p>Welcome back, <?php echo $_SESSION['user']['name']; ?>!</p>
            </div>

            <?php
            $total_flats = $conn->query("SELECT COUNT(*) as count FROM flats")->fetch_assoc()['count'];
            $total_owners = $conn->query("SELECT COUNT(*) as count FROM owners")->fetch_assoc()['count'];
            $total_bills = $conn->query("SELECT COUNT(*) as count FROM bills")->fetch_assoc()['count'];
            $unpaid_bills = $conn->query("SELECT COUNT(*) as count FROM bills WHERE status='unpaid'")->fetch_assoc()['count'];
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Flats</h3>
                    <div class="value"><?php echo $total_flats; ?></div>
                    <div class="label">Registered Properties</div>
                </div>

                <div class="stat-card green">
                    <h3>Owners</h3>
                    <div class="value"><?php echo $total_owners; ?></div>
                    <div class="label">Registered Owners</div>
                </div>

                <div class="stat-card orange">
                    <h3>Total Bills</h3>
                    <div class="value"><?php echo $total_bills; ?></div>
                    <div class="label">Generated Bills</div>
                </div>

                <div class="stat-card red">
                    <h3>Unpaid Bills</h3>
                    <div class="value"><?php echo $unpaid_bills; ?></div>
                    <div class="label">Pending Payments</div>
                </div>
            </div>

            <div class="table-container">
                <h3 style="padding: 20px; font-size: 18px; border-bottom: 2px solid var(--border);">
                    <i class="fas fa-file-invoice"></i> Recent Bills
                </h3>
                <table>
                    <thead>
                        <tr>
                            <th>Flat No</th>
                            <th>Month</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $bills = $conn->query("
                            SELECT b.*, f.flat_no 
                            FROM bills b 
                            JOIN flats f ON b.flat_id = f.id 
                            ORDER BY b.id DESC 
                            LIMIT 10
                        ");
                        
                        while ($bill = $bills->fetch_assoc()):
                        ?>
                        <tr>
                            <td><strong><?php echo $bill['flat_no']; ?></strong></td>
                            <td><?php echo $bill['bill_month']; ?></td>
                            <td><strong>₹<?php echo number_format($bill['total']); ?></strong></td>
                            <td>
                                <?php if($bill['status'] == 'paid'): ?>
                                    <span class="badge badge-success">Paid</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Unpaid</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
