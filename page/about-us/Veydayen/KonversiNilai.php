<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Konversi Nilai</h2>
    <form action="" method="POST">
        <table>
            <tr>
                <td><label for="nama">Nama</label></td>
                <td>:</td>
                <td><input type="text" name="nama" id="nama"></td>
            </tr>

            <tr>
                <td><label for="nilai">Nilai</label></td>
                <td>:</td>
                <td><input type="number" name="nilai" id="nilai"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><input type="submit" name="ok" value="Konversi"></td>
            </tr>
        </table>
    </form>
    <br><br>
    <?php
    if (isset($_POST['ok'])) {
        $nama = $_POST['nama'];
        $nilai = $_POST['nilai'];

        if ($nilai >= 85 && $nilai <= 100) {
            $grade = 'A';
        } elseif ($nilai >= 70 && $nilai <= 84) {
            $grade = 'B';
        } elseif ($nilai >= 60 && $nilai <= 70) {
            $grade = 'C';
        } elseif ($nilai >= 50 && $nilai < 60) {
            $grade = 'D';
        } else {
            $grade = 'E';
        }

        echo "<p> <b>$nama</b> mendapatkan nilai dengan grade <b>$grade</b></p>";
    }

    ?>
</body>

</html>