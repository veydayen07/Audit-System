<style>
    .biodata-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-top: 20px;
    }
    .biodata-card {
        flex: 1;
        min-width: 320px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .form-table {
        width: 100%;
        border-collapse: collapse;
    }
    .form-table td {
        padding: 10px 5px;
        vertical-align: top;
    }
    .form-table input[type="text"], .form-table select, .form-table textarea {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-sizing: border-box;
        font-family: inherit;
    }
    .form-table input[type="text"]:focus, .form-table select:focus, .form-table textarea:focus {
        border-color: #0284c7;
        outline: none;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .btn-submit {
        background-color: #0284c7;
        color: white;
        border: none;
        padding: 10px 24px;
        cursor: pointer;
        border-radius: 6px;
        font-weight: bold;
        transition: background-color 0.2s;
    }
    .btn-submit:hover {
        background-color: #0369a1;
    }
    .output-box {
        border: 1px solid #cbd5e1;
        padding: 20px;
        background-color: #f8fafc;
        border-radius: 6px;
        min-height: 250px;
    }
</style>

<h2>Latihan: Form Biodata</h2>
<p>Implementasi penanganan form data diri<code></code>.</p>
<hr>

<div class="biodata-wrapper">
    <!-- Sisi Kiri: Form Input -->
    <div class="biodata-card">
        <h3 style="margin-top: 0; color: #1e293b; margin-bottom: 20px;">Isi Data Diri</h3>
        <form action="" method="POST">
            <table class="form-table">
                <tr>
                    <td style="width: 110px;">Nama</td>
                    <td style="width: 15px;">:</td>
                    <td><input type="text" name="nama" value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" required></td>
                </tr>
                <tr>
                    <td>Umur</td>
                    <td>:</td>
                    <td><input type="text" name="umur" value="<?php echo isset($_POST['umur']) ? htmlspecialchars($_POST['umur']) : ''; ?>" required></td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td>:</td>
                    <td>
                        <label style="display: block; margin-bottom: 5px;">
                            <input type="radio" name="gender" value="Pria" <?php echo (!isset($_POST['gender']) || $_POST['gender'] == 'Pria') ? 'checked' : ''; ?>> Pria
                        </label>
                        <label style="display: block;">
                            <input type="radio" name="gender" value="Wanita" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Wanita') ? 'checked' : ''; ?>> Wanita
                        </label>
                    </td>
                </tr>
                <tr>
                    <td>Hobi</td>
                    <td>:</td>
                    <td>
                        <label style="display: block; margin-bottom: 5px;">
                            <input type="checkbox" name="hobi[]" value="Travelling" <?php echo (isset($_POST['hobi']) && in_array('Travelling', $_POST['hobi'])) ? 'checked' : ''; ?>> Travelling
                        </label>
                        <label style="display: block;">
                            <input type="checkbox" name="hobi[]" value="Shopping" <?php echo (isset($_POST['hobi']) && in_array('Shopping', $_POST['hobi'])) ? 'checked' : ''; ?>> Shopping
                        </label>
                    </td>
                </tr>
                <tr>
                    <td>Pendidikan</td>
                    <td>:</td>
                    <td>
                        <select name="pendidikan">
                            <option value="SD" <?php echo (isset($_POST['pendidikan']) && $_POST['pendidikan'] == 'SD') ? 'selected' : ''; ?>>SD</option>
                            <option value="SMP" <?php echo (isset($_POST['pendidikan']) && $_POST['pendidikan'] == 'SMP') ? 'selected' : ''; ?>>SMP</option>
                            <option value="SMA" <?php echo (isset($_POST['pendidikan']) && $_POST['pendidikan'] == 'SMA') ? 'selected' : ''; ?>>SMA</option>
                            <option value="S1" <?php echo (isset($_POST['pendidikan']) && $_POST['pendidikan'] == 'S1') ? 'selected' : ''; ?>>S1</option>
                            <option value="S2" <?php echo (isset($_POST['pendidikan']) && $_POST['pendidikan'] == 'S2') ? 'selected' : ''; ?>>S2</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td>
                        <textarea name="alamat" rows="4" required><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>
                        <input type="submit" name="proses_biodata" value="OK" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <!-- Sisi Kanan: Hasil Output -->
    <div class="biodata-card">
        <h3 style="margin-top: 0; color: #1e293b; margin-bottom: 20px;">Hasil outputnya :</h3>
        <div class="output-box">
            <?php if (isset($_POST['proses_biodata'])): ?>
                <h4 style="margin-top: 0; font-size: 1.3em; border-bottom: 2px solid #0f172a; padding-bottom: 8px;">Biodata</h4>
                <table style="width: 100%; border-collapse: collapse; line-height: 2;">
                    <tr>
                        <td style="width: 120px; color: #64748b;">Nama</td>
                        <td style="width: 15px;">:</td>
                        <td><strong><?php echo htmlspecialchars($_POST['nama']); ?></strong></td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Umur</td>
                        <td>:</td>
                        <td><strong><?php echo htmlspecialchars($_POST['umur']); ?></strong></td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Gender</td>
                        <td>:</td>
                        <td><strong><?php echo htmlspecialchars($_POST['gender']); ?></strong></td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Hobi</td>
                        <td>:</td>
                        <td>
                            <strong>
                                <?php 
                                if (isset($_POST['hobi']) && is_array($_POST['hobi'])) {
                                    echo implode(", ", array_map('htmlspecialchars', $_POST['hobi']));
                                } else {
                                    echo "-";
                                }
                                ?>
                            </strong>
                        </td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Pendidikan</td>
                        <td>:</td>
                        <td><strong><?php echo htmlspecialchars($_POST['pendidikan']); ?></strong></td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Alamat</td>
                        <td>:</td>
                        <td><strong><?php echo nl2br(htmlspecialchars($_POST['alamat'])); ?></strong></td>
                    </tr>
                </table>
            <?php else: ?>
                <div style="text-align: center; color: #64748b; padding-top: 60px;">
                    <p style="font-size: 1.1em; margin-bottom: 10px;">Belum ada data yang dikirim.</p>
                    <p style="font-size: 0.9em;">Silakan isi form di sebelah kiri lalu klik tombol <strong>OK</strong>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>