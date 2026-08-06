<style>
    .konversi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 30px;
        max-width: 550px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        margin: 20px auto 0 auto;
    }
    .input-group {
        margin-bottom: 20px;
    }
    .input-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #1e293b;
    }
    .input-group input[type="number"] {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 1em;
    }
    .input-group input[type="number"]:focus {
        border-color: #0284c7;
        outline: none;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .result-display {
        margin-top: 25px;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        border: 1px solid;
    }
    .grade-badge {
        font-size: 3em;
        font-weight: 800;
        display: block;
        margin-top: 5px;
    }
</style>

<h2>Latihan: Konversi Nilai Angka ke Huruf</h2>
<p>Konversi otomatis nilai ujian angka menjadi nilai huruf indeks prestasi sesuai dengan range <code></code>.</p>
<hr>

<div class="konversi-card">
    <form action="" method="POST">
        <div class="input-group">
            <label for="nilai_angka">Masukkan Nilai Angka (0 - 100) :</label>
            <input type="number" name="nilai_angka" id="nilai_angka" min="0" max="100" value="<?php echo isset($_POST['nilai_angka']) ? htmlspecialchars($_POST['nilai_angka']) : ''; ?>" placeholder="Contoh: 85" required>
        </div>
        <input type="submit" name="proses_konversi" value="Konversi Nilai" class="btn-submit" style="width: 100%; padding: 12px; font-size: 1em;">
    </form>

    <?php
    if (isset($_POST['proses_konversi'])) {
        $nilai = intval($_POST['nilai_angka']);
        $nilai_huruf = '';
        $bg_color = '';
        $border_color = '';
        $text_color = '';

        // Penilaian bersyarat sesuai kriteria di slide image_9457c5.png
        if ($nilai >= 85 && $nilai <= 100) {
            $nilai_huruf = 'A';
            $bg_color = '#f0fdf4'; $border_color = '#bbf7d0'; $text_color = '#16a34a';
        } elseif ($nilai >= 70 && $nilai <= 84) {
            $nilai_huruf = 'B';
            $bg_color = '#eff6ff'; $border_color = '#bfdbfe'; $text_color = '#2563eb';
        } elseif ($nilai >= 60 && $nilai <= 69) {
            $nilai_huruf = 'C';
            $bg_color = '#fefce8'; $border_color = '#fef08a'; $text_color = '#ca8a04';
        } elseif ($nilai >= 50 && $nilai <= 59) {
            $nilai_huruf = 'D';
            $bg_color = '#fff7ed'; $border_color = '#fed7aa'; $text_color = '#ea580c';
        } else {
            $nilai_huruf = 'E';
            $bg_color = '#fef2f2'; $border_color = '#fecaca'; $text_color = '#dc2626';
        }

        echo "<div class='result-display' style='background-color: $bg_color; border-color: $border_color; color: $text_color;'>";
        echo "Nilai Angka: <strong style='font-size: 1.2em;'>$nilai</strong><br>";
        echo "Hasil Konversi Huruf:";
        echo "<span class='grade-badge'>$nilai_huruf</span>";
        echo "</div>";
    }
    ?>
</div>

<div style="margin: 25px auto 0 auto; max-width: 550px; background-color: #f8fafc; border-left: 4px solid #0284c7; padding: 15px; border-radius: 4px;">
    <h4 style="margin: 0 0 8px 0; color: #0f172a;">Aturan Konversi Range Nilai:</h4>
    <ul style="margin: 0; padding-left: 20px; font-size: 0.9em; line-height: 1.6; color: #475569;">
        <li>Nilai >= 85 and nilai <= 100 = <strong>A</strong></li>
        <li>Nilai >= 70 and nilai <= 84 = <strong>B</strong></li>
        <li>Nilai >= 60 and nilai &lt; 70 = <strong>C</strong></li>
        <li>Nilai >= 50 and nilai &lt; 60 = <strong>D</strong></li>
        <li>Nilai &lt; 50 = <strong>E</strong></li>
    </ul>
</div>