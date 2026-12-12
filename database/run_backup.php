<?php
/**
 * Daily backup script — run via cron
 * Usage: php /var/www/nms/database/run_backup.php
 */
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/app/helpers/BackupScheduler.php';

$result = BackupScheduler::forceBackup();

if ($result) {
    echo '[' . date('Y-m-d H:i:s') . '] Backup created: ' . $result . PHP_EOL;
} else {
    echo '[' . date('Y-m-d H:i:s') . '] Backup FAILED.' . PHP_EOL;
    exit(1);
}
