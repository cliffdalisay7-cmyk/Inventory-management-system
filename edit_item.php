<?php
include 'db_connect.php';

$message = "";
$item_data = null;

// 1. Kumuha ng data base sa Barcode na ipinasa sa URL (GET Request)
if (isset($_GET['barcode'])) {
    $barcode = $_GET['barcode'];
    $sql = "SELECT * FROM items WHERE barcode = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $barcode);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $item_data = $result->fetch_assoc();
    } else {
        $message = "<div class='alert alert-danger'><i class='bi bi-exclamation-circle me-2'></i> Item not found in the database.</div>";
    }
    $stmt->close();
}

// 2. Kapag pinindot ang "Update Item" button (POST Request)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $barcode = $_POST['barcode']; // Naka-readonly, hindi pwedeng palitan ang mismong barcode
    $name = $_POST['name'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $expiration = $_POST['expiration_date'];
    $status = $_POST['status'];

    $update_sql = "UPDATE items SET name=?, category=?, location=?, expiration_date=?, status=? WHERE barcode=?";
    $stmt_update = $conn->prepare($update_sql);
    $stmt_update->bind_param("ssssss", $name, $category, $location, $expiration, $status, $barcode);

    if ($stmt_update->execute()) {
        $message = "<div class='alert alert-success fw-bold'><i class='bi bi-check-circle me-2'></i> Item updated successfully!</div>";
        
        // I-update ang $item_data para mag-reflect agad ang bagong tinype ng Admin sa form
        $item_data['name'] = $name;
        $item_data['category'] = $category;
        $item_data['location'] = $location;
        $item_data['expiration_date'] = $expiration;
        $item_data['status'] = $status;
    } else {
        $message = "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle me-2'></i> Error: " . $stmt_update->error . "</div>";
    }
    $stmt_update->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - SANHS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
   <style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .card { border-radius: 8px; border: 1px solid #dee2e6; }
    
    /* Bagong LabCache Green para sa Navbar */
    .navbar-custom { background-color: #10B981; color: white; border-bottom: 4px solid #059669; }
    
    /* Kulay para sa mga input fields lalo na ang barcode */
    .barcode-input { border: 2px solid #10B981; font-family: monospace; font-size: 1.2rem; background-color: #e9ecef;}
    
    /* Custom Green Buttons */
    .btn-labcache { background-color: #10B981; color: white; border: none; }
    .btn-labcache:hover { background-color: #059669; color: white; }
    
    /* Custom Text Colors */
    .text-labcache { color: #10B981 !important; }
</style>
</head>
<body>

    <nav class="navbar navbar-custom p-3 mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h4 fw-bold text-white">SANHS Admin Portal</span>
            <a href="admin_dashboard.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i> Edit Inventory Item</h5>
            </div>
            <div class="card-body p-4">
                
                <?= $message; ?>

                <?php if($item_data): ?>
                <form action="edit_item.php?barcode=<?= htmlspecialchars($item_data['barcode']); ?>" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Barcode ID (Non-editable)</label>
                        <input type="text" name="barcode" class="form-control bg-light text-secondary" value="<?= htmlspecialchars($item_data['barcode']); ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Item Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($item_data['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="Tools" <?= ($item_data['category'] == 'Tools') ? 'selected' : ''; ?>>Tools</option>
                            <option value="Equipment" <?= ($item_data['category'] == 'Equipment') ? 'selected' : ''; ?>>Equipment</option>
                            <option value="Chemicals" <?= ($item_data['category'] == 'Chemicals') ? 'selected' : ''; ?>>Chemicals</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Storage Location</label>
                        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($item_data['location']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Expiration Date</label>
                        <input type="text" name="expiration_date" class="form-control" value="<?= htmlspecialchars($item_data['expiration_date']); ?>">
                    </div>

                    <hr class="my-4">

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase text-danger">Item Status</label>
                        <select name="status" class="form-select border-danger" required>
                            <option value="Available" <?= ($item_data['status'] == 'Available') ? 'selected' : ''; ?>>Available</option>
                            <option value="In Use" <?= ($item_data['status'] == 'In Use') ? 'selected' : ''; ?>>In Use</option>
                            <option value="Maintenance" <?= ($item_data['status'] == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                            <option value="Lost" <?= ($item_data['status'] == 'Lost') ? 'selected' : ''; ?>>Lost</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="bi bi-save me-1"></i> Update Item Information</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>