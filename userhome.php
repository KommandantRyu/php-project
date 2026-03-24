<?php
include "conn.php";
session_start();


if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$e = $_SESSION['email'];
$name = "";
$user_id = "";

$getname = mysqli_query($conn, "SELECT * FROM users WHERE email = '$e'");

if($row = mysqli_fetch_object($getname)){
    $name = $row->name;
    $user_id = $row->user_id;
} else {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php echo htmlspecialchars($name); ?></title>
</head>
<body class="user-body">

    <nav class="user-nav">
        <a href="userhome.php" class="nav-link">HOME</a>
        <a href="" class="nav-link">GALLERY</a>
        <a href="" class="nav-link">GROUP PROJECT</a>
        <a href="createpost.php" class="nav-link">CREATE POST</a>
        <a href="update_profile.php" class="nav-link">UPDATE PROFILE</a>
        <a href="login.php" class="nav-link">LOGOUT</a>
    </nav>

    <h1 class="page-title">This is Your Post</h1>

    <?php
    $getpost = mysqli_query($conn, "SELECT * FROM posts WHERE posted_by='$name'");

    if(mysqli_num_rows($getpost) > 0){
        while($row1 = mysqli_fetch_assoc($getpost)){
    ?>
        <div class="post">
            <h2 class="post-title">Title: <?php echo htmlspecialchars($row1['title']); ?></h2>
            <h3 class="post-date">Date: <?php echo htmlspecialchars($row1['mydate']); ?></h3>
            <h3 class="post-description">Description: <?php echo htmlspecialchars($row1['desc']); ?></h3>
        </div>
    <?php
        }
    } else {
        echo "<p>No posts found.</p>";
    }
    ?>

</body>
</html>