<?php
include "sec_includes/sec_auth.php";
include "sec_database.php";

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    mysqli_query($conn, "DELETE FROM sec_requests WHERE id=$id");
}
header("Location: sec_requests.php");
exit;
?>