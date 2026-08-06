<?php
require_once 'auth.php';
require_once 'connection.php';


$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');

    if ($username === '' || $password === '' || $full_name === '') {
        $message = 'Semua field harus diisi.';
        $messageClass = 'text-danger';
    } else {
        $stmt = $conn->prepare('SELECT user_id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = 'Username sudah terdaftar. Silakan gunakan username lain.';
            $messageClass = 'text-danger';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $role_id = 1; // Superadmin
            $status = 'Active';
            $outlet_id = null;

            $stmt->close();
            $stmt = $conn->prepare('INSERT INTO users (username, password, full_name, role_id, outlet_id, status) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssiss', $username, $passwordHash, $full_name, $role_id, $outlet_id, $status);

            if ($stmt->execute()) {
                $message = 'Registrasi berhasil. Silakan login.';
                $messageClass = 'text-success';
                $username = $full_name = '';
            } else {
                $message = 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.';
                $messageClass = 'text-danger';
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AuditSystem</title>
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/icons/bootstrap-icons-1.13.1/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>
    <div class="bg-[#F7F9FB]  flex flex-col justify-center items-center h-screen">
        <div class="login-form-container w-[448px] rounded-xl border border-[#E0E3E5] flex flex-col justify-center items-center p-8.25 bg-white shadow-sm">
            <div class="form-header mb-6 flex flex-col justify-center items-center">
                <img src="./assets/img/logo.svg" alt="" class="h-16 w-16 mb-[12px]">
                <h1 class="text-dark mb-[4px] text-[32px]">AuditSystem</h1>
                <span class="text-[#444653]">Enterprise Compliance Portal</span>
            </div>
            <?php if ($message !== ''): ?>
                <div class="mb-4 <?php echo $messageClass; ?> text-center"><?php echo $message; ?></div>
            <?php endif; ?>
            <form action="" method="POST" class="w-full ">
                <div class="input-group mb-3">
                    <i class="bi bi-person absolute z-50 h-full text-[#C4C5D5] flex justify-center items-center pl-2.5 text-lg"></i>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name ?? ''); ?>" class="form-control pl-9! rounded-1 placeholder:text-[#6B7280]!" placeholder="Full Name">
                </div>
                <div class="input-group mb-3">
                    <i class="bi bi-person-circle absolute z-50 h-full text-[#C4C5D5] flex justify-center items-center pl-2.5 text-lg"></i>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" class="form-control pl-9! rounded-1 placeholder:text-[#6B7280]!" placeholder="Username">
                </div>
                <div class="input-group mb-3">
                    <i class="bi bi-lock absolute z-50 h-full  text-[#C4C5D5] flex justify-center items-center pl-2.5 text-lg"></i>
                    <input type="password" name="password" class="form-control rounded-1 pl-9! placeholder:text-[#6B7280]!" placeholder="Password">
                </div>
                <div class="flex justify-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="checkDefault" disabled checked>
                        <label class="form-check-label" for="checkDefault">
                            Registrasi Superadmin
                        </label>
                    </div>
                    <a href="login.php" class="text-[#00288E]! no-underline">Sudah punya akun? Masuk</a>
                </div>
                <div class="py-6 w-full border-b border-[#E0E3E5] mb-2">
                    <button type="submit" class="btn bg-[#00288E]! text-white w-full">Sign Up</button>
                </div>
                <span class="text-[#444653] ">Secure Access Only. Unauthorized entry is prohibited.</span>
            </form>
        </div>
    </div>
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>