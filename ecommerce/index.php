<?php
require_once 'config/database.php';

$current_language = isset($_SESSION['language']) ? $_SESSION['language'] : 'ar';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'all';

$categories = getCategories();
$products = getProducts($category_filter, $search_query);

if (isset($_GET['lang'])) {
    $_SESSION['language'] = $_GET['lang'];
    $current_language = $_GET['lang'];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجرنا الإلكتروني</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #2ecc71;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }
        
        /* شريط اللغات */
        .language-bar {
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 0;
            text-align: center;
            position: relative;
        }
        
        .language-bar a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }
        
        .language-bar a.active {
            font-weight: bold;
            text-decoration: underline;
        }
        
        .language-bar a:hover {
            text-decoration: underline;
        }
        
        /* الهيدر */
        header {
            background-color: white;
            box-shadow: var(--shadow);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            transition: transform 0.3s ease;
        }
        
        header.hidden {
            transform: translateY(-100%);
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .search-bar {
            flex: 1;
            max-width: 500px;
            margin: 0 20px;
            position: relative;
        }
        
        .search-bar input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 30px;
            font-size: 14px;
        }
        
        .search-bar button {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #777;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-menu {
            position: relative;
        }
        
        .user-menu-btn, .admin-panel-btn .user-menu-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .user-menu-btn:hover, .admin-panel-btn .user-menu-btn:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }
        
        .user-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: white;
            min-width: 250px;
            box-shadow: var(--shadow);
            border-radius: 8px;
            overflow: hidden;
            z-index: 1000;
            margin-top: 10px;
        }
        
        .user-dropdown.show {
            display: block;
        }
        
        .user-dropdown-section {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .user-dropdown-section:last-child {
            border-bottom: none;
        }
        
        .user-dropdown-section h3 {
            margin-bottom: 10px;
            color: var(--primary-color);
            font-size: 16px;
        }
        
        .user-dropdown-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .user-dropdown-btn {
            padding: 10px 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            transition: background-color 0.3s ease;
        }
        
        .user-dropdown-btn:hover {
            background-color: #2980b9;
        }
        
        .user-dropdown-btn.logout {
            background-color: var(--accent-color);
        }
        
        .user-dropdown-btn.logout:hover {
            background-color: #c0392b;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .store-info {
            font-size: 14px;
            line-height: 1.5;
        }
        
        .cart-icon {
            position: relative;
            cursor: pointer;
            font-size: 24px;
            color: var(--dark-color);
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--accent-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
        }
        
        /* الإعلانات */
        .ads-section {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .ad-slider {
            position: relative;
            height: 300px;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .ad-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
        }
        
        .ad-slide.active {
            opacity: 1;
        }
        
        .ad-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .ad-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            color: white;
            padding: 20px;
        }
        
        .ad-title {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .ad-description {
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .ad-button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .ad-nav {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }
        
        .ad-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255,255,255,0.5);
            cursor: pointer;
        }
        
        .ad-dot.active {
            background-color: white;
        }
        
        /* شريط التصنيفات */
        .categories {
            background-color: var(--light-color);
            padding: 10px 0;
            overflow-x: auto;
            white-space: nowrap;
        }
        
        .categories-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .category {
            display: inline-block;
            margin: 0 10px;
            padding: 8px 15px;
            background-color: white;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .category.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .category:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* قسم المنتجات */
        .products-section {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .section-title {
            margin-bottom: 20px;
            color: var(--secondary-color);
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .product-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-size: 16px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-name {
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .product-price {
            color: var(--accent-color);
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .add-to-cart-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        
        .add-to-cart-btn:hover {
            background-color: #2980b9;
        }
        
        .no-products {
            text-align: center;
            padding: 40px;
            color: #777;
            grid-column: 1 / -1;
        }
        
        /* شريط سفلي للهواتف */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            padding: 10px 0;
        }
        
        .mobile-bottom-nav .nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--dark-color);
            position: relative;
        }
        
        .nav-icon {
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .nav-text {
            font-size: 12px;
        }
        
        .nav-badge {
            position: absolute;
            top: -5px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--accent-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* نافذة السلة */
        .cart-modal {
            display: none;
            position: fixed;
            top: 0;
            right: 0;
            width: 400px;
            height: 100%;
            background-color: white;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            overflow-y: auto;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .close-cart {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }
        
        .cart-items {
            padding: 20px;
        }
        
        .cart-item {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item-image {
            width: 80px;
            height: 80px;
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-size: 12px;
            border-radius: 4px;
            margin-left: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            overflow: hidden;
        }
        
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: bold;
            margin-bottom: 5px;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .cart-item-name:hover {
            color: var(--primary-color);
        }
        
        .cart-item-price {
            color: var(--accent-color);
        }

        .cart-item-delivery-info {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            margin-top: 5px;
        }
        
        .quantity-btn {
            background-color: #eee;
            border: none;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            cursor: pointer;
        }
        
        .quantity-input {
            width: 40px;
            text-align: center;
            margin: 0 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 2px;
        }
        
        .remove-item {
            color: var(--accent-color);
            background: none;
            border: none;
            cursor: pointer;
            margin-top: 5px;
        }
        
        .cart-total {
            padding: 20px;
            border-top: 1px solid #eee;
            font-weight: bold;
            font-size: 18px;
        }

        .cart-summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .cart-summary-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 18px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        
        .checkout-btn {
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }
        
        .checkout-btn:hover {
            background-color: #27ae60;
        }
        
        /* نافذة الدفع */
        .checkout-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow-y: auto;
        }
        
        .checkout-modal-content {
            background-color: white;
            max-width: 600px;
            margin: 50px auto;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .checkout-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .close-checkout-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }
        
        .checkout-form {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .order-summary {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .order-summary h3 {
            margin-bottom: 10px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 18px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        
        .submit-order {
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        
        .submit-order:hover {
            background-color: #27ae60;
        }
        
        /* نافذة تسجيل الدخول */
        .auth-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow-y: auto;
        }
        
        .auth-modal-content {
            background-color: white;
            max-width: 400px;
            margin: 100px auto;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .auth-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .auth-tabs {
            display: flex;
            border-bottom: 1px solid #eee;
        }
        
        .auth-tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        
        .auth-tab.active {
            border-bottom: 3px solid var(--primary-color);
            color: var(--primary-color);
        }
        
        .auth-form {
            padding: 20px;
        }
        
        .auth-form-content {
            display: none;
        }
        
        .auth-form-content.active {
            display: block;
        }
        
        .auth-submit {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        
        .auth-error {
            color: var(--accent-color);
            font-size: 14px;
            margin-top: 10px;
            display: none;
        }
        
        /* تذييل الصفحة */
        footer {
            background-color: var(--secondary-color);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .footer-section h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 10px;
        }
        
        .footer-section a {
            color: white;
            text-decoration: none;
        }
        
        .footer-section a:hover {
            text-decoration: underline;
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* التجاوب مع الشاشات الصغيرة */
        @media (max-width: 768px) {
            .cart-modal {
                width: 100%;
            }
            
            .checkout-modal-content {
                margin: 20px;
            }
            
            .header-container {
                flex-direction: row;
                gap: 10px;
                flex-wrap: nowrap;
            }
            
            .logo {
                font-size: 20px;
                white-space: nowrap;
            }
            
            .search-bar {
                margin: 0;
                max-width: none;
                flex: 1;
                order: 2;
            }
            
            .header-actions {
                width: auto;
                justify-content: flex-start;
                order: 1;
                gap: 10px;
            }
            
            .search-bar.hidden {
                display: none;
            }
            
            .search-bar.sticky {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                background: white;
                padding: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                margin: 0;
            }
            
            /* إخفاء أيقونة السلة في الهيدر للهواتف */
            .cart-icon {
                display: none;
            }
            
            .user-dropdown {
                left: auto;
                right: 0;
            }
            
            .ad-slider {
                height: 200px;
            }
            
            .ad-title {
                font-size: 18px;
            }
            
            .ad-description {
                font-size: 14px;
            }
            
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .product-card {
                margin-bottom: 0;
            }
            
            .mobile-bottom-nav {
                display: flex;
                justify-content: space-around;
            }
            
            /* إخفاء زر أعلى من الشريط السفلي */
            .mobile-bottom-nav .nav-item:last-child {
                display: none;
            }
            
            /* تعديل ترتيب الشريط السفلي */
            .mobile-bottom-nav {
                direction: ltr; /* لجعل السلة على اليسار */
            }
            
            .mobile-bottom-nav .nav-item {
                direction: rtl; /* إعادة النص إلى اليمين */
            }
        }
        
        /* تنسيقات التحقق من الصحة */
        .form-group input:invalid, 
        .form-group select:invalid {
            border-color: var(--accent-color);
            box-shadow: 0 0 5px rgba(231, 76, 60, 0.3);
        }
        
        .form-group input:valid, 
        .form-group select:valid {
            border-color: var(--success-color);
        }
        
        .validation-error {
            color: var(--accent-color);
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }
    </style>
</head>
<body>
    <!-- شريط اللغات -->
    <div class="language-bar">
        <a href="#" class="lang-ar active" data-lang="ar">العربية</a>
        <a href="#" class="lang-fr" data-lang="fr">Français</a>
        <a href="#" class="lang-en" data-lang="en">English</a>
    </div>
    
    <!-- الهيدر -->
    <header>
        <div class="header-container">
            <div class="logo">متجرنا</div>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="ابحث عن المنتجات...">
                <button id="searchButton">🔍</button>
            </div>
            <div class="header-actions">
                <div class="user-menu">
                    <button class="user-menu-btn" id="userMenuBtn">👤</button>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="user-dropdown-section" id="userDropdownAuth">
                            <div class="user-dropdown-actions">
                                <button class="user-dropdown-btn" id="dropdownLoginBtn">تسجيل الدخول</button>
                                <button class="user-dropdown-btn" id="dropdownRegisterBtn">إنشاء حساب</button>
                            </div>
                        </div>
                        <div class="user-dropdown-section" id="userDropdownUser" style="display: none;">
                            <div class="user-info">
                                <div class="user-avatar" id="dropdownUserAvatar">م</div>
                                <div>
                                    <div>مرحباً، <span id="dropdownUserName">محمد</span></div>
                                    <div style="font-size: 12px; color: #666;">عميل</div>
                                </div>
                            </div>
                            <div class="user-dropdown-actions">
                                <button class="user-dropdown-btn logout" id="dropdownLogoutBtn">تسجيل الخروج</button>
                            </div>
                        </div>
                        <div class="user-dropdown-section">
                            <h3>معلومات المتجر</h3>
                            <div class="store-info">
                                <p>متجرنا الإلكتروني يوفر لك أفضل المنتجات بأفضل الأسعار مع خدمة توصيل سريعة وموثوقة.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- زر لوحة التحكم للمدير -->
                <div class="admin-panel-btn" id="adminPanelBtn" style="display: none;">
                    <button class="user-menu-btn">⚙️</button>
                </div>
                <div class="cart-icon" id="cartIcon">
                    🛒
                    <span class="cart-count">0</span>
                </div>
            </div>
        </div>
    </header>
    
    <!-- قسم الإعلانات -->
    <section class="ads-section">
        <div class="ad-slider" id="adSlider">
            <!-- سيتم ملء الإعلانات ديناميكياً -->
        </div>
    </section>
    
    <!-- شريط التصنيفات -->
    <div class="categories">
        <div class="categories-container">
            <div class="category active" data-category="all">الكل</div>
            <div class="category" data-category="electronics">الكترونيات</div>
            <div class="category" data-category="clothing">ملابس</div>
            <div class="category" data-category="home">منزلية</div>
            <div class="category" data-category="appliances">أجهزة كهربائية</div>
            <div class="category" data-category="toys">ألعاب</div>
            <div class="category" data-category="books">كتب</div>
        </div>
    </div>
    
    <!-- قسم المنتجات -->
    <section class="products-section">
        <h2 class="section-title">منتجاتنا</h2>
        <div class="products-grid" id="productsGrid">
            <!-- سيتم ملء المنتجات ديناميكياً -->
        </div>
    </section>
    
    <!-- شريط سفلي للهواتف -->
    <div class="mobile-bottom-nav" id="mobileBottomNav">
        <div class="nav-item" id="mobileCartBtn">
            <span class="nav-icon">🛒</span>
            <span class="nav-text">السلة</span>
            <span class="nav-badge" id="mobileCartCount">0</span>
        </div>
        <a href="index.html" class="nav-item">
            <span class="nav-icon">🏠</span>
            <span class="nav-text">الرئيسية</span>
        </a>
        <div class="nav-item" id="mobileUserBtn">
            <span class="nav-icon">👤</span>
            <span class="nav-text">الحساب</span>
        </div>
    </div>
    
    <!-- نافذة تسجيل الدخول -->
    <div class="auth-modal" id="authModal">
        <div class="auth-modal-content">
            <div class="auth-modal-header">
                <h2 id="authModalTitle">تسجيل الدخول</h2>
                <button class="close-auth-modal" id="closeAuthModal">✕</button>
            </div>
            <div class="auth-tabs">
                <div class="auth-tab active" data-tab="login">تسجيل الدخول</div>
                <div class="auth-tab" data-tab="register">إنشاء حساب</div>
            </div>
            <div class="auth-form">
                <div class="auth-form-content active" id="loginForm">
                    <div class="form-group">
                        <label for="loginEmail">البريد الإلكتروني</label>
                        <input type="email" id="loginEmail" required>
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">كلمة المرور</label>
                        <input type="password" id="loginPassword" required>
                    </div>
                    <div class="auth-error" id="loginError">البريد الإلكتروني أو كلمة المرور غير صحيحة</div>
                    <button class="auth-submit" id="loginSubmit">تسجيل الدخول</button>
                </div>
                <div class="auth-form-content" id="registerForm">
                    <div class="form-group">
                        <label for="registerName">الاسم الكامل</label>
                        <input type="text" id="registerName" required>
                    </div>
                    <div class="form-group">
                        <label for="registerEmail">البريد الإلكتروني</label>
                        <input type="email" id="registerEmail" required>
                    </div>
                    <div class="form-group">
                        <label for="registerPassword">كلمة المرور</label>
                        <input type="password" id="registerPassword" required>
                    </div>
                    <div class="form-group">
                        <label for="registerConfirmPassword">تأكيد كلمة المرور</label>
                        <input type="password" id="registerConfirmPassword" required>
                    </div>
                    <div class="auth-error" id="registerError">حدث خطأ أثناء إنشاء الحساب</div>
                    <button class="auth-submit" id="registerSubmit">إنشاء حساب</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- نافذة السلة -->
    <div class="cart-modal" id="cartModal">
        <div class="cart-header">
            <h2>سلة التسوق</h2>
            <button class="close-cart" id="closeCart">✕</button>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- سيتم ملء عناصر السلة ديناميكياً -->
        </div>
        <div class="cart-total">
            <div class="cart-summary-item">
                <span>المجموع الجزئي:</span>
                <span id="cartSubtotalPrice">0 د.ج</span>
            </div>
            <div class="cart-summary-item" id="deliveryCostItem">
                <span>تكلفة التوصيل:</span>
                <span id="deliveryCost">0 د.ج</span>
            </div>
            <div class="cart-summary-total">
                <span>المجموع الكلي:</span>
                <span id="cartTotalPrice">0 د.ج</span>
            </div>
            <button class="checkout-btn" id="checkoutBtn">إتمام الشراء</button>
        </div>
    </div>
    
    <!-- نافذة الدفع -->
    <div class="checkout-modal" id="checkoutModal">
        <div class="checkout-modal-content">
            <div class="checkout-modal-header">
                <h2>إتمام الطلب</h2>
                <button class="close-checkout-modal" id="closeCheckoutModal">✕</button>
            </div>
            <div class="checkout-form">
                <div class="form-group">
                    <label for="firstName">الاسم</label>
                    <input type="text" id="firstName" required minlength="3">
                    <div class="validation-error" id="firstNameError">الاسم يجب أن يكون أكثر من حرفين</div>
                </div>
                <div class="form-group">
                    <label for="lastName">اللقب</label>
                    <input type="text" id="lastName" required minlength="3">
                    <div class="validation-error" id="lastNameError">اللقب يجب أن يكون أكثر من حرفين</div>
                </div>
                <div class="form-group">
                    <label for="address">العنوان</label>
                    <input type="text" id="address" required minlength="3">
                    <div class="validation-error" id="addressError">العنوان يجب أن يكون أكثر من حرفين</div>
                </div>
                <div class="form-group">
                    <label for="phone">رقم الهاتف</label>
                    <input type="tel" id="phone" required pattern="^(05|06|07)[0-9]{8}$">
                    <div class="validation-error" id="phoneError">رقم الهاتف يجب أن يكون 10 أرقام ويبدأ بـ 05 أو 06 أو 07</div>
                </div>
                <div class="form-group">
                    <label for="checkoutState">الولاية</label>
                    <select id="checkoutState" required>
                        <option value="">اختر الولاية</option>
                        <!-- سيتم ملء الولايات ديناميكياً -->
                    </select>
                    <div class="validation-error" id="stateError">يرجى اختيار الولاية</div>
                </div>
                <div class="form-group">
                    <label for="checkoutDeliveryType">نوع التوصيل</label>
                    <select id="checkoutDeliveryType" required>
                        <option value="home">إلى المنزل</option>
                        <option value="office">إلى المكتب</option>
                    </select>
                </div>
                <div class="order-summary" id="checkoutSummary">
                    <!-- سيتم ملء ملخص الطلب ديناميكياً -->
                </div>
                <button class="submit-order" id="submitOrder">تأكيد الطلب</button>
            </div>
        </div>
    </div>
    
    <!-- تذييل الصفحة -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>عن المتجر</h3>
                <p>متجرنا الإلكتروني يوفر لك أفضل المنتجات بأفضل الأسعار مع خدمة توصيل سريعة وموثوقة.</p>
            </div>
            <div class="footer-section">
                <h3>روابط سريعة</h3>
                <ul>
                    <li><a href="#">الرئيسية</a></li>
                    <li><a href="#">منتجاتنا</a></li>
                    <li><a href="#">عن المتجر</a></li>
                    <li><a href="#">اتصل بنا</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>معلومات الاتصال</h3>
                <ul>
                    <li>هاتف: 0551234567</li>
                    <li>البريد الإلكتروني: info@mystore.com</li>
                    <li>العنوان: الجزائر العاصمة</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>جميع الحقوق محفوظة &copy; 2023 متجرنا</p>
        </div>
    </footer>

    <script>
        // بيانات الترجمة
        const translations = {
            ar: {
                searchPlaceholder: "ابحث عن المنتجات...",
                all: "الكل",
                productsTitle: "منتجاتنا",
                cartTitle: "سلة التسوق",
                checkout: "إتمام الطلب",
                firstName: "الاسم",
                lastName: "اللقب",
                address: "العنوان",
                phone: "رقم الهاتف",
                confirmOrder: "تأكيد الطلب",
                subtotal: "المجموع الجزئي",
                delivery: "التوصيل",
                total: "المجموع الكلي",
                addToCart: "إضافة إلى السلة",
                state: "الولاية",
                deliveryType: "نوع التوصيل",
                toHome: "إلى المنزل",
                toOffice: "إلى المكتب",
                quantity: "الكمية",
                emptyCart: "السلة فارغة",
                completePurchase: "إتمام الشراء",
                orderSent: "تم إرسال طلبك بنجاح! سنتصل بك قريباً.",
                chooseState: "يرجى اختيار الولاية",
                login: "تسجيل الدخول",
                register: "إنشاء حساب",
                welcome: "مرحباً",
                logout: "تسجيل الخروج",
                firstNameError: "الاسم يجب أن يكون أكثر من حرفين",
                lastNameError: "اللقب يجب أن يكون أكثر من حرفين",
                addressError: "العنوان يجب أن يكون أكثر من حرفين",
                phoneError: "رقم الهاتف يجب أن يكون 10 أرقام ويبدأ بـ 05 أو 06 أو 07",
                stateError: "يرجى اختيار الولاية"
            },
            fr: {
                searchPlaceholder: "Rechercher des produits...",
                all: "Tous",
                productsTitle: "Nos produits",
                cartTitle: "Panier",
                checkout: "Finaliser la commande",
                firstName: "Prénom",
                lastName: "Nom",
                address: "Adresse",
                phone: "Numéro de téléphone",
                confirmOrder: "Confirmer la commande",
                subtotal: "Sous-total",
                delivery: "Livraison",
                total: "Total",
                addToCart: "Ajouter au panier",
                state: "État",
                deliveryType: "Type de livraison",
                toHome: "À domicile",
                toOffice: "Au bureau",
                quantity: "Quantité",
                emptyCart: "Panier vide",
                completePurchase: "Finaliser l'achat",
                orderSent: "Votre commande a été envoyée avec succès! Nous vous contacterons bientôt.",
                chooseState: "Veuillez choisir l'état",
                login: "Connexion",
                register: "Créer un compte",
                welcome: "Bienvenue",
                logout: "Déconnexion",
                firstNameError: "Le prénom doit contenir plus de 2 caractères",
                lastNameError: "Le nom doit contenir plus de 2 caractères",
                addressError: "L'adresse doit contenir plus de 2 caractères",
                phoneError: "Le numéro de téléphone doit contenir 10 chiffres et commencer par 05, 06 ou 07",
                stateError: "Veuillez choisir l'état"
            },
            en: {
                searchPlaceholder: "Search for products...",
                all: "All",
                productsTitle: "Our Products",
                cartTitle: "Shopping Cart",
                checkout: "Checkout",
                firstName: "First Name",
                lastName: "Last Name",
                address: "Address",
                phone: "Phone Number",
                confirmOrder: "Confirm Order",
                subtotal: "Subtotal",
                delivery: "Delivery",
                total: "Total",
                addToCart: "Add to Cart",
                state: "State",
                deliveryType: "Delivery Type",
                toHome: "To Home",
                toOffice: "To Office",
                quantity: "Quantity",
                emptyCart: "Cart is empty",
                completePurchase: "Complete Purchase",
                orderSent: "Your order has been sent successfully! We will contact you soon.",
                chooseState: "Please choose state",
                login: "Login",
                register: "Register",
                welcome: "Welcome",
                logout: "Logout",
                firstNameError: "First name must be more than 2 characters",
                lastNameError: "Last name must be more than 2 characters",
                addressError: "Address must be more than 2 characters",
                phoneError: "Phone number must be 10 digits and start with 05, 06 or 07",
                stateError: "Please choose state"
            }
        };

        // جميع ولايات الجزائر (58 ولاية)
        const algerianStates = [
            "أدرار", "الشلف", "الأغواط", "أم البواقي", "باتنة", "بجاية", "بسكرة", "بشار", "البليدة", "البويرة",
            "تمنراست", "تبسة", "تلمسان", "تيارت", "تيزي وزو", "الجزائر", "الجلفة", "جيجل", "سطيف", "سعيدة",
            "سكيكدة", "سيدي بلعباس", "عنابة", "قالمة", "قسنطينة", "المدية", "مستغانم", "المسيلة", "معسكر", "ورقلة",
            "وهران", "البيض", "إليزي", "برج بوعريريج", "بومرداس", "الطارف", "تيندوف", "تيسمسيلت", "الوادي", "خنشلة",
            "سوق أهراس", "تيبازة", "ميلة", "عين الدفلى", "النعامة", "عين تموشنت", "غرداية", "غليزان", "تيميمون", "برج باجي مختار",
            "أولاد جلال", "بني عباس", "عين صالح", "عين قزام", "تقرت", "جانت", "المغير", "المنيعة"
        ];

        // إنشاء صور افتراضية
        function createProductImage(text, width = 300, height = 200) {
            return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(`
                <svg width="${width}" height="${height}" xmlns="http://www.w3.org/2000/svg">
                    <rect width="100%" height="100%" fill="#f5f5f5"/>
                    <text x="50%" y="50%" font-family="Arial" font-size="16" text-anchor="middle" dy=".3em" fill="#777">${text}</text>
                </svg>
            `)}`;
        }

        // بيانات التصنيفات
        let categories = JSON.parse(localStorage.getItem('categories')) || [
            { id: 1, name: "الكترونيات", name_fr: "Électronique", name_en: "Electronics", value: "electronics" },
            { id: 2, name: "ملابس", name_fr: "Vêtements", name_en: "Clothing", value: "clothing" },
            { id: 3, name: "منزلية", name_fr: "Articles ménagers", name_en: "Home", value: "home" },
            { id: 4, name: "أجهزة كهربائية", name_fr: "Appareils électroménagers", name_en: "Appliances", value: "appliances" },
            { id: 5, name: "ألعاب", name_fr: "Jouets", name_en: "Toys", value: "toys" },
            { id: 6, name: "كتب", name_fr: "Livres", name_en: "Books", value: "books" }
        ];

        // بيانات المنتجات
        let products = JSON.parse(localStorage.getItem('products')) || [
            {
                id: 1,
                name: "هاتف ذكي",
                name_fr: "Smartphone",
                name_en: "Smartphone",
                description: "هاتف ذكي حديث بشاشة كبيرة وكاميرا مزدوجة وبطارية طويلة الأمد.",
                description_fr: "Smartphone moderne avec grand écran, double caméra et batterie longue durée.",
                description_en: "Modern smartphone with large screen, dual camera and long-lasting battery.",
                price: 35000,
                category: "electronics",
                image: createProductImage("هاتف ذكي"),
                images: [
                    createProductImage("هاتف ذكي - 1"),
                    createProductImage("هاتف ذكي - 2"),
                    createProductImage("هاتف ذكي - 3")
                ],
                specifications: {
                    "الشاشة": "6.5 بوصة",
                    "الكاميرا": "48 ميجابكسل",
                    "الذاكرة": "128 جيجابايت",
                    "البطارية": "5000 مللي أمبير"
                },
                colors: ["أسود", "أزرق", "أبيض"],
                sizes: []
            },
            {
                id: 2,
                name: "لابتوب",
                name_fr: "Laptop",
                name_en: "Laptop",
                description: "لابتوب قوي وسريع مناسب للأعمال والترفيه مع معالج حديث وذاكرة كبيرة.",
                description_fr: "Laptop puissant et rapide adapté au travail et aux loisirs avec processeur moderne et grande mémoire.",
                description_en: "Powerful and fast laptop suitable for work and entertainment with modern processor and large memory.",
                price: 75000,
                category: "electronics",
                image: createProductImage("لابتوب"),
                images: [
                    createProductImage("لابتوب - 1"),
                    createProductImage("لابتوب - 2"),
                    createProductImage("لابتوب - 3")
                ],
                specifications: {
                    "المعالج": "Intel Core i7",
                    "الذاكرة": "16 جيجابايت",
                    "التخزين": "512 جيجابايت SSD",
                    "الشاشة": "15.6 بوصة"
                },
                colors: ["فضي", "أسود"],
                sizes: []
            },
            {
                id: 3,
                name: "سماعات رأس",
                name_fr: "Casque audio",
                name_en: "Headphones",
                description: "سماعات رأس لاسلكية مع إلغاء الضوضاء وجودة صوت عالية.",
                description_fr: "Casque audio sans fil avec annulation de bruit et qualité sonore élevée.",
                description_en: "Wireless headphones with noise cancellation and high sound quality.",
                price: 12000,
                category: "electronics",
                image: createProductImage("سماعات رأس"),
                images: [
                    createProductImage("سماعات رأس - 1"),
                    createProductImage("سماعات رأس - 2"),
                    createProductImage("سماعات رأس - 3")
                ],
                specifications: {
                    "النوع": "لاسلكي",
                    "البطارية": "30 ساعة",
                    "المقاومة": "إلغاء ضوضاء نشط",
                    "اللون": "أسود"
                },
                colors: ["أسود", "أبيض"],
                sizes: []
            },
            {
                id: 4,
                name: "ساعة ذكية",
                name_fr: "Montre intelligente",
                name_en: "Smartwatch",
                description: "ساعة ذكية بتقنيات متقدمة لتتبع اللياقة البدنية والاتصالات.",
                description_fr: "Montre intelligente avec technologies avancées pour le suivi de la forme physique et les communications.",
                description_en: "Smartwatch with advanced technologies for fitness tracking and communications.",
                price: 18000,
                category: "electronics",
                image: createProductImage("ساعة ذكية"),
                images: [
                    createProductImage("ساعة ذكية - 1"),
                    createProductImage("ساعة ذكية - 2"),
                    createProductImage("ساعة ذكية - 3")
                ],
                specifications: {
                    "الشاشة": "1.3 بوصة",
                    "المقاومة": "مقاومة للماء",
                    "البطارية": "7 أيام",
                    "الميزات": "تتبع النوم، معدل ضربات القلب"
                },
                colors: ["أسود", "فضي", "ذهبي"],
                sizes: []
            },
            {
                id: 5,
                name: "تيشيرت قطني",
                name_fr: "T-shirt en coton",
                name_en: "Cotton T-shirt",
                description: "تيشيرت قطني مريح ومناسب للارتداء اليومي مع تصميم عصري.",
                description_fr: "T-shirt en coton confortable et adapté à un usage quotidien avec un design moderne.",
                description_en: "Comfortable cotton T-shirt suitable for daily wear with a modern design.",
                price: 2500,
                category: "clothing",
                image: createProductImage("تيشيرت"),
                images: [
                    createProductImage("تيشيرت - 1"),
                    createProductImage("تيشيرت - 2")
                ],
                specifications: {
                    "المادة": "100% قطن",
                    "العناية": "غسل بالماكنة في درجة حرارة منخفضة",
                    "البلد": "صنع في الجزائر"
                },
                colors: ["أسود", "أبيض", "أزرق", "رمادي"],
                sizes: ["صغير", "متوسط", "كبير", "كبير جداً"]
            },
            {
                id: 6,
                name: "سجادة",
                name_fr: "Tapis",
                name_en: "Carpet",
                description: "سجادة فاخرة بملمس ناعم وتصميم أنيق يضيف لمسة جمالية لمنزلك.",
                description_fr: "Tapis luxueux avec une texture douce et un design élégant qui ajoute une touche esthétique à votre maison.",
                description_en: "Luxurious carpet with soft texture and elegant design that adds an aesthetic touch to your home.",
                price: 15000,
                category: "home",
                image: createProductImage("سجادة"),
                images: [
                    createProductImage("سجادة - 1"),
                    createProductImage("سجادة - 2")
                ],
                specifications: {
                    "المادة": "صوف طبيعي",
                    "الحجم": "2x3 متر",
                    "العناية": "تنظيف جاف فقط",
                    "البلد": "صنع في الجزائر"
                },
                colors: ["أحمر", "أزرق", "أخضر", "بني"],
                sizes: ["2x3", "3x4", "4x6"]
            }
        ];

        // بيانات الإعلانات
        let ads = JSON.parse(localStorage.getItem('ads')) || [
            {
                id: 1,
                title: "عروض خاصة",
                description: "خصم يصل إلى 50% على مجموعة من المنتجات",
                image: createProductImage("عروض خاصة", 1200, 300),
                link: "#",
                active: true
            },
            {
                id: 2,
                title: "توصيل مجاني",
                description: "استمتع بالتوصيل المجاني للطلبات فوق 5000 د.ج",
                image: createProductImage("توصيل مجاني", 1200, 300),
                link: "#",
                active: true
            }
        ];

        // بيانات المستخدمين
        let users = JSON.parse(localStorage.getItem('users')) || [
            {
                id: 1,
                name: "مدير النظام",
                email: "admin@example.com",
                password: "admin123",
                role: "admin"
            }
        ];

        // بيانات الولايات وأسعار التوصيل
        let deliveryPrices = JSON.parse(localStorage.getItem('deliveryPrices')) || {};
        
        // تهيئة أسعار التوصيل لجميع الولايات إذا لم تكن موجودة
        if (Object.keys(deliveryPrices).length === 0) {
            algerianStates.forEach(state => {
                deliveryPrices[state] = { home: 500, office: 300 };
            });
            localStorage.setItem('deliveryPrices', JSON.stringify(deliveryPrices));
        }

        // السلة - يتم تحميلها من localStorage
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let currentLanguage = localStorage.getItem('selectedLanguage') || 'ar';
        let currentCategory = 'all';
        let searchQuery = '';
        
        // المستخدم الحالي
        let currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;

        // DOM Elements
        const cartIcon = document.getElementById('cartIcon');
        const cartModal = document.getElementById('cartModal');
        const closeCart = document.getElementById('closeCart');
        const cartItems = document.getElementById('cartItems');
        const cartSubtotalPrice = document.getElementById('cartSubtotalPrice');
        const deliveryCost = document.getElementById('deliveryCost');
        const cartTotalPrice = document.getElementById('cartTotalPrice');
        const cartCount = document.querySelector('.cart-count');
        const productsGrid = document.getElementById('productsGrid');
        const checkoutModal = document.getElementById('checkoutModal');
        const closeCheckoutModal = document.getElementById('closeCheckoutModal');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const submitOrder = document.getElementById('submitOrder');
        const checkoutSummary = document.getElementById('checkoutSummary');
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const categoriesContainer = document.querySelector('.categories-container');
        const languageLinks = document.querySelectorAll('.language-bar a');
        const checkoutState = document.getElementById('checkoutState');
        const checkoutDeliveryType = document.getElementById('checkoutDeliveryType');
        const adSlider = document.getElementById('adSlider');
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        const userDropdownAuth = document.getElementById('userDropdownAuth');
        const userDropdownUser = document.getElementById('userDropdownUser');
        const dropdownLoginBtn = document.getElementById('dropdownLoginBtn');
        const dropdownRegisterBtn = document.getElementById('dropdownRegisterBtn');
        const dropdownLogoutBtn = document.getElementById('dropdownLogoutBtn');
        const dropdownUserName = document.getElementById('dropdownUserName');
        const dropdownUserAvatar = document.getElementById('dropdownUserAvatar');
        const mobileBottomNav = document.getElementById('mobileBottomNav');
        const mobileCartBtn = document.getElementById('mobileCartBtn');
        const mobileUserBtn = document.getElementById('mobileUserBtn');
        const mobileCartCount = document.getElementById('mobileCartCount');
        const adminPanelBtn = document.getElementById('adminPanelBtn');

        // تهيئة التطبيق
        function init() {
            renderProducts();
            renderCategories();
            setupEventListeners();
            updateCart();
            renderAds();
            updateUserInterface();
            setupMobileNav();
            setupStickySearch();
            updateAdminPanelButton();
            
            // حفظ البيانات في localStorage
            localStorage.setItem('products', JSON.stringify(products));
            localStorage.setItem('categories', JSON.stringify(categories));
            localStorage.setItem('deliveryPrices', JSON.stringify(deliveryPrices));
            localStorage.setItem('ads', JSON.stringify(ads));
            localStorage.setItem('users', JSON.stringify(users));
            
            // ملء قائمة الولايات في نافذة الدفع
            populateCheckoutStates();
            
            // تحديث المحتوى حسب اللغة
            updateContentLanguage();
        }

        // إعداد الشريط السفلي للهواتف
        function setupMobileNav() {
            if (!mobileBottomNav) return;
            
            // تحديث عداد السلة في الشريط السفلي
            updateMobileCartCount();
            
            // أحداث الشريط السفلي
            mobileCartBtn.addEventListener('click', () => {
                cartModal.style.display = 'block';
            });
            
            mobileUserBtn.addEventListener('click', () => {
                if (currentUser) {
                    toggleUserDropdown();
                } else {
                    openAuthModal('login');
                }
            });
            
            // إخفاء وإظهار الهيدر عند التمرير
            let lastScrollTop = 0;
            const header = document.querySelector('header');
            
            window.addEventListener('scroll', () => {
                if (window.innerWidth <= 768) {
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    
                    if (scrollTop > lastScrollTop && scrollTop > 100) {
                        // التمرير لأسفل - إخفاء الهيدر
                        header.classList.add('hidden');
                    } else {
                        // التمرير لأعلى - إظهار الهيدر
                        header.classList.remove('hidden');
                    }
                    
                    lastScrollTop = scrollTop;
                }
            });
        }

        // إعداد البحث الثابت
        function setupStickySearch() {
            if (window.innerWidth > 768) return;
            
            const header = document.querySelector('header');
            const searchBar = document.querySelector('.search-bar');
            let lastScrollTop = 0;
            
            window.addEventListener('scroll', () => {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                if (scrollTop > lastScrollTop && scrollTop > 100) {
                    // التمرير لأسفل - إخفاء الهيدر وإظهار البحث
                    header.classList.add('hidden');
                    searchBar.classList.add('sticky');
                    searchBar.classList.remove('hidden');
                } else {
                    // التمرير لأعلى - إظهار الهيدر وإخفاء البحث الثابت
                    header.classList.remove('hidden');
                    searchBar.classList.remove('sticky');
                }
                
                lastScrollTop = scrollTop;
            });
        }

        // تحديث زر لوحة التحكم
        function updateAdminPanelButton() {
            if (currentUser && currentUser.role === 'admin') {
                adminPanelBtn.style.display = 'block';
            } else {
                adminPanelBtn.style.display = 'none';
            }
        }

        // تحديث عداد السلة في الشريط السفلي
        function updateMobileCartCount() {
            if (!mobileCartCount) return;
            
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            mobileCartCount.textContent = totalItems;
            mobileCartCount.style.display = totalItems > 0 ? 'flex' : 'none';
        }

        // تحديث المحتوى حسب اللغة
        function updateContentLanguage() {
            // تحديث نص البحث
            searchInput.placeholder = translations[currentLanguage].searchPlaceholder;
            
            // تحديث العناوين والنصوص الأخرى حسب الصفحة
            if (document.querySelector('.section-title')) {
                document.querySelector('.section-title').textContent = translations[currentLanguage].productsTitle;
            }
            
            // تحديث السلة
            if (typeof renderCartItems === 'function') {
                renderCartItems();
            }
            
            // تحديث التصنيفات
            if (typeof renderCategories === 'function') {
                renderCategories();
            }
            
            // تحديث المنتجات
            if (typeof renderProducts === 'function') {
                renderProducts();
            }
        }

        // عرض التصنيفات
        function renderCategories() {
            categoriesContainer.innerHTML = '';
            
            // إضافة تصنيف "الكل"
            const allCategory = document.createElement('div');
            allCategory.className = `category ${currentCategory === 'all' ? 'active' : ''}`;
            allCategory.setAttribute('data-category', 'all');
            allCategory.textContent = translations[currentLanguage].all;
            categoriesContainer.appendChild(allCategory);
            
            // إضافة التصنيفات الأخرى
            categories.forEach(category => {
                const categoryElement = document.createElement('div');
                categoryElement.className = `category ${currentCategory === category.value ? 'active' : ''}`;
                categoryElement.setAttribute('data-category', category.value);
                categoryElement.textContent = category[`name_${currentLanguage}`] || category.name;
                categoriesContainer.appendChild(categoryElement);
            });
        }

        // عرض الإعلانات
        function renderAds() {
            adSlider.innerHTML = '';
            
            const activeAds = ads.filter(ad => ad.active);
            
            if (activeAds.length === 0) {
                adSlider.innerHTML = '<div class="ad-slide active">لا توجد إعلانات نشطة</div>';
                return;
            }
            
            activeAds.forEach((ad, index) => {
                const adSlide = document.createElement('div');
                adSlide.className = `ad-slide ${index === 0 ? 'active' : ''}`;
                adSlide.innerHTML = `
                    <img src="${ad.image}" alt="${ad.title}">
                    <div class="ad-content">
                        <h3 class="ad-title">${ad.title}</h3>
                        <p class="ad-description">${ad.description}</p>
                        <button class="ad-button" data-link="${ad.link}">عرض التفاصيل</button>
                    </div>
                `;
                adSlider.appendChild(adSlide);
            });
            
            // إضافة نقاط التنقل
            const adNav = document.createElement('div');
            adNav.className = 'ad-nav';
            activeAds.forEach((ad, index) => {
                const adDot = document.createElement('div');
                adDot.className = `ad-dot ${index === 0 ? 'active' : ''}`;
                adDot.setAttribute('data-index', index);
                adNav.appendChild(adDot);
            });
            adSlider.appendChild(adNav);
            
            // بدء تمرير الإعلانات تلقائياً
            startAdSlider();
        }

        // بدء تمرير الإعلانات
        function startAdSlider() {
            let currentAdIndex = 0;
            const adSlides = document.querySelectorAll('.ad-slide');
            const adDots = document.querySelectorAll('.ad-dot');
            
            if (adSlides.length <= 1) return;
            
            setInterval(() => {
                // إخفاء الشريحة الحالية
                adSlides[currentAdIndex].classList.remove('active');
                adDots[currentAdIndex].classList.remove('active');
                
                // الانتقال للشريحة التالية
                currentAdIndex = (currentAdIndex + 1) % adSlides.length;
                
                // إظهار الشريحة الجديدة
                adSlides[currentAdIndex].classList.add('active');
                adDots[currentAdIndex].classList.add('active');
            }, 5000); // تغيير كل 5 ثواني
        }

        // تحديث واجهة المستخدم بناءً على حالة تسجيل الدخول
        function updateUserInterface() {
            if (currentUser) {
                userDropdownAuth.style.display = 'none';
                userDropdownUser.style.display = 'block';
                dropdownUserName.textContent = currentUser.name;
                
                // تحديث الأيقونة لتصبح دائرة بالحرف الأول
                const firstLetter = currentUser.name.charAt(0).toUpperCase();
                dropdownUserAvatar.textContent = firstLetter;
                dropdownUserAvatar.style.cssText = `
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    background-color: var(--primary-color);
                    color: white;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-weight: bold;
                    font-size: 18px;
                `;
                
                // تحديث أيقونة المستخدم في الهيدر
                userMenuBtn.innerHTML = `
                    <div style="
                        width: 35px;
                        height: 35px;
                        border-radius: 50%;
                        background-color: var(--primary-color);
                        color: white;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: bold;
                        font-size: 16px;
                    ">${firstLetter}</div>
                `;
            } else {
                userDropdownAuth.style.display = 'block';
                userDropdownUser.style.display = 'none';
                userMenuBtn.innerHTML = '👤';
            }
        }

        // تسجيل الدخول
        function login(email, password) {
            const user = users.find(u => u.email === email && u.password === password);
            
            if (user) {
                currentUser = user;
                localStorage.setItem('currentUser', JSON.stringify(currentUser));
                updateUserInterface();
                updateAdminPanelButton();
                closeAuthModal();
                toggleUserDropdown();
                return true;
            } else {
                document.getElementById('loginError').style.display = 'block';
                return false;
            }
        }

        // تسجيل الخروج
        function logout() {
            currentUser = null;
            localStorage.removeItem('currentUser');
            updateUserInterface();
            updateAdminPanelButton();
            toggleUserDropdown();
        }

        // إنشاء حساب جديد
        function register(name, email, password) {
            // التحقق من عدم وجود مستخدم بنفس البريد الإلكتروني
            const existingUser = users.find(u => u.email === email);
            
            if (existingUser) {
                document.getElementById('registerError').textContent = 'البريد الإلكتروني مستخدم بالفعل';
                document.getElementById('registerError').style.display = 'block';
                return false;
            }
            
            // إنشاء مستخدم جديد
            const newUser = {
                id: users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1,
                name: name,
                email: email,
                password: password,
                role: 'user'
            };
            
            users.push(newUser);
            localStorage.setItem('users', JSON.stringify(users));
            
            // تسجيل الدخول تلقائياً
            currentUser = newUser;
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
            updateUserInterface();
            updateAdminPanelButton();
            closeAuthModal();
            toggleUserDropdown();
            
            return true;
        }

        // فتح/إغلاق نافذة المستخدم
        function toggleUserDropdown() {
            userDropdown.classList.toggle('show');
        }

        // فتح نافذة تسجيل الدخول
        function openAuthModal(tab = 'login') {
            document.getElementById('authModal').style.display = 'block';
            switchAuthTab(tab);
        }

        // إغلاق نافذة تسجيل الدخول
        function closeAuthModal() {
            document.getElementById('authModal').style.display = 'none';
            document.getElementById('loginError').style.display = 'none';
            document.getElementById('registerError').style.display = 'none';
        }

        // تبديل تبويبات تسجيل الدخول
        function switchAuthTab(tab) {
            // تحديث التبويبات النشطة
            document.querySelectorAll('.auth-tab').forEach(t => {
                t.classList.remove('active');
            });
            document.querySelector(`.auth-tab[data-tab="${tab}"]`).classList.add('active');
            
            // تحديث النماذج النشطة
            document.querySelectorAll('.auth-form-content').forEach(f => {
                f.classList.remove('active');
            });
            document.getElementById(`${tab}Form`).classList.add('active');
            
            // تحديث عنوان النافذة
            document.getElementById('authModalTitle').textContent = 
                tab === 'login' ? 'تسجيل الدخول' : 'إنشاء حساب';
        }

        // ملء قائمة الولايات في نافذة الدفع
        function populateCheckoutStates() {
            checkoutState.innerHTML = '<option value="">اختر الولاية</option>';
            algerianStates.forEach(state => {
                const option = document.createElement('option');
                option.value = state;
                option.textContent = state;
                checkoutState.appendChild(option);
            });
        }

        // عرض المنتجات
        function renderProducts() {
            productsGrid.innerHTML = '';
            
            let filteredProducts = products;
            
            // تصفية حسب التصنيف
            if (currentCategory !== 'all') {
                filteredProducts = filteredProducts.filter(product => product.category === currentCategory);
            }
            
            // تصفية حسب البحث
            if (searchQuery) {
                filteredProducts = filteredProducts.filter(product => {
                    const name = product[`name_${currentLanguage}`] || product.name;
                    return name.toLowerCase().includes(searchQuery.toLowerCase());
                });
            }
            
            if (filteredProducts.length === 0) {
                productsGrid.innerHTML = `<div class="no-products">${currentLanguage === 'ar' ? 'لا توجد منتجات' : currentLanguage === 'fr' ? 'Aucun produit trouvé' : 'No products found'}</div>`;
                return;
            }
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                const name = product[`name_${currentLanguage}`] || product.name;
                productCard.innerHTML = `
                    <div class="product-image">
                        <img src="${product.image}" alt="${name}">
                    </div>
                    <div class="product-info">
                        <div class="product-name">${name}</div>
                        <div class="product-price">${product.price} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}</div>
                        <button class="add-to-cart-btn" data-id="${product.id}">${translations[currentLanguage].addToCart}</button>
                    </div>
                `;
                productsGrid.appendChild(productCard);
                
                // إضافة حدث النقر على المنتج - فتح صفحة المنتج
                productCard.addEventListener('click', function(e) {
                    // التأكد من أن النقر لم يكن على زر الإضافة إلى السلة
                    if (!e.target.classList.contains('add-to-cart-btn')) {
                        // فتح صفحة المنتج في نافذة جديدة
                        window.open(`product.html?id=${product.id}`, '_blank');
                    }
                });
                
                // إضافة حدث النقر على زر الإضافة إلى السلة
                const addToCartBtn = productCard.querySelector('.add-to-cart-btn');
                addToCartBtn.addEventListener('click', function(e) {
                    e.stopPropagation(); // منع انتشار الحدث إلى العنصر الأب
                    addToCart(product.id);
                });
            });
        }

        // إضافة منتج إلى السلة
        function addToCart(productId, quantity = 1) {
            const product = products.find(p => p.id === productId);
            if (!product) return;
            
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: product.id,
                    name: product[`name_${currentLanguage}`] || product.name,
                    price: product.price,
                    image: product.image,
                    quantity: quantity
                });
            }
            
            updateCart();
        }

        // تحديث السلة
        function updateCart() {
            // حفظ السلة في localStorage
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // تحديث عدد العناصر في السلة
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;
            
            // تحديث عداد السلة في الشريط السفلي
            updateMobileCartCount();
            
            // تحديث عرض السلة
            renderCartItems();
            
            // حساب تكلفة التوصيل بناءً على الولاية ونوع التوصيل
            let deliveryTotal = 0;
            
            // تجميع المنتجات حسب الولاية ونوع التوصيل
            const deliveryGroups = {};
            cart.forEach(item => {
                if (item.state && item.deliveryType) {
                    const key = `${item.state}-${item.deliveryType}`;
                    if (!deliveryGroups[key]) {
                        deliveryGroups[key] = {
                            state: item.state,
                            deliveryType: item.deliveryType,
                            items: []
                        };
                    }
                    deliveryGroups[key].items.push(item);
                }
            });
            
            // حساب التوصيل لكل مجموعة
            Object.values(deliveryGroups).forEach(group => {
                if (deliveryPrices[group.state]) {
                    deliveryTotal += deliveryPrices[group.state][group.deliveryType];
                }
            });
            
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const total = subtotal + deliveryTotal;
            
            cartSubtotalPrice.textContent = `${subtotal} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}`;
            deliveryCost.textContent = `${deliveryTotal} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}`;
            cartTotalPrice.textContent = `${total} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}`;
        }

        // عرض عناصر السلة
        function renderCartItems() {
            cartItems.innerHTML = '';
            
            if (cart.length === 0) {
                cartItems.innerHTML = `<p>${translations[currentLanguage].emptyCart}</p>`;
                return;
            }
            
            cart.forEach(item => {
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                
                let deliveryInfo = '';
                if (item.state) {
                    deliveryInfo = `
                        <div class="cart-item-delivery-info">
                            <div>${translations[currentLanguage].state}: ${item.state}</div>
                            <div>${translations[currentLanguage].deliveryType}: ${item.deliveryType === 'home' ? translations[currentLanguage].toHome : translations[currentLanguage].toOffice}</div>
                            <div>${translations[currentLanguage].delivery}: ${item.deliveryPrice} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}</div>
                        </div>
                    `;
                }
                
                cartItem.innerHTML = `
                    <div class="cart-item-image" data-id="${item.id}">
                        <img src="${item.image}" alt="${item.name}">
                    </div>
                    <div class="cart-item-details">
                        <div class="cart-item-name" data-id="${item.id}">${item.name}</div>
                        <div class="cart-item-price">${item.price} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}</div>
                        ${deliveryInfo}
                        <div class="cart-item-quantity">
                            <button class="quantity-btn decrease" data-id="${item.id}">-</button>
                            <input type="number" class="quantity-input" value="${item.quantity}" min="1" data-id="${item.id}">
                            <button class="quantity-btn increase" data-id="${item.id}">+</button>
                        </div>
                        <button class="remove-item" data-id="${item.id}">${currentLanguage === 'ar' ? 'إزالة' : currentLanguage === 'fr' ? 'Supprimer' : 'Remove'}</button>
                    </div>
                `;
                cartItems.appendChild(cartItem);
            });
            
            // تحديث عنوان السلة
            document.querySelector('.cart-header h2').textContent = translations[currentLanguage].cartTitle;
            document.querySelector('.checkout-btn').textContent = translations[currentLanguage].completePurchase;
            
            // إضافة الأحداث لأزرار الكمية والإزالة
            const decreaseBtns = cartItems.querySelectorAll('.decrease');
            const increaseBtns = cartItems.querySelectorAll('.increase');
            const quantityInputs = cartItems.querySelectorAll('.quantity-input');
            const removeBtns = cartItems.querySelectorAll('.remove-item');
            
            decreaseBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = parseInt(btn.getAttribute('data-id'));
                    updateQuantity(id, -1);
                });
            });
            
            increaseBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = parseInt(btn.getAttribute('data-id'));
                    updateQuantity(id, 1);
                });
            });
            
            quantityInputs.forEach(input => {
                input.addEventListener('change', () => {
                    const id = parseInt(input.getAttribute('data-id'));
                    const newQuantity = parseInt(input.value);
                    if (newQuantity < 1) {
                        input.value = 1;
                        updateQuantity(id, 0, 1);
                    } else {
                        updateQuantity(id, 0, newQuantity);
                    }
                });
            });
            
            removeBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = parseInt(btn.getAttribute('data-id'));
                    removeFromCart(id);
                });
            });
            
            // إضافة الأحداث للذهاب إلى صفحة المنتج
            const cartItemImages = cartItems.querySelectorAll('.cart-item-image');
            const cartItemNames = cartItems.querySelectorAll('.cart-item-name');
            
            cartItemImages.forEach(image => {
                image.addEventListener('click', () => {
                    const id = parseInt(image.getAttribute('data-id'));
                    goToProductPage(id);
                });
            });
            
            cartItemNames.forEach(name => {
                name.addEventListener('click', () => {
                    const id = parseInt(name.getAttribute('data-id'));
                    goToProductPage(id);
                });
            });
        }

        // الذهاب إلى صفحة المنتج
        function goToProductPage(productId) {
            window.open(`product.html?id=${productId}`, '_blank');
        }

        // تحديث كمية المنتج في السلة
        function updateQuantity(productId, change, newQuantity = null) {
            const item = cart.find(item => item.id === productId);
            if (!item) return;
            
            if (newQuantity !== null) {
                item.quantity = newQuantity;
            } else {
                item.quantity += change;
                if (item.quantity < 1) item.quantity = 1;
            }
            
            updateCart();
        }

        // إزالة منتج من السلة
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCart();
        }

        // فتح نافذة الدفع
        function openCheckoutModal() {
            if (cart.length === 0) {
                alert(translations[currentLanguage].emptyCart);
                return;
            }
            
            // تحديث عناوين النموذج
            document.querySelector('.checkout-modal-header h2').textContent = translations[currentLanguage].checkout;
            document.getElementById('submitOrder').textContent = translations[currentLanguage].confirmOrder;
            
            // تحديث تسميات الحقول
            document.querySelector('label[for="firstName"]').textContent = translations[currentLanguage].firstName;
            document.querySelector('label[for="lastName"]').textContent = translations[currentLanguage].lastName;
            document.querySelector('label[for="address"]').textContent = translations[currentLanguage].address;
            document.querySelector('label[for="phone"]').textContent = translations[currentLanguage].phone;
            document.querySelector('label[for="checkoutState"]').textContent = translations[currentLanguage].state;
            document.querySelector('label[for="checkoutDeliveryType"]').textContent = translations[currentLanguage].deliveryType;
            
            // تحديث رسائل الخطأ
            document.getElementById('firstNameError').textContent = translations[currentLanguage].firstNameError;
            document.getElementById('lastNameError').textContent = translations[currentLanguage].lastNameError;
            document.getElementById('addressError').textContent = translations[currentLanguage].addressError;
            document.getElementById('phoneError').textContent = translations[currentLanguage].phoneError;
            document.getElementById('stateError').textContent = translations[currentLanguage].stateError;
            
            // تحديث ملخص الطلب
            updateCheckoutSummary();
            
            checkoutModal.style.display = 'block';
        }

        // تحديث ملخص الطلب في نافذة الدفع
        function updateCheckoutSummary() {
            let summaryHTML = `<h3>${translations[currentLanguage].checkout}</h3>`;
            let subtotal = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                
                summaryHTML += `
                    <div class="summary-item">
                        <span>${item.name} (${item.quantity})</span>
                        <span>${itemTotal} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}</span>
                    </div>
                `;
            });
            
            // حساب تكلفة التوصيل بناءً على الولاية المحددة
            const state = checkoutState.value;
            const deliveryType = checkoutDeliveryType.value;
            let deliveryTotal = 0;
            
            if (state && deliveryPrices[state]) {
                deliveryTotal = deliveryPrices[state][deliveryType];
                summaryHTML += `
                    <div class="summary-item">
                        <span>${translations[currentLanguage].delivery}</span>
                        <span>${deliveryTotal} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}</span>
                    </div>
                `;
            }
            
            const total = subtotal + deliveryTotal;
            
            summaryHTML += `
                <div class="summary-item">
                    <span>${translations[currentLanguage].subtotal}</span>
                    <span>${subtotal} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}</span>
                </div>
                <div class="summary-total">
                    <span>${translations[currentLanguage].total}</span>
                    <span>${total} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}</span>
                </div>
            `;
            
            checkoutSummary.innerHTML = summaryHTML;
        }

        // التحقق من صحة نموذج الطلب
        function validateOrderForm(firstName, lastName, address, phone, state) {
            let isValid = true;
            let errorMessage = '';
            
            // التحقق من الاسم (أكثر من حرفين)
            if (firstName.length < 3) {
                errorMessage += translations[currentLanguage].firstNameError + '\n';
                isValid = false;
            }
            
            // التحقق من اللقب (أكثر من حرفين)
            if (lastName.length < 3) {
                errorMessage += translations[currentLanguage].lastNameError + '\n';
                isValid = false;
            }
            
            // التحقق من العنوان (أكثر من حرفين)
            if (address.length < 3) {
                errorMessage += translations[currentLanguage].addressError + '\n';
                isValid = false;
            }
            
            // التحقق من رقم الهاتف (10 أرقام تبدأ بـ 05 أو 06 أو 07)
            const phoneRegex = /^(05|06|07)[0-9]{8}$/;
            if (!phoneRegex.test(phone)) {
                errorMessage += translations[currentLanguage].phoneError + '\n';
                isValid = false;
            }
            
            // التحقق من الولاية
            if (!state) {
                errorMessage += translations[currentLanguage].stateError + '\n';
                isValid = false;
            }
            
            if (!isValid) {
                alert(errorMessage);
            }
            
            return isValid;
        }

        // إرسال الطلب
        function submitOrderHandler() {
            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const address = document.getElementById('address').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const state = checkoutState.value;
            const deliveryType = checkoutDeliveryType.value;
            
            // التحقق من صحة البيانات
            if (!validateOrderForm(firstName, lastName, address, phone, state)) {
                return;
            }
            
            // جمع معلومات الطلب
            const order = {
                customer: {
                    firstName,
                    lastName,
                    address,
                    phone,
                    state,
                    deliveryType
                },
                items: [...cart],
                subtotal: cart.reduce((total, item) => total + (item.price * item.quantity), 0),
                delivery: deliveryPrices[state] ? deliveryPrices[state][deliveryType] : 0,
                total: cart.reduce((total, item) => total + (item.price * item.quantity), 0) + (deliveryPrices[state] ? deliveryPrices[state][deliveryType] : 0),
                date: new Date().toLocaleString(),
                status: 'pending'
            };
            
            // حفظ الطلب في localStorage
            const orders = JSON.parse(localStorage.getItem('orders')) || [];
            orders.push(order);
            localStorage.setItem('orders', JSON.stringify(orders));
            
            alert(translations[currentLanguage].orderSent);
            
            // إغلاق نافذة الدفع وتفريغ السلة
            checkoutModal.style.display = 'none';
            cart = [];
            updateCart();
            
            // إعادة تعيين النموذج
            document.getElementById('firstName').value = '';
            document.getElementById('lastName').value = '';
            document.getElementById('address').value = '';
            document.getElementById('phone').value = '';
            checkoutState.value = '';
            checkoutDeliveryType.value = 'home';
        }

        // تغيير اللغة
        function changeLanguage(lang) {
            currentLanguage = lang;
            localStorage.setItem('selectedLanguage', lang);
            
            // تحديث رابط اللغة النشط
            languageLinks.forEach(link => {
                if (link.getAttribute('data-lang') === lang) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
            
            // تحديث المحتوى حسب اللغة
            updateContentLanguage();
        }

        // تغيير التصنيف
        function changeCategory(category) {
            currentCategory = category;
            
            // تحديث التصنيف النشط
            document.querySelectorAll('.category').forEach(cat => {
                if (cat.getAttribute('data-category') === category) {
                    cat.classList.add('active');
                } else {
                    cat.classList.remove('active');
                }
            });
            
            // إعادة عرض المنتجات
            renderProducts();
        }

        // البحث عن المنتجات
        function searchProducts() {
            searchQuery = searchInput.value.trim();
            renderProducts();
        }

        // إعداد الأحداث
        function setupEventListeners() {
            // أحداث زر المستخدم
            userMenuBtn.addEventListener('click', toggleUserDropdown);
            
            // زر لوحة التحكم
            adminPanelBtn.addEventListener('click', () => {
                window.location.href = 'admin.html';
            });
            
            // إغلاق نافذة المستخدم عند النقر خارجها
            document.addEventListener('click', (e) => {
                if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.remove('show');
                }
            });
            
            // أحداث النافذة المنبثقة للمستخدم
            dropdownLoginBtn.addEventListener('click', () => {
                openAuthModal('login');
                userDropdown.classList.remove('show');
            });
            
            dropdownRegisterBtn.addEventListener('click', () => {
                openAuthModal('register');
                userDropdown.classList.remove('show');
            });
            
            dropdownLogoutBtn.addEventListener('click', () => {
                logout();
                userDropdown.classList.remove('show');
            });
            
            // أحداث تسجيل الدخول
            document.getElementById('closeAuthModal').addEventListener('click', closeAuthModal);
            
            document.getElementById('loginSubmit').addEventListener('click', () => {
                const email = document.getElementById('loginEmail').value;
                const password = document.getElementById('loginPassword').value;
                login(email, password);
            });
            
            document.getElementById('registerSubmit').addEventListener('click', () => {
                const name = document.getElementById('registerName').value;
                const email = document.getElementById('registerEmail').value;
                const password = document.getElementById('registerPassword').value;
                const confirmPassword = document.getElementById('registerConfirmPassword').value;
                
                if (password !== confirmPassword) {
                    document.getElementById('registerError').textContent = 'كلمات المرور غير متطابقة';
                    document.getElementById('registerError').style.display = 'block';
                    return;
                }
                
                register(name, email, password);
            });
            
            // أحداث التبويبات
            document.querySelectorAll('.auth-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabName = tab.getAttribute('data-tab');
                    switchAuthTab(tabName);
                });
            });
            
            // أحداث السلة
            cartIcon.addEventListener('click', () => {
                cartModal.style.display = 'block';
            });
            
            closeCart.addEventListener('click', () => {
                cartModal.style.display = 'none';
            });
            
            // أحداث نافذة الدفع
            checkoutBtn.addEventListener('click', openCheckoutModal);
            
            closeCheckoutModal.addEventListener('click', () => {
                checkoutModal.style.display = 'none';
            });
            
            submitOrder.addEventListener('click', submitOrderHandler);
            
            // أحداث اللغات
            languageLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const lang = e.target.getAttribute('data-lang');
                    changeLanguage(lang);
                });
            });
            
            // أحداث التصنيفات
            categoriesContainer.addEventListener('click', (e) => {
                if (e.target.classList.contains('category')) {
                    const categoryValue = e.target.getAttribute('data-category');
                    changeCategory(categoryValue);
                }
            });
            
            // أحداث البحث
            searchButton.addEventListener('click', searchProducts);
            searchInput.addEventListener('keyup', (e) => {
                if (e.key === 'Enter') {
                    searchProducts();
                }
            });
            
            // تحديث ملخص الطلب عند تغيير الولاية أو نوع التوصيل
            checkoutState.addEventListener('change', updateCheckoutSummary);
            checkoutDeliveryType.addEventListener('change', updateCheckoutSummary);
            
            // التحقق من صحة الحقول أثناء الكتابة
            document.getElementById('firstName').addEventListener('input', function() {
                const errorElement = document.getElementById('firstNameError');
                if (this.value.length < 3) {
                    errorElement.style.display = 'block';
                } else {
                    errorElement.style.display = 'none';
                }
            });
            
            document.getElementById('lastName').addEventListener('input', function() {
                const errorElement = document.getElementById('lastNameError');
                if (this.value.length < 3) {
                    errorElement.style.display = 'block';
                } else {
                    errorElement.style.display = 'none';
                }
            });
            
            document.getElementById('address').addEventListener('input', function() {
                const errorElement = document.getElementById('addressError');
                if (this.value.length < 3) {
                    errorElement.style.display = 'block';
                } else {
                    errorElement.style.display = 'none';
                }
            });
            
            document.getElementById('phone').addEventListener('input', function() {
                const errorElement = document.getElementById('phoneError');
                const phoneRegex = /^(05|06|07)[0-9]{8}$/;
                if (!phoneRegex.test(this.value)) {
                    errorElement.style.display = 'block';
                } else {
                    errorElement.style.display = 'none';
                }
            });
            
            checkoutState.addEventListener('change', function() {
                const errorElement = document.getElementById('stateError');
                if (!this.value) {
                    errorElement.style.display = 'block';
                } else {
                    errorElement.style.display = 'none';
                }
            });
            
            // إغلاق النوافذ بالنقر خارجها
            window.addEventListener('click', (e) => {
                if (e.target === checkoutModal) {
                    checkoutModal.style.display = 'none';
                }
                if (e.target === cartModal) {
                    cartModal.style.display = 'none';
                }
                if (e.target === document.getElementById('authModal')) {
                    closeAuthModal();
                }
            });
        }

        // بدء التطبيق
        init();
    </script>
</body>
</html>