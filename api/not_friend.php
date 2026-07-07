<?php
    include_once "db.php";
    $sender_user = $_GET['sender_user'];
    $receiver_user = $_GET['receiver_user'];
    $friends_table = ("SELECT * FROM `friends` WHERE `sender_user` = '$sender_user' AND `receiver_user` = $receiver_user");
    if($friends_table['sender_user'] == $sender_user AND $friends_table['receiver_user'] == $receiver_user){
        $sql = $pdo->exec("DELETE FROM `friends` WHERE `sender` = $sender_user AND $friends_table['receiver_user'] == $receiver_user");
    }