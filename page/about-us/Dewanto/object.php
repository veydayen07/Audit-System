<!DOCTYPE html>
<html>
<body>

<h2>Object PHP</h2>

<?php

class Mahasiswa{

public $nama="Muhammad Dewanto";

public function tampil(){

return $this->nama;

}

}

$mhs=new Mahasiswa();

echo $mhs->tampil();

?>

</body>
</html>