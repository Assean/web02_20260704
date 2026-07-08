<?php
    include_once "db.php";
    $re_user = $_GET['y_user'];
    $pdo->exec("INSERT INTO `friends` (`sender_user`, `receiver_user`, `status`) VALUES ('{$_SESSION['user']}', '$re_user', 'pending');");
    if(!isset($_SESSION['search_key'])){
        unset($_SESSION['search_key']);
        header("location:../friends.php");
    }else{
        header("location:../friends.php");
    }