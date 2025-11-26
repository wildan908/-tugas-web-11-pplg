<?php
$siswa = [
    [12345, "Wildan Nur", "Jl. Melati No. 20", "081234567890", "Laki-laki"],
    [67890, "Aulia Putri", "Jl. Anggrek No. 5", "089876543210", "Perempuan"]
];

foreach ($siswa as $data) {
    echo "NIS : " . $data[0] . "<br>";
    echo "Nama Lengkap : " . $data[1] . "<br>";
    echo "Alamat Rumah : " . $data[2] . "<br>";
    echo "No Telp/WA : " . $data[3] . "<br>";
    echo "Jenis Kelamin : " . $data[4] . "<br>";
    echo "<hr>";
}
?>