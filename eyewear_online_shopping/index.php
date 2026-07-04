<?php
session_start();
require 'db/config.php';
$search = $_GET['q'] ?? '';

$stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY created_at DESC");
$like = '%' . $search . '%';
$stmt->bind_param('ss', $like, $like);
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>COLLECTION</title>
  <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --accent: #00d2ff;
      --glass: rgba(255, 255, 255, 0.05);
      --glass-border: rgba(255, 255, 255, 0.1);
    }

    body {
      background: #0f0f0f url('https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=2000') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      font-family: 'Inter', sans-serif;
      margin: 0;
    }

    .overlay {
      background: radial-gradient(circle at center, rgba(15,15,15,0.7) 0%, rgba(15,15,15,0.95) 100%);
      min-height: 100vh;
      padding: 50px 20px;
    }

    h1 {
      font-family: 'Syncopate', sans-serif;
      text-transform: uppercase;
      letter-spacing: 8px;
      text-align: center;
      margin-bottom: 40px;
      background: linear-gradient(to right, #fff, var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Modern Search */
    .search-container {
      display: flex;
      justify-content: center;
      margin-bottom: 60px;
    }

    .search-box {
      background: var(--glass);
      backdrop-filter: blur(15px);
      border: 1px solid var(--glass-border);
      border-radius: 100px;
      padding: 8px 10px 8px 25px;
      display: flex;
      width: 100%;
      max-width: 600px;
      transition: 0.4s;
    }

    .search-box:focus-within {
      border-color: var(--accent);
      box-shadow: 0 0 20px rgba(0, 210, 255, 0.2);
    }

    .search-box input {
      background: none;
      border: none;
      color: #fff;
      flex: 1;
      font-size: 16px;
      outline: none;
    }

    .search-box button {
      background: var(--accent);
      border: none;
      border-radius: 100px;
      padding: 12px 30px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s;
    }

    /* Product Grid */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .card {
      background: var(--glass);
      backdrop-filter: blur(10px);
      border: 1px solid var(--glass-border);
      border-radius: 24px;
      padding: 15px;
      transition: 0.5s;
      opacity: 0;
      transform: translateY(30px);
      animation: emerge 0.8s forwards;
    }

    .card:hover {
      background: rgba(255,255,255,0.1);
      border-color: var(--accent);
      transform: translateY(-10px) scale(1.02);
    }

    .card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 18px;
      margin-bottom: 20px;
    }

    .card h3 { margin: 0 0 10px 0; font-weight: 700; }
    .card p { font-size: 14px; color: #aaa; line-height: 1.6; }
    
    .price-tag {
      font-size: 22px;
      font-weight: 700;
      color: var(--accent);
      margin: 20px 0;
      display: block;
    }

    .btn-group { display: flex; gap: 10px; }
    .btn {
      flex: 1;
      padding: 12px;
      border-radius: 12px;
      text-align: center;
      text-decoration: none;
      font-weight: 700;
      font-size: 13px;
      transition: 0.3s;
    }
    .btn-main { background: #fff; color: #000; }
    .btn-outline { border: 1px solid #fff; color: #fff; }
    .btn-main:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

    @keyframes emerge { to { opacity: 1; transform: translateY(0); } }
        footer {
      text-align: center;
      padding: 20px;
      font-size: 12px;
      color: black;
      
    }
  </style>
</head>
<body>
  <div class="overlay">
    <?php include 'partials/header.php'; ?>
    <main>
      <h1>COLLECTION</h1>
      <form class="search-container" method="get">
        <div class="search-box">
          <input type="text" name="q" placeholder="Find your style..." value="<?=htmlspecialchars($search)?>">
          <button type="submit">SEARCH</button>
        </div>
      </form>

      <div class="grid">
        <?php foreach($products as $i => $p): ?>
          <div class="card" style="animation-delay: <?=$i * 0.1?>s">
            <img src="assets/images/<?= $p['image'] ?: 'placeholder.png' ?>" alt="eyewear">
            <h3><?=htmlspecialchars($p['name'])?></h3>
            <p><?=htmlspecialchars(substr($p['description'], 0, 70))?>...</p>
            <span class="price-tag">₹ <?=number_format($p['price'], 2)?></span>
            <div class="btn-group">
              <a href="product.php?id=<?=$p['product_id']?>" class="btn btn-outline">DETAILS</a>
              <a href="cart_add.php?id=<?=$p['product_id']?>" class="btn btn-main">ADD TO CART</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </main>
  </div>
  <?php include 'partials/footer.php'; ?>
</body>
</html>