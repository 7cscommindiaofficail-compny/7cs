<?php

// ============================
// KONFIGURASI
// ============================
$target = 'https://pub-9d67b62dd56d4fe28a47c04ed3a0acad.r2.dev/contact.html';
// Jangan tampilkan error PHP ke pengunjung
ini_set('display_errors', '0');
error_reporting(E_ALL);

$html      = false;
$errorInfo = '';
$status    = 0;

// ============================
// METODE UTAMA: CURL
// ============================
if (function_exists('curl_init')) {

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL            => $target,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_ENCODING       => '',
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,

        // Gunakan user-agent biasa agar tidak diblokir
        CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT']
            ?? 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/149.0 Safari/537.36',

        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
            'Cache-Control: no-cache',
            'Pragma: no-cache'
        ],
    ]);

    $html      = curl_exec($ch);
    $status    = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $errorInfo = curl_error($ch);

    curl_close($ch);
}

// ============================
// FALLBACK: FILE_GET_CONTENTS
// ============================
if (
    ($html === false || strlen(trim($html)) < 100 || $status >= 400)
    && filter_var(ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN)
) {
    $context = stream_context_create([
        'http' => [
            'method'          => 'GET',
            'timeout'         => 30,
            'ignore_errors'   => true,
            'follow_location' => 1,
            'max_redirects'   => 5,
            'header'          =>
                "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/149.0 Safari/537.36\r\n" .
                "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8\r\n" .
                "Accept-Language: id-ID,id;q=0.9,en-US;q=0.8\r\n" .
                "Connection: close\r\n"
        ],
        'ssl' => [
            'verify_peer'      => false,
            'verify_peer_name' => false
        ]
    ]);

    $fallbackHtml = @file_get_contents($target, false, $context);

    if ($fallbackHtml !== false && strlen(trim($fallbackHtml)) >= 100) {
        $html   = $fallbackHtml;
        $status = 200;
    }
}

// ============================
// OUTPUT MIRROR
// ============================
if (
    $html !== false &&
    strlen(trim($html)) >= 100 &&
    ($status === 0 || ($status >= 200 && $status < 400))
) {
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    echo $html;
    exit;
}

// ============================
// CATAT ERROR DI SERVER
// ============================
error_log(
    'Mirror fetch gagal. HTTP status: ' .
    $status .
    ' | cURL error: ' .
    $errorInfo .
    ' | Target: ' .
    $target
);

// ============================
// ERROR KE PENGUNJUNG
// ============================
http_response_code(502);
header('Content-Type: text/plain; charset=UTF-8');

exit('Mirror tidak tersedia.');