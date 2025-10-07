<?php
// register.php
require_once 'config/database.php';

$error = '';
$success = '';

if($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if($password !== $confirm_password) {
        $error = "كلمات المرور غير متطابقة";
    } else {
        // التحقق من عدم وجود مستخدم بنفس البريد
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = executeQuery($check_sql, [$email]);
        
        if($check_stmt->fetch()) {
            $error = "البريد الإلكتروني مستخدم بالفعل";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = executeQuery($sql, [$name, $email, $hashed_password]);
            
            if($stmt) {
                $success = "تم إنشاء الحساب بنجاح. يمكنك تسجيل الدخول الآن.";
            } else {
                $error = "حدث خطأ أثناء إنشاء الحساب";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .register-container { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        .register-container h2 { text-align: center; margin-bottom: 30px; color: #333; }
        .register-container input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .register-container button { width: 100%; padding: 10px; background: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .success { color: green; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>إنشاء حساب جديد</h2>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="الاسم الكامل" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>
            <button type="submit">إنشاء حساب</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            <a href="login.php">لديك حساب؟ سجل الدخول</a>
        </p>
    </div>
</body>
</html>