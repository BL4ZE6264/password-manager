<?php
include('db.php');
session_start();

// 1. Security Check: Redirect to login if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

$current_user = $_SESSION['user'];

// 2. Get entries ONLY for the logged-in user
// We'll use a join or a subquery once we link IDs, but for now, let's just get all to test
$res = mysqli_query($conn, "SELECT * FROM vault_entries");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Secure Vault</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="dashboard-container">
        <div class="vault-header">
            <h1>SecureVault Dashboard</h1>
            <div>
                <span>Welcome, <strong><?php echo $current_user; ?></strong></span>
                <a href="logout.php" style="margin-left:20px; color: cyan;">Logout</a>
            </div>
        </div>

        <div class="add-entry-bar">
            <h3>Add New Password</h3>
            <form action="add_entry.php" method="POST">
                <input type="text" name="site_name" placeholder="Website" required>
                <input type="text" name="site_url" placeholder="URL (optional)">
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="add_btn" style="width: 120px; height: 40px; margin-top: 0;">Save</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Website</th>
                    <th>URL</th>
                    <th>Saved Password</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)) { ?>
                <tr>
                    <td><?php echo $row['site_name']; ?></td>
                    <td><a href="<?php echo $row['site_url']; ?>" target="_blank"
                            style="color: #089797;"><?php echo $row['site_url']; ?></a></td>
                    <td><code>••••••••</code></td>
                    <td>
                        <a href="edit_entry.php?id=<?php echo $row['id']; ?>">
                            <button class="edit-btn">Edit</button>
                        </a>
                        <a href="delete_entry.php?id=<?php echo $row['id']; ?>"
                            onclick="return confirm('Are you sure?')" style="text-decoration: none;">
                            <button class="del-btn">Delete</button>
                        </a>
                    </td>
                    <td>
                        <span id="pass-<?php echo $row['id']; ?>">••••••••</span>
                        <button class="show-btn"
                            onclick="togglePass(<?php echo $row['id']; ?>, '<?php echo $row['encrypted_password']; ?>')">👁️</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <script>
    function togglePass(id, realPass) {
        let span = document.getElementById('pass-' + id);
        if (span.innerText === "••••••••") {
            span.innerText = realPass;
        } else {
            span.innerText = "••••••••";
        }
    }
    </script>
</body>

</html>