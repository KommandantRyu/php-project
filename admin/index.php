<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Admin Login</title>
</head>
<body class="admin-body">

    <h1 class="page-title">Login Page for Admin</h1>

    <form action="adminprocess.php" method="POST" class="admin-form">
        <label class="form-label">Email:</label>
        <input type="email" name="email" class="form-input" required placeholder="Email here...">

        <label class="form-label">Password:</label>
        <input type="password" name="pass" class="form-input" required placeholder="Password here...">

        <input type="submit" name="admin_login" value="Login" class="btn-submit">
    </form>
</body>
</html>