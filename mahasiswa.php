
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    // Constructor
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // Method untuk menampilkan data mahasiswa
    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    // Method untuk mengubah program studi
    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa(
    "312510192",
    "Mu'ammar Kadafi",
    "Teknik Informatika"
);

$mahasiswa2 = new Mahasiswa(
    "312510193",
    "Angga Qamaruzzman",
    "Sistem Informasi"
);

$mahasiswa3 = new Mahasiswa(
    "312510194",
    "Faiz Nugroho",
    "Manajemen"
);

// Menampilkan data awal
echo "<h2>Data Mahasiswa 1</h2>";
$mahasiswa1->tampilkanData();

echo "<h2>Data Mahasiswa 2</h2>";
$mahasiswa2->tampilkanData();

echo "<h2>Data Mahasiswa 3</h2>";
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h2>Data Mahasiswa 1 Setelah Diubah</h2>";
$mahasiswa1->tampilkanData();

// Membuktikan object lain tidak berubah
echo "<h2>Data Mahasiswa 2 Setelah Perubahan Mahasiswa 1</h2>";
$mahasiswa2->tampilkanData();

echo "<h2>Data Mahasiswa 3 Setelah Perubahan Mahasiswa 1</h2>";
$mahasiswa3->tampilkanData();
?>
