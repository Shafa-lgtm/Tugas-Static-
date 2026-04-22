<?php

class Produk {
    public static $jumlahProduk = 0;

    public $nama;
    public $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
        self::$jumlahProduk++;
    }

    public static function tampilkanJumlah() {
        return self::$jumlahProduk;
    }
}

class Transaksi {
    final public function prosesTransaksi($produk) {
        echo "Transaksi berhasil untuk produk: " . $produk->nama;
    }
}

$p1 = new Produk("Buku", 10000);
$p2 = new Produk("Pulpen", 5000);
$p3 = new Produk("Tas", 50000);

echo "Total Produk: " . Produk::tampilkanJumlah();
echo "<br>";

$t = new Transaksi();
$t->prosesTransaksi($p1);

?>