<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'koneksi.php';

$method =$_SERVER['REQUEST_METHOD'];

// 1. READ: Ambil Semua Produk / Stok Kritis
if ($method === 'GET') {
    if (isset($_GET['view']) && $_GET['view'] === 'kritis') {$sql = "SELECT * FROM view_stok_kritis";
    } else {
        $sql = "SELECT * FROM products ORDER BY id DESC";
    }
    
    $result =$conn->query($sql);$products = [];
    while ($row =$result->fetch_assoc()) {
        $products[] =$row;
    }
    echo json_encode($products);
    exit;
}

// 2. CREATE & UPDATE: Tambah atau Edit Data Produk
if ($method === 'POST') {$data = json_decode(file_get_contents("php://input"), true);
    
    $id = isset($data['id']) ? intval($data['id']) : null;
    $sku =$conn->real_escape_string($data['sku']);$name = $conn->real_escape_string($data['name']);
    $category =$conn->real_escape_string($data['category']);$stock = intval($data['stock']);$min_stock = intval($data['min_stock']);$buy_price = floatval($data['buy_price']);$sell_price = floatval($data['sell_price']);$unit = $conn->real_escape_string($data['unit']);

    if ($id) {
        // UPDATE PRODUK
        $sql = "UPDATE products SET 
                sku='$sku', name='$name', category='$category', 
                stock=$stock, min_stock=$min_stock, 
                buy_price=$buy_price, sell_price=$sell_price, unit='$unit' 
                WHERE id=$id";
        $msg = "Data barang berhasil diperbarui!";
    } else {
        // INSERT PRODUK BARU
        $sql = "INSERT INTO products (sku, name, category, stock, min_stock, buy_price, sell_price, unit) 
                VALUES ('$sku', '$name', '$category',$stock, $min_stock,$buy_price, $sell_price, '$unit')";
        $msg = "Barang baru berhasil ditambahkan!";
    }

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => $msg]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

// 3. DELETE: Hapus Produk
if ($method === 'DELETE') {$data = json_decode(file_get_contents("php://input"), true);
    $id = intval($data['id']);

    $sql = "DELETE FROM products WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Barang berhasil dihapus!"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}
?>