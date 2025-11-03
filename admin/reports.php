<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header('Location: ../login.php');
    exit();
}
$title = "Order Reports";
include 'header.php';
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>
<body class="bg-gray-100 text-gray-800">
    <?php include 'navbar.php'; ?>
    <div class="container mx-auto p-6">
        <div class="bg-white p-8 rounded-lg shadow-md">
            <h1 class="text-2xl font-semibold mb-4">Order Reports</h1>
            <div class="flex items-center mb-4">
                <input type="date" id="start_date" class="border rounded px-2 py-1 mr-2">
                <input type="date" id="end_date" class="border rounded px-2 py-1 mr-2">
                <button id="filter-btn" class="bg-[#8151A3] hover:bg-[#A46DC7] text-white font-bold py-2 px-4 rounded">Filter</button>
                <button id="print-pdf-btn" class="bg-[#F37370] hover:bg-[#FF6F61] text-white font-bold py-2 px-4 rounded ml-2">Print PDF</button>
            </div>
            <table class="min-w-full bg-white">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4">Order ID</th>
                        <th class="py-2 px-4">Total Amount</th>
                        <th class="py-2 px-4">Paid Amount</th>
                        <th class="py-2 px-4">Change</th>
                        <th class="py-2 px-4">Cashier</th>
                        <th class="py-2 px-4">Date</th>
                    </tr>
                </thead>
                <tbody id="reports-table-body"></tbody>
            </table>
             <p class="font-bold text-lg mt-4">Total: ₱<span id="total-sum">0.00</span></p>
        </div>
    </div>
    <script src="../assets/js/reports.js"></script>
</body>
</html>