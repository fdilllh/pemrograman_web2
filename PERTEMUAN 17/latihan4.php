<?php

class Mahasiswa {

    public $nama;
    public $alamat;

    public function tampilkan() {
        echo "Nama: " . $this->nama;
    }

    public function tampilkanAlamat() {
        echo "Alamat: " . $this->alamat;
    }

}

$mhs = new Mahasiswa();

$mhs->tampilkanNama();
$mhs->tampilkanAlamat()
?>