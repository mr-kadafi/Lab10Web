
<?php

require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Uji Form Barang");

$form->addField(
    "nama",
    "Nama Barang",
    "text",
    ["required" => true]
);

$form->addField(
    "kategori",
    "Kategori",
    "select",
    [
        "choices" => [
            "" => "-- Pilih Kategori --",
            "Elektronik" => "Elektronik",
            "Komputer" => "Komputer",
            "Aksesoris" => "Aksesoris"
        ],
        "required" => true
    ]
);

$form->addField(
    "harga_jual",
    "Harga Jual",
    "number",
    ["required" => true]
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengujian Class Form</title>
</head>
<body>

    <h2>Pengujian Class Form</h2>

    <?php $form->displayForm(); ?>

</body>
</html>
