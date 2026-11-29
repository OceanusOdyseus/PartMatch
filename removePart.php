<?php
require_once "db.php";
require_admin();

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_part"])){
    $partId = (int)$_POST["delete_part"];

    $used = $pdo->prepare("SELECT COUNT(*) FROM listings WHERE part_id = ?");
    $used->execute([$partID]);

    if($used->fetchColumn() > 0){
        $_SESSION["admin_message"] = "That part is used by listings.";
    } else{
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE user_builds SET cpu_part_id = NULL WHERE cpu_part_id = ?")->execute([$partId]);
        $pdo->prepare("UPDATE user_builds SET gpu_part_id = NULL WHERE gpu_part_id = ?")->execute([$partId]);
        $pdo->prepare("UPDATE user_builds SET motherboard_part_id = NULL WHERE motherboard_part_id = ?")->execute([$partId]);
        $pdo->prepare("DELETE FROM parts WHERE part_id = ?")->execute([$partId]);
        $pdo->commit();
        $_SESSION["admin_message"] = "Part removed";
    }
}

header("Location: admin.php");
exit;