<?php
// Class adalah cetak biru; setiap object menyimpan data masing-masing.
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    // Constructor dijalankan otomatis saat object dibuat.
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // Menampilkan data object dengan escaping agar aman di HTML.
    public function tampilkanData()
    {
        echo '<article class="card">';
        echo '<h2>' . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . '</h2>';
        echo '<p><b>NIM:</b> ' . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p><b>Program Studi:</b> ' . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '</article>';
    }

    // Mengubah program studi hanya pada object yang memanggil method ini.
    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa('20261001', 'Andi Saputra', 'Teknik Informatika');
$mahasiswa2 = new Mahasiswa('20261002', 'Budi Santoso', 'Sistem Informasi');
$mahasiswa3 = new Mahasiswa('20261003', 'Citra Amelia', 'Manajemen Informatika');

// Ubah hanya data mahasiswa kedua untuk membuktikan object independen.
$mahasiswa2->ubahProgramStudi('Teknik Informatika');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan 1 - Class dan Object</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f3f6fb;margin:0;padding:32px;color:#172033}
        main{max-width:850px;margin:auto}.card{background:white;padding:18px 22px;margin:14px 0;border-radius:10px;border:1px solid #dce3ee}
        .note{background:#e8f2ff;padding:14px;border-radius:8px}
    </style>
</head>
<body>
<main>
    <h1>Latihan 1 — Class dan Object</h1>
    <p>Class <code>Mahasiswa</code> memiliki property NIM, nama, dan program studi.</p>
    <div class="note">Program studi mahasiswa kedua diubah menjadi Teknik Informatika. Data mahasiswa pertama dan ketiga tidak ikut berubah.</div>
    <?php
    $mahasiswa1->tampilkanData();
    $mahasiswa2->tampilkanData();
    $mahasiswa3->tampilkanData();
    ?>
</main>
</body>
</html>
