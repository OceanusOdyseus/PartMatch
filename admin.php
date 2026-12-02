<?php 
require_once "db.php";
require_admin();

$message = $_SESSION["admin_message"] ?? "";
unset($_SESSION["admin_message"]);

//starts from the lsiting table and looks up the listing's parts to get the part name and then look up the user for the username.
$listings = $pdo->query(
    "SELECT l.listing_id, l.asking_price, l.status, l.date_time, p.name, u.username
    FROM listings l
    JOIN parts p ON p.part_id = l.part_id
    JOIN users u ON u.user_id = l.seller_id
    ORDER BY l.date_time DESC")->fetchAll();

//starts at he parts table and matches each part to the lsiting and group them into one row and count how many parts is used by each listing.
$parts = $pdo->query(
    "SELECT p.part_id, p.name, p.category, p.brand, COUNT(l.listing_id) AS listing_count
    FROM parts p
    LEFT JOIN listings l on l.part_id = p.part_id
    GROUP BY p.part_id, p.name, p.category, p.brand
    ORDER BY p.category, p.name")->fetchAll();

//starts at user table and matches the user with the seller id to count listings.
$users = $pdo->query(
    "SELECT u.user_id, u.username, u.email, u.is_admin, COUNT(l.listing_id) AS listing_count
    FROM users u
    LEFT JOIN listings l on l.seller_id = u.user_id
    GROUP BY u.user_id, u.username, u.email, u.is_admin
    ORDER BY u.username")->fetchAll();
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

    <main class="Admin main">
        <h2> Admin Dashboard </h2>

         <?php if ($message !== "") { ?>
            <p class="message"><?php echo input($message); ?></p>
        <?php } ?>

        <section class="listing-container">
            <h3>All Listings</h3>
            <?php if(count($listings) === 0){ ?>
                <p>No listings yet.</p>
            <?php } else{ ?>
                <table class="admin-table">
                    <tr><th>ID</th><th>Part</th><th>Seller</th><th>Price</th><th>Status</th><th>Posted</th><th></th></tr> 
                    <?php foreach($listings as $row){ ?>
                        <tr>
                            <td><?php echo (int)$row["listing_id"]; ?></td>
                            <td><a href="listing.php?id=<?php echo (int)$row["listing_id"]; ?>"><?php echo input($row["name"]); ?></a></td>
                            <td><?php echo input($row["username"]); ?></td>
                            <td><?php echo number_format((float)$row["asking_price"], 2); ?></td>
                            <td><?php echo input($row["status"]); ?></td>
                            <td><?php echo input($row["date_time"]); ?></td>
                            <td>
                                <form method="POST" action="deleteListing.php" onsubmit="return confirm('Delete this listing?');">
                                    <button type="submit" name="deleteListing" value="<?php echo (int)$row["listing_id"]; ?>">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>
        </section>

        <section class="listing-container">
            <h3> Add a part</h3>
            <form method="POST" action="addPart.php">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select category</option>
                        <?php foreach(CATEGORIES as $c){ ?>
                            <option value="<?php echo input($c); ?>"><?php echo input($c); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="brand">Brand:</label>
                    <input type="text" id="brand" name="brand" required>
                </div>
                <div class="form-group">
                    <label for="socket">Socket:</label>
                    <input type="text" id="socket" name="socket"  placeholder="Example: AM5">
                </div>
                <div class="form-group">
                    <label for="memory_type">Memory type:</label>
                    <input type="text" id="memory_type" name="memory_type" placeholder="Example: DDR5">
                </div>
                <div class="form-group">
                    <label for="power_watts">Watts:</label>
                    <input type="number" id="power_watts" name="power_watts" min="0">
                </div>
                <button type="submit" name="add_part" value="1">Add Part</button>
            </form>
        </section>
        <section class="listing-container">
            <h3>All Parts</h3>
                <table class="admin-table">
                    <tr><th>ID</th><th>Category</th><th>Name</th><th>Brand</th><th>Listings</th><th></th></tr> 
                    <?php foreach($parts as $part){ ?>
                        <tr>
                            <td><?php echo (int)$part["part_id"]; ?></td>
                            <td><?php echo input($part["category"]); ?></td>
                            <td><?php echo input($part["name"]); ?></td>
                            <td><?php echo input($part["brand"]); ?></td>
                            <td><?php echo (int)$part["listing_count"]; ?></td>
                            <td>
                                <?php if((int)$part["listing_count"] === 0){ ?>
                                    <form method="POST" action="deletePart.php" onsubmit="return confirm('Remove this part?');">
                                        <button type="submit" name="deletePart" value="<?php echo (int)$part["part_id"]; ?>">Remove</button>
                                    </form>
                                <?php } else { ?>
                                    In use
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
        </section>

        <section class="listing-container">
            <h3>Users</h3>
                <table class="admin-table">
                    <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Listings</th><th></th></tr> 
                    <?php foreach($users as $u){ ?>
                        <tr>
                            <td><?php echo (int)$u["user_id"]; ?></td>
                            <td><?php echo input($u["username"]); ?></td>
                            <td><?php echo input($u["email"]); ?></td>
                            <td><?php echo $u["is_admin"] ? "Admin" : "User"; ?></td>
                            <td><?php echo (int)$u["listing_count"]; ?></td>
                            <td>
                                <?php if((int)$u["user_id"] !== CURRENT_USER_ID){ ?>
                                    <form method="POST" action="deleteUser.php" onsubmit="return confirm('Delete this user and all their listings?');">
                                        <button type="submit" name="deleteUser" value="<?php echo (int)$u["user_id"]; ?>">Delete</button>
                                    </form>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
        </section>

    </main>         
    <footer>
        <p>&copy; 2026 PartMatch</p>
    </footer>
</body>
</html>