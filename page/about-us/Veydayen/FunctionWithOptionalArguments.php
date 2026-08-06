<?php
echo '<h2 style="text-decoration: underline;">Function With Optional Arguments</h2>';

function salam($nama = "PHP")
{
    echo "Halo " . $nama;
}

salam("Mahasiswa");

salam();
