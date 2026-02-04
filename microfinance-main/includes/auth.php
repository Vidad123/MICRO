<?php
// auth.php
// Simple session-based auth helper. Include and call require_auth() at top of protected pages.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * Redirect to login if the user is not authenticated.
 * Pages can define LOGIN_URL constant before including this file.
 */
function require_auth(): void
{
    $loginUrl = defined('LOGIN_URL') ? LOGIN_URL : '/microfinance-main/login.php';
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . $loginUrl);
        exit;
    }
}

/**
 * Helper to get current user (or null)
 */
function current_user(): ?array
{
    if (!empty($_SESSION['user_id'])) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? '',
            'role' => $_SESSION['user_role'] ?? '',
        ];
    }
    return null;
}