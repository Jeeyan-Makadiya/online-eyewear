<?php
session_start();
require '../db/config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: ../login.php');
  exit;
}

$res = $conn->query('SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.order_date DESC');
$orders = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Orders | Eyewear Store</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    main.wrap {
      max-width: 1000px;
      margin: 60px auto;
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
      letter-spacing: 0.5px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 15px;
    }

    th, td {
      text-align: left;
      padding: 12px 15px;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #0077cc;
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 600;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #f1f7ff;
      transition: background 0.3s ease;
    }

    td {
      color: #333;
    }

    /* Status badge style */
    td.status {
      font-weight: 600;
      text-transform: capitalize;
    }

    .status.pending { color: #d9831f; }
    .status.completed { color: #2a9d47; }
    .status.cancelled { color: #d64545; }

    /* Responsive */
    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr { display: block; }
      th { display: none; }
      td {
        border: none;
        padding: 10px;
        border-bottom: 1px solid #eee;
      }
      td::before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        color: #0077cc;
      }
    }

    footer, header {
      background: #222;
      color: white;
      text-align: center;
      padding: 10px 0;
    }
  </style>
</head>
<body>
  <?php include '../partials/header.php'; ?>

  <main class="wrap">
    <h1>📦 All Orders</h1>

    <?php if (count($orders) > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Amount</th>
          <th>Mobile</th>
          <th>State</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td data-label="Order ID"><?= $o['order_id'] ?></td>
            <td data-label="User"><?= htmlspecialchars($o['name']) ?></td>
            <td data-label="Amount">₹ <?= number_format($o['total_amount'], 2) ?></td>
            <td data-label="Mobile"><?= htmlspecialchars($o['mobile']) ?></td>
            <td data-label="State"><?= htmlspecialchars($o['state']) ?></td>
            <td data-label="Status" class="status <?= strtolower($o['status']) ?>">
              <?= htmlspecialchars($o['status']) ?>
            </td>
            <td data-label="Date"><?= htmlspecialchars($o['order_date']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p style="text-align:center;color:#888;">No orders found.</p>
    <?php endif; ?>
  </main>

  <?php include '../partials/footer.php'; ?>
</body>
</html>
