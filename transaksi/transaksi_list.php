<?php
include "../Database.php";
$db = new Database();
$res = $db->conn->query("SELECT t.*, c.nama_customer, p.nama_user 
    FROM transaksi t 
    LEFT JOIN customer c ON t.id_customer=c.id_customer 
    LEFT JOIN petugas p ON t.id_user=p.id_user 
    ORDER BY t.id_transaksi DESC");
?>
<!doctype html>
<html>
<head>
    <title>Daftar Transaksi</title>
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
        .top-links {
            margin-bottom: 15px;
        }
        .top-links a {
            text-decoration: none;
            padding: 8px 14px;
            background: #2d89ef;
            color: white;
            border-radius: 5px;
            margin-right: 8px;
            font-size: 14px;
            transition: background 0.2s;
        }
        .top-links a:hover {
            background: #1d5fbf;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }
        th {
            background: #2d89ef;
            color: white;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        tr:hover {
            background: #f9fbff;
        }
        td a {
            text-decoration: none;
            color: #2d89ef;
            font-weight: bold;
        }
        td a:hover {
            color: #1d5fbf;
        }
    </style>
</head>
<body>
    <h2>Daftar Transaksi</h2>
    <div class="top-links">
        <a href="transaksi_add.php">+ Tambah Transaksi</a>
        <a href="../index.php">⬅ Kembali</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Petugas</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $res->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id_transaksi'] ?></td>
            <td><?= htmlspecialchars($row['nama_customer']) ?></td>
            <td><?= htmlspecialchars($row['nama_user']) ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td>Rp <?= number_format($row['total'],2,',','.') ?></td>
            <td><a href="transaksi_detail.php?id=<?= $row['id_transaksi'] ?>">Detail</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
