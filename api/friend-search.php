<?php
    include_once "db.php";
    $key = $_GET['friend_search'] ?? [];
    $result = $pdo->query("SELECT * FROM `users` WHERE `username` LIKE '%$key%'")->fetchAll();
    $_SESSION['search_key'] = $result;
    // print_r($result);
    header("location:../friends.php");
