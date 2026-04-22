<?php

class Matematika {

    public static function tambah($a, $b) {
        return $a + $b;
    }

    public static function kurang($a, $b) {
        return $a - $b;
    }

    public static function kali($a, $b) {
        return $a * $b;
    }

    public static function bagi($a, $b) {
        return $a / $b;
    }

    public static function luasPersegi($sisi) {
        return $sisi * $sisi;
    }
}

echo "Tambah: " . Matematika::tambah(10, 5);
echo "<br>Kurang: " . Matematika::kurang(10, 5);
echo "<br>Kali: " . Matematika::kali(4, 5);
echo "<br>Bagi: " . Matematika::bagi(10, 2);
echo "<br>Luas Persegi: " . Matematika::luasPersegi(4);

?>