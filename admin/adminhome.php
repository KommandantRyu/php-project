<?php
    include "../conn.php";
    session_start();

    $email = $_SESSION['email'];

    $getadminname = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");

    while($row = mysqli_fetch_object($getadminname)){
        $admin_name = $row -> admin_name;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title><?php echo $admin_name; ?></title>
</head>
<body class="admin-body">

    <h1 class="page-title">Welcome Admin <?php echo $admin_name; ?>!</h1>

    <nav class="admin-nav">
        <a href="adminhome.php" class="nav-link">HOME</a>
        <a href="userpost.php" class="nav-link">USER'S POST</a>
        <a href="index.php" class="nav-link">LOGOUT</a>
    </nav>
</body>
</html>
