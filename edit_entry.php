<?php
include('db.php');
session_start();

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM vault_entries WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if(isset($_POST['update_btn'])) {
    $site = $_POST['site_name'];
    $pass = $_POST['password'];
    mysqli_query($conn, "UPDATE vault_entries SET site_name='$site', encrypted_password='$pass' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
</head>

<body
    style="display:flex; justify-content:center; align-items:center; height:100vh; background: url('lock.jpg') no-repeat center center fixed; background-size: cover;">
    <div class="form form-compact">
        <h2 class="edit-title">Edit Vault Entry</h2>
        <form method="POST" class="form_input">
            <div style="width: 100%;">
                <label
                    style="color: cyan; font-size: 12px; display: block; text-align: left; margin-left: 10%; margin-bottom: 5px;">Website
                    Name</label>
                <input type="text" name="site_name" value="<?php echo $data['site_name']; ?>" required>
            </div>

            <div style="width: 100%;">
                <label
                    style="color: cyan; font-size: 12px; display: block; text-align: left; margin-left: 10%; margin-bottom: 5px;">Saved
                    Password</label>
                <input type="text" name="password" value="<?php echo $data['encrypted_password']; ?>" required>
            </div>

            <button type="submit" name="update_btn">Update Entry</button>
            <a href="index.php" style="color: white; text-decoration: none; font-size: 14px; margin-top: 15px;">← Back
                to Vault</a>
        </form>
    </div>
</body>

</html>