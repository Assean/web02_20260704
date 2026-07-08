<?php
    include_once "db.php";
    
    // 直接從 GET 取得獨立的參數
    $sender = $_GET['sender'];
    $receiver = $_GET['receiver'];
    
    // 直接執行刪除指令
    $pdo->exec("DELETE FROM `friends` WHERE `sender_user` = '$sender' AND `receiver_user` = '$receiver'");
    if(!isset($_SESSION['search_key'])){
        unset($_SESSION['search_key']);
        header("location:../friends.php");
    }else{
        header("location:../friends.php");
    }
?>