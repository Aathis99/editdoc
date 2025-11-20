<?php
session_start();
require_once("conn.php");

// ตรวจสอบสิทธิ์ admin
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    die("Access Denied. You must be an administrator to access this page.");
}

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    die("Error: Invalid or missing ID.");
}

// --- ส่วนจัดการการอัพเดทสถานะ ---
$sql = "UPDATE register SET status = '2' WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
            alert('อัพเดทสถานะเรียบร้อยแล้ว');
            window.location.href = 'reg_list.php';
          </script>";
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>