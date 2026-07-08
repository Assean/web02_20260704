<?php
    include_once "db.php";
    
    // 直接從 GET 取得獨立的參數
    $y_user = $_GET['y_user'];
    // $receiver = $_GET['receiver'];
    
    // 直接執行刪除指令
    $pdo->exec("DELETE FROM `friends` WHERE (`sender_user` = '$y_user' OR `receiver_user` = '$y_user') AND `status` = 'accepted'");
    if(!isset($_SESSION['search_key'])){
        unset($_SESSION['search_key']);
        header("location:../friends.php");
    }else{
        header("location:../friends.php");
    }
?>