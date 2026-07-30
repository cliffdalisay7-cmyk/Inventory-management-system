<?php
// Ikonekta ang file sa database
include 'db_connect.php';

// Kumuha ng mabilisang data para sa Summary Cards
$total_items_query = $conn->query("SELECT COUNT(*) as total FROM items");
$total_items = $total_items_query->fetch_assoc()['total'];

$in_use_query = $conn->query("SELECT COUNT(*) as in_use FROM items WHERE status = 'In Use'");
$in_use_items = $in_use_query->fetch_assoc()['in_use'];

// Kumuha ng lahat ng items para ipalabas sa table, inayos ayon sa pinakabago
$sql = "SELECT * FROM items ORDER BY date_added DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SANHS Inventory Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { 
            min-height: 100vh; 
            display: flex; 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* Bagong LabCache Green para sa Sidebar */
        .sidebar { 
            min-width: 250px; 
            background-color: #10B981; 
            color: white; 
            padding: 20px; 
            display: flex;
            flex-direction: column;
        }
        .sidebar a { 
            color: #e5e7eb; 
            text-decoration: none; 
            display: block; 
            margin-bottom: 10px; 
            padding: 10px 15px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .sidebar a:hover, .sidebar a.active { 
            color: #ffffff; 
            background-color: #059669; /* Mas madilim na green kapag na-hover */
        }
        .main-content { 
            flex-grow: 1; 
            padding: 30px; 
        }
        /* Mga Custom Classes para sa LabCache Branding */
        .text-labcache {
            color: #10B981 !important;
        }
        .btn-labcache {
            background-color: #10B981;
            color: white;
            border: none;
        }
        .btn-labcache:hover {
            background-color: #059669;
            color: white;
        }
        .card-summary { 
            border-left: 5px solid #10B981; 
        }
        .table-hover tbody tr:hover {
            background-color: #f1f3f5;
        }
    </style>
</head>
<body>

    <<div class="sidebar">
        <div class="mb-4 pb-3 border-bottom border-light d-flex align-items-center">
            <img src="https://via.placeholder.com/40/ffffff/10B981?text=LC" alt="LabCache Logo" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
            <h2 class="fw-bold mb-0 text-white tracking-wide">LabCache</h2>
        </div>
        
        <a href="admin_dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="#"><i class="bi bi-box-seam me-2"></i> Inventory List</a>
        <a href="#"><i class="bi bi-calendar-check me-2"></i> Reservations</a>
        <a href="#"><i class="bi bi-journal-text me-2"></i> Audit Logs</a>
        
        <div style="margin-top: auto;">
            <a href="index.html" class="text-white opacity-75"><i class="bi bi-box-arrow-left me-2"></i> Lock Kiosk</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Inventory Dashboard</h2>
            <button class="btn btn-labcache px-4 py-2 fw-semibold" onclick="window.location.href='add_item.php'">
                <i class="bi bi-plus-lg me-1"></i> Register New Item
            </button>
        </div>

         
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card card-summary shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold">Total Registered Items</h6>
                        <h2 class="mb-0 text-primary"><?= $total_items; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-summary shadow-sm" style="border-left-color: #e63946;">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold">Items Currently In Use</h6>
                        <h2 class="mb-0 text-danger"><?= $in_use_items; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold">Recent Registered Equipment</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3">Barcode ID</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // I-check kung may laman ang database
                            if ($result->num_rows > 0) {
                                // I-loop ang bawat data na nakuha mula sa database
                                while($row = $result->fetch_assoc()) {
                                    
                                    // Tukuyin ang kulay ng badge base sa status ng item
                                    $statusBadge = "bg-success"; // Default for Available
                                    if ($row['status'] == 'In Use') $statusBadge = "bg-warning text-dark";
                                    if ($row['status'] == 'Maintenance') $statusBadge = "bg-secondary";
                                    if ($row['status'] == 'Lost') $statusBadge = "bg-danger";

                                    echo "<tr>";
                                    echo "<td class='px-3 fw-bold text-secondary'>" . htmlspecialchars($row['barcode']) . "</td>";
                                    echo "<td class='fw-semibold'>" . htmlspecialchars($row['name']) . "</td>";
                                    echo "<td><span class='badge bg-light text-dark border'>" . htmlspecialchars($row['category']) . "</span></td>";
                                    echo "<td>" . htmlspecialchars($row['location']) . "</td>";
                                    echo "<td><span class='badge " . $statusBadge . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                                    
                                    // Mga simpleng button para sa Update at Delete (Gagawa tayo ng script para rito mamaya)
                                    echo "<td class='text-center'>
                                            <button class='btn btn-sm btn-outline-primary' title='Edit'><i class='bi bi-pencil-square'></i></button>
                                            <a href='delete_item.php?barcode=" . $row['barcode'] . "' class='btn btn-sm btn-outline-danger' title='Delete' onclick=\"return confirm('Are you sure you want to delete this equipment? This action cannot be undone.');\"><i class='bi bi-trash'></i></a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                // Kapag blangko pa ang database
                                echo "<tr><td colspan='6' class='text-center text-muted py-5'>No items found in the database. Please register a new item.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>