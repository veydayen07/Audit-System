<html>

<head>
    <title>Penanganan form</title>
</head>

<body>
    <h2>Self Processing Form GET</h2>
    <form action="" method="GET">
        <input type="hidden" name="page" value="Cara1_MethodGet">
        Nama : <input type="text" name="nama" /><br />
        Umur : <input type="number" name="umur" /><br />
        <input type="submit" name="ok" value="OK" />
    </form>

    <?php
    if (isset($_GET["ok"])) {
        echo $_GET["nama"] . "<br/>";
        echo $_GET["umur"];
    }
    ?>

</body>

</html>