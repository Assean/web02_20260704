<?php
    include_once "db.php";
    $sender = $_GET['y_user'];
    $pdo->exec("UPDATE `friends` SET `status` = 'accepted' WHERE `sender_user` = '{$sender}' AND `receiver_user` = '{$_SESSION['user']}'");
    header("location:../friends.php");