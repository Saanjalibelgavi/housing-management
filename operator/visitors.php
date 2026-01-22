<?php
include("../auth/check.php");

if ($_POST) {
    $name = $conn->real_escape_string($_POST['name']);
    $flat = (int)$_POST['flat'];

    $conn->query("
        INSERT INTO visitors (name, flat_id)
        VALUES ('$name', '$flat')
    ");
    
    $success = "Visitor registered successfully!";
}

$flats = $conn->query("SELECT * FROM flats");
$recent_visitors = $conn->query("
    SELECT v.*, f.flat_no 
    FROM visitors v 
    JOIN flats f ON v.flat_id = f.id 
    ORDER BY v.id DESC 
    LIMIT 20
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Management</title>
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
                    <a href="visitors.php" class="nav-link active">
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
                <h2><i class="fas fa-user-check"></i> Visitor Management</h2>
                <p>Register and track visitor entries</p>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <h3><i class="fas fa-user-plus"></i> Register Visitor</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Visitor Name</label>
                            <input type="text" name="name" placeholder="Enter visitor name" required>
                        </div>

                        <div class="form-group">
                            <label>Visiting Flat</label>
                            <select name="flat" required>
                                <option value="">-- Select Flat --</option>
                                <?php while($f=$flats->fetch_assoc()): ?>
                                    <option value="<?php echo $f['id']; ?>">
                                        <?php echo $f['flat_no']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Register Entry
                    </button>
                </form>
            </div>

            <div class="table-container">
                <h3 style="padding: 20px; font-size: 18px; border-bottom: 2px solid var(--border);">
                    <i class="fas fa-history"></i> Recent Visitors
                </h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Visitor Name</th>
                            <th>Flat No</th>
                            <th>Visit Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($v = $recent_visitors->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $v['id']; ?></td>
                            <td><strong><?php echo $v['name']; ?></strong></td>
                            <td><?php echo $v['flat_no']; ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($v['visit_time'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
