<?php
// Wrapper div agar layout rapi ke bawah
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

$str = "Universitas Indraprasta PGRI";

echo "Karakter asli : $str <br/>";
echo "Karakter besar : " . strtoupper($str) . "<br/>";
echo "Karakter kecil : " . strtolower($str) . "<br/>";
echo "Jumlah karakter : " . strlen($str) . "<br/>";
echo "Dibalik : " . strrev($str) . "<br/>";

echo "</div>";
?>