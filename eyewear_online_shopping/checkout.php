<?php
session_start();
require 'db/config.php';
if (!isset($_SESSION['user'])) { 
  $_SESSION['message'] = 'Please login to checkout.'; 
  header('Location: login.php'); 
  exit; 
}

$uid = $_SESSION['user']['user_id'];
$stmt = $conn->prepare('SELECT c.cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = ?');
$stmt->bind_param('i', $uid); 
$stmt->execute(); 
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (!$items) { header('Location: cart.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']); 
    $state = trim($_POST['state']); 
    $mobile = trim($_POST['mobile']);

    if (!$address || !$mobile) $errors[] = 'Address and mobile are required.';

    if (!$errors) {
        $total = 0; foreach($items as $it) $total += $it['price'] * $it['quantity'];
        $ins = $conn->prepare('INSERT INTO orders (user_id, total_amount, address, state, mobile) VALUES (?,?,?,?,?)');
        $ins->bind_param('idsss', $uid, $total, $address, $state, $mobile); 
        $ins->execute();
        $order_id = $ins->insert_id;

        $itstmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)');
        foreach($items as $it) {
            $itstmt->bind_param('iiid', $order_id, $it['product_id'], $it['quantity'], $it['price']);
            $itstmt->execute();
        }

        $del = $conn->prepare('DELETE FROM cart WHERE user_id = ?'); 
        $del->bind_param('i', $uid); 
        $del->execute();
        $_SESSION['cart_count'] = 0;
        header('Location: order_success.php?id=' . $order_id); 
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Checkout | Elite Eyewear</title>
<link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<style>
  :root {
    --accent: #00d2ff;
    --glass: rgba(255, 255, 255, 0.05);
    --glass-border: rgba(255, 255, 255, 0.1);
  }

  body {
    /* Background Image - Eyewear focus */
    background: linear-gradient(rgba(10, 10, 10, 0.8), rgba(10, 10, 10, 0.8)), 
                url('https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=2000&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    font-family: 'Inter', sans-serif;
    margin: 0;
    color: #fff;
    min-height: 100vh;
  }

  .checkout-container {
    max-width: 1100px;
    margin: 100px auto 50px auto; /* Margin top to clear fixed header */
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
  }

  /* --- Titles --- */
  h1 { 
    font-family: 'Syncopate', sans-serif;
    font-size: 24px;
    letter-spacing: 5px;
    text-transform: uppercase;
    margin-bottom: 40px;
    grid-column: 1 / -1;
    color: var(--accent);
  }

  h2 { font-size: 16px; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px; display: flex; align-items: center; gap: 10px; }

  /* --- Shipping Card (Glassmorphism) --- */
  .card {
    background: var(--glass);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    padding: 40px;
    animation: slideInUp 0.6s ease-out;
  }

  .field { display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px; }

  label { font-size: 11px; font-weight: 700; color: #aaa; text-transform: uppercase; letter-spacing: 1px; }

  input {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid var(--glass-border);
    border-radius: 12px;
    padding: 15px;
    color: #fff;
    font-size: 15px;
    transition: all 0.3s;
  }

  input:focus {
    background: rgba(255, 255, 255, 0.08);
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 15px rgba(0, 210, 255, 0.2);
  }

  /* --- Receipt Sidebar --- */
  .summary-sidebar {
    position: sticky;
    top: 100px;
    height: fit-content;
    animation: fadeIn 1s ease-out;
  }

  .receipt {
    background: #fff;
    color: #000;
    border-radius: 30px;
    padding: 40px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.5);
  }

  .receipt h3 { font-family: 'Syncopate'; font-size: 14px; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px; }

  .order-items { list-style: none; padding: 0; margin: 0; }

  .order-items li {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    font-size: 13px;
    border-bottom: 1px dashed #ddd;
  }

  .order-items li span:last-child { font-weight: 700; }

  .total-box {
    margin-top: 30px;
    padding-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .total-label { font-family: 'Syncopate'; font-size: 12px; }
  .total-amount { font-size: 28px; font-weight: 800; color: #000; }

  /* --- Order Button --- */
  .btn-place-order {
    width: 100%;
    background: #000;
    color: #fff;
    border: none;
    padding: 20px;
    border-radius: 15px;
    font-family: 'Syncopate';
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 30px;
    transition: 0.3s;
    letter-spacing: 2px;
  }

  .btn-place-order:hover {
    background: var(--accent);
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 210, 255, 0.3);
  }

  /* --- Errors --- */
  .error-box {
    background: rgba(255, 71, 87, 0.1);
    color: #ff4757;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 30px;
    border: 1px solid #ff4757;
    font-size: 14px;
  }

  /* --- Keyframes --- */
  @keyframes slideInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

  @media (max-width: 900px) {
    .checkout-container { grid-template-columns: 1fr; margin-top: 80px; }
    .summary-sidebar { position: static; }
  }
      footer {
      text-align: center;
      padding: 20px;
      font-size: 12px;
      color: white;
    
    }
</style>
</head>
<body>

<?php include 'partials/header.php'; ?>

<main class="checkout-container">
  <h1>SECURE CHECKOUT</h1>

  <section class="shipping-section">
    <?php if($errors): ?>
      <div class="error-box">
        <?php foreach($errors as $e): ?>
          <div>⚠️ <?=htmlspecialchars($e)?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="card">
      <h2>📍 Shipping Intelligence</h2>
      <form id="checkoutForm" method="post">
        <div class="input-group">
          <div class="field">
            <label>Full Delivery Address</label>
            <input name="address" placeholder="STREET, BUILDING, SUITE" required>
          </div>
          
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="field">
              <label>State / Province</label>
              <input name="state" placeholder="STATE">
            </div>
            <div class="field">
              <label>Mobile Contact</label>
              <input name="mobile" type="tel" placeholder="+XX XXXXX XXXXX" required>
            </div>
          </div>
        </div>
      </form>
      <p style="font-size: 11px; color: #666; margin-top: 20px;">
        🔒 Encrypted End-to-End Shipping Verification.
      </p>
    </div>
  </section>

  <aside class="summary-sidebar">
    <div class="receipt">
      <h3>YOUR SELECTION</h3>
      <ul class="order-items">
        <?php 
          $total = 0;
          foreach($items as $it): 
            $subtotal = $it['price'] * $it['quantity'];
            $total += $subtotal;
        ?>
          <li>
            <span><?=htmlspecialchars($it['name'])?> (x<?=$it['quantity']?>)</span>
            <span>₹ <?=number_format($subtotal,2)?></span>
          </li>
        <?php endforeach; ?>
      </ul>

      <div style="margin-top: 20px; font-size: 12px; display: flex; justify-content: space-between; color: #666;">
        <span>SHIPPING</span>
        <span style="color: #27ae60; font-weight: 700;">COMPLIMENTARY</span>
      </div>

      <div class="total-box">
        <span class="total-label">TOTAL</span>
        <span class="total-amount">₹ <?=number_format($total,2)?></span>
      </div>

      <button type="submit" form="checkoutForm" class="btn-place-order">
        PLACE ORDER
      </button>
    </div>
  </aside>
</main>

<?php include 'partials/footer.php'; ?>

</body>
</html>