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
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $query = mysqli_query($conn, "SELECT * FROM item_class WHERE itemclass_id = $id");
    $editData = mysqli_fetch_assoc($query);
}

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
    </style>
</head>

<body>
    <div class="container">
        <h1>Item Class CRUD System</h1>

        <!-- Alert Section -->
        <div id="alert" class="alert"></div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-title">
                <?php echo $editData ? 'Edit Item Class' : 'Tambah Item Class Baru'; ?>
            </div>
            <form method="POST" action="test2.php">
                <input type="hidden" name="action" value="<?php echo $editData ? 'update' : 'create'; ?>">
                <?php if ($editData): ?>
                    <input type="hidden" name="itemclass_id" value="<?php echo $editData['itemclass_id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="itemclass_name">Nama Item Class:</label>
                    <input
                        type="text"
                        id="itemclass_name"
                        name="itemclass_name"
                        placeholder="Masukkan nama item class"
                        value="<?php echo $editData ? htmlspecialchars($editData['itemclass_name']) : ''; ?>"
                        required>
                </div>

                <div class="form-buttons">
                    <button type="submit">
                        <?php echo $editData ? 'Update Item' : 'Tambah Item'; ?>
                    </button>
                    <?php if ($editData): ?>
                        <a href="test2.php" style="text-decoration: none;">
                            <button type="button" class="secondary">Batal</button>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <table>
                <thead>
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
                                    <a href="test2.php?edit=<?php echo $row['itemclass_id']; ?>" style="text-decoration: none;">
                                        <button type="button" class="btn-edit">Edit</button>
                                    </a>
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

    <script>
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