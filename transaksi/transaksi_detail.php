<?php
include "../Database.php";
$db = new Database();
$id = $_GET['id'];
$t = $db->conn->query("SELECT t.*, c.nama_customer, p.nama_user 
    FROM transaksi t 
    LEFT JOIN customer c ON t.id_customer=c.id_customer 
    LEFT JOIN petugas p ON t.id_user=p.id_user 
    WHERE t.id_transaksi=$id")->fetch_assoc();
$items = $db->conn->query("SELECT ti.*, it.nama_item 
    FROM transaksi_item ti 
    LEFT JOIN item it ON ti.id_item=it.id_item 
    WHERE ti.id_transaksi=$id");
?>
<!doctype html>
<html>
<head>
    <title>Detail Transaksi #<?= $id ?></title>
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
        .info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            max-width: 500px;
            margin-bottom: 20px;
        }
        .info p {
            margin: 6px 0;
            font-size: 15px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 15px;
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
        .total {
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #2d89ef;
            font-weight: bold;
        }
        .back-link:hover {
            color: #1d5fbf;
        }
    </style>
</head>
<body>
    <h2>Detail Transaksi #<?= $id ?></h2>

    <div class="info">
        <p>📌 <strong>Customer:</strong> <?= htmlspecialchars($t['nama_customer']) ?></p>
        <p>👤 <strong>Petugas:</strong> <?= htmlspecialchars($t['nama_user']) ?></p>
        <p>📅 <strong>Tanggal:</strong> <?= $t['tanggal'] ?></p>
    </div>

    <table>
        <tr>
            <th>Nama Item</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        <?php while($it = $items->fetch_assoc()){ ?>
        <tr>
            <td><?= htmlspecialchars($it['nama_item']) ?></td>
            <td><?= $it['qty'] ?></td>
            <td><?= number_format($it['harga'],2,',','.') ?></td>
            <td><?= number_format($it['subtotal'],2,',','.') ?></td>
        </tr>
        <?php } ?>
    </table>

    <p class="total">💰 Total: Rp <?= number_format($t['total'],2,',','.') ?></p>
    <a class="back-link" href="transaksi_list.php">⬅ Kembali</a>
</body>
</html>
