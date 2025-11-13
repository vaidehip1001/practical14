<?php
require 'auth.php';
require_admin();

if (!isset($_GET['id'])) exit("User ID missing");
$id = (int)$_GET['id'];

// Prevent admin from deleting themselves
if ($id === $_SESSION['user_id']) {
    exit("Cannot delete your own admin account.");
}

$del = $pdo->prepare("DELETE FROM users WHERE id=:id");
$del->execute([':id'=>$id]);

header('Location: dashboard.php');
exit;