<?php
session_start();
require '../db/config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: ../login.php');
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard | Eyewear Store</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f6f8fa;
      margin: 0;
      padding: 0;
    }

    main.wrap {
      max-width: 900px;
      margin: 60px auto;
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 40px;
      letter-spacing: 1px;
    }

    ul {
      list-style: none;
      padding: 0;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    ul li {
      background: #0077cc;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    ul li:hover {
      background: #005fa3;
      transform: translateY(-3px);
    }

    ul li a {
      display: block;
      padding: 15px 25px;
      color: white;
      font-size: 18px;
      text-decoration: none;
      letter-spacing: 0.5px;
    }

    /* Optional footer & header tweaks */
    header, footer {
      background: #222;
      color: white;
      text-align: center;
      padding: 10px 0;
    }

    footer {
      font-size: 14px;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <?php include '../partials/header.php'; ?>
  
  <main class="wrap">
    <h1>👑 Admin Dashboard</h1>
    <ul>
      <li><a href="products.php">🛍 Manage Products</a></li>
      <li><a href="orders.php">📦 View Orders</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </main>

  <?php include '../partials/footer.php'; ?>
</body>
</html>
