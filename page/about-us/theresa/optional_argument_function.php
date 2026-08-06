<?php
// Wrapper div agar layout rapi ke bawah
echo "<div style='text-align: left; width: 100%; display: block; font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.6;'>";

$sekarang = getdate();
$bulan = $sekarang['month'];
$hari = $sekarang['mday'];
$tahun = $sekarang['year'];
$jam = $sekarang['hours'];
$menit = $sekarang['minutes'];
$detik = $sekarang['seconds'];

echo "Pemakaian Fungsi getdate : <br/>";
echo "Bulan : $bulan <br/>";
echo "Hari : $hari <br/>";
echo "Tahun : $tahun <br/>";
echo "Jam : $jam <br/>";
echo "Menit : $menit <br/>";
echo "Detik : $detik <br/>";

echo "</div>";
?>