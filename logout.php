<?php
// เริ่ม session เพื่อเข้าถึงข้อมูล
session_start();

// ล้างค่าทั้งหมดใน session
$_SESSION = array();

// ลบ session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// ทำลาย session
session_destroy();

// Redirect กลับไปหน้าหลัก
header("Location: index.php");
exit;
?>