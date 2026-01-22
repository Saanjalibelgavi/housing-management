<?php
include("../auth/check.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("UPDATE complaints SET status='resolved' WHERE id='$id'");
    header("Location: complaints.php");
    exit;
}

$r = $conn->query("
    SELECT c.*, u.name as user_name 
    FROM complaints c 
    JOIN users u ON c.user_id = u.id 
    ORDER BY c.status ASC, c.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints</title>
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
                    <a href="dashboard.php" class="nav-link">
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
                    <a href="complaints.php" class="nav-link active">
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
                <h2><i class="fas fa-exclamation-triangle"></i> Manage Complaints</h2>
                <p>View and resolve resident complaints</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Complaint</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($c = $r->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $c['id']; ?></td>
                            <td><strong><?php echo $c['user_name']; ?></strong></td>
                            <td><?php echo $c['complaint']; ?></td>
                            <td>
                                <?php if($c['status'] == 'open'): ?>
                                    <span class="badge badge-warning">Open</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Resolved</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($c['status'] == 'open'): ?>
                                    <a href="?id=<?php echo $c['id']; ?>" class="btn-sm btn-resolve">
                                        <i class="fas fa-check"></i> Resolve
                                    </a>
                                <?php else: ?>
                                    <span style="color: #10b981;">✓ Completed</span>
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
