<?php 
include "db.php"; 

if (isset($_GET["id"]) && !empty($_GET["id"])) {
    $id = intval($_GET["id"]);
    
    // Sử dụng Prepared Statement
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: index.php");
exit;
?>
