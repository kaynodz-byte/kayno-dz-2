<?php
// api/products.php
require_once '../config/database.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $product = getProductById($_GET['id']);
            if($product) {
                // فك تشفير البيانات JSON
                $product['specifications'] = json_decode($product['specifications'] ?? '{}', true);
                $product['colors'] = json_decode($product['colors'] ?? '[]', true);
                $product['sizes'] = json_decode($product['sizes'] ?? '[]', true);
                $product['images'] = json_decode($product['images'] ?? '[]', true);
                
                echo json_encode($product, JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Product not found']);
            }
        } else {
            $category = isset($_GET['category']) ? $_GET['category'] : null;
            $search = isset($_GET['search']) ? $_GET['search'] : null;
            $products = getProducts($category, $search);
            echo json_encode($products, JSON_UNESCAPED_UNICODE);
        }
        break;
        
    case 'POST':
        // إضافة منتج جديد (للمدير فقط)
        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $sql = "INSERT INTO products (name_ar, name_fr, name_en, description_ar, description_fr, description_en, price, category_value, image, images, specifications, colors, sizes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = executeQuery($sql, [
            $data['name_ar'],
            $data['name_fr'],
            $data['name_en'],
            $data['description_ar'],
            $data['description_fr'],
            $data['description_en'],
            $data['price'],
            $data['category_value'],
            $data['image'],
            json_encode($data['images'], JSON_UNESCAPED_UNICODE),
            json_encode($data['specifications'], JSON_UNESCAPED_UNICODE),
            json_encode($data['colors'], JSON_UNESCAPED_UNICODE),
            json_encode($data['sizes'], JSON_UNESCAPED_UNICODE)
        ]);
        
        if($stmt) {
            echo json_encode(['success' => true, 'message' => 'تم إضافة المنتج بنجاح']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'خطأ في إضافة المنتج']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
?>