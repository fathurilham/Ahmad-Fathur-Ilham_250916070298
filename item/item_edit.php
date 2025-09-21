<?php
include "../Database.php";
$db = new Database();
$id = $_GET['id'];
$row = $db->conn->query("SELECT * FROM item WHERE id_item=".$id)->fetch_assoc();
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $stmt = $db->conn->prepare("UPDATE item SET nama_item=?,harga=?,stok=? WHERE id_item=?");
    $stmt->bind_param('sdii',$nama,$harga,$stok,$id);
    $stmt->execute();
    header('Location: item_list.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Edit Item</title>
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
        form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 500px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #333;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            background: #2d89ef;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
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
    <h2>Edit Item</h2>
    <form method="POST">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama_item']) ?>" required>

        <label>Harga:</label>
        <input type="number" step="0.01" name="harga" value="<?= $row['harga'] ?>" required>

        <label>Stok:</label>
        <input type="number" name="stok" value="<?= $row['stok'] ?>" required>

        <button type="submit" name="update">Update</button>
    </form>
    <p><a href="item_list.php">⬅ Kembali</a></p>
</body>
</html>
