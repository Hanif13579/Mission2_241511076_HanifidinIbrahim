<?php
// =============================
// Program PHP: Tabel dengan Looping
// =============================

$mahasiswa = [
    ["NIM" => "123", "Nama" => "Hanif",  "Jurusan" => "Informatika"],
    ["NIM" => "124", "Nama" => "Finah",  "Jurusan" => "Sistem Informasi"],
    ["NIM" => "125", "Nama" => "Ibrahim", "Jurusan" => "Computer Science"],
    ["NIM" => "126", "Nama" => "Miharbi",  "Jurusan" => "Ternak Lele"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tabel Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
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
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>
        <?php
        // looping untuk isi baris tabel
        $no = 1;
        foreach ($mahasiswa as $mhs) {
            echo "<tr>";
            echo "<td>".$no."</td>";
            echo "<td>".$mhs["NIM"]."</td>";
            echo "<td>".$mhs["Nama"]."</td>";
            echo "<td>".$mhs["Jurusan"]."</td>";
            echo "</tr>";
            $no++;
        }
        ?>
    </table>
</body>
</html>
