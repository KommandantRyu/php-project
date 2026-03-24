<?php
    include "conn.php";
    session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}
$e = $_SESSION['email'];

    $getname = mysqli_query($conn, "SELECT * FROM users WHERE email = '$e' ");
    while($row = mysqli_fetch_object($getname)){
        $id = $row -> user_id;
        $name = $row -> name;
        $email = $row -> email;
        $pass = $row -> password;
        $pn = $row -> contact;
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

    <h1 class="page-title">Update Profile</h1>

    <form action="process.php?id=<?php echo $id; ?>" method="POST" class="update-form">

        <label class="form-label">Name</label>
        <input type="text" name="up_name" value="<?php echo $name;?>" class="form-input" required>

        <label class="form-label">Email</label>
        <input type="email" name="up_email" value="<?php echo $email;?>" class="form-input" required>

        <label class="form-label">Password</label>
        <input type="password" name="up_pass" value="<?php echo $pass;?>" class="form-input" required>

        <label class="form-label">Phone Number</label>
        <input type="text" name="up_pn" value="<?php echo $pn;?>" class="form-input" required>

        <input type="submit" name="update_account" value="Update" class="btn-submit">
    </form>

</body>
</html>
