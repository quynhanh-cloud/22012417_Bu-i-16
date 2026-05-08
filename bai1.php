<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form đặt tour cơ bản</title>
</head>
<body>

<h2>FORM ĐẶT TOUR</h2>

<form method="POST">
    <label>Họ tên:</label><br>
    <input type="text" name="hoten"><br><br>

    <label>Điểm đến:</label><br>
    <select name="diemden">
        <option value="">-- Chọn điểm đến --</option>
        <option value="Đà Nẵng">Đà Nẵng</option>
        <option value="Phú Quốc">Phú Quốc</option>
        <option value="Đà Lạt">Đà Lạt</option>
    </select><br><br>

    <label>Số người:</label><br>
    <input type="number" name="songuoi"><br><br>

    <button type="submit">Đặt tour</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hoten = $_POST["hoten"];
    $diemden = $_POST["diemden"];
    $songuoi = $_POST["songuoi"];

    echo "<h3>Thông tin đặt tour</h3>";
    echo "Họ tên khách hàng: " . $hoten . "<br>";
    echo "Điểm đến: " . $diemden . "<br>";
    echo "Số người: " . $songuoi . "<br>";
}
?>

</body>
</html>