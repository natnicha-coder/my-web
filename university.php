<?php
//ระบุปีปัจจุบัน
$currentYear = 2569;
//ตรวจแปรผู้ใช้
$users = [];
//คำนวณอายุ
function calculateAge($birthYear, $currentYear) {
    return $currentYear - $birthYear;
}
//ตรวจสอบสิทธิ์
function checkAccess($age, $birthYear, $currentYear) {

    if ($age < 15) {
        return "สามารถเข้าร่วมกิจกรรม Workshop Programming";
    } else if ($age < 18) {
        return "สามารถเข้าร่วมกิจกรรม Hackathon";
    } else if ($age > 20) {
        return "สามารถเข้าร่วมกิจกรรม Research Conference";
    } else {
        return "กรุณากรอกข้อมูลอีกครั้ง";
    }
}

// ================================
// ประมวลผล Form
// ================================
if (isset($_POST['username']) && isset($_POST['birthYear'])) {

    $username = $_POST['username'];
    $birthYear = (int)$_POST['birthYear'];

    $age = calculateAge($birthYear, $currentYear);
    $status = checkAccess($age, $birthYear, $currentYear);

    // เก็บข้อมูลผู้ใช้ (ชั่วคราว)
    $users[] = [
        "name" => $username,
        "age" => $age,
        "status" => $status
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>WELCOME</title>
</head>
<body>

<h2>ระบบตรวจสอบสิทธิ์เข้าร่วมกิจกรรม</h2>

<form method="post">
    ชื่อผู้ใช้:<br>
    <input type="text" name="username"><br><br>

    ปีเกิด (พ.ศ.):<br>
    <input type="number" name="birthYear"><br><br>
   
    กิจกรรม:<br>
    <select name="activity">
    <option value="0">Select activity:</option>
    <option value="1">Workshop Programming</option>
    <option value="2">Hackathon</option>
    <option value="3">Research Conference</option>
    </select>

    <button type="submit">เข้าร่วมกิจกรรม</button>
</form>

<hr>

<?php
// ================================
// แสดงผลผู้ใช้ทั้งหมด
// ================================
foreach ($users as $user) {
    echo "ชื่อ: " . $user["name"] . "<br>";
    echo "อายุ: " . $user["age"] . " ปี<br>";
    echo "สถานะ: " . $user["status"] . "<br>";
    echo "<hr>";
}
?>

</body>
</html>