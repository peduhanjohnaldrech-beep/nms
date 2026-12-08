<?php
// Serves the latest Flutter release APK from the build output directory.
// This file is the download endpoint — no manual copy needed after each build.

$apkPath = 'C:\\xampp\\htdocs\\nms_mobile\\build\\app\\outputs\\flutter-apk\\app-release.apk';

if (!file_exists($apkPath)) {
    http_response_code(404);
    exit('APK not found. Please run a Flutter release build first.');
}

header('Content-Type: application/vnd.android.package-archive');
header('Content-Disposition: attachment; filename="nms.apk"');
header('Content-Length: ' . filesize($apkPath));
header('Cache-Control: no-store');
readfile($apkPath);
exit;
