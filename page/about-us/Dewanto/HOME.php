<!DOCTYPE html>
<html>
<head>
    <title>Menu Latihan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
$halaman = isset($_GET['menu']) ? $_GET['menu'] : 'biodata';
?>

<table width="100%" border="1">
    <tr>
        <td colspan="2" class="header">
    <span class="npm">202343501370</span> - 
    <span class="nama">MUHAMMAD DEWANTO</span>
</td>
    </tr>

    <tr>
        <!-- MENU -->
       <td width="350" bgcolor="#3c7cb7" valign="top">
    <div class="menu">
        <h1 style="color:white">Menu Latihan</h1>
        <a href="?page=about&nama=dewa&menu=hello">Hello</a><br>
        <a href="?page=about&nama=dewa&menu=Variabel">Variabel</a><br>
        <a href="?page=about&nama=dewa&menu=home">Home</a><br>
        <a href="?page=about&nama=dewa&menu=biodata">Biodata</a><br>
        <a href="?page=about&nama=dewa&menu=if">IF</a><br>
        <a href="?page=about&nama=dewa&menu=ELSEIF">ELSEIF</a><br>
        <a href="?page=about&nama=dewa&menu=switch">switch</a><br>
        <a href="?page=about&nama=dewa&menu=Operator_Aritmatika">Operator Aritmatika</a><br>
        <a href="?page=about&nama=dewa&menu=Operator_Perbandingan">Operator Perbandingan</a><br>
        <a href="?page=about&nama=dewa&menu=Operator_String">Operator String</a><br>
        <a href="?page=about&nama=dewa&menu=object">Object</a><br>
        <a href="?page=about&nama=dewa&menu=konstanta">Konstanta</a><br>
        <a href="?page=about&nama=dewa&menu=while">While Loop</a><br>
        <a href="?page=about&nama=dewa&menu=dowhile">Do While Loop</a><br>
        <a href="?page=about&nama=dewa&menu=foreach">foreach</a><br>
        <a href="?page=about&nama=dewa&menu=for">for</a><br>
    </div>
</td>

        <!-- KONTEN -->
        <td valign="top" style="padding:90px;">
            <?php

           

                switch($halaman){

    case 'home':
        echo "<h1>Selamat Datang di Portal Tugas PW2</h1>";
        echo "<p>Halo! Ini adalah halaman utama tugas saya.</p>";
        break;

    case 'biodata':
        include "biodata.php";
        break;

    case 'hello':
        include "hello.php";
        break;

    case 'Variabel':
        include "variabel.php";
        break;

    case 'object':
        include "object.php";
        break;

    case 'konstanta':
        include "konstanta.php";
        break;

    case 'Operator_Aritmatika':
        include "operator_aritmatika.php";
        break;

    case 'Operator_Perbandingan':
        include "operator_perbandingan.php";
        break;

    case 'Operator_String':
        include "operator_string.php";
        break;

    case 'if':
        include "if.php";
        break;

    case 'ELSEIF':
        include "ifelseif.php";
        break;

    case 'else':
        include "else.php";
        break;

    case 'switch':
        include "switch.php";
        break;

    case 'while':
        include "while.php";
        break;

    case 'dowhile':
        include "dowhile.php";
        break;
        
    case 'foreach':
        include "foreach.php";
        break;
     
    case 'for':
        include "for.php";
        break;

    default:
        echo "<h1>Halaman Tidak Ditemukan</h1>";
}

            ?>
        </td>
    </tr>

    <tr>
        <td colspan="2">
            Pemrograman Web 2 MUHAMMAD DEWANTO © 2026
        </td>
    </tr>

</table>    
</body>
</html>