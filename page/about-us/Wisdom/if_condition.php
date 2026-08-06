<?php
// Wrapper div agar layout rapi ke bawah
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 18pt; line-height: 1.6;'>";

$nilai = 60;

if ($nilai >= 50) {
    echo "Anda Lulus";
} else {
    echo "Anda tidak lulus";
}

echo "</div>";
?>