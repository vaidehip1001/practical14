<?php
// auth.php
session_start();
require 'db.php';

// Check if user is logged in and admin
function require_admin() {
    if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
        header('Location: login.php');
        exit;
    }
}