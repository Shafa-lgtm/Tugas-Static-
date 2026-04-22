<?php

final class Database {
    public function connect() {
        echo "Koneksi database berhasil";
    }
}

$db = new Database();
$db->connect();

?>