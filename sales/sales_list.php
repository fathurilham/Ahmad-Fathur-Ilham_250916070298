<?php
include "../Database.php";
$db = new Database();
$res = $db->conn->query("SELECT * FROM sales");
?>
<!doctype html>
<html>
<head>
    <title>Daftar Sales</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }
        h2 {
            color: #2d89ef;
            margin-bottom: 20px;
        }
        a {
            text-decoration: none;
            color: #2d89ef;
            font-weight: bold;
            margin-right: 10px;
        }
        a:hover {
            color: #1d5fbf;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 15px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #2d89ef;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 14px;
        }
        tr:hover {
            background: #f1f5ff;
        }
        td a {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
        }
        td a:first-child {
            background: #ffc107;
            color: #333;
        }
        td a:first-child:hover {
            background: #e0a800;
            color: white;
        }
        td a:last-child {
            background: #dc3545;
            color: white;
        }
        td a:last-child:hover {
            background: #b52a37;
        }
    </style>
</head>
<body>
    <h2>Daftar Sales</h2>
    <a href="sales_add.php">+ Tambah Sales</a> | <a href="../index.php">Kembali</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telp</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $res->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id_sales'] ?></td>
            <td><?= htmlspecialchars($row['nama_sales']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['telp']) ?></td>
            <td>
                <a href="sales_edit.php?id=<?= $row['id_sales'] ?>">Edit</a>
                <a href="sales_delete.php?id=<?= $row['id_sales'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
