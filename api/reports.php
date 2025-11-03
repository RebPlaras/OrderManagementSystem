<?php
require_once 'db_connect.php';

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : null;
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : null;

    $sql = "SELECT o.id, o.total_amount, o.paid_amount, o.change_amount, u.username as cashier, o.date_added FROM orders o LEFT JOIN users u ON o.user_id = u.id";

    if ($start_date && $end_date) {
        $sql .= " WHERE o.date_added BETWEEN ? AND ?";
    }

    $stmt = $conn->prepare($sql);

    if ($start_date && $end_date) {
        $stmt->bind_param("ss", $start_date, $end_date);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    echo json_encode($orders);
}
?>
