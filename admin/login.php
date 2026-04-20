<?php
require_once 'includes/admin_header.php';

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // For agency dashboard demonstration purposes, login is hardcoded.
    if($username == 'admin' && $password == 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid restricted credentials.";
    }
}
?>
<div class="login-body" style="display: flex;">
    <div class="login-box">
        <h2>System Access</h2>
        <?php if($error) echo "<p style='color:#ef4444; margin-bottom:1.5rem; text-align:center; font-weight:600;'>$error</p>"; ?>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Admin ID</label>
                <input type="text" name="username" class="form-control" placeholder="Enter 'admin'" required>
            </div>
            <div class="form-group">
                <label>Passcode</label>
                <input type="password" name="password" class="form-control" placeholder="Enter 'admin123'" required>
            </div>
            <button type="submit" class="btn-primary">Authenticate</button>
        </form>
    </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
