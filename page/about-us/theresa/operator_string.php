<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

$teks1 = "Aku Sedang Belajar";
$teks2 = "Pemrograman WEB 2";
$teks3 = "Menggunakan PHP";

// Penggabungan pertama (tanpa spasi antar variabel)
$hasil = $teks1 . $teks2 . $teks3;
printf("hasil : %s <br/>", $hasil);

// Penggabungan kedua (diberi spasi manual " " agar rapi)
$hasil = $teks1 . " " . $teks2 . " " . $teks3;
echo "hasil : " . $hasil;

echo "</div>";
?>