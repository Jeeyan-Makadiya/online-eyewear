<?php
session_start();
require 'db/config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM products WHERE product_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();
if (!$p) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($p['name']) ?> | Eyewear Elite</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0077cc;
      --accent: #00d2ff;
      --glass: rgba(255, 255, 255, 0.85);
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      /* Immersive Background Image */
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                  url('https://images.unsplash.com/photo-1556306535-0f09a537f0a3?q=80&w=2000&auto=format&fit=crop');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    main.container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 60px 20px;
    }

    /* Floating Glassmorphism Card */
    .glass-card {
      background: var(--glass);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border-radius: 30px;
      max-width: 1000px;
      width: 100%;
      display: flex;
      overflow: hidden;
      box-shadow: 0 25px 50px rgba(0,0,0,0.3);
      animation: cardEntrance 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    @keyframes cardEntrance {
      from { opacity: 0; transform: scale(0.9) translateY(30px); }
      to { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Left Side: Product Image */
    .product-visual {
      flex: 1;
      background: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      position: relative;
      animation: slideInLeft 1s ease;
    }

    .product-visual img {
      max-width: 100%;
      height: auto;
      transition: transform 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
      filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1));
    }

    .product-visual:hover img {
      transform: scale(1.1) rotate(-2deg);
    }

    /* Right Side: Details */
    .product-info {
      flex: 1;
      padding: 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      animation: slideInRight 1s ease;
    }

    @keyframes slideInLeft { from { transform: translateX(-50px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideInRight { from { transform: translateX(50px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

    .category-tag {
      text-transform: uppercase;
      letter-spacing: 2px;
      font-size: 12px;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 10px;
      display: block;
    }

    h1 {
      font-size: 36px;
      margin: 0 0 20px;
      color: #1a1a1a;
      line-height: 1.2;
    }

    .description {
      font-size: 16px;
      line-height: 1.8;
      color: #4a5568;
      margin-bottom: 30px;
    }

    .price-tag {
      font-size: 32px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 40px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* Animated Button */
    .btn-add {
      background: #1a1a1a;
      color: white;
      text-decoration: none;
      padding: 18px 40px;
      border-radius: 50px;
      font-weight: 700;
      text-align: center;
      transition: all 0.3s;
      display: inline-block;
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
      position: relative;
      overflow: hidden;
    }

    .btn-add:hover {
      background: var(--primary);
      transform: translateY(-3px);
      box-shadow: 0 15px 30px rgba(0, 119, 204, 0.3);
    }

    /* Responsive */
    @media (max-width: 850px) {
      .glass-card { flex-direction: column; border-radius: 20px; }
      .product-info { padding: 40px; }
      .product-visual { padding: 40px; }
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

<main class="container">
  <div class="glass-card">
    <div class="product-visual">
      <img src="<?= ($p['image'] ? 'assets/images/' . htmlspecialchars($p['image']) : 'assets/images/placeholder.png') ?>" alt="<?= htmlspecialchars($p['name']) ?>">
    </div>

    <div class="product-info">
      <span class="category-tag">Premium Collection</span>
      <h1><?= htmlspecialchars($p['name']) ?></h1>
      
      <div class="description">
        <?= nl2br(htmlspecialchars($p['description'])) ?>
      </div>

      <div class="price-tag">
        ₹ <?= number_format($p['price'], 2) ?>
      </div>

      <a class="btn-add" href="cart_add.php?id=<?= $p['product_id'] ?>">
        Add to Shopping Bag
      </a>
      
      <p style="margin-top: 25px; font-size: 13px; color: #94a3b8; display: flex; align-items: center; gap: 5px;">
        <span>🛡️</span> 2-Year Warranty & Free Global Shipping
      </p>
    </div>
  </div>
</main>

<?php include 'partials/footer.php'; ?>

</body>
</html>