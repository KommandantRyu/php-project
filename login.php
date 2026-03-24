<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login Page</title>
</head>
<body>
    <h1 class="title">Welcome to My Login Page</h1>

    <form action="process.php" method="POST" class="login-form">
        <label class="form-label">Email:</label>
        <input type="text" name="login_email" class="form-input" required placeholder="Enter your email..">

        <label class="form-label">Password:</label>
        <input type="password" name="login_pass" class="form-input" required placeholder="Enter your password..">

        <input type="submit" name="login" value="Login" class="btn-submit">
        <a href="reg.php" class="form-link">Click Here to Register!</a>
    </form>
</body>
</html>
