<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Registration Page</title>
</head>
<body>
    
    <h1 class="title">Registration Form</h1>

    <form action="process.php" method="POST" class="reg-form">
        <label class="form-label">Name: </label>
        <input type="text" name="nm" class="form-input" placeholder="Enter your name.." required>

        <label class="form-label">Email: </label>
        <input type="email" name="email" class="form-input" placeholder="Enter your email.." required>

        <label class="form-label">Password: </label>
        <input type="password" name="pass" class="form-input" placeholder="Enter your password.." required>

        <label class="form-label">Phone Number: </label>
        <input type="text" name="pn" class="form-input" placeholder="Enter your phone number.." required>

        <input type="submit" name="reg_button" value="Register" class="btn-submit">
        
        <a href="login.php" class="form-link">Click Here to Login!</a>
    </form>

</body>
</html>
