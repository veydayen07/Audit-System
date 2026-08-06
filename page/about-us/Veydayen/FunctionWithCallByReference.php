<?php
echo '<h2 style="text-decoration: underline;">Function With Call By Reference</h2>';

function nilaiKuadrat(&$nilai)
{
    $nilai = $nilai * $nilai;
}

$bil = 3;

echo "Nilai = " . $bil . "<br>";

nilaiKuadrat($bil);

echo "Nilai = " . $bil;
