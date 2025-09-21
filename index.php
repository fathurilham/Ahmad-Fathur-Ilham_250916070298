<?php
session_start();
if(!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Dashboard - Koperasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        header {
            background: #2d89ef;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
            font-size: 22px;
        }
        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            background: #e74c3c;
            padding: 6px 12px;
            border-radius: 5px;
        }
        header a:hover {
            background: #c0392b;
        }
        .container {
            padding: 30px;
            max-width: 900px;
            margin: auto;
        }
        .welcome {
            font-size: 18px;
            margin-bottom: 25px;
            color: #333;
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .menu a {
            display: block;
            padding: 20px;
            text-align: center;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            text-decoration: none;
            color: #2d89ef;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }
        .menu a:hover {
            background: #2d89ef;
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <header>
        <h1>Dashboard Koperasi</h1>
        <a href="logout.php">Logout</a>
    </header>
    <div class="container">
        <p class="welcome">Selamat datang, <?php echo htmlentities($_SESSION['nama_user']); ?> 👋</p>
        <div class="menu">
            <a href="customer/customer_list.php">Kelola Customer</a>
            <a href="sales/sales_list.php">Kelola Sales</a>
            <a href="item/item_list.php">Kelola Item</a>
            <a href="petugas/petugas_list.php">Kelola Petugas</a>
            <a href="transaksi/transaksi_list.php">Kelola Transaksi</a>
        </div>
    </div>
</body>
</html>
