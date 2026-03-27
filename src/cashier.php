<?php
include 'db_connect.php';

// Fetch inventory for cashier menu
$inventoryItems = $conn->query("SELECT * FROM inventory ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>POS</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  @media print {
    body * { visibility: hidden; }
    #printContainer, #printContainer * { visibility: visible; }
    #printContainer { position: absolute; left:0; top:0; width:80mm; padding:5px; font-family: monospace; font-size:12px; color:black; background:white; display:flex; flex-direction:column;}
    #printContainer button { display:none; }
  }
  #receiptModal { overflow-y:auto; }
  #printContainer { width:80mm; max-height:90vh; background:#1f2937; color:white; border-radius:.5rem; padding:10px; display:flex; flex-direction:column; font-family:monospace; font-size:12px;}
  #receiptItems { flex:1; overflow-y:auto; margin-bottom:4px; }

input.no-spin::-webkit-outer-spin-button,
input.no-spin::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input.no-spin {
  -moz-appearance: textfield; /* Firefox */
}

</style>
</head>
<body class="bg-black min-h-screen text-white">

<header class="flex items-center justify-between px-6 py-4 border-b border-gray-800">
  <h1 class="text-xl font-bold tracking-wide">Black Paprika POS</h1>
  <div class="text-sm text-gray-400">Cashier: <span class="text-white font-medium">John Doe</span></div>
</header>

<div class="grid grid-cols-12 gap-6 p-6">
  <!-- MENU -->
  <section class="col-span-7 bg-zinc-900 rounded-2xl shadow-lg p-5">
    <h2 class="text-lg font-semibold mb-4">Menu</h2>
    <div class="grid grid-cols-3 gap-4">
      <?php while($item = $inventoryItems->fetch_assoc()): ?>
        <button onclick="addItem(this)" 
          data-name="<?= htmlspecialchars($item['name']) ?>" 
          data-price="<?= htmlspecialchars($item['unit_price']) ?>" 
          class="bg-zinc-800 rounded-xl p-4 hover:bg-indigo-600 transition">
          <?= htmlspecialchars($item['name']) ?> ₱<?= number_format($item['unit_price'],2) ?>
        </button>
      <?php endwhile; ?>
    </div>
  </section>

  <!-- CURRENT ORDER -->
  <section class="col-span-5 bg-zinc-900 rounded-2xl shadow-lg p-5 flex flex-col">
    <h2 class="text-lg font-semibold mb-4">Current Order</h2>
    <div class="flex-1 overflow-y-auto">
      <table class="w-full text-sm">
        <thead class="border-b border-gray-700">
          <tr><th class="text-left">Item</th><th class="text-center">Qty</th><th class="text-right">Total</th></tr>
        </thead>
        <tbody id="orderItems"></tbody>
      </table>
    </div>
    <div class="mt-4 space-y-3 border-t border-gray-800 pt-4">
      <div class="flex justify-between font-semibold"><span>Total</span><span id="totalAmount">₱0</span></div>
      
      <input type="number" id="cashInput" placeholder="Cash Received"
      class="w-full bg-zinc-800 border border-gray-700 rounded-lg px-3 py-2 no-spin">
      
      <!-- Insufficient Cash Message -->
      <p id="cashWarning" class="text-red-500 text-sm mt-1 hidden">Insufficient cash</p>

      <div class="flex justify-between text-green-500 font-bold text-lg"><span>Change</span><span id="changeAmount">₱0</span></div>
      <button id="completeBtn" onclick="completePayment()" 
    class="py-3 px-5 rounded-xl font-semibold transition bg-gray-600 text-white cursor-not-allowed" 
    disabled>Complete Payment</button>

    </div>
  </section>
</div>

<!-- RECEIPT MODAL -->
<div id="receiptModal" class="hidden fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center px-2">
  <div id="printContainer" class="flex flex-col">
    <div class="text-center mb-2">
      <h3 class="font-bold text-lg">BLACK PAPRIKA</h3>
      <p class="text-xs">Official Receipt</p>
      <p class="text-xs">123 Main Street, City</p>
      <p class="text-xs">TIN: 123-456-789</p>
      <p class="text-xs">Date: <span id="receiptDate"></span></p>
    </div>
    <hr class="border-dashed border-gray-700 my-1">
    <div id="receiptItems" class="flex-1 overflow-y-auto mb-2 space-y-0.5"></div>
    <hr class="border-dashed border-gray-700 my-1">
    <div class="space-y-1">
      <div class="flex justify-between"><span>Total</span><span id="receiptTotal"></span></div>
      <div class="flex justify-between"><span>Cash</span><span id="receiptCash"></span></div>
      <div class="flex justify-between font-bold"><span>Change</span><span id="receiptChange"></span></div>
    </div>
    <hr class="border-dashed border-gray-700 my-1">
    <div class="text-center text-xs mt-auto font-bold">Thank You!</div>
    <div class="mt-4 flex justify-between gap-2">
      <button onclick="printReceipt()" class="flex-1 bg-green-600 text-white py-2 rounded hover:bg-green-500 transition">Print</button>
      <button onclick="closeReceipt()" class="flex-1 bg-gray-800 text-white py-2 rounded hover:bg-gray-700 transition">Close</button>
    </div>
  </div>
