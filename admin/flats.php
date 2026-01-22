<?php
include("../auth/check.php");

if ($_POST) {
    $flat_no = $conn->real_escape_string($_POST['flat_no']);
    $parking = $conn->real_escape_string($_POST['parking']);
    $water = (int)$_POST['water'];
    $electricity = (int)$_POST['electricity'];

    $conn->query("
        INSERT INTO flats (flat_no, parking_spot, water_meter, electricity_meter)
        VALUES ('$flat_no', '$parking', '$water', '$electricity')
    ");
    
    header("Location: flats.php");
    exit;
}

$res = $conn->query("SELECT * FROM flats ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Flats</title>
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
                    <a href="flats.php" class="nav-link active">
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
                <h2><i class="fas fa-door-open"></i> Manage Flats</h2>
                <p>Add and manage flat information</p>
            </div>

            <div class="form-card">
                <h3><i class="fas fa-plus-circle"></i> Add New Flat</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Flat Number</label>
                            <input type="text" name="flat_no" placeholder="e.g., A-101" required>
                        </div>

                        <div class="form-group">
                            <label>Parking Spot</label>
                            <input type="text" name="parking" placeholder="e.g., P-101" required>
                        </div>

                        <div class="form-group">
                            <label>Water Meter ID</label>
                            <input type="number" name="water" placeholder="e.g., 1001" required>
                        </div>

                        <div class="form-group">
                            <label>Electricity Meter ID</label>
                            <input type="number" name="electricity" placeholder="e.g., 2001" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Add Flat
                    </button>
                </form>
            </div>

            <div class="table-container">
                <h3 style="padding: 20px; font-size: 18px; border-bottom: 2px solid var(--border);">
                    <i class="fas fa-list"></i> Registered Flats
                </h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Flat No</th>
                            <th>Parking Spot</th>
                            <th>Water Meter</th>
                            <th>Electricity Meter</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $r['id']; ?></td>
                            <td><strong><?php echo $r['flat_no']; ?></strong></td>
                            <td><?php echo $r['parking_spot']; ?></td>
                            <td><?php echo $r['water_meter']; ?></td>
                            <td><?php echo $r['electricity_meter']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
