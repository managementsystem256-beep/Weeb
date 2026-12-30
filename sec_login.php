<?php
include "sec_database.php";
session_start();

if (isset($_SESSION["sec_admin_id"])) {
    header("Location: sec_dashboard.php");
    exit;
}

$message = "";
if (isset($_POST["admin_login"])) {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];
    $sql = "SELECT * FROM admins WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        if (password_verify($password, $admin["password"])) {
            session_regenerate_id(true);
            $_SESSION["sec_admin_id"] = $admin["id"];
            $_SESSION["sec_admin_name"] = $admin["username"];

            if (isset($_POST["remember_name"])) {
                setcookie("sec_admin_name", $admin["username"], time() + (30 * 24 * 60 * 60), "/");
            } else {
                setcookie("sec_admin_name", "", time() - 3600, "/");
            }

            header("Location: sec_dashboard.php");
            exit;
        }
    }
    $message = "اسم المستخدم أو كلمة المرور غير صحيحة.";
}
include "sec_includes/sec_header.php";
?>
<main class="form-page">
<section class="form-card login-card">
<div class="login-symbol">S</div>
<span class="eyebrow">ADMIN ACCESS</span>
<h1>تسجيل دخول المسؤول</h1>
<p class="muted">هذه الصفحة مخصصة للمسؤول للوصول إلى لوحة التحكم وإدارة طلبات الصيانة.</p>
<?php if (isset($_GET["logged_out"])) { ?><div class="success">تم تسجيل الخروج بنجاح.</div><?php } ?>
<?php if ($message != "") { ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php } ?>
<form method="POST">
<label>اسم المستخدم</label>
<input type="text" name="username" value="<?php if (isset($_COOKIE["sec_admin_name"])) { echo htmlspecialchars($_COOKIE["sec_admin_name"]); } ?>" required>
<label>كلمة المرور</label><input type="password" name="password" required>
<label class="remember"><input type="checkbox" name="remember_name"> تذكّر اسم المستخدم على هذا الجهاز</label>
<button class="btn btn-primary full" type="submit" name="admin_login">دخول لوحة التحكم <span>←</span></button>
</form>
<p class="login-hint">حساب الأدمن الافتراضي: <b>admin</b> / <b>Admin123</b></p>
</section>
</main>
<?php include "sec_includes/sec_footer.php"; ?>