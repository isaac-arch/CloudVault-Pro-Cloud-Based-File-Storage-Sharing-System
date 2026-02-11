<?php include "includes/config.php"; ?>
<form method="POST" class="container">
<h3>Login</h3>
<input name="email" required>
<input type="password" name="password" required>
<button name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
$q=$conn->query("SELECT * FROM users WHERE email='{$_POST['email']}'");
$u=$q->fetch_assoc();
if($u && password_verify($_POST['password'],$u['password'])){
$_SESSION['user']=$u;
header("Location: dashboard.php");
}
}
?>