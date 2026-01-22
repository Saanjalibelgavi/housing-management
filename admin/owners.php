<?php
include("../auth/check.php");

if ($_POST) {
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $flat = (int)$_POST['flat'];

    $img = $_FILES['photo']['name'];
    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if (!in_array($ext, $allowed)) {
        $error = "Only JPG / PNG images allowed";
    } else {
        if (!is_dir("../uploads/owners")) {
            mkdir("../uploads/owners", 0777, true);
        }
        
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/owners/".$img);

        $conn->query("INSERT INTO owners (name, phone, photo, flat_id)
        VALUES ('$name','$phone','$img','$flat')");
        
        header("Location: owners.php");
        exit;
    }
}

$flats = $conn->query("SELECT * FROM flats");
$owners = $conn->query("SELECT o.*, f.flat_no FROM owners o JOIN flats f ON o.flat_id = f.id ORDER BY o.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Owners</title>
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
                    <a href="flats.php" class="nav-link">
                        <i class="fas fa-door-open"></i> Flats
                    </a>
                </li>
                <li class="nav-item">
                    <a href="owners.php" class="nav-link active">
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
                <h2><i class="fas fa-users"></i> Manage Owners</h2>
                <p>Add and manage flat owner information</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <h3><i class="fas fa-user-plus"></i> Add New Owner</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Owner Name</label>
                            <input type="text" name="name" placeholder="Enter full name" required>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" placeholder="Enter phone number" required>
                        </div>

                        <div class="form-group">
                            <label>Select Flat</label>
                            <select name="flat" required>
                                <option value="">-- Select Flat --</option>
                                <?php 
                                $flats->data_seek(0);
                                while($f=$flats->fetch_assoc()): ?>
                                    <option value="<?php echo $f['id']; ?>"><?php echo $f['flat_no']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Owner Photo</label>
                            <input type="file" name="photo" accept="image/*" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Add Owner
                    </button>
                </form>
            </div>

            <div class="table-container">
                <h3 style="padding: 20px; font-size: 18px; border-bottom: 2px solid var(--border);">
                    <i class="fas fa-list"></i> Registered Owners
                </h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Flat No</th>
                            <th>Photo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($owner = $owners->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $owner['id']; ?></td>
                            <td><strong><?php echo $owner['name']; ?></strong></td>
                            <td><?php echo $owner['phone']; ?></td>
                            <td><?php echo $owner['flat_no']; ?></td>
                            <td>
                                <span class="badge badge-success">
                                    <i class="fas fa-image"></i> <?php echo $owner['photo']; ?>
                                </span>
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
