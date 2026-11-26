<?php
// Solusi: naikkan batas waktu (bisa juga lewat php.ini)
// php.ini : max_execution_time = 9999
set_time_limit(100);

// dan perbaiki algoritma supaya loop berhenti
$i = 0;
while ($i < 1000000)
{
    $i++;
}
echo "Selesai, i = " . $i;
?>
