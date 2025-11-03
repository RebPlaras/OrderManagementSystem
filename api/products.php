<?php
require_once 'db_connect.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT p.id, p.name, p.price, p.image_path, u.username as added_by, p.date_added FROM products p JOIN users u ON p.added_by = u.id";
    $result = $conn->query($sql);
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    echo json_encode($products);
} else {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $added_by = $_SESSION['user_id'];
        $image_path = null;

        if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] == 0) {
            $target_dir = "../uploads/";
            $target_file = $target_dir . basename($_FILES["image_upload"]["name"]);
            if (move_uploaded_file($_FILES["image_upload"]["tmp_name"], $target_file)) {
                $image_path = "uploads/" . basename($_FILES["image_upload"]["name"]);
            }
        } elseif (!empty($_POST['image_url'])) {
            $image_path = $_POST['image_url'];
        }

        $sql = "INSERT INTO products (name, price, image_path, added_by) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdsi", $name, $price, $image_path, $added_by);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Product added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add product']);
        }
    }
}
?>