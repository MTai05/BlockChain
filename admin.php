<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }
include 'db.php';

$admin_wallet = "0x377CFbAb03Dcd7A0BF389a7584DDc20BD78B9b81";
if (isset($_GET['logout'])) { session_destroy(); header("Location: login.php"); exit; }

// --- 1. XỬ LÝ ĐỔI MẬT KHẨU ---
if (isset($_POST['change_pass'])) {
    $new_pass = $_POST['new_password'];
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    if ($stmt) {
        $stmt->bind_param("s", $new_pass);
        if ($stmt->execute()) { $msg = "Đã cập nhật mật khẩu mới!"; }
        $stmt->close();
    }
}

// --- 2. XỬ LÝ THÊM HOẶC SỬA SẢN PHẨM ---
if (isset($_POST['save_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $origin = $_POST['origin_id'];
    $img = $_POST['image_url'];
    $cat = $_POST['category'];
    $desc = $_POST['description'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE products SET name=?, price_eth=?, origin_id=?, image_url=?, category=?, description=? WHERE id=?");
        $stmt->bind_param("sdssssi", $name, $price, $origin, $img, $cat, $desc, $id);
        $msg = "Đã cập nhật sản phẩm thành công!";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, price_eth, origin_id, image_url, category, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdssss", $name, $price, $origin, $img, $cat, $desc);
        $msg = "Đã thêm sản phẩm mới!";
    }
    if ($stmt) { $stmt->execute(); $stmt->close(); }
}

// --- 3. XỬ LÝ XÓA SẢN PHẨM ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) { $msg = "Đã xóa sản phẩm!"; }
    $stmt->close();
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị | TAI Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/ethers@5.7.2/dist/ethers.umd.min.js"></script>
    <style>
        body { background: #0c0e12; color: #d1d5db; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #000; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    </style>
</head>
<body class="p-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap justify-between items-center mb-8 bg-[#161b22] p-6 rounded-lg border border-gray-800 shadow-xl gap-4">
            <div>
                <h1 class="text-2xl font-bold text-yellow-500 uppercase tracking-tighter">Hệ thống Quản trị</h1>
                <p class="text-[10px] text-gray-500 font-mono italic uppercase"><?= $admin_wallet ?></p>
            </div>
            <div class="bg-black border border-yellow-900/50 px-6 py-2 rounded-xl text-center min-w-[180px]">
                <p class="text-[10px] text-yellow-600 font-bold uppercase italic">SỐ DƯ VÍ ADMIN</p>
                <div id="balanceDisplay" class="text-xl font-mono font-bold text-white italic">Đang tải...</div>
            </div>
            <div class="flex gap-2">
                <button onclick="document.getElementById('passModal').classList.remove('hidden')" class="bg-gray-800 text-gray-300 px-4 py-2 rounded font-bold text-xs uppercase hover:bg-gray-700 transition">Đổi mật khẩu</button>
                <a href="?logout=1" class="bg-red-900/20 text-red-500 px-4 py-2 rounded font-bold text-xs uppercase hover:bg-red-600 transition">Đăng xuất</a>
            </div>
        </div>

        <?php if(isset($msg)): ?>
            <div id="autoCloseMsg" class="bg-blue-900/20 border border-blue-800 text-blue-400 p-4 rounded mb-6 text-xs text-center font-bold italic shadow-lg">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
            <div class="lg:col-span-4 bg-[#161b22] p-5 rounded-lg border border-gray-800 italic">
                <h2 id="formTitle" class="text-white font-bold mb-4 text-[10px] uppercase border-b border-gray-800 pb-2 text-yellow-500">Thêm / Sửa sản phẩm</h2>
                <form method="POST" class="space-y-3" id="productForm">
                    <input type="hidden" name="product_id" id="prod_id">
                    <input type="text" name="name" id="prod_name" placeholder="Tên sản phẩm" required class="w-full bg-gray-900 border border-gray-800 p-2 rounded text-[10px] outline-none">
                    <input type="number" step="0.0001" name="price" id="prod_price" placeholder="Giá ETH" required class="w-full bg-gray-900 border border-gray-800 p-2 rounded text-[10px] outline-none">
                    <input type="text" name="origin_id" id="prod_origin" placeholder="Mã TX" required class="w-full bg-gray-900 border border-gray-800 p-2 rounded text-[10px] outline-none">
                    <input type="text" name="image_url" id="prod_img" placeholder="Link ảnh" required class="w-full bg-gray-900 border border-gray-800 p-2 rounded text-[10px] outline-none">
                    <select name="category" id="prod_cat" class="w-full bg-gray-900 border border-gray-800 p-2 rounded text-[10px] text-gray-400">
                        <option value="coffee">Cà phê</option>
                        <option value="tools">Thiết bị pha chế</option>
                    </select>
                    <textarea name="description" id="prod_desc" placeholder="Mô tả chi tiết..." class="w-full bg-gray-900 border border-gray-800 p-2 rounded text-[10px] h-20 outline-none"></textarea>
                    <div class="flex gap-2">
                        <button type="submit" name="save_product" class="flex-1 bg-yellow-600 hover:bg-yellow-500 text-black py-2 rounded text-[10px] font-bold uppercase transition">Lưu Lại</button>
                        <button type="button" onclick="resetForm()" class="bg-gray-700 px-3 rounded text-[10px] font-bold uppercase">Hủy</button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-8 bg-[#161b22] p-5 rounded-lg border border-gray-800 italic">
                <div class="flex flex-wrap justify-between items-center mb-4 border-b border-gray-800 pb-2 gap-4">
                    <h2 class="text-white font-bold text-xs uppercase">Danh sách kho hàng</h2>
                    <div class="relative w-full sm:w-80">
                        <input type="text" id="globalSearchInput" onkeyup="globalSearch()" placeholder="Tìm kiếm sản phẩm & giao dịch liên quan..." 
                               class="w-full bg-black border border-yellow-900/30 py-1.5 px-8 rounded-full text-[10px] outline-none focus:border-yellow-600 transition shadow-inner">
                        <span class="absolute left-3 top-2 opacity-50 text-[10px]">🔍</span>
                    </div>
                </div>
                <div class="overflow-x-auto max-h-[400px] custom-scrollbar">
                    <table class="w-full text-[10px] text-left border-collapse" id="adminProductTable">
                        <thead>
                            <tr class="text-gray-500 border-b border-gray-800 uppercase italic">
                                <th class="p-2">Ảnh</th>
                                <th class="p-2">Tên sản phẩm</th>
                                <th class="p-2">Giá</th>
                                <th class="p-2 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($p = $products->fetch_assoc()): ?>
                            <tr class="product-row border-b border-gray-900 hover:bg-gray-800/20 transition">
                                <td class="p-2"><img src="<?= $p['image_url'] ?>" class="w-8 h-8 rounded object-cover border border-gray-700"></td>
                                <td class="p-2 font-bold text-gray-200 search-name"><?= htmlspecialchars($p['name']) ?></td>
                                <td class="p-2 text-yellow-500 font-mono"><?= $p['price_eth'] ?> ETH</td>
                                <td class="p-2 text-right space-x-3">
                                    <button onclick='editProduct(<?= json_encode($p) ?>)' class="text-blue-500 hover:underline">Sửa</button>
                                    <a href="?delete_id=<?= $p['id'] ?>" onclick="return confirm('Xác nhận xóa?')" class="text-red-500 hover:underline">Xóa</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-[#161b22] p-6 rounded-lg border border-gray-800 italic shadow-2xl">
            <h2 class="text-white font-bold mb-6 text-xs uppercase border-b border-gray-800 pb-2 flex justify-between">
                Lịch sử giao dịch khách hàng
                <span id="orderFilterStatus" class="text-yellow-600 font-normal text-[10px] hidden italic">Đang lọc theo tìm kiếm...</span>
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-[10px] text-left border-collapse" id="adminOrderTable">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-800 uppercase italic bg-black/30">
                            <th class="p-3">Sản phẩm</th>
                            <th class="p-3">Ví khách</th>
                            <th class="p-3 text-center">Tx Hash</th>
                            <th class="p-3 text-center">Số tiền</th>
                            <th class="p-3 text-right">Ngày giờ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($o = $orders->fetch_assoc()): ?>
                        <tr class="order-row border-b border-gray-900 hover:bg-yellow-900/5 transition">
                            <td class="p-3 text-gray-200 font-bold order-product-name"><?= htmlspecialchars($o['product_name']) ?></td>
                            <td class="p-3 font-mono text-gray-500 uppercase"><?= substr($o['wallet_address'], 0, 8) ?>...</td>
                            <td class="p-3 text-center">
                                <a href="https://sepolia.etherscan.io/tx/<?= $o['tx_hash'] ?>" target="_blank" class="text-blue-600 hover:underline font-mono uppercase"><?= substr($o['tx_hash'], 0, 10) ?>...</a>
                            </td>
                            <td class="p-3 text-center text-yellow-500 font-bold"><?= $o['amount_eth'] ?> ETH</td>
                            <td class="p-3 text-gray-600 text-right font-mono"><?= $o['created_at'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="passModal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 hidden">
        <div class="bg-[#161b22] p-6 rounded-lg border border-gray-800 w-80 shadow-2xl">
            <h3 class="text-yellow-500 font-bold uppercase text-xs mb-4 text-center italic">Đổi mật khẩu bảo mật</h3>
            <form method="POST">
                <input type="password" name="new_password" placeholder="Mật khẩu mới" required class="w-full bg-gray-900 border border-gray-800 p-2 rounded text-xs mb-4 outline-none">
                <div class="flex gap-2">
                    <button type="submit" name="change_pass" class="flex-1 bg-yellow-600 text-black py-2 rounded font-bold text-[10px] uppercase">Lưu</button>
                    <button type="button" onclick="document.getElementById('passModal').classList.add('hidden')" class="bg-gray-700 px-3 rounded text-[10px] uppercase font-bold">Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // TÌM KIẾM TOÀN DIỆN: SẢN PHẨM + GIAO DỊCH LIÊN QUAN
    function globalSearch() {
        let input = document.getElementById("globalSearchInput").value.toLowerCase();
        
        // 1. Lọc bảng Sản phẩm
        let productRows = document.querySelectorAll(".product-row");
        productRows.forEach(row => {
            let name = row.querySelector(".search-name").innerText.toLowerCase();
            row.style.display = name.includes(input) ? "" : "none";
        });

        // 2. Lọc bảng Lịch sử thanh toán
        let orderRows = document.querySelectorAll(".order-row");
        let statusLabel = document.getElementById("orderFilterStatus");
        
        if (input !== "") {
            statusLabel.classList.remove('hidden');
            orderRows.forEach(row => {
                let orderProd = row.querySelector(".order-product-name").innerText.toLowerCase();
                row.style.display = orderProd.includes(input) ? "" : "none";
            });
        } else {
            statusLabel.classList.add('hidden');
            orderRows.forEach(row => row.style.display = "");
        }
    }

    window.onload = function() {
        const msg = document.getElementById('autoCloseMsg');
        if (msg) {
            setTimeout(() => {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 1000);
            }, 3000);
        }
        getBalance();
    };

    function editProduct(data) {
        document.getElementById('formTitle').innerText = "Đang sửa: " + data.name;
        document.getElementById('prod_id').value = data.id;
        document.getElementById('prod_name').value = data.name;
        document.getElementById('prod_price').value = data.price_eth;
        document.getElementById('prod_origin').value = data.origin_id;
        document.getElementById('prod_img').value = data.image_url;
        document.getElementById('prod_cat').value = data.category;
        document.getElementById('prod_desc').value = data.description;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetForm() {
        document.getElementById('formTitle').innerText = "Thêm sản phẩm mới";
        document.getElementById('productForm').reset();
        document.getElementById('prod_id').value = "";
    }

    async function getBalance() {
        const wallet = "<?= $admin_wallet ?>";
        const display = document.getElementById('balanceDisplay');
		
        try {
            const provider = new ethers.providers.JsonRpcProvider("https://ethereum-sepolia-rpc.publicnode.com");
            const balance = await provider.getBalance(wallet);
            display.innerText = parseFloat(ethers.utils.formatEther(balance)).toFixed(4) + " ETH";
        } catch (e) { display.innerText = "Lỗi kết nối"; }
    }
    setInterval(getBalance, 20000);
    </script>
</body>
</html>