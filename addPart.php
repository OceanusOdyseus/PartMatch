<?php
require_once "db.php";
require_admin();

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_part"])){
    $name = trim($_POST["name"] ?? "");
    $category = $_POST["category"] ?? "";
    $brand = trim($_POST["brand"] ?? "");
    $socket = trim($_POST["socket"] ?? "");
    $memory = trim($_POST["memory_type"] ?? "");
    $watts = $_POST["power_watts"] ?? "";

    if($name === "" || $brand === "" || !in_array($category, CATEGORIES, true) || ($watts !== "" && !ctype_digit($watts))){
        $_SESSION["admin_message"] = "Please enter a name, brand and category for the part";
    } else{
        $stmt = $pdo->prepare("INSERT INTO parts(name, category, brand, socket, memory_type, power_watts) VALUES(?,?,?,?,?,?)");
        $stmt->execute([
            $name, $category, $brand,
            $socket === "" ? null: $socket,
            $memory === "" ? null : $memory,
            $watts === "" ? null: (int)$watts,
        ]);
        $_SESSION["admin_message"] = "Part added";
    }
}

header("Location: admin.php");
exit;