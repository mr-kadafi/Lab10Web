
<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Koneksi Database Berhasil!</h2>";
    echo "<p>Database: latihan1</p>";

    $data = $db->getAllBarang();

    echo "<p>Jumlah data barang: " . count($data) . "</p>";

    $db->close();

} catch (Throwable $e) {
    echo "<h2>Koneksi atau query gagal!</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}

?>
