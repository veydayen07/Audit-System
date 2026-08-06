<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";
function jumlahkan($x, $y)
{
    $hasil = $x + $y;
    return $hasil;
}

echo "Hasilnya = " . jumlahkan(10, 2);
echo "<br>";

$bil = 0;
$bil = jumlahkan(9, 9);
echo "Hasilnya = " . $bil;
?>