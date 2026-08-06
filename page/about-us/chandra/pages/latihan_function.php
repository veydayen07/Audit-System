<h2>Pembelajaran Function & Modularitas</h2>
<p>Berikut adalah implementasi fungsi:</p>
<hr>

<?php
// ==========================================
// 1. BUILT-IN FUNCTIONS
// ==========================================
echo "<h3>1. Built-In Function PHP</h3>";
echo "Panggilan str_repeat & strtoupper: <br><strong>";
echo str_repeat("Hip ", 2) . strtoupper("hooray!");
echo "</strong><br><br>"; 

echo "Panggilan strlen: <br>";
echo "Panjang kata 'intro' adalah <strong>" . strlen("intro") . "</strong> karakter.<br>";
echo "<hr>";

// ==========================================
// 2. USER DEFINED FUNCTION
// ==========================================
echo "<h3>2. Function Tanpa & Dengan Parameter</h3>";

// Tanpa parameter
function salam() {
    echo "Halo Kawan<br>";
}
echo "Fungsi tanpa parameter: <br><strong>";
salam();
echo "</strong><br>";

// Dengan parameter
function salamNama($nama) {
    echo "Halo " . $nama . "<br>";
}
echo "Fungsi dengan parameter: <br><strong>";
salamNama("Ipin");
salamNama("Upin");
echo "</strong>";
echo "<hr>";

// ==========================================
// 3. OPTIONAL ARGUMENTS
// ==========================================
echo "<h3>3. Function dengan Optional Arguments</h3>";
function salamDefault($nama = "PHP") {
   echo "Halo " . $nama . "<br>";
}
echo "Dipanggil dengan argumen: <strong>";
salamDefault("Mahasiswa");
echo "</strong>";
echo "Dipanggil tanpa argumen (Nilai Default): <strong>";
salamDefault();
echo "</strong>";
echo "<hr>";

// ==========================================
// 4. CALL BY VALUE / RETURN VALUE
// ==========================================
echo "<h3>4. Call By Value (Return Value)</h3>";
function jumlahkan($x, $y) {
   $hasil = $x + $y;
   return $hasil;
}
echo "Hasil perkalian/penjumlahan fungsi 10 + 2 = <strong>" . jumlahkan(10, 2) . "</strong><br>";
echo "<hr>";

// ==========================================
// 5. CALL BY REFERENCE
// ==========================================
echo "<h3>5. Call By Reference (&)</h3>";
function nilaiKuadrat(&$nilai) {
   $nilai = $nilai * $nilai;
}
$bil = 3;
echo "Nilai variabel awal = " . $bil . "<br>";
nilaiKuadrat($bil);
echo "Nilai setelah fungsi dijalankan (by reference) = <strong>" . $bil . "</strong><br>";
?>