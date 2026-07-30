<?php
// Ikonekta ang file sa database
include 'db_connect.php';

// I-check kung may ipinasang barcode sa URL
if (isset($_GET['barcode'])) {
    $barcode = $_GET['barcode'];

    // SQL Query para burahin ang item
    $sql = "DELETE FROM items WHERE barcode = ?";
    
    // Paggamit ng Prepared Statement para ligtas ang system
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $barcode);
    
    // I-execute ang query
    $stmt->execute();
    $stmt->close();
}

// Pagkatapos burahin, ibalik agad ang Admin sa dashboard nang walang error
header("Location: admin_dashboard.php");
exit;
?>