<?php
// =============================
// Program PHP: Instruksi Pengulangan
// =============================

// 1. FOR
echo "=== Perulangan FOR ===<br>";
for ($i = 1; $i <= 5; $i++) {
    echo "$i<br>";
}

echo "<br>";

// 2. WHILE
echo "=== Perulangan WHILE ===<br>";
$j = 1;
while ($j <= 5) {
    echo "$j<br>";
    $j++;
}

echo "<br>";

// 3. FOREACH (khusus array)
echo "=== Perulangan FOREACH (Data Mahasiswa) ===<br>";
$mahasiswa = ["Hanif", "Finah", "Ibrahim", "Miharbi"];

foreach ($mahasiswa as $nama) {
    echo "Nama Mahasiswa: $nama<br>";
}
?>
