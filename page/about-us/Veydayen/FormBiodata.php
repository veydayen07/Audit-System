<!DOCTYPE html>
<html>

<head>
    <title>Form Biodata</title>
</head>

<body>
    <h2>Form Biodata</h2>
    <form action="" method="POST">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama"></td>
            </tr>

            <tr>
                <td>Umur</td>
                <td>:</td>
                <td><input type="number" name="umur"></td>
            </tr>

            <tr>
                <td>Gender</td>
                <td>:</td>
                <td>
                    <input type="radio" name="gender" value="Pria"> Pria <br>
                    <input type="radio" name="gender" value="Wanita"> Wanita
                </td>
            </tr>

            <tr>
                <td>Hobi</td>
                <td>:</td>
                <td>
                    <input type="checkbox" name="hobi[]" value="Travelling"> Travelling <br>
                    <input type="checkbox" name="hobi[]" value="Shopping"> Shopping
                </td>
            </tr>

            <tr>
                <td>Pendidikan</td>
                <td>:</td>
                <td>
                    <select name="pendidikan">
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="D3">D3</option>
                        <option value="S1">S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>
                    <textarea name="alamat" cols="40" rows="5"></textarea>
                </td>
            </tr>

            <tr>
                <td></td>
                <td></td>
                <td>
                    <input type="submit" name="ok" value="OK">
                </td>
            </tr>
        </table>
    </form>

    <hr>

    <?php

    if (isset($_POST["ok"])) {
        echo "<h2>Biodata</h2><br>";
        echo " <table>
        <tr>
            <td>Nama</td>
            <td>: </td>
            <td>" . (isset($_POST['nama']) ? $_POST['nama'] : '-') . "</td>
        </tr>
        <tr>
            <td>Umur</td>
            <td>:</td>
            <td>" . (isset($_POST['umur']) ? $_POST['umur'] : '-') . "  </td>
        </tr>
        <tr>
            <td>Gender</td>
            <td>:</td>
            <td>" . (isset($_POST['gender']) ? $_POST['gender'] : '-') . "</td>
        </tr>
        <tr>
            <td>Hobi</td>
            <td>:</td>
            <td>" . (isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : '-') . "   </td>
        </tr>
        <tr>
            <td>Pendidikan</td>
            <td>:</td>
            <td>" . (isset($_POST['pendidikan']) ? $_POST['pendidikan'] : '-') . "</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>" . (isset($_POST['alamat']) ? nl2br($_POST['alamat']) : '-') . "</td>
        </tr>
    </table>";
    }



    ?>


</body>

</html>