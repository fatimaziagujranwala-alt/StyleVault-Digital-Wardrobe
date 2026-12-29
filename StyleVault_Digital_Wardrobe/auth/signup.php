<?php
require_once __DIR__ . '/../config/db.php';
session_start(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) $error='Enter a name, valid email and password of at least 8 characters.';
 else {
  try {$st=$pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)"); $st->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); $_SESSION['user_id']=$pdo->lastInsertId(); $_SESSION['user_name']=$name; header("Location: ../dashboard.php"); exit;}
  catch(PDOException $e){$error='This email may already be registered.';}
 }
}
$page_title='Create account'; require __DIR__.'/../includes/header.php';
?>
<div class="auth-shell"><section class="auth-visual"><div class="auth-brand">STYLEVAULT</div><div class="auth-message"><span class="eyebrow light">A CLOSET THAT GETS YOU</span><h1>Less clutter.<br><em>More style.</em></h1><p>Bring your wardrobe together and make getting dressed feel effortless.</p><img src="../assets/images/wardrobe-hero.svg" alt="Illustrated wardrobe"></div><span class="auth-foot">YOUR STYLE, YOUR STORY.</span></section><section class="auth-form-wrap"><form class="auth-form" method="post"><span class="eyebrow">GET STARTED</span><h2>Create your account</h2><p class="muted">Build your personal digital wardrobe.</p><?php if($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?><label>Full name</label><input name="name" required placeholder="Your name"><label>Email address</label><input type="email" name="email" required placeholder="you@example.com"><label>Password</label><input type="password" name="password" minlength="8" required placeholder="At least 8 characters"><button class="btn primary full">Create account</button><p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p></form></section></div>
