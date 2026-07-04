<?php
session_start();
require 'db/config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT user_id,name,email,password,role FROM users WHERE email=?');
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res=$stmt->get_result();
    $u=$res->fetch_assoc();

    if($u && password_verify($password,$u['password'])){
        unset($u['password']);
        $_SESSION['user']=$u;
        $uid=$u['user_id'];

        $c=$conn->prepare('SELECT SUM(quantity) as cnt FROM cart WHERE user_id=?');
        $c->bind_param('i',$uid);
        $c->execute();
        $cr=$c->get_result()->fetch_assoc();
        $_SESSION['cart_count']=$cr['cnt']??0;

        header('Location:index.php');
        exit;
    } else {
        $errors[]="Invalid email or password";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Eyewear Elite</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0077cc;
            --glass: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        /* Full Screen Background */
        .bg-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            z-index: -1;
            transition: transform 0.5s ease-out;
        }

        main {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Glass Login Card */
        .login-glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            width: 100%;
            max-width: 400px;
            padding: 50px 40px;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            color: white;
            text-align: center;
            animation: cardEntrance 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: scale(0.8) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        h1 { font-weight: 300; letter-spacing: 5px; margin-bottom: 10px; text-transform: uppercase; }
        p.subtitle { opacity: 0.7; margin-bottom: 40px; font-size: 14px; }

        form { display: flex; flex-direction: column; gap: 20px; }

        .input-group { position: relative; }

        input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            padding: 15px 20px;
            border-radius: 15px;
            color: white;
            font-size: 16px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #fff;
            box-shadow: 0 0 15px rgba(255,255,255,0.2);
        }

        input::placeholder { color: rgba(255,255,255,0.5); }

        /* Modern Gradient Button */
        button {
            margin-top: 10px;
            padding: 16px;
            border: none;
            border-radius: 15px;
            background: #fff;
            color: #1a1a1a;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            background: var(--primary);
            color: white;
        }

        /* Error/Message Styling */
        .alert {
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            backdrop-filter: blur(5px);
        }
        .error { background: rgba(255, 0, 0, 0.2); color: #ffb3b3; border: 1px solid rgba(255,0,0,0.3); }
        .success { background: rgba(0, 255, 0, 0.1); color: #b3ffb3; border: 1px solid rgba(0,255,0,0.3); }

        .footer-links { margin-top: 30px; font-size: 14px; opacity: 0.8; }
        .footer-links a { color: #fff; font-weight: 700; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,0.3); }
        .footer-links a:hover { border-bottom-color: #fff; }

    </style>
</head>
<body>

    <div class="bg-container" id="bg"></div>

    <main>
        <div class="login-glass-card">
            <h1>LOGIN</h1>
          

            <?php if($errors): ?>
                <?php foreach($errors as $e): ?>
                    <div class="alert error"><?= $e ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if(isset($_SESSION['message'])): ?>
                <div class="alert success"><?= $_SESSION['message'] ?></div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <form method="post">
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit">Sign In</button>
            </form>

            <div class="footer-links">
                New to Elite? <a href="register.php">Create Account</a>
            </div>
        </div>
    </main>

    <script>
        // Parallax Effect
        document.addEventListener('mousemove', (e) => {
            const bg = document.getElementById('bg');
            const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
            const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
            bg.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
        });
    </script>
</body>
</html>