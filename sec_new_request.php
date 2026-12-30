<?php
include "sec_database.php";
$message = "";
if (isset($_POST["send_request"])) {
    $name = mysqli_real_escape_string($conn, $_POST["customer_name"]);
    $email = mysqli_real_escape_string($conn, $_POST["customer_email"]);
    $type = mysqli_real_escape_string($conn, $_POST["request_type"]);
    $details = mysqli_real_escape_string($conn, $_POST["request_details"]);

    $sql = "INSERT INTO sec_requests (customer_name, customer_email, request_type, request_details)
            VALUES ('$name', '$email', '$type', '$details')";

    if (mysqli_query($conn, $sql)) {
        $message = "تم إرسال طلب الصيانة بنجاح. شكراً لثقتك بنا.";
    } else {
        $message = "تعذر إرسال الطلب، حاولي مرة أخرى.";
    }
}
include "sec_includes/sec_header.php";
?>
<main class="form-page">
<section class="form-card wide-card">
<span class="eyebrow">CREATE A SERVICE REQUEST</span>
<h1>إرسال طلب صيانة</h1>
<p class="muted">عبّي البيانات التالية، وسيتم تسجيل طلبك ليتمكن المسؤول من مراجعته.</p>
<?php if ($message != "") { ?><div class="success"><?php echo htmlspecialchars($message); ?></div><?php } ?>
<form method="POST">
<label>الاسم الكامل</label><input type="text" name="customer_name" placeholder="اكتبي اسمك" required>
<label>البريد الإلكتروني</label><input type="email" name="customer_email" placeholder="name@example.com" required>
<label>نوع طلب الصيانة</label>
<select name="request_type" required>
<option value="">اختاري نوع المشكلة</option>
<option>صيانة جهاز</option><option>مشكلة شبكة وإنترنت</option><option>مشكلة برنامج</option><option>حساب أو كلمة مرور</option><option>أخرى</option>
</select>
<label>تفاصيل المشكلة</label><textarea name="request_details" rows="5" placeholder="اكتبي وصفاً مختصراً للمشكلة..." required></textarea>
<button class="btn btn-primary full" type="submit" name="send_request">إرسال الطلب <span>←</span></button>
</form>
</section>
</main>
<?php include "sec_includes/sec_footer.php"; ?>