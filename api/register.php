<?php
    include_once "db.php";
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_check = $_POST['password_check'];
    $username_check=$pdo->query("SELECT * FROM `users` WHERE `username` LIKE '$username'")->fetch();
    if($password == $password_check){
        $sql="INSERT INTO `users` (`username`, `email`, `password`) VALUES ('$username', '$email', '$password');";
        $pdo->exec($sql);
        header("location:../login.php");
    }elseif($username_check < 0){
        echo "
            <script>
                alert('帳號已存在');
                location='../register.php';
            </script>
        ";
    }else{
        echo "
            <script>
                alert('密碼不一致');
                location='../register.php';
            </script>
        ";
    }