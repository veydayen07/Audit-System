<?php
echo '<h2 style="text-decoration: underline;">Object</h2>';
$murid = new \stdClass;
$murid->nama = "Veydayen";
$murid->usia = 5;
$murid->hobi = array("membaca", "mewarnai");

echo "$murid->nama berusia $murid->usia tahun <br/>";

echo "Hobinya : ";
echo $murid->hobi[0];
echo " dan ";
echo $murid->hobi[1];
