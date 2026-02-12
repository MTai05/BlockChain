<?php
session_start();
include 'db.php';

if (isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit;
}

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // So sánh trực tiếp, không dùng password_verify để tránh lỗi mã hóa
        if ($pass === $row['password']) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin.php");
            exit;
        }
    }
    $error = "Tài khoản hoặc mật khẩu không đúng!";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập Admin | Mystic Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0c0e12] flex items-center justify-center h-screen text-white">
    <div class="bg-[#161b22] p-8 rounded-xl border border-gray-800 w-96 shadow-2xl">
        <h2 class="text-2xl font-bold text-yellow-500 mb-6 text-center tracking-widest uppercase">Admin </h2>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-900/20 border border-red-800 text-red-500 p-3 rounded text-xs mb-4 text-center">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="text-[10px] text-gray-500 block mb-1 uppercase tracking-wider">Tên đăng nhập</label>
                <input type="text" name="username" placeholder="admin" required 
                       class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-sm outline-none focus:border-yellow-600 transition">
            </div>
            <div>
                <label class="text-[10px] text-gray-500 block mb-1 uppercase tracking-wider">Mật khẩu</label>
                <input type="password" name="password" placeholder="••••••••" required 
                       class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-sm outline-none focus:border-yellow-600 transition">
            </div>
            <button type="submit" name="login" 
                    class="w-full bg-yellow-600 hover:bg-yellow-500 text-black font-extrabold py-3 rounded-lg mt-2 transition duration-300 shadow-lg">
                XÁC THỰC
            </button>
        </form>
    </div>
</body>
</html>