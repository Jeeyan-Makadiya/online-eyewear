<?php
session_start();
require 'db/config.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = 'Please login to add to cart.';
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user']['user_id'];

// Database logic
$stmt = $conn->prepare('SELECT cart_id, quantity FROM cart WHERE user_id=? AND product_id=?');
$stmt->bind_param('ii', $uid, $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if ($r) {
    $q = $r['quantity'] + 1;
    $u = $conn->prepare('UPDATE cart SET quantity=? WHERE cart_id=?');
    $u->bind_param('ii', $q, $r['cart_id']);
    $u->execute();
} else {
    $i = $conn->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,1)');
    $i->bind_param('ii', $uid, $id);
    $i->execute();
}

// Update session count
$cc = $conn->prepare('SELECT SUM(quantity) as cnt FROM cart WHERE user_id = ?');
$cc->bind_param('i', $uid);
$cc->execute();
$cnt = $cc->get_result()->fetch_assoc();
$_SESSION['cart_count'] = $cnt['cnt'] ?? 0;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Selection Confirmed | Elite Eyewear</title>
<link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<style>
    :root {
        --accent: #00d2ff;
        --gold: #d4af37;
        --dark: #0a0a0a;
    }

    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        height: 100vh;
        background-color: var(--dark);
        color: white;
        display: flex;
        overflow: hidden;
    }

    /* --- Left: Cinematic Background --- */
    .visual-panel {
        flex: 1;
        position: relative;
        background: url('https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=2000&auto=format&fit=crop') center;
        background-size: cover;
        animation: imageZoom 10s infinite alternate;
    }

    .visual-panel::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to right, rgba(10,10,10,0) 0%, rgba(10,10,10,1) 95%);
    }

    /* --- Right: Content Panel --- */
    .content-panel {
        flex: 0.8;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 0 10%;
        z-index: 10;
        border-left: 1px solid rgba(255,255,255,0.05);
    }

    .status-badge {
      font-family: 'Syncopate', sans-serif;
      font-size: 10px;
      letter-spacing: 5px;
      color: var(--gold);
      margin-bottom: 20px;
      display: inline-block;
      padding: 5px 15px;
      border: 1px solid var(--gold);
      border-radius: 50px;
      animation: fadeIn 1s ease both;
    }

    h1 {
        font-family: 'Syncopate', sans-serif;
        font-size: 3.5rem;
        text-transform: uppercase;
        letter-spacing: -2px;
        line-height: 0.9;
        margin: 0;
        animation: slideInLeft 0.8s ease 0.2s both;
    }

    h1 span {
      color: var(--accent);
      display: block;
      font-weight: 400;
    }

    p {
        font-size: 1.1rem;
        color: #888;
        margin: 40px 0;
        max-width: 400px;
        line-height: 1.8;
        animation: fadeIn 1s ease 0.5s both;
    }

    /* --- Redirect Timer --- */
    .redirect-wrapper {
      display: flex;
      align-items: center;
      gap: 20px;
      animation: fadeIn 1s ease 0.8s both;
    }

    .timer-circle {
        position: relative;
        width: 80px;
        height: 80px;
    }

    .timer-circle svg {
        width: 80px;
        height: 80px;
        transform: rotate(-90deg);
    }

    .timer-circle circle {
        fill: none;
        stroke: var(--accent);
        stroke-width: 3;
        stroke-dasharray: 226;
        stroke-dashoffset: 226;
        animation: countdown 3s linear forwards;
    }

    .timer-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-family: 'Syncopate', sans-serif;
        font-weight: 700;
        font-size: 18px;
    }

    .cart-link {
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 2px;
        border-bottom: 2px solid var(--accent);
        padding-bottom: 5px;
        transition: 0.3s;
    }

    .cart-link:hover {
      color: var(--accent);
      letter-spacing: 4px;
    }

    /* --- Animations --- */
    @keyframes imageZoom {
        from { transform: scale(1); }
        to { transform: scale(1.1); }
    }

    @keyframes countdown {
        from { stroke-dashoffset: 226; }
        to { stroke-dashoffset: 0; }
    }

    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-50px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @media (max-width: 1000px) {
        .visual-panel { display: none; }
        .content-panel { flex: 1; text-align: center; align-items: center; }
        h1 { font-size: 2.5rem; }
    }
</style>
</head>
<body>

<div class="visual-panel"></div>

<div class="content-panel">
    <div class="status-badge">REFINED SELECTION</div>
    <h1>Added to<span>the vault.</span></h1>
    <p>Your piece has been curated into your collection. Redirecting to your bag in a moment.</p>

    <div class="redirect-wrapper">
      <div class="timer-circle">
          <svg>
              <circle cx="40" cy="40" r="36"></circle>
          </svg>
          <span class="timer-text" id="timer">3</span>
      </div>
      <a href="cart.php" class="cart-link">GO TO BAG NOW</a>
    </div>
</div>

<script>
    let sec = 3;
    const timer = document.getElementById("timer");
    const interval = setInterval(() => {
        sec--;
        timer.textContent = sec;
        if (sec <= 0) {
            clearInterval(interval);
            window.location.href = "cart.php";
        }
    }, 1000);
</script>

</body>
</html>