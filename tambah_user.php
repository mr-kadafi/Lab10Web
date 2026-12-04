<?php

require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari formulir
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    // Validasi input
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {

        try {
            $db = new Database();

            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan."
                : "Data gagal disimpan.";

            $db->close();
        } catch (Throwable $e) {

            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

// Membuat objek Form
$form = new Form("", "Simpan Pengguna");

// Menambahkan field formulir
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna</title>
</head>

<body>

    <h2>Form Input User (OOP)</h2>

    <p>
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </p>

    <?php $form->displayForm(); ?>

</body>

</html>