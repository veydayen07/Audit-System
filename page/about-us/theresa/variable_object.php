<?php
$murid = new \stdClass;
$murid->nama = "Theresa Maria Magdalena";
$murid->usia = 21;
$murid->hobi = array("Mendengarkan Musik","Membaca Buku");

// Wrapper div agar teks rapi turun ke bawah (tidak menyamping dan berantakan)
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif;'>";

    // Menampilkan Nama (Besar & Tebal)
    echo "<h2 style='margin-bottom: 10px; font-size: 18pt; color: #000;'>$murid->nama</h2>";

    // Menampilkan Usia
    echo "<p style='font-size: 13pt; margin-bottom: 8px; color: #333;'>Berusia $murid->usia tahun</p>";

    // PERBAIKAN: Memanggil hobi langsung dari objek $murid tanpa double 'murid'
    echo "<p style='font-size: 13pt; color: #333;'>Hobinya : ";
    echo $murid->hobi[0]; // Di sini sudah diperbaiki
    echo " dan ";
    echo $murid->hobi[1];
    echo "</p>";

echo "</div>";
?>