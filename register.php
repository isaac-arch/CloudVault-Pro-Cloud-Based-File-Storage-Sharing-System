<?php include "includes/config.php"; ?>
<form method="POST" class="container">
<h3>Create Account</h3>
<input name="fullname" required placeholder="Full Name">
<input type="email" name="email" required>
<input type="password" name="password" required>
<button name="register">Register</button>
</form>

<?php
if(isset($_POST['register'])){
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
$conn->query("INSERT INTO users(fullname,email,password)
VALUES('{$_POST['fullname']}','{$_POST['email']}','$pass')");
echo "Registration successful";
}
?>