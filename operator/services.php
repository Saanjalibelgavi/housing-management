<?php
include("../auth/check.php");

if ($_POST) {
    $flat = (int)$_POST['flat'];
    $amount = (int)$_POST['amount'];
    $month = $conn->real_escape_string($_POST['month']);

    $result = $conn->query("
        UPDATE bills
        SET extra_services = extra_services + $amount,
            total = total + $amount
        WHERE flat_id = '$flat'
        AND bill_month = '$month'
    ");
    
    if ($conn->affected_rows > 0) {
        $success = "Extra charges added successfully!";
    } else {
        $error = "Bill not found for the specified flat and month";
    }
}

$flats = $conn->query("SELECT * FROM flats");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extra Services</title>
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
                    <a href="services.php" class="nav-link active">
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
                <h2><i class="fas fa-cogs"></i> Extra Service Charges</h2>
                <p>Add extra charges to existing bills</p>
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
                <h3><i class="fas fa-plus-circle"></i> Add Extra Charges</h3>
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
                            <label>Amount</label>
                            <input type="number" name="amount" placeholder="₹" required>
                        </div>

                        <div class="form-group">
                            <label>Bill Month</label>
                            <input type="text" name="month" placeholder="e.g., Jan-2026" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add Charges
                    </button>
                </form>
            </div>

            <div style="background: var(--light); padding: 20px; border-radius: 12px; margin-top: 20px; border-left: 4px solid var(--info);">
                <h4 style="color: var(--dark); margin-bottom: 10px;">
                    <i class="fas fa-info-circle"></i> Information
                </h4>
                <p style="color: #6b7280; line-height: 1.6;">
                    Extra service charges will be added to the existing bill for the specified flat and month. 
                    Make sure the bill exists before adding charges. Common extra services include: water tanker, 
                    pest control, special maintenance, etc.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
