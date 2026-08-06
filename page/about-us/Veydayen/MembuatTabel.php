<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Membuat Tabel</h2>
    <form action="" method="POST">
        <table>
            <tr>
                <td><label for="baris">Jumlah Baris</label></td>
                <td>:</td>
                <td><input type="number" name="baris" id="baris"></td>
            </tr>

            <tr>
                <td><label for="kolom">Jumlah Kolom</label></td>
                <td>:</td>
                <td><input type="number" name="kolom" id="kolom"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><input type="submit" name="ok" value="Konversi"></td>
            </tr>
        </table>
    </form>
    <br><br>
    <table border="1" cellpadding="10" style="width: 100%;" cellspacing="0" <?php echo isset($_POST['ok']) ? 'style="display: block;"' : 'style="display: none;"'; ?>>
        <?php
        if (isset($_POST['ok'])) {
            $baris = $_POST['baris'];
            $kolom = $_POST['kolom'];

            for ($currentBaris = 1; $currentBaris <= $baris; $currentBaris++) {
                echo "<tr>";
                for ($currentKol = 1; $currentKol <= $kolom; $currentKol++) {
                    echo "<td>Baris $currentBaris, Kolom $currentKol</td>";
                }
                echo "</tr>";
            }
        }


        ?>
    </table>

</body>

</html>