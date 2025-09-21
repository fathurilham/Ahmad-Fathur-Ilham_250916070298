<?php
include "../Database.php";
$db = new Database();
$id = $_GET['id'];
$row = $db->conn->query("SELECT * FROM sales WHERE id_sales=".$id)->fetch_assoc();
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $stmt = $db->conn->prepare("UPDATE sales SET nama_sales=?,alamat=?,telp=? WHERE id_sales=?");
    $stmt->bind_param('sssi',$nama,$alamat,$telp,$id);
    $stmt->execute();
    header('Location: sales_list.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Edit Sales</title>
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
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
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
    <h2>Edit Sales</h2>
    <form method="POST">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama_sales']) ?>" required>

        <label>Alamat:</label>
        <textarea name="alamat"><?= htmlspecialchars($row['alamat']) ?></textarea>

        <label>Telp:</label>
        <input type="text" name="telp" value="<?= htmlspecialchars($row['telp']) ?>">

        <button type="submit" name="update">Update</button>
    </form>
    <p><a href="sales_list.php">⬅ Kembali</a></p>
</body>
</html>
