<!DOCTYPE html>
<html>
<head>
    <title>Tugas 04 Expert</title>
    <style>
        .box {
            width: 100px;
            height: 70px;
            background-color: salmon;
            color: black;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            line-height: 70px;
            margin: 5px;
            display: inline-block;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<?php
$hari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];

foreach ($hari as $h) {
    echo "<div class='box'>$h</div>";
}
?>

</body>
</html>