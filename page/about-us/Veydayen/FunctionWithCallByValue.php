<?php
echo '<h2 style="text-decoration: underline;">Function With Call By Value</h2>';

function jumlahkan($x, $y)
{
    $hasil = $x + $y;
    return $hasil;
}

echo "Hasilnya = " . jumlahkan(10, 2) . "<br/>";

$bil = 0;
$bil = jumlahkan(9, 9);

echo "Hasilnya = " . $bil;
