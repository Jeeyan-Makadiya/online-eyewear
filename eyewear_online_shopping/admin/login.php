<?php
session_start();
require '../db/config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT user_id, name, email, password, role FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $u = $res->fetch_assoc();

    if ($u && $u['role'] === 'admin' && password_verify($password, $u['password'])) {
        unset($u['password']);
        $_SESSION['user'] = $u;
        header('Location: dashboard.php'); // redirect to dashboard in same folder
        exit;
    } else {
        $errors[] = 'Invalid credentials or not an admin.';
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Login | Eyewear Store</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.login-box {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
}
h1 { text-align:center; color:#0077cc; margin-bottom: 20px; }
form { display:flex; flex-direction:column; gap:15px; }
input { padding:10px; border-radius:6px; border:1px solid #ccc; }
button { padding:12px; border:none; border-radius:6px; background:#0077cc; color:#fff; cursor:pointer; }
button:hover { background:#005fa3; }
.error { background:#ffe5e5; color:#d32f2f; padding:8px; border-left:4px solid #d32f2f; border-radius:5px; }
</style>
</head>
<body>

<div class="login-box">
<h1>Admin Login</h1>
<?php if($errors) foreach($errors as $e) echo "<div class='error'>".htmlspecialchars($e)."</div>"; ?>
<form method="post" action="">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter admin email" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
</form>
</div>

</body>
</html>
