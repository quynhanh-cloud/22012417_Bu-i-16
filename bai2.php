<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kiểm tra form đặt tour</title>
</head>
<body>

<h2>FORM ĐẶT TOUR</h2>

<form method="POST">

    Họ tên:<br>
    <input type="text" name="hoten"><br><br>

    Số điện thoại:<br>
    <input type="text" name="sdt"><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Điểm đến:<br>
    <select name="diemden">
        <option value="">-- Chọn điểm đến --</option>
        <option value="Đà Nẵng">Đà Nẵng</option>
        <option value="Nha Trang">Nha Trang</option>
        <option value="Phú Quốc">Phú Quốc</option>
    </select><br><br>

    Số người:<br>
    <input type="number" name="songuoi"><br><br>

    <button type="submit">Đặt tour</button>

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hoten = trim($_POST["hoten"]);
    $sdt = trim($_POST["sdt"]);
    $email = trim($_POST["email"]);
    $diemden = $_POST["diemden"];
    $songuoi = $_POST["songuoi"];

    $loi = [];

    if ($hoten == "") {
        $loi[] = "Họ tên không được rỗng";
    }

    if ($sdt == "") {
        $loi[] = "Số điện thoại không được rỗng";
    }

    if ($email == "") {
        $loi[] = "Email không được rỗng";
    }

    if ($diemden == "") {
        $loi[] = "Phải chọn điểm đến";
    }

    if (!is_numeric($songuoi) || $songuoi <= 0) {
        $loi[] = "Số người phải lớn hơn 0";
    }

    if (count($loi) > 0) {

        echo "<h3>Danh sách lỗi:</h3>";

        foreach ($loi as $err) {
            echo "- " . $err . "<br>";
        }

    } else {

        echo "<h3 style='color:green'>Đặt tour thành công</h3>";

    }
}
?>

</body>
</html>