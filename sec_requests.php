<?php
include "sec_includes/sec_auth.php";
include "sec_database.php";

if (isset($_POST["save_status"])) {
    $id = (int)$_POST["request_id"];
    $status = mysqli_real_escape_string($conn, $_POST["request_status"]);
    mysqli_query($conn, "UPDATE sec_requests SET request_status='$status' WHERE id=$id");
    header("Location: sec_requests.php?updated=1");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM sec_requests ORDER BY id DESC");
include "sec_includes/sec_header.php";
?>
<main class="dashboard">
<div class="page-heading"><div><span class="eyebrow">REQUEST MANAGEMENT</span><h1>طلبات الصيانة</h1><p class="muted">راجعي الطلبات وحدّثي حالة كل طلب حسب ما تم إنجازه.</p></div><a class="btn btn-light" href="sec_dashboard.php">العودة للوحة التحكم</a></div>
<?php if (isset($_GET["updated"])) { ?><div class="success">تم تحديث حالة الطلب بنجاح.</div><?php } ?>
<section class="panel"><div class="table-wrap"><table>
<tr><th>الاسم</th><th>البريد</th><th>نوع الطلب</th><th>التفاصيل</th><th>الحالة</th><th>حذف</th></tr>
<?php if (mysqli_num_rows($result) > 0) { while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo htmlspecialchars($row["customer_name"]); ?></td>
<td><?php echo htmlspecialchars($row["customer_email"]); ?></td>
<td><?php echo htmlspecialchars($row["request_type"]); ?></td>
<td class="description-cell"><?php echo htmlspecialchars($row["request_details"]); ?></td>
<td><form method="POST" class="status-form"><input type="hidden" name="request_id" value="<?php echo $row["id"]; ?>"><select name="request_status"><option <?php if ($row["request_status"]=="جديد") echo "selected"; ?>>جديد</option><option <?php if ($row["request_status"]=="قيد المعالجة") echo "selected"; ?>>قيد المعالجة</option><option <?php if ($row["request_status"]=="مكتمل") echo "selected"; ?>>مكتمل</option></select><button class="mini-btn" name="save_status">حفظ</button></form></td>
<td><a class="delete-link" href="sec_delete_request.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('هل أنتِ متأكدة من حذف الطلب؟')">حذف</a></td>
</tr>
<?php } } else { ?><tr><td colspan="6">لا توجد طلبات مسجلة.</td></tr><?php } ?>
</table></div></section>
</main>
<?php include "sec_includes/sec_footer.php"; ?>