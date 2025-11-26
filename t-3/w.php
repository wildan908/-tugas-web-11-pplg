<?php
function hitung($umur) {
    // pecah dua digit
    $digit1 = floor($umur / 10);
    $digit2 = $umur % 10;

    return $digit1 + $digit2;
}

$umur_saya = 24; // ganti sesuai umurmu
$hasil = hitung($umur_saya);

echo "Jumlah angka umur saya $hasil";
?>