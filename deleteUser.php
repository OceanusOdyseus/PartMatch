<?php
require_once "db.php";
require_admin();

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_user"])){
    $deleteId = (int)$_POST["delete_user"];

    if($deleteId === CURRENT_USER_ID){
        $_SESSION["admin_message"] = "You can't delete your own account";
    } else {
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM listings WHERE seller_id = ?")->execute([$deleteId]);
        $pdo->prepare("DELETE FROM user_builds WHERE seller_id = ?")->execute([$deleteId]);
        $pdo->prepare("DELETE FROM users WHERE seller_id = ?")->execute([$deleteId]);
        $pdo->commit();
        $_SESSION["admin_message"] = "User deleted.";
    }
}

header("Location: admin.php");
exit;