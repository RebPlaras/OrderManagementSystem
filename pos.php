<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto p-4 flex justify-between items-center">
            <a href="index.html" class="text-xl font-bold text-[#8151A3]">Order Management System</a>
            <a href="index.html" class="text-gray-600 hover:text-gray-800">Back to Main Page</a>
        </div>
    </nav>
    <div class="container mx-auto p-6">
    <div class="flex flex-col lg:flex-row gap-6">

        <!-- Menu Section (2/3 of screen size) -->
        <div class="w-full lg:w-2/3">
        <div id="menu-items" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Menu items will be dynamically loaded here -->
        </div>
    </div>

      <!-- Order Summary Section (2/3 of screen size) -->
            <div class="w-full lg:w-1/3 bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-semibold mb-4">Order Summary</h2>
                <ul id="orderList" class="space-y-2 mb-4"></ul>
                <p class="font-bold text-lg mb-2">Total: ₱<span id="total">0.00</span></p>
                <label class="block mb-1">Money Paid: ₱</label>
                <input type="number" id="moneyPaid" min="0" class="border rounded px-2 py-1 w-full mb-2">
                <p id="change" class="mb-2 text-sm text-green-600"></p>
                <button class="bg-[#8151A3] hover:bg-[#A46DC7] text-white py-2 px-4 rounded w-full" onclick="processOrder()">Process Order</button>
            </div>
        </div>
    </div>

  <script>
    let order = [];

    document.addEventListener('DOMContentLoaded', async () => {
        const menuItems = document.getElementById('menu-items');

        const response = await fetch('api/products.php');
        const products = await response.json();

        products.forEach(product => {
            const productDiv = document.createElement('div');
            productDiv.className = 'bg-white rounded-lg shadow-md overflow-hidden flex flex-col';

            productDiv.innerHTML = `
                <img src="${product.image_path}" alt="${product.name}" class="w-full h-48 object-cover">
                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="text-lg font-semibold mb-2">${product.name}</h3>
                    <p class="font-bold mb-3">₱${product.price}</p>
                    <input type="number" min="1" value="1" class="border rounded px-2 py-1 mb-2 w-full">
                    <button class="bg-[#F37370] hover:bg-[#FF6F61] text-white py-1 rounded" onclick="addToOrder(${product.id}, '${product.name}', ${product.price}, this.previousElementSibling.value)">Add</button>
                </div>
            `;

            menuItems.appendChild(productDiv);
        });
    });

    function addToOrder(productId, item, price, quantity = 1) {
        quantity = parseInt(quantity);
        if (quantity < 1) return;

        const orderList = document.getElementById('orderList');
        const totalElem = document.getElementById('total');

        let existingItem = order.find(orderItem => orderItem.id === productId);

        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            order.push({ id: productId, name: item, price: price, quantity: quantity });
        }

        renderOrder();
    }

    function renderOrder() {
        const orderList = document.getElementById('orderList');
        const totalElem = document.getElementById('total');
        let currentTotal = 0;

        orderList.innerHTML = '';

        order.forEach(item => {
            const listItem = document.createElement('li');
            listItem.className = 'flex justify-between border-b pb-1';

            listItem.innerHTML = `
                <span>${item.name}</span>
                <span>x${item.quantity}</span>
                <span>₱${(item.price * item.quantity).toFixed(2)}</span>
            `;

            orderList.appendChild(listItem);
            currentTotal += item.price * item.quantity;
        });

        totalElem.textContent = currentTotal.toFixed(2);
    }

    async function processOrder() {
        const total = parseFloat(document.getElementById('total').textContent);
        const paid = parseFloat(document.getElementById('moneyPaid').value);

        if (isNaN(paid) || paid < total) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Insufficient payment. Please pay the full amount.'
            });
            return;
        }

        const change = paid - total;

        const response = await fetch('api/orders.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ order, total, paid, change })
        });

        const data = await response.json();

        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: `Thanks for your order! Change: ₱${change.toFixed(2)}`
            });
            order = [];
            renderOrder();
            document.getElementById('moneyPaid').value = '';
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: data.message
            });
        }
    }
    </script>

</body>
</html>