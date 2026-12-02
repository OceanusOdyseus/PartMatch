<?php 
require_once "db.php";

$message = "";
$username = "";
$email = "";
$phone = "";
$location = "";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm-password"] ?? "";

    if($username === "" || strlen($username) > 50){
        $message = "Please enter a username (50 characters max).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Please enter a valid email";
    } elseif($phone === "" || strlen($phone) > 30){
        $message = "Please enter a phone number(30 characters max).";
    } elseif ($location === "" || strlen($location) > 100){
        $message = "Please enter your city and state (100 characters max).";
    } elseif ($password !== $confirm){
        $message = "Passwords do not match";
    } elseif (strlen($password) < 8){
        $message = "Password must be at least 8 characters.";
    } else{
        //checks if the username or email is already in the db
        $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);
        if($check->fetchColumn() > 0){
            $message = "That username or email is already taken";
        }else{
            $stmt = $pdo->prepare("INSERT INTO users(username, email, phone, location, password_hash) VALUES (?,?,?,?,?)");
            $stmt->execute([$username, $email, $phone, $location, password_hash($password, PASSWORD_DEFAULT)]);//Hashes the password and saves it to the database

            session_regenerate_id(true);
            $_SESSION["user_id"] = (int)$pdo->lastInsertId();
            $_SESSION["is_admin"] = false;
            header("Location: profile.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="register-body">
    <header class="register-header">
        <h1><a href="index.php" class="logo">PartMatch</a></h1>
    </header>

        <form class="register-form" action="#" method="POST">

            <?php if($message !== ""){ ?>
                <p class="message"><?php echo input($message); ?></p>
            <?php } ?>

            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" maxlength="50"
                       value="<?php echo input($username); ?>"
                       placeholder="Choose a username" required>
            </div>

            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?php echo input($email); ?>"
                       placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" maxlength="30"
                       value="<?php echo input($phone); ?>"
                       placeholder="Example 563-751-3124" required>
            </div>

            <div class="input-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" maxlength="100"
                       value="<?php echo input($location); ?>"
                       placeholder="Enter city and State" required>
            </div>


            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Create a password" required>
            </div>

            <div class="input-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password"
                       name="confirm-password"
                       placeholder="Re-enter your password" required>
            </div>

            <button type="submit">Create Account</button>

        </form>

        <p>Already have an account?</p>
        <nav class="register-nav">
            <a href="login.php">Log In</a>
        </nav>

</body>
</html>