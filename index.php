<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Login -->
<div id="loginBox">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <input name="email" type="email" placeholder="Email"><br><br>
        <input name="password" type="password" placeholder="Password"><br><br>
        <button type="submit">Login</button>
    </form>

    <p onclick="showRegister()" style="cursor:pointer;">Go to Register</p>
</div>

<hr>

<!-- Register -->
<div id="registerBox" style="display:none;">
    <h2>Register</h2>
    <form action="register.php" method="POST">
        <input name="name" type="text" placeholder="Name"><br><br>
        <input name="email" type="email" placeholder="Email"><br><br>
        <input name="password" type="password" placeholder="Password"><br><br>
        <button type="submit">Sign Up</button>
    </form>

    <p onclick="showLogin()" style="cursor:pointer;">Back to Login</p>
</div>

<script>
function showRegister(){
    document.getElementById("loginBox").style.display = "none";
    document.getElementById("registerBox").style.display = "block";
}

function showLogin(){
    document.getElementById("registerBox").style.display = "none";
    document.getElementById("loginBox").style.display = "block";
}
</script>

</body>
</html>