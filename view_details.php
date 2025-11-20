<?php
require_once("conn.php");
session_start();

$id = $_POST['id'] ?? null;

if (!$id || !is_numeric($id)) {
    die("Error: Invalid or missing ID.");
}

// ดึงข้อมูลหลักจากตาราง register และ join ตารางที่เกี่ยวข้อง
$sql = "SELECT 
            db.*, 
            tp.type_name as person_type_name, 
            tr.type_name as reg_type_name,
            sc.school_name
        FROM register db
        LEFT JOIN type_person tp ON db.type_person = tp.type_id
        LEFT JOIN type_reg tr ON db.type_reg = tr.type_id
        LEFT JOIN school sc ON db.office = sc.school_id
        WHERE db.id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$record = mysqli_fetch_assoc($result);

if (!$record) {
    die("Error: Record not found.");
}

function display_data($label, $value) {
    // เปลี่ยนจาก !empty() เป็นการเช็คค่า null เพื่อให้สามารถแสดงค่าที่เป็น '0' หรือสตริงว่างได้
    if ($value !== null && $value !== '') {
        echo "<tr>";
        echo "<th align='right' width='40%'><font size='4' color='#5c5c8a'>{$label}</font></th>";
        echo "<td align='left' width='60%'><font size='4' color='blue'>".htmlspecialchars($value)."</font></td>";
        echo "</tr>";
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <LINK REL="SHORTCUT ICON" HREF="images/1stop.png" style="width:50px; height:50px;">
    <title>รายละเอียดคำขอหนังสือรับรอง</title>
    <style>
        body {
            padding: 0;
            margin: 0;
            font-family: sans-serif;
        }
        table {
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        .container-box {
            width: 80%;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header-img {
            width: 100%;
            height: auto;
            max-height: 250px;
            object-fit: cover;
        }
        .back-button {
            display: inline-block;
            background-color: #4CAF50;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            margin-top: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container-box">
    <table style="width:100%; border:none;">
        <tr>
            <td colspan="2" style="border:none; text-align:center;">
                <img class="header-img" title="Banner" src="images/banner_one_stop.png" />
            </td>
        </tr>
        <tr>
            <td colspan="2" style="border:none; text-align:center;">
                <font size="6" color="#2300e6ff">รายละเอียดคำขอหนังสือรับรอง (ID: <?php echo htmlspecialchars($id); ?>)</font>
            </td>
        </tr>
    </table>

    <table style="width:100%;">
        <?php
        display_data('วันที่ยื่นคำขอ:', $record['date_reg']);
        display_data('ประเภทผู้ขอ:', $record['person_type_name']);
        if ($record['type_person'] == '6') {
            display_data('ประเภทอื่นๆ (ระบุ):', $record['type_other']);
        }
        display_data('ชื่อ-นามสกุล:', $record['name']);
        display_data('ตำแหน่ง:', $record['position']);
        display_data('หน่วยงาน/โรงเรียน:', $record['school_name']);
        display_data('กลุ่มงาน:', $record['group_name']);
        display_data('ระดับ/อันดับ:', $record['level']);
        display_data('อัตราเงินเดือน:', $record['salary']);
        display_data('ปัจจุบันช่วยราชการที่:', $record['assistant']);
        display_data('หมายเลขโทรศัพท์:', $record['tel']);
        echo "<tr><td colspan='2' style='background-color:#e6f2ff;'></td></tr>"; // Divider
        display_data('ขอหนังสือรับรองประเภท:', $record['reg_type_name']);
        display_data('เพื่อนำไปใช้ประกอบเรื่อง:', $record['reason']);
        if ($record['date_start'] != '0000-00-00') {
            display_data('เริ่มปฏิบัติงานวันที่:', $record['date_start']);
        }
        if ($record['date_now'] != '0000-00-00') {
            display_data('ถึงวันที่:', $record['date_now']);
        }
        echo "<tr><td colspan='2' style='background-color:#e6f2ff;'></td></tr>"; // Divider
        $keep_type = ($record['type_keep'] == '1') ? 'รับเอกสารด้วยตนเอง' : 'รับเอกสารทางอีเมล์';
        display_data('ช่องทางการรับเอกสาร:', $keep_type);
        if ($record['type_keep'] == '2') {
            display_data('อีเมล์ (e-mail):', $record['email']);
        }
        $status_text = ($record['status'] == '1') ? 'รอดำเนินการ' : 'ดำเนินการเสร็จแล้ว';
        display_data('สถานะปัจจุบัน:', $status_text);
        ?>
    </table>

    <div style="text-align:center;">
        <a href="reg_list.php" class="back-button">กลับไปหน้ารายการ</a>
    </div>
</div>

<div id="copyright" style="text-align:center; margin-top: 20px;">
    <img src="images/footer-person.png" alt="" style="width:60%; max-width:800px;">
</div>

</body>
</html>