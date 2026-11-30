<?php
require_once "db.php";
require_admin();

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["deleteListing"])){
    $stmt = $pdo->prepare("DELETE FROM listings WHERE listing_id = ?");
    $stmt->execute([(int)$_POST["deleteListing"]]);
    $_SESSION["admin_message"] = "Listing deleted";
}

header("Location: admin.php");
exit;