<?php
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $barcode = $_POST['barcode'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $expiration = $_POST['expiration_date'];

    // SQL Query (Hindi na kasama ang item_id dahil AUTO_INCREMENT na ito)
    $sql = "INSERT INTO items (barcode, name, category, location, expiration_date) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $barcode, $name, $category, $location, $expiration);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success fw-bold'>✅ Item registered successfully! Database generated an Auto-ID.</div>";
    } else {
        // Kapag na-scan ang barcode na nandiyan na sa database (Duplicate)
        if ($conn->errno == 1062) {
            $message = "<div class='alert alert-danger fw-bold'>❌ Error: This barcode is already registered!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Item - SANHS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            <button class="btn btn-outline-light btn-sm" onclick="window.location.href='admin_dashboard.php'">Back to Dashboard</button>
        </div>
    </nav>

    <div class="container mt-4" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">Register New Item via Scanner</h5>
            </div>
            <div class="card-body p-4">
                
                <?= $message; ?>

                <form action="add_item.php" method="POST">
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase text-primary">1. Scan Barcode / QR Code</label>
                        <input type="text" name="barcode" class="form-control py-3 barcode-input" placeholder="Click here and scan item..." required autofocus>
                    </div>

                    <hr class="mb-4">

                    <label class="form-label text-muted small fw-bold text-uppercase">2. Item Details</label>
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Item Name (e.g., Microscope)" required>
                    </div>

                    <div class="mb-3">
                        <select name="category" class="form-select" required>
                            <option value="" disabled selected>Select Category...</option>
                            <option value="Tools">Tools</option>
                            <option value="Equipment">Equipment</option>
                            <option value="Chemicals">Chemicals</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="location" class="form-control" placeholder="Location (e.g., Cabinet A)" required>
                    </div>

                    <div class="mb-4">
                        <input type="text" name="expiration_date" class="form-control" placeholder="Expiration Date (or type 'N/A')">
                    </div>

                    <button type="submit" class="btn btn-labcache w-100 fw-bold py-2"><i class="bi bi-save me-1"></i> Register to Inventory</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>