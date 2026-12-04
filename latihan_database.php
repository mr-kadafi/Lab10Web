<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Pengujian Class Database</h2>";

    // 1. Menguji koneksi
    echo "<p>Koneksi database berhasil.</p>";

    // 2. Menambahkan data
    $nama = "Mu'ammar Kadafi";
    $email = "kadafi@example.com";

    if ($db->insertUser($nama, $email)) {
        echo "<p>Data berhasil ditambahkan.</p>";
    } else {
        echo "<p>Data gagal ditambahkan.</p>";
    }

    // 3. Membaca seluruh data
    echo "<h3>Daftar Pengguna</h3>";

    $users = $db->getAllUsers();

    if (count($users) > 0) {
        echo "<table border='1' cellpadding='8'>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Nama</th>";
        echo "<th>Email</th>";
        echo "</tr>";

        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars((string)$user["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($user["nama"]) . "</td>";
            echo "<td>" . htmlspecialchars($user["email"]) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Belum ada data pengguna.</p>";
    }

    // 4. Menutup koneksi
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());

    echo "<p>Terjadi kesalahan pada operasi database.</p>";
}