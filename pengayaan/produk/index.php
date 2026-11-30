<?php
// Pengayaan A: property private hanya diubah melalui method class.
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, (float)$harga);
        $this->stok = max(0, (int)$stok);
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) $this->harga = (float)$hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += (int)$jumlah;
    }

    public function tampilkanInfo()
    {
        echo '<li><b>' . htmlspecialchars($this->kode) . ' — ' . htmlspecialchars($this->nama) . '</b> | Harga: Rp ' .
            number_format($this->harga, 0, ',', '.') . ' | Stok: ' . $this->stok . '</li>';
    }
}
$produk = new Produk('P001', 'Keyboard', 150000, 10);
$produk->ubahHarga(175000);
$produk->tambahStok(5);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pengayaan Produk</title></head>
<body style="font-family:Arial;max-width:700px;margin:40px auto"><h1>Pengayaan A — Class Produk</h1><p>Harga diubah dan stok ditambah melalui method.</p><ul><?php $produk->tampilkanInfo(); ?></ul></body></html>
