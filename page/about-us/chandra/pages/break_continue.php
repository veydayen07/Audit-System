<?php
    echo "<h3>1. Demo Penggunaan BREAK</h3>";
    // Break akan menghentikan perulangan sepenuhnya secara paksa
    for ($i = 1; $i <= 10; $i++) {
        if ($i == 5) {
            break; // Perulangan langsung berhenti total saat $i mencapai angka 5
        }
        echo "Angka ke-$i <br/>";
    }
    // Hasil di browser hanya: Angka ke-1 sampai Angka ke-4

    echo "--------------------------------------- <br/>";

    echo "<h3>2. Demo Penggunaan CONTINUE</h3>";
    // Continue hanya melompati baris di bawahnya untuk putaran saat itu saja
    for ($j = 1; $j <= 5; $j++) {
        if ($j == 3) {
            continue; // Angka 3 dilewati, program langsung lompat ke putaran ($j = 4)
        }
        echo "Angka ke-$j <br/>";
    }
    // Hasil di browser: Angka ke-1, 2, 4, 5 (Angka ke-3 tidak dicetak)
?>