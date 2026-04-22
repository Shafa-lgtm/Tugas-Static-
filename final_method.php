<?php

class Kendaraan {
    final public function mesin() {
        echo "Mesin standar";
    }
}

class Mobil extends Kendaraan {
}

$m = new Mobil();
$m->mesin();

?>