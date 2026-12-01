<?php
// Handles validation, processing (storage) and redirect for ALL forms
session_start();
require 'db.php';
require_once 'functions.php';

if (!isset($_POST['form_type'])) {
    header('Location: index.php');
    exit;
}

$form_type = $_POST['form_type'];
$errors = [];

if ($form_type === 'signup') {
    // ---- Validate signup data ----
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'employee';

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }
    if (!in_array($role, ['employee', 'engineer'])) {
        $role = 'employee';
    }

    // Check email is not already registered
    if (empty($errors)) {
        $check = $db->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'That email is already registered.';
        }
    }

    // ---- Process: INSERT into users table ----
    if (empty($errors)) {
        $stmt = $db->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $role,
        ]);

        $userId = $db->lastInsertId();
        $_SESSION['user_id'] = (int) $userId;
        $_SESSION['user_email'] = $email;

        // Set a cookie remembering the email for 30 days
        setcookie('skanska_email', $email, time() + (60 * 60 * 24 * 30), '/');

        $_SESSION['flash'] = 'Account created successfully.';
        header('Location: signup.php');
        exit;
    }

    $_SESSION['flash_errors'] = $errors;
    header('Location: signup.php');
    exit;
}

if ($form_type === 'issue') {
    // ---- Validate issue report data ----
    $category_id = $_POST['category_id'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'Medium';
    $user_id = $_SESSION['user_id'] ?? null;

    if (!is_numeric($category_id)) {
        $errors[] = 'Please select a category.';
    }
    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (!in_array($priority, ['Low', 'Medium', 'High'])) {
        $priority = 'Medium';
    }

    // ---- Process: INSERT into issues table ----
    if (empty($errors)) {
        $stmt = $db->prepare(
            'INSERT INTO issues (user_id, category_id, title, description, priority, status) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$user_id, $category_id, $title, $description, $priority, 'Open']);

        // Set a cookie remembering when the last report was submitted
        setcookie('skanska_last_report', date('Y-m-d H:i:s'), time() + (60 * 60 * 24 * 30), '/');

        $_SESSION['flash'] = 'Issue reported successfully.';
        header('Location: report.php');
        exit;
    }

    $_SESSION['flash_errors'] = $errors;
    header('Location: report.php');
    exit;
}

header('Location: index.php');
exit;
