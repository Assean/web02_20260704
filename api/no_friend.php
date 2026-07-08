<?php
    include_once "db.php";
    $y_user = $_GET['y_user'];
    $pdo->exec("DELETE FROM `friends` WHERE (`sender_user` = '$y_user' OR `receiver_user` = '$y_user') AND `status` = 'pending'");
    // header("location:../friends.php");
    header("location:../friends.php");