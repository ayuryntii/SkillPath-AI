<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

/**
 * Authenticates user and sets session data.
 * Assumes session_start() was called BEFORE this function.
 */
function login($email, $password) {
    global $conn; // 🔑 WAJIB sama dengan database.php

    $email = sanitize($email);

    $sql = "SELECT id, email, password, role FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        return $user['role'];
    }

    return false;
}

/**
 * Register new user
 */
function registerUser($nama, $email, $password, $role) {
    global $conn;

    $menuConfig = loadMenuConfig();
    $allowedRoles = array_keys($menuConfig['roles'] ?? []);

    $nama = sanitize($nama);
    $email = sanitize($email);
    $role = in_array($role, $allowedRoles) ? $role : 'mahasiswa';
    $hashedPass = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hashedPass, $role);
    $result = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    return $result;
}

/**
 * Protect page
 */
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Check role
 */
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Redirect based on role
 */
function redirectBasedOnRole($role) {
    $menuConfig = loadMenuConfig();

    if (isset($menuConfig['roles'][$role])) {
        $dashboard = $menuConfig['roles'][$role]['dashboard'] ?? 'login.php';
        header("Location: " . $dashboard);
        exit;
    }

    header("Location: login.php");
    exit;
}
