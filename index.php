<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__ . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Tự động xử lý nạp vendor (kể cả khi bị lồng vendor/vendor hoặc tự giải nén vendor.zip)
if (file_exists(__DIR__ . '/vendor.zip') && class_exists('ZipArchive') && !file_exists(__DIR__ . '/vendor/.complete')) {
    @ignore_user_abort(true);
    @set_time_limit(300);
    $zip = new ZipArchive;
    if ($zip->open(__DIR__ . '/vendor.zip') === TRUE) {
        $extracted = $zip->extractTo(__DIR__ . '/');
        $zip->close();
        if ($extracted && file_exists(__DIR__ . '/vendor/autoload.php') && file_exists(__DIR__ . '/vendor/composer/autoload_real.php')) {
            @file_put_contents(__DIR__ . '/vendor/.complete', date('c'));
            @unlink(__DIR__ . '/vendor.zip');
        }
    }
}

if (file_exists(__DIR__ . '/vendor/autoload.php') && file_exists(__DIR__ . '/vendor/composer/autoload_real.php')) {
    require __DIR__ . '/vendor/autoload.php';
} elseif (file_exists(__DIR__ . '/vendor/vendor/autoload.php')) {
    require __DIR__ . '/vendor/vendor/autoload.php';
} else {
    die("<div style='font-family:sans-serif;padding:30px;max-width:600px;margin:50px auto;border:2px dashed #e11d48;border-radius:12px;background:#fff1f2;color:#9f1239;'>" .
        "<h2 style='margin-top:0;'>Chưa tìm thấy thư mục vendor</h2>" .
        "<p>Hệ thống chưa tìm thấy file <code>vendor/autoload.php</code>.</p>" .
        "<p>Vui lòng tải thư mục <b>vendor</b> lên hosting cùng với mã nguồn dự án.</p>" .
        "</div>");
}

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->handleRequest(Request::capture());
