<?php
session_start();
require 'db/config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $mobile = trim($_POST['mobile']);
    $address = trim($_POST['address']);
    $state = trim($_POST['state']);

    if (!$name || !$email || !$password) $errors[] = 'Name, email and password are required.';

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (name,email,password,mobile,address,state) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param('ssssss', $name,$email,$hash,$mobile,$address,$state);
        if ($stmt->execute()) {
            $_SESSION['message'] = 'Registration successful. Please login.';
            header('Location: login.php');
            exit;
        } else {
            $errors[] = 'Email may already be registered.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Join the Elite | Eyewear Store</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
    :root {
        --primary: #1a1a1a;
        --accent: #d4af37; /* Gold accent for luxury feel */
        --glass: rgba(255, 255, 255, 0.15);
    }

    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        font-family: 'Poppins', sans-serif;
        /* BACKGROUND IMAGE FOR SPECTACLES */
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                    url('https://images.unsplash.com/photo-1574258495973-f010dfbb5371?q=80&w=2000&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        background-attachment: fixed; /* Parallax effect */
        display: flex;
        flex-direction: column;
    }

    main {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
    }

    /* Glassmorphism Container */
    .glass-card {
        background: var(--glass);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 30px;
        padding: 50px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 25px 45px rgba(0,0,0,0.2);
        animation: scaleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        text-align: center;
        color: white;
    }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        margin-bottom: 10px;
        letter-spacing: 2px;
    }

    p.subtitle {
        font-weight: 300;
        margin-bottom: 30px;
        opacity: 0.8;
    }

    /* Input Styling */
    .input-group {
        position: relative;
        margin-bottom: 15px;
        opacity: 0;
        animation: fadeInUp 0.5s ease forwards;
    }

    /* Staggered Delay */
    .input-group:nth-child(1) { animation-delay: 0.2s; }
    .input-group:nth-child(2) { animation-delay: 0.3s; }
    .input-group:nth-child(3) { animation-delay: 0.4s; }
    .input-group:nth-child(4) { animation-delay: 0.5s; }
    .input-group:nth-child(5) { animation-delay: 0.6s; }
    .input-group:nth-child(6) { animation-delay: 0.7s; }

    input {
        width: 100%;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        color: white;
        font-size: 15px;
        outline: none;
        transition: 0.3s;
        box-sizing: border-box;
    }

    input::placeholder { color: rgba(255,255,255,0.7); }

    input:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: var(--accent);
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
    }

    /* Gold Pulse Button */
    button {
        width: 100%;
        background: var(--accent);
        color: #1a1a1a;
        border: none;
        padding: 16px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        margin-top: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    button:hover {
        background: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
    }

    .error-box {
        background: rgba(255, 0, 0, 0.2);
        color: #ffcccc;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        border-left: 4px solid #ff4d4d;
    }

    .login-link {
        margin-top: 25px;
        font-size: 14px;
        opacity: 0.8;
    }

    .login-link a {
        color: var(--accent);
        text-decoration: none;
        font-weight: 600;
    }

    @keyframes fadeInUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @media (max-width: 600px) {
        .glass-card { padding: 30px 20px; }
    }
</style>
</head>
<body>

<main>
    <div class="glass-card">
        <h1>REGISTER</h1>
        <p class="subtitle"></p>

        <?php if ($errors): ?>
            <div class="error-box">
                <?php foreach ($errors as $e): echo htmlspecialchars($e) . "<br>"; endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="input-group"><input name="name" type="text" placeholder="Full Name" required></div>
            <div class="input-group"><input name="email" type="email" placeholder="Email Address" required></div>
            <div class="input-group"><input name="password" type="password" placeholder="Password" required></div>

            
            <button type="submit">GO TO LOGIN</button>
        </form>

        <div class="login-link">
            Already a member? <a href="login.php">Sign In</a>
        </div>
    </div>
</main>

</body>
</html>