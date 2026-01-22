<?php
include("../auth/check.php");

if ($_POST) {
    $flat = (int)$_POST['flat'];
    $month = $conn->real_escape_string($_POST['month']);

    $check = $conn->query("SELECT id FROM bills WHERE flat_id='$flat' AND bill_month='$month'");
    if ($check->num_rows > 0) {
        $error = "Bill already exists for this month";
    } else {
        $m = (int)$_POST['maintenance'];
        $p = (int)$_POST['parking'];
        $c = (int)$_POST['cultural'];
        $e = (int)$_POST['emergency'];
        $x = (int)$_POST['extra'];

        $total = $m + $p + $c + $e + $x;

        $conn->query("INSERT INTO bills 
        (flat_id, maintenance, parking, cultural, emergency, extra_services, total, bill_month)
        VALUES ('$flat','$m','$p','$c','$e','$x','$total','$month')");
        
        $success = "Bill generated successfully!";
    }
}

$flats = $conn->query("SELECT * FROM flats");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Bills</title>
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
                    <a href="bills.php" class="nav-link active">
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
                <h2><i class="fas fa-file-invoice-dollar"></i> Generate Bills</h2>
                <p>Create monthly bills for flats</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <h3><i class="fas fa-plus-circle"></i> Create New Bill</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Select Flat</label>
                            <select name="flat" required>
                                <option value="">-- Select Flat --</option>
                                <?php while($f=$flats->fetch_assoc()): ?>
                                    <option value="<?php echo $f['id']; ?>">
                                        <?php echo $f['flat_no']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Bill Month</label>
                            <input type="text" name="month" placeholder="e.g., Jan-2026" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Maintenance Charges</label>
                            <input type="number" name="maintenance" placeholder="₹" value="1500" required>
                        </div>

                        <div class="form-group">
                            <label>Parking Charges</label>
                            <input type="number" name="parking" placeholder="₹" value="300" required>
                        </div>

                        <div class="form-group">
                            <label>Cultural Fund</label>
                            <input type="number" name="cultural" placeholder="₹" value="150" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Emergency Fund</label>
                            <input type="number" name="emergency" placeholder="₹" value="100" required>
                        </div>

                        <div class="form-group">
                            <label>Extra Services</label>
                            <input type="number" name="extra" placeholder="₹" value="0">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-calculator"></i> Generate Bill
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
