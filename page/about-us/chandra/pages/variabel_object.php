<?php
    $murid = new \stdClass;
    $murid->nama = "Chandra";
    $murid->usia = 30;
    $murid->hobi = array("game", "futsal");

    echo "$murid->nama berusia $murid->usia tahun <br/>";
    // Upin berusia 5 tahun

    echo "Hobinya : ";
    echo $murid->hobi[0];
    echo " dan ";
    echo $murid->hobi[1];
    // Hobinya : membaca, mewarnai
?>