<?php
// Solusi 1: definisikan variabel dulu
$a = 10;
if ($a > 0)
{
    echo "A lebih dari 0<br>";
}

// Solusi 2: cek dengan isset() sebelum dipakai
if (isset($_GET['test']) && $_GET['test'] == 0)
{
    echo "test sama dengan 0<br>";
}

// Solusi 3 (php.ini): error_reporting = E_ALL & ~E_NOTICE
// lalu restart Apache
?>