</div>

<script>
let cart = {};
const cashInputEl = document.getElementById("cashInput");
const completeBtn = document.getElementById("completeBtn");

function addItem(btn) {
  const n = btn.dataset.name, p = +btn.dataset.price;
  cart[n] ? cart[n].qty++ : cart[n] = { qty:1, price:p };
  renderCart();
  calculateChange();
}

function updateQty(item,c) {
  cart[item].qty += c; 
  if(cart[item].qty<=0) delete cart[item]; 
  renderCart(); 
  calculateChange();
}

function renderCart() {
  let t=0, html="";
  for(let i in cart){ 
    const it=cart[i]; 
    const tot=it.qty*it.price; t+=tot;
    html+=`<tr class="border-b border-gray-800"><td class="py-1">${i}</td>
      <td class="text-center">
        <div class="inline-flex items-center gap-2">
          <button onclick="updateQty('${i}',-1)" class="px-2 bg-zinc-700 rounded hover:bg-red-600">−</button>
          ${it.qty}
          <button onclick="updateQty('${i}',1)" class="px-2 bg-zinc-700 rounded hover:bg-green-600">+</button>
        </div>
      </td>
      <td class="text-right">₱${tot}</td>
    </tr>`;
  }
  orderItems.innerHTML=html;
  totalAmount.innerText=`₱${t}`;
}

function calculateChange() {
  const cash = +cashInputEl.value || 0;
  const total = +totalAmount.innerText.replace("₱","") || 0;
  const warningEl = document.getElementById("cashWarning");

  // Show warning only if cash is less than total
  if(cash > 0 && cash < total){
    changeAmount.innerText = "₱0";
    warningEl.classList.remove("hidden");
  } else {
    changeAmount.innerText = cash >= total ? `₱${cash - total}` : "₱0";
    warningEl.classList.add("hidden");
  }

  // Check if requirements are met
  const ready = Object.keys(cart).length > 0 && cash >= total;

  completeBtn.disabled = !ready;

  if(ready){
    // Colored, clickable
    completeBtn.classList.remove("bg-black", "text-white", "cursor-not-allowed");
    completeBtn.classList.add("bg-indigo-600", "text-white", "hover:bg-indigo-500", "cursor-pointer");
  } else {
    // Black & white, unclickable
    completeBtn.classList.remove("bg-indigo-600", "hover:bg-indigo-500", "cursor-pointer");
    completeBtn.classList.add("bg-black", "text-white", "cursor-not-allowed");
  }
}


cashInputEl.addEventListener("input", calculateChange);

function completePayment() {
    const total = +totalAmount.innerText.replace("₱","")||0;
    const cash = +cashInput.value||0;
    if(!Object.keys(cart).length || cash<total){alert("Insufficient cash."); return;}

    // Save cart to database
    fetch('save_sale.php', {
        method: 'POST',
        headers: { 'Content-Type':'application/json' },
        body: JSON.stringify({ cart })
    }).then(res => res.text()).then(console.log);

    // --- existing receipt rendering code ---
    receiptItems.innerHTML = Object.entries(cart).map(([item,val])=>{
        const subtotal=val.qty*val.price; 
        const name=item.length>18?item.slice(0,15)+"...":item;
        return `<div class="flex justify-between"><span>${val.qty} x ${name}</span><span>₱${subtotal}</span></div>`;
    }).join("");
    receiptTotal.innerText=`₱${total}`;
    receiptCash.innerText=`₱${cash}`;
    receiptChange.innerText=`₱${cash-total}`;
    document.getElementById("receiptDate").innerText = new Date().toLocaleString();
    receiptModal.classList.remove("hidden");

    // Reset cart after saving
    cart = {};
    renderCart();
    cashInput.value = "";
    calculateChange();

    // Trigger dashboard update
    if (window.updateDashboard) updateDashboard();
}

function printReceipt() { window.print(); }

function closeReceipt() {
  // Reset cart and inputs
  cart = {};
  orderItems.innerHTML = "";
  totalAmount.innerText = "₱0";
  cashInput.value = "";
  changeAmount.innerText = "₱0";
  document.getElementById("cashWarning").classList.add("hidden");

  // Reset Complete Payment button to black & unclickable
  completeBtn.disabled = true;
  completeBtn.classList.remove("bg-indigo-600", "hover:bg-indigo-500", "cursor-pointer");
  completeBtn.classList.add("bg-gray-600", "text-white", "cursor-not-allowed");

  // Hide receipt modal
  receiptModal.classList.add("hidden");
}
</script>

</body>
</html>
