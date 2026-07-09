<?php
/**
 * Authentication / authorization helpers.
 *
 * This is the main fix for the biggest problem in the original
 * project: there was NO login system at all, so anyone could view
 * any patient's medical history just by guessing/typing an ID in
 * the URL. Every protected page now calls require_login() (and,
 * where relevant, require_role()) at the very top, BEFORE any
 * data is queried or displayed.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['userId']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Restrict a page to one or more roles.
 * Roles used in this app: 'patient', 'doctor', 'staff'.
 */
function require_role(array $allowedRoles): void
{
    require_login();
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        echo "<p>You are not allowed to view this page.</p>";
        echo '<p><a href="home.php">Back to Home</a></p>';
        exit;
    }
}

function current_user_id(): int
{
    return (int) ($_SESSION['userId'] ?? 0);
}

function current_role(): string
{
    return $_SESSION['role'] ?? '';
}
