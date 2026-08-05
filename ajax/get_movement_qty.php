<?php
/**
 * AJAX Handler: Get total qty from data_usage
 * Parameters: item_id, outlet_id, start_date, end_date
 */

header('Content-Type: application/json');

include '../connection.php';

$item_id    = isset($_GET['item_id'])    ? (int) $_GET['item_id']    : 0;
$outlet_id  = isset($_GET['outlet_id'])  ? (int) $_GET['outlet_id']  : 0;
$start_date = isset($_GET['start_date']) ? mysqli_real_escape_string($conn, $_GET['start_date']) : '';
$end_date   = isset($_GET['end_date'])   ? mysqli_real_escape_string($conn, $_GET['end_date'])   : '';

if (!$item_id || !$outlet_id || !$start_date || !$end_date) {
    echo json_encode(['total_qty' => 0, 'error' => 'Missing parameters']);
    exit();
}

$query = mysqli_query($conn, "
    SELECT COALESCE(SUM(qty), 0) AS total_qty
    FROM data_usage
    WHERE item_id   = '$item_id'
      AND outlet_id = '$outlet_id'
      AND usage_date BETWEEN '$start_date' AND '$end_date'
");

if ($query) {
    $row = mysqli_fetch_assoc($query);
    echo json_encode(['total_qty' => (float) $row['total_qty']]);
} else {
    echo json_encode(['total_qty' => 0, 'error' => mysqli_error($conn)]);
}
