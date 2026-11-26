<?php
session_start();
require_once __DIR__ . '/classes/Database.php';

$database = new Database();
$pdo = $database->connect();

// Send the user to the login page if they are not logged in.
// Call this at the top of every page that needs a logged-in user.
function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}
?>
