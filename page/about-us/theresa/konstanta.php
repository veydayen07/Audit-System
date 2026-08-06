<?php
// Wrapper div agar layout rapi ke bawah
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

define('JUDUL', 'Hitung Luas Lingkaran');
define("PHI", 3.14);

echo "<h3>" . JUDUL . "</h3>";

$r = 10;
echo "Jari-jari : $r <br/>";

$luas = PHI * $r * $r;
echo "Luas Lingkaran = $luas";

echo "</div>";
?>