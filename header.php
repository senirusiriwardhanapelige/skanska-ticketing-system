<?php
// Start session so cookies/session data are available across pages
session_start();
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Skanska Ticketing System</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; line-height: 1.5; }
    header { background: #2c3e50; color: #fff; padding: 1rem; }
    header h1 { margin: 0; font-size: 1.25rem; }
    nav { margin-top: 0.5rem; }
    nav a { color: #fff; margin-right: 1rem; text-decoration: none; font-size: 0.9rem; }
    nav a:hover { text-decoration: underline; }
    .container { max-width: 800px; margin: 1.5rem auto; padding: 0 1rem; }
    h2 { font-size: 1.25rem; margin-top: 0; }
    form { background: #f4f4f4; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; max-width: 500px; }
    label { display: block; margin: 0.75rem 0 0.25rem; font-weight: bold; font-size: 0.9rem; }
    input[type="text"], input[type="email"], input[type="password"], select, textarea {
        width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
    }
    textarea { height: 90px; resize: vertical; }
    button { background: #2c3e50; color: #fff; border: none; padding: 0.6rem 1.2rem; border-radius: 4px; cursor: pointer; margin-top: 1rem; }
    button:hover { background: #1a252f; }
    .flash { background: #d4edda; color: #155724; padding: 0.75rem; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 1rem; }
    .error { background: #f8d7da; color: #721c24; padding: 0.75rem; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 1rem; }
    table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    th, td { border: 1px solid #ddd; padding: 0.5rem; text-align: left; font-size: 0.9rem; }
    th { background: #2c3e50; color: #fff; }
    tr:nth-child(even) { background: #f9f9f9; }
</style>
</head>
<body>
<header>
    <h1>Skanska Ticketing System</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="signup.php">Sign Up</a>
        <a href="report.php">Report Issue</a>
        <a href="search.php">Search Issues</a>
    </nav>
</header>
<div class="container">

<?php
// Show flash message (set after form processing + redirect)
if (isset($_SESSION['flash'])) {
    echo '<div class="flash">' . escape($_SESSION['flash']) . '</div>';
    unset($_SESSION['flash']);
}
// Show validation errors
if (isset($_SESSION['flash_errors']) && is_array($_SESSION['flash_errors'])) {
    foreach ($_SESSION['flash_errors'] as $error) {
        echo '<div class="error">' . escape($error) . '</div>';
    }
    unset($_SESSION['flash_errors']);
}
?>
