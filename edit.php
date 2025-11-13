<?php
require 'auth.php';
require_admin();

if (!isset($_GET['id'])) exit("User ID missing");
$id = (int)$_GET['id'];

// Fetch user
$stmt = $pdo->prepare("SELECT id, fullname, email, role, status FROM users WHERE id=:id");
$stmt->execute([':id'=>$id]);
$user = $stmt->fetch();
if (!$user) exit("User not found");

// Update logic
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $role = $_POST['role'];
    $status = $_POST['status'];

    $upd = $pdo->prepare("UPDATE users SET fullname=:fullname, role=:role, status=:status WHERE id=:id");
    $upd->execute([':fullname'=>$fullname, ':role'=>$role, ':status'=>$status, ':id'=>$id]);

    $msg = "User updated successfully.";
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Edit User</title></head>
<body>
<h2>Edit User: <?= htmlspecialchars($user['fullname']) ?></h2>
<?php if($msg) echo "<p style='color:green;'>$msg</p>"; ?>
<form method="post">
    Name: <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required><br>
    Role:
    <select name="role">
        <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
    </select><br>
    Status:
    <select name="status">
        <option value="active" <?= $user['status']=='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= $user['status']=='inactive'?'selected':'' ?>>Inactive</option>
    </select><br>
    <button type="submit">Update</button>
</form>
<p><a href="dashboard.php">Back to dashboard</a></p>
</body>
</html>