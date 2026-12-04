<?php

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Akses halaman ini melalui form.");
}

$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$tanggalLahir = $_POST["tanggal_lahir"] ?? "";
$jenisKelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = $_POST["alamat"] ?? "";

if (!is_array($hobi)) {
    $hobi = [];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa Diterima</title>
</head>

<body>

    <h2>Data Mahasiswa Berhasil Diterima</h2>

    <p>Nama: <?= e($nama) ?></p>
    <p>Email: <?= e($email) ?></p>
    <p>Tanggal Lahir: <?= e($tanggalLahir) ?></p>
    <p>Jenis Kelamin: <?= e($jenisKelamin) ?></p>
    <p>Agama: <?= e($agama) ?></p>

    <p>Hobi:</p>

    <?php if (count($hobi) > 0): ?>
        <ul>
            <?php foreach ($hobi as $item): ?>
                <li><?= e($item) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Tidak ada hobi yang dipilih.</p>
    <?php endif; ?>

    <p>Alamat: <?= e($alamat) ?></p>

    <p>Password: (tidak ditampilkan untuk keamanan)</p>

    <a href="form_input.php">Kembali ke Form</a>

</body>

</html>