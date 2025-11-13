<?php
require 'auth.php';
require_admin();

// Fetch all users dynamically
$stmt = $pdo->query("SELECT id, fullname, email, role, status, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Admin Dashboard</h2>
<p>Logged in as: <?php echo htmlspecialchars($_SESSION['user_name']); ?> | <a href="logout.php">Logout</a></p>

<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th>
</tr>
<?php foreach($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['fullname']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><?= $u['role'] ?></td>
<td><?= $u['status'] ?></td>
<td>
    <a href="edit_user.php?id=<?= $u['id'] ?>">Edit</a> |
    <a href="delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>