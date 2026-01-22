<?php
include("../auth/check.php");

$flat = $_SESSION['user']['flat_id'];

$res = $conn->query("SELECT * FROM bills WHERE flat_id='$flat' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bills</title>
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
                    <a href="dashboard.php" class="nav-link">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="view_bills.php" class="nav-link active">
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
                <h2><i class="fas fa-file-invoice"></i> My Bills</h2>
                <p>View all your billing history</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Maintenance</th>
                            <th>Parking</th>
                            <th>Cultural</th>
                            <th>Emergency</th>
                            <th>Extra</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($b = $res->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo $b['bill_month']; ?></strong></td>
                            <td>₹<?php echo number_format($b['maintenance']); ?></td>
                            <td>₹<?php echo number_format($b['parking']); ?></td>
                            <td>₹<?php echo number_format($b['cultural']); ?></td>
                            <td>₹<?php echo number_format($b['emergency']); ?></td>
                            <td>₹<?php echo number_format($b['extra_services']); ?></td>
                            <td><strong>₹<?php echo number_format($b['total']); ?></strong></td>
                            <td>
                                <?php if($b['status'] == 'paid'): ?>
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
