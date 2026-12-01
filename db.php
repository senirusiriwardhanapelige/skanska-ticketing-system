<?php
// Database connection (SQLite via PDO)
$db = new PDO('sqlite:' . __DIR__ . '/skanska.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
?>
