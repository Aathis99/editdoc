<?php
session_start();
require_once("conn.php");

// ตรวจสอบสิทธิ์ admin
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    die("Access Denied. You must be an administrator to access this page.");
}

// ใช้ $_REQUEST เพื่อรับค่าจากทั้ง GET และ POST
$action = $_REQUEST['action'] ?? null;
$id = $_REQUEST['id'] ?? null;

if (!$id || !is_numeric($id)) {
    die("Error: Invalid or missing ID.");
}

// --- ส่วนจัดการการอัพเดทสถานะ ---
if ($action === 'update') {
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
    exit;
}

// --- ส่วนจัดการการอัพโหลดไฟล์ (เมื่อมีการส่งฟอร์ม) ---
if ($action === 'perform_upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
        $target_dir = "UploadFile/";
        // สร้างชื่อไฟล์ใหม่เพื่อป้องกันการซ้ำกัน: id-timestamp-ชื่อไฟล์เดิม.pdf
        $new_filename = $id . "-" . time() . "-" . basename($_FILES["pdf_file"]["name"]);
        $target_file = $target_dir . $new_filename;

        // ตรวจสอบว่าเป็นไฟล์ PDF หรือไม่
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if ($file_type != "pdf") {
            die("Error: อนุญาตให้อัพโหลดเฉพาะไฟล์ PDF เท่านั้น");
        }

        // ย้ายไฟล์ไปยังโฟลเดอร์ UploadFile
        if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
            // อัพเดทฐานข้อมูลด้วยชื่อไฟล์ใหม่ และเปลี่ยนสถานะเป็น 2
            $sql = "UPDATE register SET pdf = ?, status = '2' WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "si", $new_filename, $id);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>
                        alert('อัพโหลดไฟล์และอัพเดทข้อมูลเรียบร้อยแล้ว');
                        window.location.href = 'reg_list.php';
                      </script>";
            } else {
                echo "Error updating database: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        echo "Error: ไม่ได้เลือกไฟล์ หรือเกิดข้อผิดพลาดในการอัพโหลด";
    }
    mysqli_close($conn);
    exit;
}

// --- ส่วนแสดงฟอร์มอัพโหลด (เมื่อ action=upload) ---
if ($action === 'upload'):
?>
<!DOCTYPE html>
<html>
<head>
    <title>อัพโหลดไฟล์หนังสือรับรอง</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f4; }
        .upload-container { padding: 40px; background: white; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); text-align: center; }
        h2 { margin-bottom: 20px; }
        input[type="file"] { margin-bottom: 20px; }
        input[type="submit"] { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { background-color: #45a049; }
        .back-link { display: block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="upload-container">
        <h2>อัพโหลดไฟล์ PDF สำหรับ ID: <?php echo htmlspecialchars($id); ?></h2>
        <form action="admin_action.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="perform_upload">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
            
            <label for="pdf_file">เลือกไฟล์ PDF ที่จะอัพโหลด:</label><br><br>
            <input type="file" name="pdf_file" id="pdf_file" accept=".pdf" required>
            <br><br>
            <input type="submit" value="อัพโหลดไฟล์">
        </form>
        <a href="reg_list.php" class="back-link">กลับไปหน้ารายการ</a>
    </div>
</body>
</html>
<?php
endif; // จบส่วนแสดงฟอร์ม
?>