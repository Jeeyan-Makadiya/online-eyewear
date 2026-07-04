<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){
    header('Location: admin_login.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
body { font-family: Arial,sans-serif; background:#f4f7fb; margin:0; }
.header { background:#0077cc; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
.header a { color:#fff; text-decoration:none; background:#005fa3; padding:8px 15px; border-radius:5px; }
.container { padding:40px; }
h1 { color:#0077cc; }
ul { list-style:none; padding:0; }
ul li { margin:12px 0; }
ul li a { text-decoration:none; background:#e6f0ff; padding:10px 15px; border-radius:6px; color:#0077cc; display:inline-block; transition:0.3s; }
ul li a:hover { background:#cce0ff; }
</style>
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
<h1>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></h1>
<p>Use the links below to manage your store:</p>
<ul>
    <li><a href="products.php">Manage Products</a></li>
    <li><a href="orders.php">Manage Orders</a></li>
    <li><a href="users.php">Manage Users</a></li>
</ul>
</div>

</body>
</html>
