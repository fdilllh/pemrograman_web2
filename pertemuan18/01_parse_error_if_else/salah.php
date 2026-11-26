<?php
// ERROR: Parse error: syntax error, unexpected T_ELSE
// Penyebab: tidak ada titik koma (;) dan "else ($a < 0)" kurang "if"
$a = 5;
if ($a > 0) $status = "A lebih besar dari 0"
else ($a < 0) $status = "A lebih kecil dari 0"
else $status = "A sama dengan 0"
echo $status;
?>
