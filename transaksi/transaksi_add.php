<?php
include "../Database.php";
$db = new Database();
if(isset($_POST['simpan'])){
    $id_customer = $_POST['id_customer'];
    $id_user = $_POST['id_user'];
    $tanggal = $_POST['tanggal'];
    $db->conn->query("INSERT INTO transaksi (id_customer,id_user,tanggal,total) VALUES ('$id_customer','$id_user','$tanggal',0)");
    $id_transaksi = $db->conn->insert_id;
    $total = 0;
    if(isset($_POST['id_item'])){
        foreach($_POST['id_item'] as $i => $id_item){
            $qty = (int)$_POST['qty'][$i];
            $harga = (float)$_POST['harga'][$i];
            $subtotal = $qty * $harga;
            $db->conn->query("INSERT INTO transaksi_item (id_transaksi,id_item,qty,harga,subtotal) VALUES ('$id_transaksi','$id_item','$qty','$harga','$subtotal')");
            $db->conn->query("UPDATE item SET stok = stok - $qty WHERE id_item = $id_item");
            $total += $subtotal;
        }
    }
    $db->conn->query("UPDATE transaksi SET total = $total WHERE id_transaksi = $id_transaksi");
    header('Location: transaksi_list.php');
    exit;
}
$customers = $db->conn->query("SELECT * FROM customer");
$petugass = $db->conn->query("SELECT * FROM petugas");
$items = $db->conn->query("SELECT * FROM item");
?>
<!doctype html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }
        h2 {
            color: #2d89ef;
            margin-bottom: 15px;
        }
        form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 800px;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            color: #333;
        }
        select, input[type="date"], input[type="number"] {
            padding: 8px;
            width: 100%;
            max-width: 300px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        h3 {
            margin-top: 20px;
            color: #444;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            margin-top: 10px;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        th {
            background: #2d89ef;
            color: white;
            font-size: 14px;
            text-transform: uppercase;
        }
        tr:hover {
            background: #f9fbff;
        }
        button {
            background: #2d89ef;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            margin-top: 15px;
            transition: 0.3s;
        }
        button:hover {
            background: #1d5fbf;
        }
        p a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #2d89ef;
            font-weight: bold;
        }
        p a:hover {
            color: #1d5fbf;
        }
    </style>
</head>
<body>
    <h2>Tambah Transaksi</h2>
    <form method="POST">
        <label>Customer:</label>
        <select name="id_customer">
            <?php while($c = $customers->fetch_assoc()){ ?>
                <option value="<?= $c['id_customer'] ?>"><?= htmlspecialchars($c['nama_customer']) ?></option>
            <?php } ?>
        </select>

        <label>Petugas:</label>
        <select name="id_user">
            <?php while($p = $petugass->fetch_assoc()){ ?>
                <option value="<?= $p['id_user'] ?>"><?= htmlspecialchars($p['nama_user']) ?></option>
            <?php } ?>
        </select>

        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>">

        <h3>Pilih Item</h3>
        <table>
            <tr>
                <th>Pilih</th>
                <th>Nama</th>
                <th>Qty</th>
                <th>Harga</th>
            </tr>
            <?php while($it = $items->fetch_assoc()){ ?>
            <tr>
                <td><input type="checkbox" name="id_item[]" value="<?= $it['id_item'] ?>"></td>
                <td><?= htmlspecialchars($it['nama_item']) ?></td>
                <td><input type="number" name="qty[]" value="1" min="1" style="width:70px;"></td>
                <td><input type="number" step="0.01" name="harga[]" value="<?= $it['harga'] ?>" style="width:120px;"></td>
            </tr>
            <?php } ?>
        </table>

        <button type="submit" name="simpan">💾 Simpan Transaksi</button>
    </form>
    <p><a href="transaksi_list.php">⬅ Kembali</a></p>
</body>
</html>
