<?php
    require_once "./components/header.php"
?>

<div>
    <h1>Login</h1>
    <form action="">
        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <a href="register.php">Don't have an account? Register</a>
    <a href="forgot-password.php">Forgot password?</a>
</div>