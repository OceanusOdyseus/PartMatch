<?php
require_once "db.php";

//already logged in, go to profile
if(is_logged_in()){
    header("Location: profile.php");
    exit;
}

$message = "";
$email = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT user_id, password_hash, is_admin FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if($user && $user["password_hash"] && password_verify($password, $user["password_hash"])){
        session_regenerate_id(true);
        $_SESSION["user_id"] = (int)$user["user_id"];
        $_SESSION["is_admin"] = (bool)$user["is_admin"];

        header("Location: " . ($_SESSION["is_admin"] ? "admin.php" : "profile.php"));
        exit;
    }

    $message = "Wrong email or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class=login-body>
    <header class="login-header">
        <h1><a href="index.php" class="logo">PartMatch</a></h1>
    </header>

    <form class="login-form" action="login.php" method="POST">

        <?php if($message !== ""){?>
            <p class="message"><?php echo input($message); ?></p>
        <?php }?>

        <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo input($email);?>" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit">Log In</button>
    </form>
    
<p>Want to become a seller?</p> 
<nav class="login-nav">
    <a href="registration.php">Create Account</a>
</nav>

</body>
</html>