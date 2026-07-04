<?php
// Session is assumed to be started in the parent file
?>
<header class="site-header">
  <div class="header-blur"></div>
  <div class="wrap">
    <a class="brand" href="index.php">ELITE<span>EYEWEAR</span></a>
    
    <nav>
      <div class="nav-links">
        <a href="index.php" class="nav-item">COLLECTION</a>
        <a href="cart.php" class="nav-item cart-link">
          MY CART
          <span class="cart-badge"><?= isset($_SESSION['cart_count']) ? (int)$_SESSION['cart_count'] : 0 ?></span>
        </a>
      </div>

      <div class="user-actions">
        <?php if (isset($_SESSION['user'])): ?>
          <div class="user-profile">
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
              <a href="admin/" class="admin-link">DASHBOARD</a>
              <span class="user-name admin-status">ADMIN: <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
            <?php else: ?>
              <span class="user-name"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
            <?php endif; ?>
            <a href="logout.php" class="logout-btn">LOGOUT</a>
          </div>
        <?php else: ?>
          <a href="login.php" class="nav-item">LOGIN</a>
          <a href="register.php" class="btn-register">REGISTER</a>
        <?php endif; ?>
      </div>
    </nav>
  </div>
</header>

<style>
/* --- Elite Header Styling --- */
.site-header {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 2000;
  transition: all 0.4s ease;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

/* Glassmorphism Background */
.header-blur {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(15, 15, 15, 0.7);
  backdrop-filter: blur(15px);
  -webkit-backdrop-filter: blur(15px);
  z-index: -1;
}

.site-header .wrap {
  max-width: 1300px;
  margin: 0 auto;
  padding: 18px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* --- Brand Identity --- */
.site-header .brand {
  font-family: 'Syncopate', sans-serif;
  font-size: 20px;
  font-weight: 700;
  color: #fff;
  text-decoration: none;
  letter-spacing: 4px;
  display: flex;
  align-items: center;
}

.site-header .brand span {
  font-weight: 300;
  color: #00d2ff;
  margin-left: 8px;
}

/* --- Navigation --- */
.site-header nav {
  display: flex;
  align-items: center;
  gap: 40px;
}

.nav-links {
  display: flex;
  gap: 30px;
}

.nav-item {
  color: rgba(255, 255, 255, 0.7);
  text-decoration: none;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 1.5px;
  transition: 0.3s;
  position: relative;
}

.nav-item:after {
  content: '';
  position: absolute;
  bottom: -5px;
  left: 0;
  width: 0;
  height: 2px;
  background: #00d2ff;
  transition: 0.3s;
}

.nav-item:hover {
  color: #fff;
}

.nav-item:hover:after {
  width: 100%;
}

/* --- Cart & Badges --- */
.cart-link {
  display: flex;
  align-items: center;
  gap: 8px;
}

.cart-badge {
  background: #00d2ff;
  color: #000;
  font-size: 10px;
  font-weight: 800;
  padding: 2px 7px;
  border-radius: 20px;
  box-shadow: 0 0 10px rgba(0, 210, 255, 0.4);
}

/* --- User Section --- */
.user-actions {
  display: flex;
  align-items: center;
  border-left: 1px solid rgba(255, 255, 255, 0.1);
  padding-left: 30px;
}

.user-profile {
  display: flex;
  align-items: center;
  gap: 20px;
}

.user-name {
  color: #fff;
  font-size: 13px;
  font-weight: 500;
  opacity: 0.8;
}

.admin-status {
  color: #00d2ff;
  font-weight: 700;
  font-size: 11px;
}

.logout-btn {
  color: #ff4757;
  text-decoration: none;
  font-size: 11px;
  font-weight: 700;
  border: 1px solid rgba(255, 71, 87, 0.3);
  padding: 5px 12px;
  border-radius: 6px;
  transition: 0.3s;
}

.logout-btn:hover {
  background: #ff4757;
  color: #fff;
}

.btn-register {
  background: #fff;
  color: #000;
  text-decoration: none;
  font-size: 12px;
  font-weight: 700;
  padding: 10px 22px;
  border-radius: 50px;
  transition: 0.3s;
  margin-left: 15px;
}

.btn-register:hover {
  background: #00d2ff;
  color: #fff;
  transform: scale(1.05);
}

.admin-link {
  color: #00d2ff;
  text-decoration: underline;
  font-size: 12px;
  font-weight: 700;
}

/* --- Responsive --- */
@media (max-width: 900px) {
  .site-header nav { gap: 20px; }
  .user-actions { padding-left: 15px; }
  .nav-links { display: none; } /* Consider a mobile menu for production */
}
</style>