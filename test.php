<?php
ob_start(); // Mulai output buffering
include 'connection.php';
ob_end_clean(); // Hapus semua output buffered sebelum API response

// Handle API requests (hanya saat ada action parameter)
$isApiRequest = isset($_POST['action']) || isset($_GET['api']);

if ($isApiRequest) {
    header('Content-Type: application/json');

    // Handle POST requests (Create, Update, Delete)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        // CREATE
        if ($action === 'create') {
            $itemclass_name = trim($_POST['itemclass_name'] ?? '');
            if (empty($itemclass_name)) {
                echo json_encode(['success' => false, 'message' => 'Nama kelas tidak boleh kosong']);
                exit;
            }
            $safeName = mysqli_real_escape_string($conn, $itemclass_name);
            $query = mysqli_query($conn, "INSERT INTO item_class (itemclass_name) VALUES ('$safeName')");
            if ($query) {
                $id = mysqli_insert_id($conn);
                $result = mysqli_query($conn, "SELECT * FROM item_class WHERE itemclass_id = $id");
                $row = mysqli_fetch_assoc($result);
                echo json_encode(['success' => true, 'message' => 'Data berhasil ditambahkan', 'data' => $row]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
            }
            exit;
        }

        // UPDATE
        if ($action === 'update') {
            $itemclass_id = intval($_POST['itemclass_id'] ?? 0);
            $itemclass_name = trim($_POST['itemclass_name'] ?? '');
            if (empty($itemclass_name)) {
                echo json_encode(['success' => false, 'message' => 'Nama kelas tidak boleh kosong']);
                exit;
            }
            $safeName = mysqli_real_escape_string($conn, $itemclass_name);
            $query = mysqli_query($conn, "UPDATE item_class SET itemclass_name = '$safeName' WHERE itemclass_id = $itemclass_id");
            if ($query) {
                $result = mysqli_query($conn, "SELECT * FROM item_class WHERE itemclass_id = $itemclass_id");
                $row = mysqli_fetch_assoc($result);
                echo json_encode(['success' => true, 'message' => 'Data berhasil diubah', 'data' => $row]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
            }
            exit;
        }

        // DELETE
        if ($action === 'delete') {
            $itemclass_id = intval($_POST['itemclass_id'] ?? 0);
            $query = mysqli_query($conn, "DELETE FROM item_class WHERE itemclass_id = $itemclass_id");
            if ($query) {
                echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
            }
            exit;
        }
    }

    // Handle GET requests (Read)
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['api'])) {
        $query = mysqli_query($conn, "SELECT * FROM item_class ORDER BY created_at DESC");
        $data = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        echo json_encode($data);
        exit;
    }
}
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
        body {
            font-family: 'Inter', sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .form-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }

        input[type="text"],
        input[type="hidden"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            padding: 10px 20px;
            background: #1253f5;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }

        button:hover {
            background: #0d3ba3;
        }

        button.secondary {
            background: #666;
            margin-left: 10px;
        }

        button.secondary:hover {
            background: #333;
        }

        button.danger {
            background: #dc3545;
            padding: 5px 10px;
            font-size: 12px;
        }

        button.danger:hover {
            background: #c82333;
        }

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
            gap: 8px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            display: none;
        }

        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }

        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }

        .loading {
            text-align: center;
            color: #999;
            padding: 20px;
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

        .btn-edit {
            background: #28a745;
            padding: 5px 10px;
            font-size: 12px;
        }

        .btn-edit:hover {
            background: #218838;
        }

        .btn-cancel {
            background: #6c757d;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Item Class CRUD System</h1>

        <div id="alert" class="alert"></div>

        <!-- Form Section -->
        <div class="form-section">
            <h2>Tambah / Edit Item Class</h2>
            <form id="itemForm">
                <input type="hidden" id="itemclass_id" name="itemclass_id">
                <div class="form-group">
                    <label for="itemclass_name">Nama Item Class:</label>
                    <input type="text" id="itemclass_name" name="itemclass_name" placeholder="Masukkan nama item class" required>
                </div>
                <div>
                    <button type="submit" id="submitBtn">Tambah Item</button>
                    <button type="button" class="secondary" id="cancelBtn" style="display: none;">Batal</button>
                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <table id="itemTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Item Class</th>
                        <th>Dibuat Pada</th>
                        <th>Diperbarui Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <tr>
                        <td colspan="5" class="loading">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const itemForm = document.getElementById('itemForm');
        const itemNameInput = document.getElementById('itemclass_name');
        const itemIdInput = document.getElementById('itemclass_id');
        const tableBody = document.getElementById('tableBody');
        const alertDiv = document.getElementById('alert');
        const submitBtn = document.getElementById('submitBtn');
        const cancelBtn = document.getElementById('cancelBtn');

        // Load data ketika halaman dibuka
        loadData();

        // Form submit handler
        itemForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = itemIdInput.value;
            const name = itemNameInput.value.trim();

            if (!name) {
                showAlert('Nama item class tidak boleh kosong', 'error');
                return;
            }

            const action = id ? 'update' : 'create';
            const formData = new FormData();
            formData.append('action', action);
            formData.append('itemclass_name', name);
            if (id) {
                formData.append('itemclass_id', id);
            }

            try {
                const response = await fetch('test.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    itemForm.reset();
                    itemIdInput.value = '';
                    submitBtn.textContent = 'Tambah Item';
                    cancelBtn.style.display = 'none';
                    loadData();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
            }
        });

        // Cancel button handler
        cancelBtn.addEventListener('click', () => {
            itemForm.reset();
            itemIdInput.value = '';
            submitBtn.textContent = 'Tambah Item';
            cancelBtn.style.display = 'none';
        });

        // Load data function
        async function loadData() {
            try {
                const response = await fetch('test.php?api=1', {
                    method: 'GET'
                });
                const data = await response.json();

                if (data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="5" class="empty-message">Tidak ada data</td></tr>';
                    return;
                }

                tableBody.innerHTML = data.map(item => `
                    <tr>
                        <td>${item.itemclass_id}</td>
                        <td>${item.itemclass_name}</td>
                        <td>${formatDate(item.created_at)}</td>
                        <td>${formatDate(item.updated_at)}</td>
                        <td>
                            <div class="actions">
                                <button class="btn-edit" onclick="editItem(${item.itemclass_id}, '${escapeHtml(item.itemclass_name)}')">Edit</button>
                                <button class="danger" onclick="deleteItem(${item.itemclass_id})">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } catch (error) {
                showAlert('Gagal memuat data: ' + error.message, 'error');
            }
        }

        // Edit item function
        function editItem(id, name) {
            itemIdInput.value = id;
            itemNameInput.value = name;
            submitBtn.textContent = 'Update Item';
            cancelBtn.style.display = 'inline-block';
            itemNameInput.focus();
        }

        // Delete item function
        async function deleteItem(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus item ini?')) {
                return;
            }

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('itemclass_id', id);

            try {
                const response = await fetch('test.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    loadData();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
            }
        }

        // Show alert function
        function showAlert(message, type) {
            alertDiv.textContent = message;
            alertDiv.className = 'alert ' + type;
            setTimeout(() => {
                alertDiv.className = 'alert';
            }, 5000);
        }

        // Format date function
        function formatDate(dateString) {
            const options = {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        // Escape HTML function
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>

</html>