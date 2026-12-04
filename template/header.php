<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular</title>
    <?php
    $moduleTitle = ($module ?? "") === "barang" ? "Barang" : "Artikel";
    $modulePath = strtolower($moduleTitle);
    $baseUrl = $baseUrl ?? "";
    ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
</head>

<body>

<div class="container">

    <header class="header">
        <h1>Aplikasi Manajemen Data <?= htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Praktikum Pemrograman Web - PHP OOP</p>
    </header>

    <nav class="navbar">
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php/<?= $modulePath ?>/index">Daftar <?= htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8') ?></a>
        <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php/<?= $modulePath ?>/tambah">Tambah <?= htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8') ?></a>
    </nav>

    <main class="main">