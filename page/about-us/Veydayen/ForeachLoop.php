<?php

echo '<h2 style="text-decoration: underline;">Foreach Loop</h2>';

$list_hari = array(
    "Senin",
    "Selasa",
    "Rabu",
    "Kamis",
    "Jumat",
    "Sabtu",
    "Minggu"
);


foreach ($list_hari as $hari) {

    echo $hari . ", ";
}
