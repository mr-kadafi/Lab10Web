<?php

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();

// Membaca URL dari PATH_INFO atau URL lama berbasis /index.php/modul/halaman
$path = $_SERVER["PATH_INFO"] ?? "";

if ($path === "" || $path === "/") {
    $requestUri = parse_url($_SERVER["REQUEST_URI"] ?? "", PHP_URL_PATH) ?: "";
    $scriptName = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
    $basePath = rtrim(str_replace("\\", "/", dirname($scriptName)), "/");
    $requestPath = str_replace("\\", "/", $requestUri);

    if ($basePath !== "" && $basePath !== "." &&
        str_starts_with($requestPath, $basePath . "/index.php/")) {
        $path = substr($requestPath, strlen($basePath . "/index.php"));
    } elseif ($basePath !== "" && $basePath !== "." &&
        str_starts_with($requestPath, $basePath . "/")) {
        $path = substr($requestPath, strlen($basePath));
    } elseif (isset($_GET["route"])) {
        $path = "/" . trim((string) $_GET["route"], "/");
    } else {
        $path = "/artikel/index";
    }
}

// Memisahkan URL menjadi beberapa bagian
$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan modul dan halaman
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Daftar route yang diizinkan
$routes = [
    // Modul Artikel
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",

    // Modul Barang
    "barang/index"   => __DIR__ . "/module/barang/index.php",
    "barang/tambah"  => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"    => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"   => __DIR__ . "/module/barang/hapus.php",
];

// Menentukan route
$routeKey = $module . "/" . $page;

$scriptName = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
$indexPosition = strpos($scriptName, "/index.php");
if ($indexPosition !== false) {
    $baseUrl = substr($scriptName, 0, $indexPosition);
} else {
    $baseUrl = rtrim(str_replace("\\", "/", dirname($scriptName)), "/");
    if ($baseUrl === ".") {
        $baseUrl = "";
    }
}

// Render konten sebelum template agar route dapat mengirim redirect.
if (isset($routes[$routeKey])) {
    ob_start();
    require $routes[$routeKey];
    $pageContent = ob_get_clean();

    if (!empty($redirectUrl)) {
        header("Location: " . $redirectUrl, true, 303);
        exit;
    }
} else {
    http_response_code(404);
    $pageContent = "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/header.php";
echo $pageContent;

// Memanggil template footer
include __DIR__ . "/template/footer.php";

?>
