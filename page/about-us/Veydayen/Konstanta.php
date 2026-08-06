<?php
echo '<h2 style="text-decoration: underline;">Konstanta</h2>';

define('JUDUL', 'Hitung Luas Lingkaran');
define('PHI', 3.14);

echo JUDUL;

$r = 10;
echo "<br>Jari-jari : $r<br/>";

$luas = PHI * $r * $r;
echo "Luas Lingkaran = $luas";
