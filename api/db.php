<?php
    $dsn = "mysql:host=localhost;charset=utf8;dbname=web02";
    $pdo = new PDO($dsn,'admin','1234');
    session_start();