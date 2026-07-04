<?php
session_start();
require 'db/config.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare('SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id=u.user_id WHERE o.order_id = ?');
$stmt->bind_param('i',$id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Order Confirmed | Elite Eyewear</title>
  <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --accent: #00d2ff;
      --glass: rgba(15, 15, 15, 0.8);
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      /* Background image of a smiling person with goggles/eyewear */
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                  url('https://images.unsplash.com/photo-1517462964-21fdcec3f25b?q=80&w=2000&auto=format&fit=crop');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      color: #fff;
      display: flex;
      flex-direction: column;
    }

    main.wrap {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 100px 20px 40px 20px; /* Top padding to clear fixed header */
    }

    .success-card {
      background: var(--glass);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 30px;
      padding: 50px 40px;
      max-width: 500px;
      width: 100%;
      text-align: center;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
      animation: slideUpFade 0.8s cubic-bezier(0.165, 0.84, 0.44, 1), floating 4s ease-in-out infinite;
    }

    /* SVG Animated Checkmark */
    .checkmark-svg {
      width: 80px;
      height: 80px;
      display: block;
      margin: 0 auto 20px;
    }
    .checkmark-circle {
      stroke-dasharray: 166;
      stroke-dashoffset: 166;
      stroke-width: 2;
      stroke-miterlimit: 10;
      stroke: var(--accent);
      fill: none;
      animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }
    .checkmark-check {
      transform-origin: 50% 50%;
      stroke-dasharray: 48;
      stroke-dashoffset: 48;
      stroke: var(--accent);
      stroke-width: 3;
      fill: none;
      animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
    }

    h1 {
      font-family: 'Syncopate', sans-serif;
      font-size: 22px;
      letter-spacing: 3px;
      margin-bottom: 30px;
      color: #fff;
      line-height: 1.4;
    }

    .order-info {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 30px;
    }

    p {
      margin: 10px 0;
      font-size: 15px;
      color: #ccc;
    }

    .amount {
      font-size: 24px;
      font-weight: 700;
      color: var(--accent);
      margin: 15px 0;
    }

    .status-pill {
      background: rgba(0, 210, 255, 0.1);
      color: var(--accent);
      border: 1px solid var(--accent);
      border-radius: 50px;
      padding: 6px 20px;
      display: inline-block;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn {
      display: inline-block;
      background: #fff;
      color: #000;
      padding: 15px 35px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 700;
      font-size: 14px;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      text-transform: uppercase;
    }

    .btn:hover {
      background: var(--accent);
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 210, 255, 0.3);
    }

    /* Animations */
    @keyframes stroke { 100% { stroke-dashoffset: 0; } }
    @keyframes slideUpFade {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes floating {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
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
  <div class="success-card">
    <svg class="checkmark-svg" viewBox="0 0 52 52">
      <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
      <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
    </svg>

    <h1>SEE THE WORLD DIFFERENTLY</h1>
    
    <div class="order-info">
      <p>Your style is secured. Order <strong>#<?= htmlspecialchars($order['order_id']) ?></strong> is now being prepared.</p>
      <div class="amount">₹ <?= number_format($order['total_amount'], 2) ?></div>
      <div class="status-pill"><?= htmlspecialchars($order['status']) ?></div>
    </div>

    <p style="font-style: italic; font-size: 13px;">A confirmation email has been sent to <?= htmlspecialchars($order['name']) ?>.</p>

    <a href="index.php" class="btn">Back to Collection</a>
  </div>
</main>

<?php include 'partials/footer.php'; ?>

</body>
</html>