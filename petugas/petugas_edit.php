<?php
include "../Database.php";
$db = new Database();
$id = $_GET['id'];
$row = $db->conn->query("SELECT * FROM petugas WHERE id_user=".$id)->fetch_assoc();
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];
    $stmt = $db->conn->prepare("UPDATE petugas SET nama_user=?,username=?,password=?,level=? WHERE id_user=?");
    $stmt->bind_param('ssssi',$nama,$username,$password,$level,$id);
    $stmt->execute();
    header('Location: petugas_list.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Edit Petugas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        h2 {
            color: #2d89ef;
            margin-bottom: 20px;
        }
        form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            max-width: 400px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }
        input[type=text], input[type=password], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        button {
            background: #2d89ef;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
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
    <h2>Edit Petugas</h2>
    <form method="POST">
      <label>Nama:</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($row['nama_user']) ?>" required>

      <label>Username:</label>
      <input type="text" name="username" value="<?= htmlspecialchars($row['username']) ?>" required>

      <label>Password:</label>
      <input type="text" name="password" value="<?= htmlspecialchars($row['password']) ?>" required>

      <label>Level:</label>
      <select name="level">
        <option value="admin" <?= $row['level']=='admin'?'selected':'' ?>>admin</option>
        <option value="kasir" <?= $row['level']=='kasir'?'selected':'' ?>>kasir</option>
      </select>

      <button type="submit" name="update">Update</button>
    </form>
    <p><a href="petugas_list.php">⬅ Kembali</a></p>
</body>
</html>
