<?php
// config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "ecommerce_store";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function executeQuery($sql, $params = []) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch(PDOException $exception) {
        error_log("Query error: " . $exception->getMessage());
        return false;
    }
}

function getProducts($category = null, $search = null) {
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if ($category && $category !== 'all') {
        $sql .= " AND category_value = ?";
        $params[] = $category;
    }

    if ($search) {
        $sql .= " AND (name_ar LIKE ? OR name_fr LIKE ? OR name_en LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    $stmt = executeQuery($sql, $params);
    return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
}

function getProductById($id) {
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = executeQuery($sql, [$id]);
    return $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
}

function getCategories() {
    $sql = "SELECT * FROM categories";
    $stmt = executeQuery($sql);
    return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
}

function getAds() {
    $sql = "SELECT * FROM ads WHERE active = 1";
    $stmt = executeQuery($sql);
    return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
}

function getDeliveryPrice($state, $type) {
    $sql = "SELECT {$type}_delivery as price FROM delivery_prices WHERE state = ?";
    $stmt = executeQuery($sql, [$state]);
    $result = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
    return $result ? $result['price'] : 0;
}

function getAlgerianStates() {
    return [
        "أدرار", "الشلف", "الأغواط", "أم البواقي", "باتنة", "بجاية", "بسكرة", "بشار", "البليدة", "البويرة",
        "تمنراست", "تبسة", "تلمسان", "تيارت", "تيزي وزو", "الجزائر", "الجلفة", "جيجل", "سطيف", "سعيدة",
        "سكيكدة", "سيدي بلعباس", "عنابة", "قالمة", "قسنطينة", "المدية", "مستغانم", "المسيلة", "معسكر", "ورقلة",
        "وهران", "البيض", "إليزي", "برج بوعريريج", "بومرداس", "الطارف", "تيندوف", "تيسمسيلت", "الوادي", "خنشلة",
        "سوق أهراس", "تيبازة", "ميلة", "عين الدفلى", "النعامة", "عين تموشنت", "غرداية", "غليزان", "تيميمون", "برج باجي مختار",
        "أولاد جلال", "بني عباس", "عين صالح", "عين قزام", "تقرت", "جانت", "المغير", "المنيعة"
    ];
}
?>