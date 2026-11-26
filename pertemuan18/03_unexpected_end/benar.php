<?php
// Solusi: tutup dengan } dan konsisten pakai <?php
$a = 5;
if ($a > 1)
{
    echo "Nilai A lebih dari 1<br>";
}

$syarat = true;
if ($syarat)
{
    echo "statement1<br>";
    echo "statement2<br>";
?>

<?php
    echo "statement3<br>";
    echo "statement4<br>";
}
?>
