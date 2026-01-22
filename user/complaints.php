<?php
include("../auth/check.php");

if ($_POST) {
    $uid = $_SESSION['user']['id'];
    $complaint = $conn->real_escape_string($_POST['complaint']);

    $conn->query("INSERT INTO complaints (user_id, complaint)
    VALUES ('$uid','$complaint')");
    
    header("Location: complaints.php");
    exit;
}

$my_complaints = $conn->query("
    SELECT * FROM complaints 
    WHERE user_id='{$_SESSION['user']['id']}' 
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints</title>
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
                    <a href="view_bills.php" class="nav-link">
                        <i class="fas fa-file-invoice"></i> My Bills
                    </a>
                </li>
                <li class="nav-item">
                    <a href="complaints.php" class="nav-link active">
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
                <h2><i class="fas fa-comment-dots"></i> My Complaints</h2>
                <p>Submit and track your complaints</p>
            </div>

            <div class="form-card">
                <h3><i class="fas fa-plus-circle"></i> Submit New Complaint</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Describe Your Issue</label>
                        <textarea name="complaint" placeholder="Please describe your complaint in detail..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Submit Complaint
                    </button>
                </form>
            </div>

            <h3 style="font-size: 20px; margin: 30px 0 15px; color: var(--dark);">
                <i class="fas fa-list"></i> My Previous Complaints
            </h3>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Complaint</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($c = $my_complaints->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $c['id']; ?></td>
                            <td><?php echo $c['complaint']; ?></td>
                            <td>
                                <?php if($c['status'] == 'open'): ?>
                                    <span class="badge badge-warning">Open</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Resolved</span>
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
