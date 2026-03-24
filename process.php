<?php
    include "conn.php";
    session_start();

    if(isset($_POST['reg_button'])){

        $name=$_POST['nm'];
        $email=$_POST['email'];
        $pass=$_POST['pass'];
        $pn=$_POST['pn'];

        $insertusers=mysqli_query($conn, "INSERT INTO users VALUES
        ('0','$name','$email','$pass','$pn')");

        if($insertusers==true){

            ?>
                <script>
                    alert("Your Registration was Successful!");
                    window.location.href="login.php";
                </script>
            <?php   

        }else{
            
            ?>
                <script>
                    alert("Error Registration\Try Again");
                    window.location.href="reg.php";
                </script>
            <?php

        }
    }

    if(isset($_POST['login'])){

        $email = $_POST['login_email'];
        $pass = $_POST['login_pass'];

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' AND password = '$pass' ");
        $num = mysqli_num_rows($check);

        if($num >= 1){

            $_SESSION['email'] = $email;
            ?>
                <script>
                    alert("Account Accepted! Welcome Users!");
                    window.location.href="userhome.php";
                </script>
            <?php

        }else{

            ?>
                <script>
                    alert("Account Accepted! Welcome Users!");
                    window.location.href="login.php";
                </script>
            <?php

        }
    }

    if(isset($_POST['update_account'])){

    $id = isset($_GET['id']) ? $_GET['id'] : null;

    if(!$id){
        die("User ID missing.");
    }

    $upname = $_POST['up_name'];
    $upemail = $_POST['up_email'];
    $uppass = $_POST['up_pass'];
    $uppn = $_POST['up_pn'];

    $updateaccount = mysqli_query($conn, "UPDATE users SET 
        name = '$upname', 
        email = '$upemail', 
        password = '$uppass',
        contact = '$uppn' 
        WHERE user_id = '$id' ");

    if($updateaccount){
        echo "<script>alert('Data was changed!'); window.location.href='userhome.php';</script>";
    } else {
        echo "<script>alert('Data was not changed!'); window.location.href='update_profile.php';</script>";
    }
}

    if(isset($_POST['create_post'])){

        $title = $_POST['title'];
        $date = $_POST['mydate'];
        $desc = $_POST['desc'];
        $posted_by = $_POST['posted_by'];
           
        $insertpost = mysqli_query($conn, "INSERT INTO posts VALUES 
        ('0', '$title', '$date', '$desc', '$posted_by')");

        if($insertpost == true){

            ?>
                <script>
                    alert("Post was inserted in DB!");
                    window.location.href="userhome.php";
                </script>
            <?php

        }else{

            ?>
                <script>
                    alert("Error in posting!");
                    window.location.href="createpost.php";
                </script>
            <?php

        }
    }
?>