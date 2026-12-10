<?php
declare(strict_types=1);

/**
 * Starts the session with safer cookie settings.
 * Every page calls this instead of calling session_start() directly.
 */
function secure_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_start([
        'use_strict_mode' => 1,       // refuse session ids the server did not create
        'use_only_cookies' => 1,      // never accept a session id from the URL
        'cookie_httponly' => 1,       // JavaScript cannot read the session cookie
        'cookie_samesite' => 'Lax',   // not sent with POSTs coming from other sites
        'cookie_secure' => empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off' ? 0 : 1,
    ]);
}
