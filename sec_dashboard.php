<?php
include "sec_includes/sec_auth.php";
include "sec_database.php";

$total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sec_requests");
$total_row = mysqli_fetch_assoc($total_result);
$total = $total_row["total"];

$new_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sec_requests WHERE request_status='جديد'");
$new_row = mysqli_fetch_assoc($new_result);
$new_total = $new_row["total"];

$done_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sec_requests WHERE request_status='مكتمل'");
$done_row = mysqli_fetch_assoc($done_result);
$done_total = $done_row["total"];

$latest = mysqli_query($conn, "SELECT * FROM sec_requests ORDER BY id DESC LIMIT 5");
include "sec_includes/sec_header.php";
?>
<main class="dashboard">
<div class="page-heading"><div><span class="eyebrow">ADMIN DASHBOARD</span><h1>لوحة التحكم</h1><p class="muted">أهلاً <?php echo htmlspecialchars($_SESSION["sec_admin_name"]); ?>، هذه نظرة سريعة على طلبات الصيانة.</p></div><a class="btn btn-primary" href="sec_requests.php">إدارة الطلبات ←</a></div>
<section class="stats-grid">
<div class="stat-card"><span>إجمالي الطلبات</span><strong><?php echo $total; ?></strong><small>كل الطلبات المسجلة</small></div>
<div class="stat-card"><span>طلبات جديدة</span><strong><?php echo $new_total; ?></strong><small>تحتاج إلى متابعة</small></div>
<div class="stat-card"><span>طلبات مكتملة</span><strong><?php echo $done_total; ?></strong><small>تم إنجازها</small></div>
</section>
<section class="panel">
<div class="panel-heading"><div><span class="eyebrow">LATEST REQUESTS</span><h2>أحدث طلبات الصيانة</h2></div><a href="sec_requests.php">عرض كل الطلبات</a></div>
<div class="table-wrap"><table><tr><th>الاسم</th><th>نوع الطلب</th><th>الحالة</th><th>التاريخ</th></tr>
<?php if (mysqli_num_rows($latest) > 0) { while ($row = mysqli_fetch_assoc($latest)) { ?>
<tr><td><?php echo htmlspecialchars($row["customer_name"]); ?></td><td><?php echo htmlspecialchars($row["request_type"]); ?></td><td><span class="status"><?php echo htmlspecialchars($row["request_status"]); ?></span></td><td><?php echo htmlspecialchars($row["created_at"]); ?></td></tr>
<?php } } else { ?><tr><td colspan="4">لا توجد طلبات حتى الآن.</td></tr><?php } ?>
</table></div>
</section>
</main>
<?php include "sec_includes/sec_footer.php"; ?>