<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>TAI Coffee | Web3 Shop Premium</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/ethers@5.7.2/dist/ethers.umd.min.js"></script>

<style>
body { background-color: #050505; color: #d1d5db; overflow-x: hidden; }
.gold-text { background: linear-gradient(to right, #bf953f, #fcf6ba, #aa771c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.cart-sidebar { transition: transform 0.3s ease-in-out; }
.cat-btn.active { color: #ca8a04; border-bottom: 2px solid #ca8a04; }
</style>
</head>
<body>

<!-- HEADER -->
<header class="w-full bg-black border-b border-gray-900 py-4 px-8 flex justify-between items-center sticky top-0 z-50">

<div class="text-2xl font-bold gold-text shrink-0">TAI COFFEE</div>

<div class="flex items-center gap-4 flex-1 justify-end">

<!-- SEARCH -->
<div class="relative w-64 hidden md:block">
<input type="text" id="searchInput" onkeyup="searchProduct()"
placeholder="Tìm sản phẩm..."
class="w-full bg-[#0a0a0a] border border-gray-800 py-2 px-10 rounded-full text-xs outline-none focus:border-yellow-600 transition">
<span class="absolute left-3 top-2 text-gray-500 text-sm">🔍</span>
</div>

<!-- SUPPORT -->
<button onclick="toggleSupport()"
class="text-gray-400 hover:text-yellow-500 text-xs font-bold uppercase tracking-widest transition">
Hỗ trợ
</button>

<!-- CONNECT -->
<button id="connectWallet"
class="px-5 py-2 border border-gray-700 rounded-full text-xs font-bold hover:border-yellow-500 transition">
<span id="walletText">KẾT NỐI VÍ</span>
</button>

<!-- CART -->
<div class="relative cursor-pointer p-2 bg-gray-900 rounded-lg" onclick="toggleCart()">
🛒
<span id="cartCount"
class="absolute -top-1 -right-1 bg-yellow-600 text-black text-xs px-1.5 rounded-full font-bold">
0
</span>
</div>

</div>
</header>

<!-- CATEGORY -->
<nav class="w-full bg-[#0a0a0a] border-b border-gray-900 py-3 flex justify-center gap-8 text-xs font-bold uppercase">
<button onclick="filterCategory(event,'all')" class="cat-btn active">Tất cả</button>
<button onclick="filterCategory(event,'coffee')" class="cat-btn text-gray-500">Cà phê</button>
<button onclick="filterCategory(event,'tools')" class="cat-btn text-gray-500">Thiết bị</button>
</nav>

<!-- PRODUCTS -->
<main class="max-w-7xl mx-auto py-12 px-4">
<div class="grid grid-cols-1 md:grid-cols-3 gap-10" id="productGrid">

<?php
$result = $conn->query("SELECT * FROM products");
while($row = $result->fetch_assoc()):
$name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
$desc = htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8');
$img = htmlspecialchars($row['image_url'], ENT_QUOTES, 'UTF-8');
?>

<div class="product-card bg-[#0a0a0a] p-6 rounded-3xl border border-gray-900 text-center
transition-all duration-300 hover:border-yellow-500 hover:shadow-[0_0_20px_rgba(234,179,8,0.4)] cursor-pointer"
onclick="openProductModal('<?= addslashes($name) ?>','<?= $row['price_eth'] ?>','<?= $img ?>','<?= addslashes($desc) ?>')"
data-name="<?= mb_strtolower($name, 'UTF-8') ?>"
data-category="<?= $row['category'] ?>">

<img src="<?= $img ?>" class="w-full h-56 object-cover rounded-2xl mb-4">

<h3 class="text-lg font-bold text-white mb-2"><?= $name ?></h3>
<div class="text-xl font-mono text-yellow-500 mb-6"><?= $row['price_eth'] ?> ETH</div>

<button onclick="event.stopPropagation(); addToCart('<?= addslashes($name) ?>',<?= $row['price_eth'] ?>)"
class="w-full border border-gray-800 py-3 rounded-xl font-bold hover:bg-yellow-600 hover:text-black transition text-xs uppercase">
Thêm vào giỏ
</button>

</div>

<?php endwhile; ?>
</div>
</main>

<!-- SUPPORT MODAL -->
<div id="supportModal" class="fixed inset-0 bg-black/90 hidden flex items-center justify-center z-50">
<div class="bg-[#111] p-8 rounded-2xl border border-gray-800 text-center relative w-80">
<button onclick="toggleSupport()" class="absolute top-3 right-4 text-gray-400 hover:text-white">✕</button>
<h2 class="text-lg font-bold text-white mb-4 uppercase">Hỗ trợ TAI COFFEE</h2>
<p class="text-gray-400 text-sm mb-6">Liên hệ Telegram để được hỗ trợ</p>
<a href="https://t.me/tai_coffee" target="_blank"
class="block bg-blue-600 py-3 rounded-lg font-bold hover:bg-blue-500 transition text-xs uppercase">
Telegram Support
</a>
</div>
</div>

<!-- DISCONNECT MODAL -->
<div id="disconnectModal" class="fixed inset-0 bg-black/80 hidden flex items-center justify-center z-50">
<div class="bg-[#111] p-6 rounded-2xl border border-gray-800 text-center w-80">
<h2 class="text-white font-bold mb-4 uppercase text-sm">Ngắt kết nối ví?</h2>
<p class="text-gray-400 text-xs mb-6">Bạn có chắc muốn ngắt kết nối MetaMask?</p>
<div class="flex gap-3">
<button onclick="confirmDisconnect()" class="flex-1 py-2 bg-red-600 rounded text-xs font-bold">Ngắt kết nối</button>
<button onclick="closeDisconnect()" class="flex-1 py-2 border border-gray-700 rounded text-xs">Hủy</button>
</div>
</div>
</div>

<!-- CART -->
<div id="cartSidebar" class="fixed right-0 top-0 h-full w-80 bg-black border-l border-gray-800 z-50 cart-sidebar translate-x-full p-6">
<div class="flex justify-between mb-6">
<h2 class="text-xl font-bold text-yellow-500">Đơn hàng</h2>
<button onclick="toggleCart()">✕</button>
</div>

<div id="cartItems" class="space-y-4 overflow-y-auto max-h-[60vh]"></div>

<div class="absolute bottom-0 left-0 w-full p-6 bg-black border-t border-gray-800">
<div class="flex justify-between mb-4 font-bold">
<span>Tổng:</span>
<span id="cartTotal" class="text-yellow-500">0 ETH</span>
</div>
<button id="checkoutBtn" onclick="checkout()" 
class="w-full bg-yellow-600 py-3 rounded-lg font-bold transition">
Thanh toán
</button>
</div>
</div>

<script>
let userAddress=null;
let cart=JSON.parse(localStorage.getItem('mystic_cart'))||[];
let isProcessing=false;

/* UI */
function toggleCart(){document.getElementById('cartSidebar').classList.toggle('translate-x-full');}
function toggleSupport(){document.getElementById('supportModal').classList.toggle('hidden');}

function searchProduct(){
let input=document.getElementById("searchInput").value.toLowerCase();
document.querySelectorAll(".product-card").forEach(card=>{
card.style.display=card.dataset.name.includes(input)?"":"none";
});
}

function filterCategory(e,cat){
document.querySelectorAll('.cat-btn').forEach(b=>b.classList.remove('active','text-yellow-500'));
e.target.classList.add('active','text-yellow-500');
document.querySelectorAll('.product-card').forEach(c=>{
c.style.display=(cat==='all'||c.dataset.category===cat)?"":"none";
});
}

/* WALLET */
async function connectWallet(){

    if(!window.ethereum){
        alert("Cài MetaMask!");
        return;
    }

    // Nếu đã kết nối → hỏi ngắt
    if(userAddress){
        document.getElementById("disconnectModal").classList.remove("hidden");
        return;
    }

    try{

        // Luôn yêu cầu quyền lại để hiện popup chọn tài khoản
        await window.ethereum.request({
            method: 'wallet_requestPermissions',
            params: [{ eth_accounts: {} }]
        });

        const accounts = await window.ethereum.request({
            method: 'eth_accounts'
        });

        userAddress = accounts[0];
        updateWalletUI();

    }catch(err){
        console.log(err);
    }
}


function updateWalletUI(){
const text=document.getElementById('walletText');
text.innerText=userAddress?userAddress.slice(0,6)+"..."+userAddress.slice(-4):"KẾT NỐI VÍ";
}

function closeDisconnect(){document.getElementById("disconnectModal").classList.add("hidden");}
function confirmDisconnect(){userAddress=null;updateWalletUI();closeDisconnect();}

/* CART */
function addToCart(name,price){
const item=cart.find(i=>i.name===name);
item?item.quantity++:cart.push({name,price,quantity:1});
localStorage.setItem('mystic_cart',JSON.stringify(cart));
updateCartUI();
}

function updateCartUI(){
document.getElementById('cartItems').innerHTML=
cart.map((i,index)=>`
<div class="bg-gray-900 p-3 rounded flex justify-between text-xs">
<div>${i.name}<br><span class="text-yellow-500">${i.price} ETH</span></div>
<div>
<div class="flex items-center gap-2">
    <button onclick="changeQty(${index},-1)" 
    class="w-7 h-7 bg-red-600 hover:bg-red-500 rounded text-white font-bold">
    −
    </button>

    <span class="min-w-[20px] text-center font-bold text-yellow-400">
    ${i.quantity}
    </span>

    <button onclick="changeQty(${index},1)" 
    class="w-7 h-7 bg-green-600 hover:bg-green-500 rounded text-white font-bold">
    +
    </button>
</div>

</div>
</div>`).join('');

const total=cart.reduce((s,i)=>s+(i.price*i.quantity),0);
document.getElementById('cartTotal').innerText=total.toFixed(4)+" ETH";
document.getElementById('cartCount').innerText=cart.reduce((s,i)=>s+i.quantity,0);
}

function changeQty(i,d){
cart[i].quantity+=d;
if(cart[i].quantity<=0)cart.splice(i,1);
localStorage.setItem('mystic_cart',JSON.stringify(cart));
updateCartUI();
}

/* CHECKOUT */
async function checkout(){
if(isProcessing)return;
if(cart.length===0){alert("Giỏ hàng trống!");return;}
if(!userAddress){await connectWallet();return;}
if(!confirm("Xác nhận thanh toán?"))return;

isProcessing=true;
const btn=document.getElementById("checkoutBtn");
btn.innerText="Đang xử lý...";
btn.disabled=true;

const provider=new ethers.providers.Web3Provider(window.ethereum);
const signer=provider.getSigner();
const total=cart.reduce((s,i)=>s+(i.price*i.quantity),0).toFixed(6);

try{
const tx=await signer.sendTransaction({
to:"0x377CFbAb03Dcd7A0BF389a7584DDc20BD78B9b81",
value:ethers.utils.parseEther(total)
});
await tx.wait();

await fetch("save_order.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({
        product_name: cart.map(i => i.name).join(", "),
        wallet_address: userAddress,
        tx_hash: tx.hash,
        amount_eth: total
    })
});

alert("Thanh toán thành công!");
cart=[];localStorage.removeItem('mystic_cart');
updateCartUI();toggleCart();
}catch(e){alert("Giao dịch thất bại hoặc bị hủy.");}

btn.innerText="Thanh toán";
btn.disabled=false;
isProcessing=false;
}

document.addEventListener('DOMContentLoaded',()=>{
document.getElementById('connectWallet').onclick=connectWallet;
updateCartUI();
});
function openProductModal(name, price, img, desc){

    document.getElementById("modalName").innerText = name;
    document.getElementById("modalDesc").innerText = desc;
    document.getElementById("modalPrice").innerText = price + " ETH";
    document.getElementById("modalImage").src = img;

    document.getElementById("modalAddBtn").onclick = function(){
        addToCart(name, parseFloat(price));
        closeProductModal();
    };

    document.getElementById("productModal").classList.remove("hidden");
}

function closeProductModal(){
    document.getElementById("productModal").classList.add("hidden");
}

</script>
<!-- PRODUCT DETAIL MODAL -->
<div id="productModal" class="fixed inset-0 bg-black/80 hidden flex items-center justify-center z-50">

  <div class="bg-[#111] border border-gray-800 rounded-2xl w-[90%] md:w-[600px] p-6 relative">

    <button onclick="closeProductModal()" 
    class="absolute top-3 right-4 text-gray-400 hover:text-white text-xl">✕</button>

   <div class="h-72 flex items-center justify-center bg-black rounded-xl mb-6">
    <img id="modalImage" class="max-h-64 object-contain">
</div>


    <h2 id="modalName" class="text-2xl font-bold text-white mb-2"></h2>

    <p id="modalDesc" class="text-gray-400 text-sm mb-6"></p>

    <div class="flex justify-between items-center">
      <span id="modalPrice" class="text-xl text-yellow-500 font-mono"></span>

      <button id="modalAddBtn"
      class="bg-yellow-600 hover:bg-yellow-500 text-black px-6 py-2 rounded-lg font-bold text-sm transition">
      Thêm vào giỏ
      </button>
    </div>

  </div>
</div>

</body>
</html>
