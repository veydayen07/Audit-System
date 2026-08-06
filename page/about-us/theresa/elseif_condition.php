<?php
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

$hari = 3;

if ($hari == 1) {
    echo "Senin";
} elseif ($hari == 2) {
    echo "Selasa";
} elseif ($hari == 3) {
    echo "Rabu";
} elseif ($hari == 4) {
    echo "Kamis";
} elseif ($hari == 5) {
    echo "Jumat";
} elseif ($hari == 6) {
    echo "Sabtu";
} elseif ($hari == 7) {
    echo "Minggu";
} else {
    echo "Salah kode hari";
}

echo "</div>";
?>