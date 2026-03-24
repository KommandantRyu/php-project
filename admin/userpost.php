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

    <h1 class="section-title">All Posts by the Users</h1>

    <?php
        $getuserpost = mysqli_query($conn, "SELECT * FROM post");
        while($row1 = mysqli_fetch_array($getuserpost)){
    ?>
        <div class="post-card">
            <h2 class="post-title">Title: <?php echo $row1['title']; ?></h2>
            <h3 class="post-date">Date: <?php echo $row1['mydate']; ?></h3>
            <p class="post-description">Description: <?php echo $row1['description']; ?></p>
            <p class="post-author">Posted By: <?php echo $row1['posted_by']; ?></p>
        </div>
    <?php
        }
    ?>
</body>
</html>
