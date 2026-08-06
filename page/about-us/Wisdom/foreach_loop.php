<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

$list_hari = array(
    "Senin",
    "Selasa",
    "Rabu",
    "Kamis",
    "Jumat",
    "Sabtu",
    "Minggu"
);

// perulangan menggunakan foreach
foreach ($list_hari as $hari) {
    // array $list_hari dipecah menjadi $hari
    echo $hari . ", ";
}

echo "</div>";
?>