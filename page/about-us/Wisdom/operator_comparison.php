<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

$bil1 = 100;
$bil2 = 20;
$teks1 = "PHP";
$teks2 = "php";

printf("%d == %d hasilnya %d <br/>", $bil1, $bil2, $bil1 == $bil2);
// 100 == 20 hasilnya 0

printf("%d != %d hasilnya %d <br/>", $bil1, $bil2, $bil1 != $bil2);
// 100 != 20 hasilnya 1

printf("%d >= %d hasilnya %d <br/>", $bil1, $bil2, $bil1 >= $bil2);
// 100 >= 20 hasilnya 1

printf("%s == %s hasilnya %d <br/>", $teks1, $teks2, $teks1 == $teks2);
// PHP == php hasilnya 0

printf("%s != %s hasilnya %d <br/>", $teks1, $teks2, $teks1 != $teks2);
// PHP != php hasilnya 1

echo "</div>";
?>