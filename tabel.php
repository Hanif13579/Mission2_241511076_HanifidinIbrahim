<?php
// =============================
// Program PHP: Menampilkan Tabel HTML
// =============================

// Data array mahasiswa
$mahasiswa = [
    ["NIM" => "123", "Nama" => "Hanif",  "Jurusan" => "Informatika"],
    ["NIM" => "124", "Nama" => "Finah",  "Jurusan" => "Sistem Informasi"],
    ["NIM" => "125", "Nama" => "Ibrahim", "Jurusan" => "Teknik Komputer"],
    ["NIM" => "126", "Nama" => "Miharbi",  "Jurusan" => "Comp Science"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tabel Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid black;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: lightblue;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Data Mahasiswa</h2>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>
        <?php
        
        foreach ($mahasiswa as $mhs) {
            echo "<tr>";
            echo "<td>".$mhs["NIM"]."</td>";
            echo "<td>".$mhs["Nama"]."</td>";
            echo "<td>".$mhs["Jurusan"]."</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
