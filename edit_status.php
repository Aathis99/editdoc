<?php
session_start();
require_once("conn.php");

// ตรวจสอบสิทธิ์ admin
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    die("Access Denied. You must be an administrator to access this page.");
}

// ใช้ $_REQUEST เพื่อรับค่าจากทั้ง GET และ POST
$id = $_REQUEST['id'] ?? null;

if (!$id || !is_numeric($id)) {
    die("Error: Invalid or missing ID.");
}

// --- ส่วนจัดการการอัพเดทสถานะ (เมื่อมีการส่งฟอร์ม) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_submitted'])) {
    // รับค่า ID และสถานะใหม่จากฟอร์ม
    $new_status = $_POST['status'] ?? null;

    if ($new_status !== '1' && $new_status !== '2') {
        die("Error: Invalid status value.");
    }

    // ID จะถูกส่งมาจาก hidden input ในฟอร์ม

    // ตรวจสอบว่ามีการอัพโหลดไฟล์ใหม่หรือไม่
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
        // --- กรณีมีการอัพโหลดไฟล์ใหม่ ---
        $target_dir = "UploadFile/";
        $new_filename = $id . "-" . time() . "-" . basename($_FILES["pdf_file"]["name"]);
        $target_file = $target_dir . $new_filename;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if ($file_type != "pdf") {
            die("Error: อนุญาตให้อัพโหลดเฉพาะไฟล์ PDF เท่านั้น");
        }

        if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
            // อัพเดททั้งชื่อไฟล์และสถานะ
            $sql = "UPDATE register SET status = ?, pdf = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssi", $new_status, $new_filename, $id);
        } else {
            die("Sorry, there was an error uploading your file.");
        }

    } else {
        // --- กรณีไม่มีการอัพโหลดไฟล์ใหม่ (อัพเดทเฉพาะสถานะ) ---
        $sql = "UPDATE register SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $new_status, $id);
    }

    // Execute the prepared statement
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('อัพเดทสถานะเรียบร้อยแล้ว');
                window.location.href = 'reg_list.php';
              </script>";
    } else {
        echo "Error updating record: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

// --- ส่วนแสดงฟอร์ม (เมื่อเป็น GET request) ---
// ดึงข้อมูลทั้งหมดเพื่อแสดงรายละเอียด
$sql_select = "SELECT 
            db.*, 
            tp.type_name as person_type_name, 
            tr.type_name as reg_type_name,
            sc.school_name
        FROM register db
        LEFT JOIN type_person tp ON db.type_person = tp.type_id
        LEFT JOIN type_reg tr ON db.type_reg = tr.type_id
        LEFT JOIN school sc ON db.office = sc.school_id
        WHERE db.id = ?";

// Function สำหรับแสดงข้อมูล (นำมาจาก view_details.php)
function display_data($label, $value) {
    if ($value !== null && $value !== '') {
        echo "<tr>";
        echo "<th align='right' width='40%'><font size='4' color='#5c5c8a'>{$label}</font></th>";
        echo "<td align='left' width='60%'><font size='4' color='blue'>".htmlspecialchars($value)."</font></td>";
        echo "</tr>";
    }
}

$stmt_select = mysqli_prepare($conn, $sql_select);
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$record = mysqli_fetch_assoc($result);

if (!$record) {
    die("Error: Record not found.");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>จัดการข้อมูลคำขอ</title>
    <meta charset="UTF-8">
    <LINK REL="SHORTCUT ICON" HREF="images/1stop.png" style="width:50px; height:50px;">
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container-box { width: 80%; max-width: 1000px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        select, input[type="file"] { font-size: 16px; padding: 10px; margin-bottom: 20px; width: 100%; box-sizing: border-box; }
        input[type="submit"] { background-color: #f0ad4e; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { background-color: #eea236; }
        .back-link { display: inline-block; background-color: #4CAF50; font-size: 18px; border: none; border-radius: 10px; color: white; padding: 14px 28px; text-decoration: none; margin-top: 20px; cursor: pointer; }
        .form-group { margin-bottom: 20px; text-align: left; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        .header-img { width: 100%; height: auto; max-height: 250px; object-fit: cover; }
        .edit-section { border-top: 3px solid #f0ad4e; margin-top: 30px; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container-box">
        <img class="header-img" title="Banner" src="images/banner_one_stop.png" />
        <h2 style="text-align:center; color:#2300e6ff; font-size: 2em;">รายละเอียดและแก้ไขคำขอ</h2>

        <!-- ส่วนแสดงรายละเอียด -->
        <table>
            <?php
            display_data('วันที่ยื่นคำขอ:', $record['date_reg']);
            display_data('ประเภทผู้ขอ:', $record['person_type_name']);
            if ($record['type_person'] == '6') { display_data('ประเภทอื่นๆ (ระบุ):', $record['type_other']); }
            display_data('ชื่อ-นามสกุล:', $record['name']);
            display_data('ตำแหน่ง:', $record['position']);
            display_data('หน่วยงาน/โรงเรียน:', $record['school_name']);
            display_data('กลุ่มงาน:', $record['group_name']);
            display_data('ระดับ/อันดับ:', $record['level']);
            display_data('อัตราเงินเดือน:', $record['salary']);
            display_data('ปัจจุบันช่วยราชการที่:', $record['assistant']);
            display_data('หมายเลขโทรศัพท์:', $record['tel']);
            echo "<tr><td colspan='2' style='background-color:#e6f2ff;'></td></tr>";
            display_data('ขอหนังสือรับรองประเภท:', $record['reg_type_name']);
            display_data('เพื่อนำไปใช้ประกอบเรื่อง:', $record['reason']);
            if ($record['date_start'] != '0000-00-00') { display_data('เริ่มปฏิบัติงานวันที่:', $record['date_start']); }
            if ($record['date_now'] != '0000-00-00') { display_data('ถึงวันที่:', $record['date_now']); }
            echo "<tr><td colspan='2' style='background-color:#e6f2ff;'></td></tr>";
            $keep_type = ($record['type_keep'] == '1') ? 'รับเอกสารด้วยตนเอง' : 'รับเอกสารทางอีเมล์';
            display_data('ช่องทางการรับเอกสาร:', $keep_type);
            if ($record['type_keep'] == '2') { display_data('อีเมล์ (e-mail):', $record['email']); }
            $status_text = ($record['status'] == '1') ? 'รอดำเนินการ' : 'ดำเนินการเสร็จแล้ว';
            display_data('สถานะปัจจุบัน:', $status_text);
            ?>
        </table>

        <!-- ส่วนแก้ไขข้อมูล -->
        <div class="edit-section">
            <h3 style="text-align:center;">ส่วนสำหรับเจ้าหน้าที่</h3>
            <form action="edit_status.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                <input type="hidden" name="form_submitted" value="1">
                
                <div class="form-group">
                    <label for="status">เลือกสถานะใหม่:</label>
                    <select name="status" id="status">
                        <option value="1" <?php if ($record['status'] == '1') echo 'selected'; ?>>รอดำเนินการ</option>
                        <option value="2" <?php if ($record['status'] == '2') echo 'selected'; ?>>ดำเนินการเสร็จแล้ว</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pdf_file">อัพโหลดไฟล์ PDF ใหม่ (ถ้าต้องการ):</label>
                    <input type="file" name="pdf_file" id="pdf_file" accept=".pdf">
                    <?php if (!empty($record['pdf'])): ?>
                        <p style="font-size: 14px;">ไฟล์ปัจจุบัน: <a href="UploadFile/<?php echo htmlspecialchars($record['pdf']); ?>" target="_blank"><?php echo htmlspecialchars($record['pdf']); ?></a></p>
                    <?php endif; ?>
                </div>

                <div style="text-align:center;">
                    <input type="submit" value="บันทึกการเปลี่ยนแปลง">
                </div>
            </form>
        </div>

        <div style="text-align:center; margin-top: 30px;">
            <a href="reg_list.php" class="back-link">กลับไปหน้ารายการ</a>
        </div>
    </div>
</body>
</html>