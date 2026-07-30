<?php
include 'connection.php';

// Handle POST requests (Create, Update, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // CREATE
    if ($action === 'create') {
        $itemclass_name = trim($_POST['itemclass_name'] ?? '');
        if (empty($itemclass_name)) {
            header('Location: test2.php?status=error&message=Nama%20kelas%20tidak%20boleh%20kosong');
            exit;
        }
        $safeName = mysqli_real_escape_string($conn, $itemclass_name);
        $query = mysqli_query($conn, "INSERT INTO item_class (itemclass_name) VALUES ('$safeName')");
        if ($query) {
            header('Location: test2.php?status=success&message=Data%20berhasil%20ditambahkan');
            exit;
        } else {
            header('Location: test2.php?status=error&message=Gagal%20menambahkan%20data');
            exit;
        }
    }

    // UPDATE
    if ($action === 'update') {
        $itemclass_id = intval($_POST['itemclass_id'] ?? 0);
        $itemclass_name = trim($_POST['itemclass_name'] ?? '');
        if (empty($itemclass_name)) {
            header('Location: test2.php?status=error&message=Nama%20kelas%20tidak%20boleh%20kosong');
            exit;
        }
        $safeName = mysqli_real_escape_string($conn, $itemclass_name);
        $query = mysqli_query($conn, "UPDATE item_class SET itemclass_name = '$safeName' WHERE itemclass_id = $itemclass_id");
        if ($query) {
            header('Location: test2.php?status=success&message=Data%20berhasil%20diubah');
            exit;
        } else {
            header('Location: test2.php?status=error&message=Gagal%20mengubah%20data');
            exit;
        }
    }

    // DELETE
    if ($action === 'delete') {
        $itemclass_id = intval($_POST['itemclass_id'] ?? 0);
        $query = mysqli_query($conn, "DELETE FROM item_class WHERE itemclass_id = $itemclass_id");
        if ($query) {
            header('Location: test2.php?status=success&message=Data%20berhasil%20dihapus');
            exit;
        } else {
            header('Location: test2.php?status=error&message=Gagal%20menghapus%20data');
            exit;
        }
    }
}

// Get data untuk edit jika ada ID


// Get semua data item class
$queryGetClass = mysqli_query($conn, "SELECT * FROM item_class ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Class CRUD</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        h1 {
            color: #1253f5;
            margin-bottom: 30px;
        }

        h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 20px;
        }

        /* Alert Styles */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: none;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert.show {
            display: block;
        }

        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Form Section */
        .form-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        input[type="text"],
        input[type="hidden"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #1253f5;
            box-shadow: 0 0 0 3px rgba(18, 83, 245, 0.1);
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button {
            padding: 12px 24px;
            background: #1253f5;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            transition: background 0.3s;
        }

        button:hover {
            background: #0d3ba3;
        }

        button.secondary {
            background: #666;
        }

        button.secondary:hover {
            background: #333;
        }

        /* Table Section */
        .table-section {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f9f9f9;
            border-bottom: 2px solid #ddd;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #666;
        }

        tbody tr:hover {
            background-color: #fafafa;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            background: #28a745;
            padding: 8px 16px;
            font-size: 13px;
        }

        .btn-edit:hover {
            background: #218838;
        }

        .btn-delete {
            background: #dc3545;
            padding: 8px 16px;
            font-size: 13px;
        }

        .btn-delete:hover {
            background: #c82333;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .form-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
            padding: 0;
        }

        .close-btn:hover {
            color: #333;
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-add-class {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Item Class CRUD System</h1>

        <!-- Alert Section -->
        <div id="alert" class="alert"></div>

        <!-- Add Button -->
        <div style="margin-bottom: 20px;">
            <button class="btn-add-class" onclick="openCreateModal()" style="padding: 12px 24px; background: #1253f5; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 14px;">+ Tambah Item Class Baru</button>
            <tr>
                <th>ID</th>
                <th>Nama Item Class</th>
                <th>Dibuat Pada</th>
                <th>Diperbarui Pada</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
                <?php
                $count = 0;
                while ($row = mysqli_fetch_assoc($queryGetClass)) {
                    $count++;
                    $createdAt = date('d M Y H:i', strtotime($row['created_at']));
                    $updatedAt = date('d M Y H:i', strtotime($row['updated_at']));
                ?>
                    <tr>
                        <td><?php echo $row['itemclass_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['itemclass_name']); ?></td>
                        <td><?php echo $createdAt; ?></td>
                        <td><?php echo $updatedAt; ?></td>
                        <td>
                            <div class="actions">
                                <button type="button" class="btn-edit" onclick="openEditModal(<?php echo $row['itemclass_id']; ?>, '<?php echo htmlspecialchars($row['itemclass_name']); ?>')">Edit</button>
                                <form method="POST" action="test2.php" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="itemclass_id" value="<?php echo $row['itemclass_id']; ?>">
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php
                }
                if ($count === 0) {
                ?>
                    <tr>
                        <td colspan="5" class="empty-message">Tidak ada data item class</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
            </table>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Item Class Baru</h2>
                <button class="close-btn" onclick="closeCreateModal()">&times;</button>
            </div>
            <form method="POST" action="test2.php">
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="createItemName">Nama Item Class:</label>
                        <input
                            type="text"
                            id="createItemName"
                            name="itemclass_name"
                            placeholder="Masukkan nama item class"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="secondary" onclick="closeCreateModal()">Batal</button>
                    <button type="submit">Tambah Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Item Class</h2>
                <button class="close-btn" onclick="closeEditModal()">&times;</button>
            </div>
            <form method="POST" action="test2.php">
                <input type="hidden" name="action" value="update">
                <input type="hidden" id="editItemId" name="itemclass_id" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editItemName">Nama Item Class:</label>
                        <input
                            type="text"
                            id="editItemName"
                            name="itemclass_name"
                            placeholder="Masukkan nama item class"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="secondary" onclick="closeEditModal()">Batal</button>
                    <button type="submit">Update Item</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Functions
        function openCreateModal() {
            document.getElementById('createItemName').value = '';
            document.getElementById('createModal').classList.add('show');
            document.getElementById('createItemName').focus();
        }

        function closeCreateModal() {
            document.getElementById('createModal').classList.remove('show');
        }

        function openEditModal(id, name) {
            document.getElementById('editItemId').value = id;
            document.getElementById('editItemName').value = name;
            document.getElementById('editModal').classList.add('show');
            document.getElementById('editItemName').focus();
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('show');
        }

        // Close modal saat klik di luar modal
        window.onclick = function(event) {
            const createModal = document.getElementById('createModal');
            const editModal = document.getElementById('editModal');
            if (event.target === createModal) {
                closeCreateModal();
            }
            if (event.target === editModal) {
                closeEditModal();
            }
        }

        // Show alert jika ada status dari URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            const message = urlParams.get('message');

            if (status && message) {
                const alertDiv = document.getElementById('alert');
                alertDiv.textContent = decodeURIComponent(message);
                alertDiv.className = 'alert show ' + status;

                // Auto hide alert setelah 5 detik
                setTimeout(function() {
                    alertDiv.classList.remove('show');
                }, 5000);

                // Clean URL
                window.history.replaceState({}, document.title, 'test2.php');
            }
        });
    </script>
</body>

</html>