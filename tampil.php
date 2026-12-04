<?php
include "koneksi.php";

$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #dddddd;
        }
    </style>
</head>
<body>
    <h2>Daftar Mata Kuliah</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row["kode_mk"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nama_mk"]) . "</td>";
            echo "<td>" . (int)$row["sks"] . "</td>";
            echo "<td>" . (int)$row["semester"] . "</td>";
            echo "<td>" . htmlspecialchars($row["jenis"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["dosen_pengampu"]) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <?php
    $query_total = "SELECT SUM(sks) AS total_sks FROM matakuliah";
    $result_total = mysqli_query($koneksi, $query_total);
    $data_total = mysqli_fetch_assoc($result_total);
    ?>
    <p><strong>Total SKS seluruh mata kuliah:
        <?php echo (int)$data_total["total_sks"]; ?> SKS
    </strong></p>
</body>
</html>
<?php
mysqli_close($koneksi);
?>