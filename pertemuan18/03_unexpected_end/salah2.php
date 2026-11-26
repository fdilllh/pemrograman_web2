<?php
// Penyebab 2: tag pembuka <? tidak dikenali server (short tag mati)
$syarat = true;
if ($syarat)
{
    echo "statement1<br>";
    echo "statement2<br>";
?>

<?
    echo "statement3<br>";
    echo "statement4<br>";
}
?>
