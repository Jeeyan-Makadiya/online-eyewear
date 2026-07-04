<?php
session_start();
require 'db/config.php';

if (!isset($_SESSION['user'])) { 
  $_SESSION['message'] = 'Please login to view cart.'; 
  header('Location: login.php'); 
  exit; 
}

$uid = $_SESSION['user']['user_id'];
$stmt = $conn->prepare('SELECT c.cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = ?');
$stmt->bind_param('i', $uid); 
$stmt->execute(); 
$res = $stmt->get_result(); 
$items = $res->fetch_all(MYSQLI_ASSOC);

$total = 0; 
foreach($items as $it) {
    $total += $it['price'] * $it['quantity'];
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Shopping Bag | Eyewear Elite</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
  :root {
    --primary: #0077cc;
    --accent: #d4af37;
    --text: #1a1a1a;
    --glass: rgba(255, 255, 255, 0.75);
  }

  body {
    /* Updated Background with subtle dark overlay */
    background: linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), 
                url('https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=2000&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    
    font-family: 'Inter', sans-serif;
    margin: 0;
    color: var(--text);
    min-height: 100vh;
  }

  .main-container {
    max-width: 1100px;
    margin: 60px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 40px;
  }

  h1 {
    grid-column: span 2;
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    margin-bottom: 20px;
    color: #fff;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    animation: fadeInDown 0.8s ease;
  }

  /* --- Glass Cart List --- */
  .cart-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .cart-item {
    background: var(--glass);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    padding: 25px;
    border-radius: 24px;
    display: flex;
    align-items: center;
    gap: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.4);
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    opacity: 0;
    transform: translateY(20px);
    animation: slideUp 0.6s forwards;
  }

  .cart-item:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  }

  .item-img {
    width: 100px;
    height: 100px;
    background: #fff;
    border-radius: 16px;
    object-fit: contain;
    padding: 5px;
  }

  .item-details { flex-grow: 1; }
  .item-details h3 { margin: 0 0 8px 0; font-size: 20px; color: var(--text); }
  .item-details p { margin: 0; color: #555; font-size: 15px; font-weight: 500; }

  .item-price-qty { text-align: right; }
  .item-price { font-weight: 600; color: var(--primary); font-size: 20px; margin-bottom: 4px; }
  .unit-price { font-size: 12px; color: #777; letter-spacing: 0.5px; }

  .remove-link {
    color: #e74c3c;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 15px;
    display: inline-block;
    transition: color 0.3s;
  }
  .remove-link:hover { color: #c0392b; }

  /* --- Summary Sidebar --- */
  .summary-card {
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(10px);
    padding: 40px;
    border-radius: 30px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    height: fit-content;
    position: sticky;
    top: 40px;
    animation: fadeInRight 0.8s ease;
  }

  .summary-card h2 { 
    margin-top: 0; 
    font-family: 'Playfair Display', serif;
    font-size: 28px; 
    border-bottom: 1px solid #eee; 
    padding-bottom: 20px; 
  }
  
  .summary-row {
    display: flex;
    justify-content: space-between;
    margin: 20px 0;
    font-size: 16px;
    font-weight: 500;
  }

  .total-row {
    border-top: 2px solid #f1f1f1;
    padding-top: 20px;
    margin-top: 25px;
    font-weight: 700;
    font-size: 24px;
    color: #000;
  }

  .btn-checkout {
    display: block;
    background: var(--text);
    color: white;
    text-align: center;
    padding: 18px;
    border-radius: 16px;
    text-decoration: none;
    font-weight: 600;
    letter-spacing: 1px;
    margin-top: 30px;
    transition: all 0.3s;
  }

  .btn-checkout:hover {
    background: var(--primary);
    transform: scale(1.02);
    box-shadow: 0 10px 20px rgba(0, 119, 204, 0.3);
  }

  /* --- Empty State --- */
  .empty-state {
    grid-column: span 2;
    text-align: center;
    padding: 120px 20px;
    background: var(--glass);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,0.4);
  }

  /* --- Animations --- */
  @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }
  @keyframes fadeInRight { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
  @keyframes fadeInDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }

  @media (max-width: 950px) {
    .main-container { grid-template-columns: 1fr; }
    h1 { grid-column: span 1; font-size: 32px; }
    .summary-card { position: static; margin-top: 20px; }
  }
      footer {
      text-align: center;
      padding: 20px;
      font-size: 12px;
      color: black;
      
    }
</style>
</head>
<body>

<?php include 'partials/header.php'; ?>

<main class="main-container">
  <h1>Your Collection</h1>

  <?php if(!$items): ?>
    <div class="empty-state">
      <div style="font-size: 80px; margin-bottom: 25px;">🕶️</div>
      <h2 style="font-family: 'Playfair Display', serif; font-size: 32px;">Your bag is empty.</h2>
      <p style="color: #555; margin-bottom: 30px;">Style is a way to say who you are without having to speak.</p>
      <a class="btn-checkout" href="index.php" style="display:inline-block; padding: 15px 50px;">Browse Collection</a>
    </div>
  <?php else: ?>
    
    <div class="cart-list">
      <?php 
      $delay = 0;
      foreach($items as $it): 
        $delay += 0.15;
      ?>
      <div class="cart-item" style="animation-delay: <?=$delay?>s">
        <img
    class="item-img"
    src="assets/images/products/<?= htmlspecialchars($it['image']) ?>"
    alt="<?= htmlspecialchars($it['name']) ?>"
    onerror="this.src='assets/images/placeholder.png';">
        
        <div class="item-details">
          <h3><?=htmlspecialchars($it['name'])?></h3>
          <p>Quantity: <?=$it['quantity']?></p>
          <a class="remove-link" href="cart_remove.php?id=<?=$it['cart_id']?>">Remove Selection</a>
        </div>

        <div class="item-price-qty">
          <div class="item-price">₹ <?=number_format($it['price']*$it['quantity'],2)?></div>
          <div class="unit-price">₹ <?=number_format($it['price'],2)?> / pair</div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <aside class="summary-card">
      <h2>Order Summary</h2>
      <div class="summary-row">
        <span>Subtotal</span>
        <span>₹ <?=number_format($total,2)?></span>
      </div>
      <div class="summary-row">
        <span>Delivery</span>
        <span style="color: #27ae60; font-weight: 700;">COMPLIMENTARY</span>
      </div>
      <div class="total-row summary-row">
        <span>Total</span>
        <span>₹ <?=number_format($total,2)?></span>
      </div>

      <a class="btn-checkout" href="checkout.php">Proceed to Checkout</a>
      
      <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 25px; color: #777; font-size: 11px; font-weight: 600;">
        <span style="font-size: 16px;">🔒</span> 256-BIT SSL ENCRYPTED PAYMENT
      </div>
    </aside>

  <?php endif; ?>
</main>

<?php include 'partials/footer.php'; ?>

</body>
</html>