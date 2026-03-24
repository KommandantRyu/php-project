<?php
    include "conn.php";
    session_start();

    $e = $_SESSION['email'];

    $getname = mysqli_query($conn, "SELECT * FROM users WHERE email = '$e' ");
    while($row = mysqli_fetch_object($getname)){
        $name = $row -> name;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php echo $name;?></title>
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

    <h1 class="page-title">Create Post</h1>

    <form action="process.php" method="POST" class="create-form">

        <label class="form-label">Title of your Post</label>
        <input type="text" name="title" class="form-input" required placeholder="Add Title here..">

        <label class="form-label">Select Date</label>
        <input type="date" name="mydate" class="form-input" required>

        <label class="form-label">Add Description</label>
        <textarea name="desc" cols="50" rows="10" placeholder="Add Description here.." class="form-textarea"></textarea>

        <input type="hidden" name="posted_by" value="<?php echo $name; ?>">

        <input type="submit" name="create_post" value="Post" class="btn-submit">

    </form>
</body>
</html>
