<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penggajian";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Define base URL dynamically for the web path
$project_root = str_replace('\\', '/', dirname(__DIR__));
$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$web_path = str_replace($doc_root, '', $project_root);
$web_path = '/' . ltrim($web_path, '/');
if (substr($web_path, -1) !== '/') {
    $web_path .= '/';
}
define('BASE_URL', $web_path);