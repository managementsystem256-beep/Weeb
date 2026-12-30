<?php
$conn = mysqli_connect("localhost", "root", "", "support_sec_portal_db");

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات");
}

mysqli_set_charset($conn, "utf8mb4");

/* إنشاء حساب الأدمن الافتراضي تلقائياً عند أول تشغيل */
$check_admin = mysqli_query($conn, "SELECT id FROM admins LIMIT 1");
if ($check_admin && mysqli_num_rows($check_admin) == 0) {
    $default_name = "admin";
    $default_password = password_hash("Admin123", PASSWORD_DEFAULT);
    $insert_admin = "INSERT INTO admins (username, password) VALUES ('$default_name', '$default_password')";
    mysqli_query($conn, $insert_admin);
}
?>