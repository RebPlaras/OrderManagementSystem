<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
$title = "Admin Dashboard";
include 'header.php';
?>
<body class="bg-gray-100 text-gray-800">
    <?php include 'navbar.php'; ?>
    <div class="container mx-auto p-6">
        <div class="bg-white p-8 rounded-lg shadow-md">
            <h1 class="text-2xl font-semibold mb-4">Welcome, Admin!</h1>
            <p>This is your central dashboard for managing the Order Management System.</p>
        </div>
    </div>
</body>
</html>