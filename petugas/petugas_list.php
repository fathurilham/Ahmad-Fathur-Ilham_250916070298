<?php
include "../Database.php";
$db = new Database();
$res = $db->conn->query("SELECT * FROM petugas");
?>
<!doctype html>
<html>
<head>
    <title>Daftar Petugas</title>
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
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background: #2d89ef;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #eef5ff;
        }
        td a {
            color: #2d89ef;
            font-weight: normal;
        }
        td a:hover {
            color: #1d5fbf;
        }
    </style>
</head>
<body>
    <h2>Daftar Petugas</h2>
    <a href="petugas_add.php">+ Tambah Petugas</a> | 
    <a href="../index.php">Kembali</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $res->fetch_assoc()){ ?>
        <tr>
          <td><?= $row['id_user'] ?></td>
          <td><?= htmlspecialchars($row['nama_user']) ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['level']) ?></td>
          <td>
            <a href="petugas_edit.php?id=<?= $row['id_user'] ?>">Edit</a> |
            <a href="petugas_delete.php?id=<?= $row['id_user'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
