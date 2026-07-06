<?php
    include_once "db.php";
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_check = $_POST['password_check'];

    // 取得資料庫中是否已有相同的 username
    $username_check = $pdo->query("SELECT * FROM `users` WHERE `username` = '$username'")->fetch();

    // 1. 先判斷帳號是否已存在（若 fetch() 有回傳陣列，代表帳號存在）
    if ($username_check) {
        echo "
            <script>
                alert('帳號已存在');
                location='../register.php';
            </script>
        ";
    // 2. 再判斷密碼是否不一致
    } elseif ($password != $password_check) {
        echo "
            <script>
                alert('密碼不一致');
                location='../register.php';
            </script>
        ";
    // 3. 通過以上所有檢查，執行新增資料
    } else {
        $sql = "INSERT INTO `users` (`username`, `email`, `password`) VALUES ('$username', '$email', '$password');";
        $pdo->exec($sql);
        header("location:../login.php");
    }
?>