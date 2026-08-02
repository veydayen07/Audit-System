<?php
include 'connection.php';
$queryGetUom = mysqli_query($conn, "SELECT * FROM uom ORDER BY uom_id ASC");
$data = mysqli_fetch_all($queryGetUom, MYSQLI_ASSOC);
var_dump($data);
foreach ($data as $row) {
    echo $row['uom_name'] . "<br>";
}
