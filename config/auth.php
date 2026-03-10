<?php
// config/auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Project folder
 * http://localhost/car-sales/  => "/car-sales"
 */
define("BASE_PATH", "/car-sales");


// =========================
// USER LOGIN CHECK
// =========================
function requireUser()
{
    if (empty($_SESSION['user_id'])) {
        header("Location: " . BASE_PATH . "/public/login.php");
        exit();
    }
}


// =========================
// ADMIN LOGIN CHECK
// =========================
function requireAdmin()
{
    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: " . BASE_PATH . "/public/login.php");
        exit();
    }
}


// =========================
// CHECK LOGIN STATUS
// =========================
function isLoggedIn()
{
    return !empty($_SESSION['user_id']);
}

function isAdminLoggedIn()
{
    return !empty($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'admin');
}


// =========================
// CURRENT USER ID
// =========================
function currentUserId()
{
    return $_SESSION['user_id'] ?? null;
}


// =========================
// CURRENT ADMIN ID
// =========================
function currentAdminId()
{
    if (!empty($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'admin')) {
        return (int) $_SESSION['user_id'];
    }
    return null;
}


// =========================
// LOGOUT FUNCTION
// =========================
function logoutUser()
{
    session_unset();
    session_destroy();

    header("Location: " . BASE_PATH . "/public/login.php");
    exit();
}