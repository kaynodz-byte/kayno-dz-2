<?php
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = intval($_GET['id']);
$product = getProductById($product_id);
$current_language = isset($_SESSION['language']) ? $_SESSION['language'] : 'ar';

if (!$product) {
    die('المنتج غير موجود');
}

// فك تشفير البيانات JSON
$product['specifications'] = json_decode($product['specifications'] ?? '{}', true);
$product['colors'] = json_decode($product['colors'] ?? '[]', true);
$product['sizes'] = json_decode($product['sizes'] ?? '[]', true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المنتج - متجرنا</title>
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
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .back-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: var(--dark-color);
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .logo a {
            text-decoration: none;
            color: inherit;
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
        
        .admin-panel-btn .user-menu-btn {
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
        
        .admin-panel-btn .user-menu-btn:hover {
            background-color: rgba(0, 0, 0, 0.1);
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
        
        /* قسم تفاصيل المنتج */
        .product-details-section {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .product-details-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        @media (min-width: 768px) {
            .product-details-container {
                flex-direction: row;
            }
        }
        
        .product-images {
            flex: 1;
        }
        
        .product-info-details {
            flex: 1;
        }
        
        .main-product-image {
            width: 100%;
            height: 400px;
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-size: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        
        .main-product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-thumbnails {
            display: flex;
            gap: 10px;
            overflow-x: auto;
        }
        
        .product-thumbnail {
            width: 80px;
            height: 80px;
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-size: 12px;
            border-radius: 4px;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.3s ease;
            flex-shrink: 0;
            overflow: hidden;
        }
        
        .product-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-thumbnail.active {
            opacity: 1;
            border: 2px solid var(--primary-color);
        }
        
        .product-name {
            font-size: 28px;
            margin-bottom: 15px;
            color: var(--secondary-color);
        }
        
        .product-price {
            font-size: 24px;
            color: var(--accent-color);
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .product-options {
            margin-bottom: 25px;
        }
        
        .option-group {
            margin-bottom: 20px;
        }
        
        .option-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }
        
        .color-options, .size-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .color-option, .size-option {
            padding: 8px 15px;
            border: 2px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .color-option.selected, .size-option.selected {
            border-color: var(--primary-color);
            background-color: var(--primary-color);
            color: white;
        }
        
        .color-option {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            padding: 0;
        }
        
        .color-option.selected::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-weight: bold;
        }
        
        .delivery-options {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        .option-group {
            margin-bottom: 15px;
        }
        
        .option-label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        select, input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .delivery-price-display {
            background-color: #e8f4fc;
            padding: 10px;
            border-radius: 4px;
            margin-top: 10px;
            display: none;
        }
        
        .delivery-price-display.show {
            display: block;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .quantity-selector label {
            margin-left: 10px;
            font-weight: bold;
        }
        
        .product-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .add-to-cart-btn {
            flex: 2;
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        
        .add-to-cart-btn:hover {
            background-color: #2980b9;
        }
        
        .buy-now-btn {
            flex: 1;
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        
        .buy-now-btn:hover {
            background-color: #27ae60;
        }
        
        /* قسم الوصف والمواصفات المحسن */
        .product-details-expandable {
            margin-top: 20px;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-height: 70px;
            cursor: pointer;
            background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #eaeaea;
            position: relative;
        }
        
        .product-details-expandable::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .product-details-expandable.expanded::before {
            transform: scaleX(1);
        }
        
        .product-details-expandable.expanded {
            max-height: 800px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }
        
        .product-details-expandable:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }
        
        .product-details-header {
            background: transparent;
            padding: 18px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        
        .product-details-header h3 {
            margin: 0;
            color: var(--secondary-color);
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .product-details-header h3::before {
            content: 'ℹ️';
            font-size: 16px;
        }
        
        .expand-icon {
            font-size: 16px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: var(--primary-color);
            background: rgba(52, 152, 219, 0.1);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-details-expandable.expanded .expand-icon {
            transform: rotate(180deg);
            background: var(--primary-color);
            color: white;
        }
        
        .product-details-content {
            padding: 0 25px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.5s ease;
            padding-bottom: 0;
        }
        
        .product-details-expandable.expanded .product-details-content {
            opacity: 1;
            max-height: 1000px;
            padding-bottom: 30px;
        }
        
        .description-section, .specifications-section {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .product-details-expandable.expanded .description-section {
            animation-delay: 0.1s;
        }
        
        .product-details-expandable.expanded .specifications-section {
            animation-delay: 0.2s;
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .description-section h3, .specifications-section h3 {
            margin-bottom: 18px;
            color: var(--primary-color);
            font-size: 18px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            position: relative;
            display: inline-block;
        }
        
        .description-section h3::after, .specifications-section h3::after {
            content: '';
            position: absolute;
            bottom: -2px;
            right: 0;
            width: 40px;
            height: 2px;
            background: var(--accent-color);
        }
        
        .product-description {
            margin-bottom: 0;
            line-height: 1.8;
            font-size: 16px;
            color: #555;
            text-align: justify;
        }
        
        .specifications-list {
            display: grid;
            gap: 12px;
        }
        
        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 15px;
            border-radius: 8px;
            background: #f8fafc;
            transition: all 0.3s ease;
            border-right: 3px solid transparent;
        }
        
        .spec-item:hover {
            background: #edf2f7;
            border-right: 3px solid var(--primary-color);
            transform: translateX(-5px);
        }
        
        .spec-name {
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .spec-value {
            color: #666;
            font-weight: 500;
        }
        
        /* تأثيرات إضافية للفأرة */
        .hover-details-tooltip {
            position: absolute;
            bottom: -40px;
            right: 0;
            background: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 14px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
            pointer-events: none;
            white-space: nowrap;
            z-index: 10;
        }
        
        .hover-details-tooltip::after {
            content: '';
            position: absolute;
            top: -6px;
            right: 20px;
            width: 0;
            height: 0;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-bottom: 6px solid var(--secondary-color);
        }
        
        .product-details-expandable:hover .hover-details-tooltip {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* قسم المنتجات المقترحة */
        .suggested-products-section {
            max-width: 1200px;
            margin: 50px auto;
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
        
        .product-card .product-name {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .product-card .product-price {
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .product-card .add-to-cart-btn {
            width: 100%;
            padding: 10px;
            font-size: 14px;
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
            
            .product-details-container {
                flex-direction: column;
            }
            
            .product-actions {
                flex-direction: column;
            }
            
            .header-container {
                flex-wrap: nowrap;
            }
            
            .header-left {
                flex-shrink: 0;
            }
            
            .search-bar {
                order: 2;
                margin: 0;
                flex: 1;
            }
            
            .header-actions {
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
            
            .product-details-content {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .product-details-expandable {
                max-height: 65px;
            }
            
            .product-details-header {
                padding: 15px 20px;
            }
            
            .product-details-content {
                padding: 0 20px;
            }
            
            .spec-item {
                flex-direction: column;
                gap: 5px;
            }
            
            .spec-item:hover {
                transform: none;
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
    <!-- الهيدر -->
    <header>
        <div class="header-container">
            <div class="header-left">
                <button class="back-btn" id="backBtn">←</button>
                <div class="logo"><a href="index.html">متجرنا</a></div>
            </div>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="ابحث عن المنتجات...">
                <button id="searchButton">🔍</button>
            </div>
            <div class="header-actions">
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
    
    <!-- قسم تفاصيل المنتج -->
    <section class="product-details-section">
        <div class="product-details-container">
            <div class="product-images">
                <div class="main-product-image" id="mainProductImage">
                    <img src="" alt="صورة المنتج الرئيسية">
                </div>
                <div class="product-thumbnails" id="productThumbnails">
                    <!-- سيتم ملء الصور المصغرة ديناميكياً -->
                </div>
            </div>
            <div class="product-info-details">
                <h1 class="product-name" id="productName">اسم المنتج</h1>
                <div class="product-price" id="productPrice">0 د.ج</div>
                
                <!-- خيارات الألوان والمقاسات -->
                <div class="product-options" id="productOptions">
                    <!-- سيتم ملء خيارات الألوان والمقاسات ديناميكياً -->
                </div>
                
                <div class="delivery-options">
                    <div class="option-group">
                        <label class="option-label">الولاية:</label>
                        <select id="productState">
                            <option value="">اختر الولاية</option>
                            <!-- سيتم ملء الولايات ديناميكياً -->
                        </select>
                    </div>
                    
                    <div class="option-group">
                        <label class="option-label">نوع التوصيل:</label>
                        <select id="deliveryType">
                            <option value="home">إلى المنزل</option>
                            <option value="office">إلى المكتب</option>
                        </select>
                    </div>
                    
                    <div class="delivery-price-display" id="deliveryPriceDisplay">
                        سعر التوصيل: <span id="deliveryPriceValue">0</span> د.ج
                    </div>
                </div>
                
                <div class="quantity-selector">
                    <label for="productQuantity">الكمية:</label>
                    <input type="number" id="productQuantity" value="1" min="1">
                </div>
                
                <div class="product-actions">
                    <button class="add-to-cart-btn" id="addToCartBtn">إضافة إلى السلة</button>
                    <button class="buy-now-btn" id="buyNowBtn">شراء الآن</button>
                </div>
                
                <!-- قسم الوصف والمواصفات المحسن -->
                <div class="product-details-expandable" id="productDetailsExpandable">
                    <div class="product-details-header">
                        <h3>تفاصيل المنتج</h3>
                        <span class="expand-icon">▼</span>
                        <div class="hover-details-tooltip">انقر لعرض التفاصيل</div>
                    </div>
                    <div class="product-details-content">
                        <div class="description-section">
                            <h3>وصف المنتج</h3>
                            <p class="product-description" id="productDescription">وصف المنتج</p>
                        </div>
                        <div class="specifications-section" id="specificationsSection">
                            <h3>المواصفات</h3>
                            <div class="specifications-list" id="specificationsList">
                                <!-- سيتم ملء المواصفات ديناميكياً -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- قسم المنتجات المقترحة -->
    <section class="suggested-products-section">
        <h2 class="section-title">منتجات قد تعجبك</h2>
        <div class="products-grid" id="suggestedProductsGrid">
            <!-- سيتم ملء المنتجات المقترحة ديناميكياً -->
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
                    <li><a href="index.html">الرئيسية</a></li>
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
                stateError: "يرجى اختيار الولاية",
                description: "وصف المنتج",
                specifications: "المواصفات",
                color: "اللون",
                size: "المقاس",
                suggestedProducts: "منتجات قد تعجبك"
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
                stateError: "Veuillez choisir l'état",
                description: "Description du produit",
                specifications: "Spécifications",
                color: "Couleur",
                size: "Taille",
                suggestedProducts: "Produits susceptibles de vous plaire"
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
                stateError: "Please choose state",
                description: "Product Description",
                specifications: "Specifications",
                color: "Color",
                size: "Size",
                suggestedProducts: "You might also like"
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

        // بيانات التطبيق
        let products = JSON.parse(localStorage.getItem('products')) || [];
        let deliveryPrices = JSON.parse(localStorage.getItem('deliveryPrices')) || {};
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let currentProduct = null;
        let currentDeliveryPrice = 0;
        let currentLanguage = localStorage.getItem('selectedLanguage') || 'ar';
        let selectedColor = null;
        let selectedSize = null;

        // DOM Elements
        const backBtn = document.getElementById('backBtn');
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const mainProductImage = document.getElementById('mainProductImage');
        const productThumbnails = document.getElementById('productThumbnails');
        const productName = document.getElementById('productName');
        const productPrice = document.getElementById('productPrice');
        const productDescription = document.getElementById('productDescription');
        const specificationsList = document.getElementById('specificationsList');
        const productOptions = document.getElementById('productOptions');
        const productState = document.getElementById('productState');
        const deliveryType = document.getElementById('deliveryType');
        const deliveryPriceDisplay = document.getElementById('deliveryPriceDisplay');
        const deliveryPriceValue = document.getElementById('deliveryPriceValue');
        const productQuantity = document.getElementById('productQuantity');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const buyNowBtn = document.getElementById('buyNowBtn');
        const suggestedProductsGrid = document.getElementById('suggestedProductsGrid');
        const cartIcon = document.getElementById('cartIcon');
        const cartModal = document.getElementById('cartModal');
        const closeCart = document.getElementById('closeCart');
        const cartItems = document.getElementById('cartItems');
        const cartSubtotalPrice = document.getElementById('cartSubtotalPrice');
        const deliveryCost = document.getElementById('deliveryCost');
        const cartTotalPrice = document.getElementById('cartTotalPrice');
        const cartCount = document.querySelector('.cart-count');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const checkoutModal = document.getElementById('checkoutModal');
        const closeCheckoutModal = document.getElementById('closeCheckoutModal');
        const submitOrder = document.getElementById('submitOrder');
        const checkoutSummary = document.getElementById('checkoutSummary');
        const checkoutState = document.getElementById('checkoutState');
        const checkoutDeliveryType = document.getElementById('checkoutDeliveryType');
        const mobileBottomNav = document.getElementById('mobileBottomNav');
        const mobileCartBtn = document.getElementById('mobileCartBtn');
        const mobileUserBtn = document.getElementById('mobileUserBtn');
        const mobileCartCount = document.getElementById('mobileCartCount');
        const productDetailsExpandable = document.getElementById('productDetailsExpandable');
        const adminPanelBtn = document.getElementById('adminPanelBtn');

        // الحصول على معرّف المنتج من URL
        function getProductIdFromURL() {
            const urlParams = new URLSearchParams(window.location.search);
            return parseInt(urlParams.get('id'));
        }

        // تحديث المحتوى حسب اللغة
        function updateContentLanguage() {
            // تحديث نص البحث
            searchInput.placeholder = translations[currentLanguage].searchPlaceholder;
            
            // تحديث العناوين
            document.querySelector('.section-title').textContent = translations[currentLanguage].suggestedProducts;
            
            // تحديث التسميات
            document.querySelector('.option-label').textContent = translations[currentLanguage].state + ':';
            document.querySelectorAll('.option-label')[1].textContent = translations[currentLanguage].deliveryType + ':';
            document.querySelector('.quantity-selector label').textContent = translations[currentLanguage].quantity + ':';
            addToCartBtn.textContent = translations[currentLanguage].addToCart;
            
            // تحديث عناوين الوصف والمواصفات
            document.querySelector('.description-section h3').textContent = translations[currentLanguage].description;
            document.querySelector('.specifications-section h3').textContent = translations[currentLanguage].specifications;
            
            // تحديث السلة
            if (typeof renderCartItems === 'function') {
                renderCartItems();
            }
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
            const currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;
            
            if (currentUser && currentUser.role === 'admin') {
                adminPanelBtn.style.display = 'block';
            } else {
                adminPanelBtn.style.display = 'none';
            }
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
                // يمكن إضافة فتح نافذة المستخدم هنا
                alert('يمكن إضافة نافذة المستخدم هنا');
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

        // تحديث عداد السلة في الشريط السفلي
        function updateMobileCartCount() {
            if (!mobileCartCount) return;
            
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            mobileCartCount.textContent = totalItems;
            mobileCartCount.style.display = totalItems > 0 ? 'flex' : 'none';
        }

        // تحميل وتفاصيل المنتج
        function loadProductDetails() {
            const productId = getProductIdFromURL();
            currentProduct = products.find(p => p.id === productId);
            
            if (!currentProduct) {
                document.body.innerHTML = '<div style="padding: 50px; text-align: center;">المنتج غير موجود</div>';
                return;
            }
            
            // تحديث معلومات المنتج
            productName.textContent = currentProduct[`name_${currentLanguage}`] || currentProduct.name;
            productPrice.textContent = `${currentProduct.price} ${currentLanguage === 'ar' ? 'د.ج' : 'DZD'}`;
            productDescription.textContent = currentProduct[`description_${currentLanguage}`] || currentProduct.description;
            
            // تحديث الصور
            const mainImg = mainProductImage.querySelector('img');
            mainImg.src = currentProduct.image;
            mainImg.alt = currentProduct.name;
            
            productThumbnails.innerHTML = '';
            currentProduct.images.forEach((img, index) => {
                const thumbnail = document.createElement('div');
                thumbnail.className = `product-thumbnail ${index === 0 ? 'active' : ''}`;
                
                const thumbnailImg = document.createElement('img');
                thumbnailImg.src = img;
                thumbnailImg.alt = `${currentProduct.name} - ${index + 1}`;
                
                thumbnail.appendChild(thumbnailImg);
                thumbnail.setAttribute('data-index', index);
                productThumbnails.appendChild(thumbnail);
                
                thumbnail.addEventListener('click', () => {
                    mainImg.src = img;
                    mainImg.alt = `${currentProduct.name} - ${index + 1}`;
                    
                    document.querySelectorAll('.product-thumbnail').forEach(t => {
                        t.classList.remove('active');
                    });
                    thumbnail.classList.add('active');
                });
            });
            
            // تحديث المواصفات
            renderSpecifications();
            
            // تحديث خيارات الألوان والمقاسات
            renderProductOptions();
            
            // تحديث عنوان الصفحة
            document.title = `${currentProduct.name} - متجرنا`;
            
            // ملء قائمة الولايات
            productState.innerHTML = '<option value="">اختر الولاية</option>';
            algerianStates.forEach(state => {
                const option = document.createElement('option');
                option.value = state;
                option.textContent = state;
                productState.appendChild(option);
            });

            // ملء قائمة الولايات في نافذة الدفع
            checkoutState.innerHTML = '<option value="">اختر الولاية</option>';
            algerianStates.forEach(state => {
                const option = document.createElement('option');
                option.value = state;
                option.textContent = state;
                checkoutState.appendChild(option);
            });
        }

        // عرض المواصفات
        function renderSpecifications() {
            specificationsList.innerHTML = '';
            
            if (!currentProduct.specifications || Object.keys(currentProduct.specifications).length === 0) {
                specificationsList.innerHTML = '<p>لا توجد مواصفات متاحة</p>';
                return;
            }
            
            Object.entries(currentProduct.specifications).forEach(([key, value]) => {
                const specItem = document.createElement('div');
                specItem.className = 'spec-item';
                specItem.innerHTML = `
                    <span class="spec-name">${key}</span>
                    <span class="spec-value">${value}</span>
                `;
                specificationsList.appendChild(specItem);
            });
        }

        // عرض خيارات الألوان والمقاسات
        function renderProductOptions() {
            productOptions.innerHTML = '';
            
            let optionsHTML = '';
            
            // عرض الألوان
            if (currentProduct.colors && currentProduct.colors.length > 0) {
                optionsHTML += `
                    <div class="option-group">
                        <div class="option-title">${translations[currentLanguage].color}</div>
                        <div class="color-options">
                            ${currentProduct.colors.map(color => {
                                const colorValue = getColorValue(color);
                                const isColor = isValidColor(colorValue);
                                return `
                                    <div class="color-option" data-color="${color}" 
                                         style="${isColor ? `background-color: ${colorValue}` : ''}">
                                        ${!isColor ? color : ''}
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    </div>
                `;
            }
            
            // عرض المقاسات
            if (currentProduct.sizes && currentProduct.sizes.length > 0) {
                optionsHTML += `
                    <div class="option-group">
                        <div class="option-title">${translations[currentLanguage].size}</div>
                        <div class="size-options">
                            ${currentProduct.sizes.map(size => `
                                <div class="size-option" data-size="${size}">${size}</div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }
            
            productOptions.innerHTML = optionsHTML;
            
            // إضافة الأحداث للخيارات
            const colorOptions = productOptions.querySelectorAll('.color-option');
            const sizeOptions = productOptions.querySelectorAll('.size-option');
            
            colorOptions.forEach(option => {
                option.addEventListener('click', function() {
                    colorOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedColor = this.getAttribute('data-color');
                });
                
                // تحديد الخيار الأول تلقائياً
                if (colorOptions.length > 0 && !selectedColor) {
                    colorOptions[0].click();
                }
            });
            
            sizeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    sizeOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedSize = this.getAttribute('data-size');
                });
                
                // تحديد الخيار الأول تلقائياً
                if (sizeOptions.length > 0 && !selectedSize) {
                    sizeOptions[0].click();
                }
            });
        }

        // دالة مساعدة للحصول على قيمة اللون
        function getColorValue(color) {
            const colorMap = {
                'أسود': '#000000',
                'أبيض': '#FFFFFF',
                'أحمر': '#FF0000',
                'أزرق': '#0000FF',
                'أخضر': '#008000',
                'رمادي': '#808080',
                'بني': '#A52A2A',
                'ذهبي': '#FFD700',
                'فضي': '#C0C0C0'
            };
            
            return colorMap[color] || color;
        }

        // التحقق مما إذا كانت القيمة لون CSS صالح
        function isValidColor(color) {
            const s = new Option().style;
            s.color = color;
            return s.color !== '';
        }

        // تحديث سعر التوصيل
        function updateDeliveryPrice() {
            const state = productState.value;
            const type = deliveryType.value;
            
            if (state && deliveryPrices[state]) {
                currentDeliveryPrice = deliveryPrices[state][type];
                deliveryPriceValue.textContent = currentDeliveryPrice;
                deliveryPriceDisplay.classList.add('show');
            } else {
                currentDeliveryPrice = 0;
                deliveryPriceDisplay.classList.remove('show');
            }
        }

        // تحميل المنتجات المقترحة
        function loadSuggestedProducts() {
            const currentProductId = getProductIdFromURL();
            
            // تصفية المنتجات (نفس التصنيف، باستثناء المنتج الحالي)
            const suggestedProducts = products
                .filter(product => product.id !== currentProductId && product.category === currentProduct.category)
                .slice(0, 4); // عرض 4 منتجات فقط
            
            suggestedProductsGrid.innerHTML = '';
            
            if (suggestedProducts.length === 0) {
                suggestedProductsGrid.innerHTML = '<p>لا توجد منتجات مقترحة حالياً</p>';
                return;
            }
            
            suggestedProducts.forEach(product => {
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
                suggestedProductsGrid.appendChild(productCard);
                
                // النقر على المنتج يفتح صفحته
                productCard.addEventListener('click', function(e) {
                    if (!e.target.classList.contains('add-to-cart-btn')) {
                        window.location.href = `product.html?id=${product.id}`;
                    }
                });
                
                // إضافة إلى السلة
                const addToCartBtn = productCard.querySelector('.add-to-cart-btn');
                addToCartBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    // إضافة المنتج المقترح إلى السلة بدون معلومات التوصيل
                    addToCartSimple(product.id);
                });
            });
        }

        // إضافة منتج بسيط إلى السلة (للمنتجات المقترحة)
        function addToCartSimple(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;
            
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product[`name_${currentLanguage}`] || product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1
                });
            }
            
            updateCart();
            alert('تمت إضافة المنتج إلى السلة');
        }

        // إضافة المنتج الحالي إلى السلة
        function addCurrentProductToCart() {
            if (!currentProduct) return;
            
            const state = productState.value;
            const type = deliveryType.value;
            const quantity = parseInt(productQuantity.value);
            
            if (!state) {
                alert('يرجى اختيار الولاية');
                return;
            }
            
            const deliveryPrice = deliveryPrices[state] ? deliveryPrices[state][type] : 0;
            
            // إنشاء معرف فريد للمنتج مع خياراته
            const itemId = `${currentProduct.id}-${selectedColor || 'default'}-${selectedSize || 'default'}`;
            
            const existingItem = cart.find(item => 
                item.id === itemId
            );
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: itemId,
                    productId: currentProduct.id,
                    name: `${currentProduct[`name_${currentLanguage}`] || currentProduct.name}${selectedColor ? ` - ${selectedColor}` : ''}${selectedSize ? ` - ${selectedSize}` : ''}`,
                    price: currentProduct.price,
                    image: currentProduct.image,
                    quantity: quantity,
                    state: state,
                    deliveryType: type,
                    deliveryPrice: deliveryPrice,
                    color: selectedColor,
                    size: selectedSize
                });
            }
            
            updateCart();
            alert('تمت إضافة المنتج إلى السلة');
        }

        // شراء المنتج الحالي مباشرة
        function buyCurrentProductNow() {
            if (!currentProduct) return;
            
            const state = productState.value;
            const type = deliveryType.value;
            const quantity = parseInt(productQuantity.value);
            
            if (!state) {
                alert('يرجى اختيار الولاية');
                return;
            }
            
            // إنشاء سلة مؤقتة للشراء المباشر
            const tempCart = [{
                id: `${currentProduct.id}-${selectedColor || 'default'}-${selectedSize || 'default'}`,
                productId: currentProduct.id,
                name: `${currentProduct[`name_${currentLanguage}`] || currentProduct.name}${selectedColor ? ` - ${selectedColor}` : ''}${selectedSize ? ` - ${selectedSize}` : ''}`,
                price: currentProduct.price,
                image: currentProduct.image,
                quantity: quantity,
                state: state,
                deliveryType: type,
                deliveryPrice: deliveryPrices[state] ? deliveryPrices[state][type] : 0,
                color: selectedColor,
                size: selectedSize
            }];
            
            // فتح نافذة الدفع مع السلة المؤقتة
            openCheckoutModal(tempCart, true);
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
                
                let optionsInfo = '';
                if (item.color || item.size) {
                    optionsInfo = `
                        <div style="font-size: 14px; color: #666; margin-top: 5px;">
                            ${item.color ? `${translations[currentLanguage].color}: ${item.color}` : ''}
                            ${item.color && item.size ? ' | ' : ''}
                            ${item.size ? `${translations[currentLanguage].size}: ${item.size}` : ''}
                        </div>
                    `;
                }
                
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
                    <div class="cart-item-image" data-id="${item.productId || item.id}">
                        <img src="${item.image}" alt="${item.name}">
                    </div>
                    <div class="cart-item-details">
                        <div class="cart-item-name" data-id="${item.productId || item.id}">${item.name}</div>
                        ${optionsInfo}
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
                    const id = btn.getAttribute('data-id');
                    updateQuantity(id, -1);
                });
            });
            
            increaseBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-id');
                    updateQuantity(id, 1);
                });
            });
            
            quantityInputs.forEach(input => {
                input.addEventListener('change', () => {
                    const id = input.getAttribute('data-id');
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
                    const id = btn.getAttribute('data-id');
                    removeFromCart(id);
                });
            });
            
            // إضافة الأحداث للذهاب إلى صفحة المنتج
            const cartItemImages = cartItems.querySelectorAll('.cart-item-image');
            const cartItemNames = cartItems.querySelectorAll('.cart-item-name');
            
            cartItemImages.forEach(image => {
                image.addEventListener('click', () => {
                    const id = image.getAttribute('data-id');
                    goToProductPage(id);
                });
            });
            
            cartItemNames.forEach(name => {
                name.addEventListener('click', () => {
                    const id = name.getAttribute('data-id');
                    goToProductPage(id);
                });
            });
        }

        // الذهاب إلى صفحة المنتج
        function goToProductPage(productId) {
            // إذا كان productId يحتوي على خيارات (مثل "1-أسود-كبير")، نأخذ الجزء الأول فقط
            const baseProductId = productId.split('-')[0];
            window.location.href = `product.html?id=${baseProductId}`;
        }

        // تحديث كمية المنتج في السلة
        function updateQuantity(itemId, change, newQuantity = null) {
            const item = cart.find(item => item.id === itemId);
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
        function removeFromCart(itemId) {
            cart = cart.filter(item => item.id !== itemId);
            updateCart();
        }

        // فتح نافذة الدفع
        function openCheckoutModal(tempCart = null, isDirectPurchase = false) {
            const checkoutCart = tempCart || cart;
            
            if (checkoutCart.length === 0) {
                alert(translations[currentLanguage].emptyCart);
                return;
            }
            
            // تحديث ملخص الطلب
            updateCheckoutSummary(checkoutCart, isDirectPurchase);
            
            // عرض نافذة الدفع
            checkoutModal.style.display = 'block';
        }

        // تحديث ملخص الطلب في نافذة الدفع
        function updateCheckoutSummary(checkoutCart, isDirectPurchase = false) {
            let summaryHTML = `<h3>${translations[currentLanguage].checkout}</h3>`;
            let subtotal = 0;
            
            checkoutCart.forEach(item => {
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
            
            // حفظ حالة الشراء المباشر في الزر
            submitOrder.setAttribute('data-direct-purchase', isDirectPurchase);
            if (isDirectPurchase) {
                submitOrder.setAttribute('data-cart', JSON.stringify(checkoutCart));
            }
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
            const isDirectPurchase = submitOrder.getAttribute('data-direct-purchase') === 'true';
            
            // التحقق من صحة البيانات
            if (!validateOrderForm(firstName, lastName, address, phone, state)) {
                return;
            }
            
            // تحديد السلة المستخدمة في الطلب
            let orderCart = cart;
            if (isDirectPurchase) {
                orderCart = JSON.parse(submitOrder.getAttribute('data-cart'));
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
                items: [...orderCart],
                subtotal: orderCart.reduce((total, item) => total + (item.price * item.quantity), 0),
                delivery: deliveryPrices[state] ? deliveryPrices[state][deliveryType] : 0,
                total: orderCart.reduce((total, item) => total + (item.price * item.quantity), 0) + (deliveryPrices[state] ? deliveryPrices[state][deliveryType] : 0),
                date: new Date().toLocaleString()
            };
            
            // حفظ الطلب في localStorage
            const orders = JSON.parse(localStorage.getItem('orders')) || [];
            orders.push(order);
            localStorage.setItem('orders', JSON.stringify(orders));
            
            alert(translations[currentLanguage].orderSent);
            
            // إغلاق نافذة الدفع وتفريغ السلة إذا لم يكن شراء مباشر
            checkoutModal.style.display = 'none';
            
            if (!isDirectPurchase) {
                cart = [];
                updateCart();
            }
            
            // إعادة تعيين النموذج
            document.getElementById('firstName').value = '';
            document.getElementById('lastName').value = '';
            document.getElementById('address').value = '';
            document.getElementById('phone').value = '';
            checkoutState.value = '';
            checkoutDeliveryType.value = 'home';
            
            // إزالة بيانات الشراء المباشر
            submitOrder.removeAttribute('data-direct-purchase');
            submitOrder.removeAttribute('data-cart');
        }

        // البحث عن المنتجات
        function searchProducts() {
            const query = searchInput.value.trim().toLowerCase();
            if (query) {
                window.location.href = `index.html?search=${encodeURIComponent(query)}`;
            }
        }

        // إضافة وظيفة التوسيع والطي المحسنة
        function setupExpandableDetails() {
            const expandableSection = document.getElementById('productDetailsExpandable');
            
            expandableSection.addEventListener('click', function() {
                this.classList.toggle('expanded');
                
                // تغيير نص التلميح بعد الفتح
                const tooltip = this.querySelector('.hover-details-tooltip');
                if (this.classList.contains('expanded')) {
                    tooltip.textContent = 'انقر لإغلاق التفاصيل';
                } else {
                    tooltip.textContent = 'انقر لعرض التفاصيل';
                }
            });
            
            // تأثيرات إضافية عند التمرير
            let hasScrolled = false;
            window.addEventListener('scroll', function() {
                if (!hasScrolled && window.scrollY > 300) {
                    expandableSection.classList.add('expanded');
                    hasScrolled = true;
                    
                    const tooltip = expandableSection.querySelector('.hover-details-tooltip');
                    tooltip.textContent = 'انقر لإغلاق التفاصيل';
                }
            });
            
            // منع النقر على المحتوى من إغلاق القسم
            const contentSection = expandableSection.querySelector('.product-details-content');
            contentSection.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        // إعداد الأحداث
        function setupEventListeners() {
            // أحداث السلة
            cartIcon.addEventListener('click', () => {
                cartModal.style.display = 'block';
            });
            
            closeCart.addEventListener('click', () => {
                cartModal.style.display = 'none';
            });
            
            // أحداث نافذة الدفع
            checkoutBtn.addEventListener('click', () => openCheckoutModal());
            
            closeCheckoutModal.addEventListener('click', () => {
                checkoutModal.style.display = 'none';
            });
            
            submitOrder.addEventListener('click', submitOrderHandler);
            
            // زر العودة
            backBtn.addEventListener('click', () => {
                window.location.href = 'index.html';
            });
            
            // زر لوحة التحكم
            adminPanelBtn.addEventListener('click', () => {
                window.location.href = 'admin.html';
            });
            
            // البحث
            searchButton.addEventListener('click', searchProducts);
            searchInput.addEventListener('keyup', (e) => {
                if (e.key === 'Enter') {
                    searchProducts();
                }
            });
            
            // تحديث سعر التوصيل
            productState.addEventListener('change', updateDeliveryPrice);
            deliveryType.addEventListener('change', updateDeliveryPrice);
            
            // إضافة المنتج الحالي إلى السلة
            addToCartBtn.addEventListener('click', addCurrentProductToCart);
            
            // شراء المنتج الحالي مباشرة
            buyNowBtn.addEventListener('click', buyCurrentProductNow);
            
            // تحديث ملخص الطلب عند تغيير الولاية أو نوع التوصيل
            checkoutState.addEventListener('change', () => updateCheckoutSummary(
                submitOrder.getAttribute('data-direct-purchase') === 'true' 
                    ? JSON.parse(submitOrder.getAttribute('data-cart') || '[]') 
                    : cart,
                submitOrder.getAttribute('data-direct-purchase') === 'true'
            ));
            
            checkoutDeliveryType.addEventListener('change', () => updateCheckoutSummary(
                submitOrder.getAttribute('data-direct-purchase') === 'true' 
                    ? JSON.parse(submitOrder.getAttribute('data-cart') || '[]') 
                    : cart,
                submitOrder.getAttribute('data-direct-purchase') === 'true'
            ));
            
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
                if (e.target === cartModal) {
                    cartModal.style.display = 'none';
                }
                if (e.target === checkoutModal) {
                    checkoutModal.style.display = 'none';
                }
            });
        }

        // تهيئة الصفحة
        function init() {
            loadProductDetails();
            loadSuggestedProducts();
            updateCart();
            setupEventListeners();
            setupMobileNav();
            updateContentLanguage();
            setupExpandableDetails();
            setupStickySearch();
            updateAdminPanelButton();
        }

        // بدء التطبيق
        init();
    </script>
</body>
</html>