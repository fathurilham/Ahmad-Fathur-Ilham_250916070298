<?php
include "../Database.php";
$db = new Database();
$res = $db->conn->query("SELECT * FROM item");
?>
<!doctype html>
<html>
<head>
    <title>Daftar Item</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #2d89ef;
            margin-bottom: 15px;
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
        .btn-add {
            background: #2d89ef;
            color: white !important;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }
        .btn-add:hover {
            background: #1d5fbf;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        th {
            background: #2d89ef;
            color: white;
        }
        tr:hover {
            background: #f1f5ff;
        }
        .action a {
            margin-right: 8px;
        }
        .action a.edit {
            color: #27ae60;
        }
        .action a.edit:hover {
            text-decoration: underline;
        }
        .action a.delete {
            color: #e74c3c;
        }
        .action a.delete:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>Daftar Item</h2>
    <a href="item_add.php" class="btn-add">+ Tambah Item</a> 
    | <a href="../index.php">Kembali</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $res->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id_item'] ?></td>
            <td><?= htmlspecialchars($row['nama_item']) ?></td>
            <td>Rp <?= number_format($row['harga'],2,',','.') ?></td>
            <td><?= $row['stok'] ?></td>
            <td class="action">
                <a href="item_edit.php?id=<?= $row['id_item'] ?>" class="edit">Edit</a> |
                <a href="item_delete.php?id=<?= $row['id_item'] ?>" class="delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
