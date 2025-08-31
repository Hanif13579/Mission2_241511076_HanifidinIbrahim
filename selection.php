<?php
// =============================
// Program PHP: Instruksi Pemilihan
// =============================

$nilai = 72;
echo "=== Contoh If - Else ===<br>";
echo "Nilai Anda: $nilai<br>";

if ($nilai >= 80) {
    echo "Predikat: A<br><br>";
} elseif ($nilai >= 70) {
    echo "Predikat: B<br><br>";
} elseif ($nilai >= 60) {
    echo "Predikat: C<br><br>";
} else {
    echo "Predikat: D<br><br>";
}


$umur = 20;
echo "=== Contoh If Sederhana ===<br>";
echo "Umur Anda: $umur<br>";

if ($umur >= 18) {
    echo "Anda sudah dewasa.<br><br>";
} else {
    echo "Anda masih anak-anak.<br><br>";
}

$hari = "Senin";
echo "=== Contoh Switch - Case ===<br>";
echo "Input hari: $hari<br>";

switch ($hari) {
    case "Senin":
        echo "Hari ini adalah Senin.<br>";
        break;
    case "Selasa":
        echo "Hari ini adalah Selasa.<br>";
        break;
    case "Rabu":
        echo "Hari ini adalah Rabu.<br>";
        break;
    case "Kamis":
        echo "Hari ini adalah Kamis. <br>";
        break;
    default:
        echo "Hari tidak diketahui.<br>";
}
?>
