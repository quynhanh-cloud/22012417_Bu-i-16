<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách tour</title>
</head>
<body>

<h2>DANH SÁCH TOUR</h2>

<?php

$tours = [
    [
        "matour" => "T01",
        "tentour" => "Tour Đà Nẵng",
        "diemden" => "Đà Nẵng",
        "gia" => 3000000,
        "songay" => 3
    ],
    [
        "matour" => "T02",
        "tentour" => "Tour Phú Quốc",
        "diemden" => "Phú Quốc",
        "gia" => 5000000,
        "songay" => 4
    ],
    [
        "matour" => "T03",
        "tentour" => "Tour Đà Lạt",
        "diemden" => "Đà Lạt",
        "gia" => 2500000,
        "songay" => 2
    ],
    [
        "matour" => "T04",
        "tentour" => "Tour Nha Trang",
        "diemden" => "Nha Trang",
        "gia" => 4000000,
        "songay" => 3
    ]
];

?>

<table border="1" cellpadding="10">
    <tr>
        <th>Mã tour</th>
        <th>Tên tour</th>
        <th>Điểm đến</th>
        <th>Giá tour</th>
        <th>Số ngày</th>
    </tr>

    <?php
    foreach ($tours as $tour) {
        echo "<tr>";
        echo "<td>" . $tour["matour"] . "</td>";
        echo "<td>" . $tour["tentour"] . "</td>";
        echo "<td>" . $tour["diemden"] . "</td>";
        echo "<td>" . number_format($tour["gia"]) . " VNĐ</td>";
        echo "<td>" . $tour["songay"] . "</td>";
        echo "</tr>";
    }
    ?>
</table>

<hr>

<h2>FORM ĐẶT TOUR</h2>

<form method="POST">

    Họ tên:<br>
    <input type="text" name="hoten"><br><br>

    Chọn mã tour:<br>
    <select name="matour">
        <option value="">-- Chọn tour --</option>

        <?php
        foreach ($tours as $tour) {
            echo "<option value='".$tour["matour"]."'>";
            echo $tour["matour"] . " - " . $tour["tentour"];
            echo "</option>";
        }
        ?>

    </select><br><br>

    Số người:<br>
    <input type="number" name="songuoi"><br><br>

    <button type="submit">Đặt tour</button>

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hoten = trim($_POST["hoten"]);
    $matour = $_POST["matour"];
    $songuoi = $_POST["songuoi"];

    $loi = [];

    if ($hoten == "") {
        $loi[] = "Họ tên không được rỗng";
    }

    if (!is_numeric($songuoi) || $songuoi <= 0) {
        $loi[] = "Số người phải lớn hơn 0";
    }

    $tourChon = null;

    foreach ($tours as $tour) {
        if ($tour["matour"] == $matour) {
            $tourChon = $tour;
            break;
        }
    }

    if ($tourChon == null) {
        $loi[] = "Mã tour không hợp lệ";
    }

    if (count($loi) > 0) {

        echo "<h3>Danh sách lỗi:</h3>";

        foreach ($loi as $err) {
            echo "- " . $err . "<br>";
        }

    } else {

        $tongtien = $tourChon["gia"] * $songuoi;

        echo "<h3>THÔNG TIN ĐẶT TOUR</h3>";
        echo "Khách hàng: " . $hoten . "<br>";
        echo "Tên tour: " . $tourChon["tentour"] . "<br>";
        echo "Điểm đến: " . $tourChon["diemden"] . "<br>";
        echo "Số người: " . $songuoi . "<br>";
        echo "Tổng tiền: " . number_format($tongtien) . " VNĐ";
    }
}
?>

</body>
</html>