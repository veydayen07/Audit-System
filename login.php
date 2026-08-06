<?php
require_once 'auth.php';
require_once 'connection.php';


$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Isi username dan password.';
        $messageClass = 'text-danger';
    } else {
        $stmt = $conn->prepare('SELECT user_id, password, status, full_name FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if ($row['status'] !== 'Active') {
                $message = 'Akun tidak aktif. Hubungi administrator.';
                $messageClass = 'text-danger';
            } elseif (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['username'] = $username;
                $_SESSION['full_name'] = $row['full_name'];
                header('Location: index.php');
                exit;
            } else {
                $message = 'Username atau password salah.';
                $messageClass = 'text-danger';
            }
        } else {
            $message = 'Username atau password salah.';
            $messageClass = 'text-danger';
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
    <title>Login - AuditSystem</title>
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
                    <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" class="form-control pl-9! rounded-1 placeholder:text-[#6B7280]!" placeholder="Username">

                </div>
                <div class="input-group mb-3">
                    <i class="bi bi-lock absolute z-50 h-full  text-[#C4C5D5] flex justify-center items-center pl-2.5 text-lg"></i>
                    <input type="password" name="password" class="form-control rounded-1 pl-9! placeholder:text-[#6B7280]! " placeholder="Password">
                </div>
                <div class="flex justify-between">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="text-[#00288E]! no-underline">Forgot Password?</a>

                </div>
                <div class="py-6 w-full border-b border-[#E0E3E5] mb-2">
                    <button type="submit" class="btn bg-[#00288E]! text-white w-full">Sign In</button>
                </div>
                <span class="text-[#444653] ">Secure Access Only. Unauthorized entry is prohibited.</span>
                <div class="mt-4 text-center text-sm text-[#444653]">
                    Don't have an account?
                    <a href="register.php" class="text-[#00288E]! font-semibold no-underline hover:underline">Register</a>
                </div>
            </form>
        </div>
    </div>
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>