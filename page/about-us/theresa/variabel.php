<?php
$nama = "Theresa Maria Magdalena";
$usia = 21;
$hobi = array("Mendengarkan Musik", "Membaca Buku");


echo "<div style='text-align: left; width: 100%; display: block;'>";

    // Nama menggunakan tag h2 (Besar & Tebal)
    echo "<h2 style='margin-bottom: 10px; font-size: 18pt; color: #000;'>$nama</h2>";

    
    echo "<p style='font-size: 18pt; margin-bottom: 18px; color: #000;'>Berusia $usia tahun</p>";

    
    echo "<p style='font-size: 18pt; color: #333;'>Hobi: " . implode(", ", $hobi) . "</p>";

echo "</div>";
?>