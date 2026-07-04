<?php
session_start();
require 'db/config.php';
$id = (int)($_GET['id'] ?? 0);
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user']['user_id'];
if ($id) {
    $d = $conn->prepare('DELETE FROM cart WHERE cart_id = ? AND user_id = ?');
    $d->bind_param('ii',$id,$uid); $d->execute();
}
$cc = $conn->prepare('SELECT SUM(quantity) as cnt FROM cart WHERE user_id = ?'); $cc->bind_param('i',$uid); $cc->execute(); $cnt = $cc->get_result()->fetch_assoc();
$_SESSION['cart_count'] = $cnt['cnt'] ?? 0;
header('Location: cart.php'); exit;
