<?php
    include_once "db.php";
    $username = $_POST['username'];
    $password = $_POST['password'];
    $username_check=$pdo->query("SELECT * FROM `users` WHERE `username` LIKE '$username'")->fetch();
    $password_check=$pdo->query("SELECT * FROM `users` WHERE `password` LIKE '$password'")->fetch();
    if($username_check>0 AND $password_check>0){
        $_SESSION['user'] = $username;
        header("location:../profile.php");
    }else{
        echo "
            <script>
                alert('帳號密碼錯誤');
                location='../register.php';
            </script>
        ";
    }