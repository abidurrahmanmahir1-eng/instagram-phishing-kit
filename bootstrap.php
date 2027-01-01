<?php
/**
 * Per-install configuration bootstrap.
 *
 * Every installation gets its own unique admin password and installer ID,
 * generated on first run and saved to config.php (gitignored — never pushed).
 * This keeps each installer's captured credentials isolated to their own
 * instance: installer A cannot see installer B's captures, and vice versa.
 */

function get_config(): array
{
    $config_file = __DIR__ . '/config.php';

    // Fast path: config already exists for this install.
    if (file_exists($config_file)) {
        $config = require $config_file;
        if (is_array($config) && !empty($config['admin_password'])) {
            return $config;
        }
    }

    // Generate a unique configuration for this install.
    $config = [
        'admin_password' => bin2hex(random_bytes(16)), // 32-char hex secret
        'installer_id'   => 'installer-' . bin2hex(random_bytes(4)),
        'created_at'     => date('c'),
    ];

    // Write under an exclusive lock so concurrent first-hits don't clash.
    $contents = "<?php\nreturn " . var_export($config, true) . ";\n";
    $lock = fopen($config_file . '.lock', 'c');
    if ($lock) {
        flock($lock, LOCK_EX);
        if (!file_exists($config_file)) {
            file_put_contents($config_file, $contents, LOCK_EX);
        }
        flock($lock, LOCK_UN);
        fclose($lock);
    } else {
        file_put_contents($config_file, $contents, LOCK_EX);
    }

    // Return the canonical config from disk (may differ if another process
    // won the race to create it first).
    if (file_exists($config_file)) {
        $saved = require $config_file;
        if (is_array($saved) && !empty($saved['admin_password'])) {
            return $saved;
        }
    }

    return $config;
}
