<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";
function nilaiKuadrat(&$nilai)
{
    $nilai = $nilai * $nilai;
}

$bil = 3;

echo "Nilai = " . $bil;
echo "<br>";

nilaiKuadrat($bil);

echo "Nilai = " . $bil;
?>