<?php
session_start();
require 'db/config.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

$uid = $_SESSION['user']['user_id'];
$stmt = $conn->prepare('SELECT * FROM users WHERE user_id = ?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Profile | Eyewear Store</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(135deg, #e0f7fa, #80deea);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    main.wrap {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .profile-card {
      background: #fff;
      border-radius: 14px;
      padding: 40px;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      font-size: 26px;
      text-align: center;
      margin-bottom: 25px;
      color: #0077cc;
      border-bottom: 2px solid #0077cc;
      display: inline-block;
      padding-bottom: 5px;
    }

    .info {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .info p {
      font-size: 16px;
      color: #333;
      background: #f9f9f9;
      padding: 12px 15px;
      border-radius: 8px;
      border-left: 5px solid #0077cc;
      transition: background 0.3s ease;
    }

    .info p:hover {
      background: #f0faff;
    }

    .btn {
      display: block;
      width: 100%;
      margin-top: 25px;
      background: #0077cc;
      color: #fff;
      text-align: center;
      padding: 12px 0;
      border-radius: 8px;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background: #005fa3;
    }

    footer {
      text-align: center;
      padding: 20px;
      font-size: 12px;
      color: rgba(255, 255, 255, 0.4);
      background: rgba(0, 0, 0, 0.3);
    }
  </style>
</head>
<body>
<?php include 'partials/header.php'; ?>

<main class="wrap">
  <div class="profile-card">
    <h1>Your Profile</h1>
    <div class="info">
      <p><strong>Name:</strong> <?= htmlspecialchars($u['name']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($u['email']) ?></p>
      <p><strong>Mobile:</strong> <?= htmlspecialchars($u['mobile']) ?></p>
      <p><strong>Address:</strong> <?= htmlspecialchars($u['address']) ?></p>
    </div>
    <a href="order_history.php" class="btn">View Order History</a>
  </div>
</main>

<?php include 'partials/footer.php'; ?>
</body>
</html>
