<?php
include "../Database.php";
$db = new Database();
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password']; // plaintext for simplicity
    $level = $_POST['level'];
    $stmt = $db->conn->prepare("INSERT INTO petugas (nama_user,username,password,level) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss',$nama,$username,$password,$level);
    $stmt->execute();
    header('Location: petugas_list.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Tambah Petugas</title>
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
    <h2>Tambah Petugas</h2>
    <form method="POST">
      <label>Nama:</label>
      <input type="text" name="nama" required>

      <label>Username:</label>
      <input type="text" name="username" required>

      <label>Password:</label>
      <input type="text" name="password" required>

      <label>Level:</label>
      <select name="level">
        <option value="admin">admin</option>
        <option value="kasir">kasir</option>
      </select>

      <button type="submit" name="simpan">Simpan</button>
    </form>
    <p><a href="petugas_list.php">⬅ Kembali</a></p>
</body>
</html>
