<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';

/**
 * CSRF token helpers.
 * A token is stored in the session and required on state-changing POSTs.
 */

function csrf_token(): string
{
    secure_session_start();

    // Create the token once, then reuse it for the rest of the session.
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_validate(?string $token): bool
{
    secure_session_start();

    if (empty($_SESSION['csrf_token']) || $token === null) {
        return false;
    }
    // hash_equals compares in constant time, so timing reveals nothing.
    return hash_equals($_SESSION['csrf_token'], $token);
}
