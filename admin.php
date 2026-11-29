<?php 
require_once "db.php";
require_admin();

$message = $_SESSION["admin_message"] ?? "";
unset($_SESSION["admin_message"]);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - PartMatch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

     <header>
        <h1><a href="index.php" class="logo">PartMatch</a></h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="search.php">Search</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Log Out</a>
        </nav>
    </header>

    <main class="non-search-main">
        <h2> Admin Dashboard </h2>

         <?php if ($message !== "") { ?>
            <p class="message"><?php echo input($message); ?></p>
        <?php } ?>
    
</body>
</html>