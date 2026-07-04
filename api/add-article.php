<?php
    include_once "db.php";
    $title = $_POST['title'];
    $content = $_POST['content'];
    $u = $_SESSION['user'];
    $sql="INSERT INTO `articles` (`title`, `date`, `content`, `WP`) VALUES ('$title', '2026/07/04', '$content', '$u');";
    
    $pdo->exec($sql);
    // header("location:../login.php");
         $id = $pdo->query("SELECT * FROM `articles` ORDER BY `id` DESC")->fetch()["id"];
            // $id_1 = 
         echo "
            <script>
                alert('發表成功');
                location='../article.php?id=$id';
            </script>
        ";