<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

$bil1 = 110;
$bil2 = 25;

$hasil = $bil1 + $bil2;
echo "$bil1 + $bil2 = $hasil <br/>";

$hasil = $bil1 - $bil2;
echo "$bil1 - $bil2 = $hasil <br/>";

$hasil = $bil1 * $bil2;
echo "$bil1 * $bil2 = $hasil <br/>";

$hasil = $bil1 / $bil2;
echo "$bil1 / $bil2 = $hasil <br/>";

$hasil = $bil1 % $bil2;
echo "$bil1 % $bil2 = $hasil <br/>";

$hasil = $bil1++;
echo "\$bil1++ = $hasil <br/>";

$hasil = $bil2--;
echo "\$bil2-- = $hasil <br/>";

echo "</div>";
?>