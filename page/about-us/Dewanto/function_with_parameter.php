<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

// membuat fungsi dengan parameter
function cetak_ganjil($awal, $akhir) {
    for ($i = $awal; $i < $akhir; $i++) {
        if ($i % 2 == 1) {
            echo "$i, ";
        }
    }
}

// memanggil fungsi dengan argumen
cetak_ganjil(10, 50);

echo "</div>";
?>