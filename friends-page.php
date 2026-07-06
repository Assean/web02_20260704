<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="profile-page">
        <?php include_once 'inc/header.php';if(!isset($_SESSION['user']))exit(header("location:login.php")); ?>
        <?php $s_username = $_GET['username'];$get_user = $pdo->query("SELECT * FROM `users` WHERE `username` = '$s_username'")->fetch();?>
        
        <div class="profile-header">
            <div class="profile-username"><?=$get_user['username']?></div>
            <img src="./assets/img/profile/<?=$get_user['username']?>" alt="" class="profile-avatar">
            <div class="profile-bio"><?=$get_user['bio']?></div>
        </div>

        <?php $get_articles = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '$s_username'")->fetchAll();
        if($get_articles < 1){
            echo "尚未發布任何文章";
        }else{
        ?>
            <div class="profile-content">
                <section class="articles">
                    <?php foreach($get_articles as $get_at){ ?>
                    <div class="article-item">
                        <div class="article-title">文章標題:<?=$get_at['title']?></div>
                        <div class="article-date">發佈日期:<?=$get_at['date']?></div>
                        <div class="article-excerpt">文章摘要:<?=$get_at['content']?></div>
                        <a href="./article.php?id=<?=$get_at['id']?>" class="article-readmore">閱讀更多</a>
                    </div>
                    <?php } ?>
                </section>
            </div>
            <?php } ?>
        </div>
    
</body>
</html>