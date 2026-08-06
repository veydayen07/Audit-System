<style>
    .tabel-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-top: 20px;
    }
    .tabel-card {
        flex: 1;
        min-width: 320px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .dinamis-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    .dinamis-table td {
        border: 1px solid #94a3b8;
        padding: 10px 14px;
        text-align: center;
        background-color: #ffffff;
        color: #334155;
        font-size: 0.9em;
        font-weight: 500;
    }
    .dinamis-table tr:nth-child(even) td {
        background-color: #f8fafc;
    }
</style>

<h2>Latihan: Membuat Tabel Dinamis</h2>
<p>Generator tabel menggunakan struktur perulangan bertingkat <code>for loop</code> <code></code>.</p>
<hr>

<div class="tabel-wrapper">
    <!-- Kolom Kiri: Input Generator -->
    <div class="tabel-card" style="max-width: 420px;">
        <h3 style="margin-top: 0; color: #1e293b; margin-bottom: 20px;">Membuat Tabel</h3>
        <form action="" method="POST">
            <table class="form-table">
                <tr>
                    <td style="width: 130px; padding: 12px 0;">Jumlah Baris</td>
                    <td style="width: 15px; padding: 12px 0;">:</td>
                    <td style="padding: 8px 0;"><input type="number" name="jumlah_baris" min="1" max="50" value="<?php echo isset($_POST['jumlah_baris']) ? htmlspecialchars($_POST['jumlah_baris']) : '5'; ?>" required style="padding: 8px;"></td>
                </tr>
                <tr>
                    <td style="padding: 12px 0;">Jumlah Kolom</td>
                    <td style="padding: 12px 0;">:</td>
                    <td style="padding: 8px 0;"><input type="number" name="jumlah_kolom" min="1" max="25" value="<?php echo isset($_POST['jumlah_kolom']) ? htmlspecialchars($_POST['jumlah_kolom']) : '3'; ?>" required style="padding: 8px;"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="padding-top: 15px;">
                        <input type="submit" name="buat_tabel" value="Create" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <!-- Kolom Kanan: Hasil Render Tabel -->
    <div class="tabel-card">
        <h3 style="margin-top: 0; color: #1e293b;">Tabel hasil :</h3>
        
        <?php
        if (isset($_POST['buat_tabel'])) {
            $baris = intval($_POST['jumlah_baris']);
            $kolom = intval($_POST['jumlah_kolom']);

            if ($baris > 0 && $kolom > 0) {
                echo "<table class='dinamis-table'>";
                
                // Perulangan bersarang (Nested Loop)
                for ($i = 1; $i <= $baris; $i++) {
                    echo "<tr>";
                    for ($j = 1; $j <= $kolom; $j++) {
                        // Teks persis seperti gambar: baris 1 , kolom 1
                        echo "<td>baris $i , kolom $j</td>";
                    }
                    echo "</tr>";
                }
                
                echo "</table>";
                echo "<p style='margin-top: 15px; color: #64748b; font-size: 0.85em;'>Tabel dirender dinamis berukuran <strong>{$baris} Baris</strong> x <strong>{$kolom} Kolom</strong>.</p>";
            } else {
                echo "<p style='color: #ef4444;'>Error: Input minimal baris & kolom adalah 1.</p>";
            }
        } else {
            echo "<p style='color: #64748b; margin-top: 40px; text-align: center; font-style: italic;'>Silakan tentukan jumlah baris dan kolom di kiri lalu klik Create.</p>";
        }
        ?>
    </div>
</div>