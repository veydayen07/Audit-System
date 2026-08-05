<?php
/**
 * ajax/itemClass_handler.php
 * AJAX endpoint untuk operasi CRUD Item Class.
 * Menerima POST request dan mengembalikan JSON response.
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../connection.php';

$action = $_POST['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action.'];

// ─── Helper: build table rows HTML ───────────────────────────────────────────
function buildTableRows($conn) {
    $rows = '';
    $result = mysqli_query($conn, "SELECT * FROM item_class ORDER BY itemclass_id ASC");
    while ($row = mysqli_fetch_assoc($result)) {
        $id   = htmlspecialchars($row['itemclass_id']);
        $name = htmlspecialchars($row['itemclass_name']);
        $date = htmlspecialchars($row['created_at']);

        $rows .= "
        <tr data-id=\"{$id}\" data-name=\"{$name}\">
            <td class='px-stack-lg py-4 text-on-surface-variant'>{$id}</td>
            <td class='px-stack-lg py-4 text-on-surface-variant'>{$name}</td>
            <td class='px-stack-lg py-4 text-on-surface-variant'>{$date}</td>
            <td class='px-stack-lg py-4 text-on-surface-variant text-right flex justify-end gap-2.5'>
                <button class='edit-btn text-primary hover:text-primary/80 cursor-pointer' title='Edit'>
                    <span class='material-symbols-outlined !text-3xl'>edit</span>
                </button>
                <button class='delete-btn text-error hover:text-error/80 cursor-pointer' title='Delete'>
                    <span class='material-symbols-outlined !text-3xl'>delete</span>
                </button>
            </td>
        </tr>";
    }
    return $rows;
}

// ─── ADD ──────────────────────────────────────────────────────────────────────
if ($action === 'add') {
    $name = trim(mysqli_real_escape_string($conn, $_POST['inputClass'] ?? ''));

    if ($name === '') {
        echo json_encode(['success' => false, 'message' => 'Class name cannot be empty.']);
        exit;
    }

    $query = mysqli_query($conn, "INSERT INTO item_class (itemclass_name) VALUES ('$name')");

    if ($query) {
        echo json_encode([
            'success'  => true,
            'message'  => "Item class \"$name\" added successfully.",
            'tableRows' => buildTableRows($conn),
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    exit;
}

// ─── EDIT ─────────────────────────────────────────────────────────────────────
if ($action === 'edit') {
    $id   = intval($_POST['edit_class_id'] ?? 0);
    $name = trim(mysqli_real_escape_string($conn, $_POST['edit_class_name'] ?? ''));

    if ($id <= 0 || $name === '') {
        echo json_encode(['success' => false, 'message' => 'Invalid data provided.']);
        exit;
    }

    $query = mysqli_query($conn, "UPDATE item_class SET itemclass_name='$name' WHERE itemclass_id='$id'");

    if ($query) {
        echo json_encode([
            'success'  => true,
            'message'  => "Item class updated to \"$name\" successfully.",
            'tableRows' => buildTableRows($conn),
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    exit;
}

// ─── DELETE ───────────────────────────────────────────────────────────────────
if ($action === 'delete') {
    $id = intval($_POST['delete_class_id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
        exit;
    }

    $query = mysqli_query($conn, "DELETE FROM item_class WHERE itemclass_id='$id'");

    if ($query) {
        echo json_encode([
            'success'  => true,
            'message'  => 'Item class deleted successfully.',
            'tableRows' => buildTableRows($conn),
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    exit;
}

echo json_encode($response);
