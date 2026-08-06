<html>

<head>
    <title>Penanganan form</title>
</head>

<body>
    <h2>Self Processing Form POST</h2>
    <form action="" method="POST">
        Nama : <input type="text" name="nama" /><br />
        Umur : <input type="number" name="umur" /><br />
        <input type="submit" name="ok" value="OK" />
    </form>

    <?php
    if (isset($_POST["ok"])) {
        echo $_POST["nama"] . "<br/>";
        echo $_POST["umur"];
    }
    ?>

</body>

</html>