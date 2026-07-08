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
        
        <div class="profile-header m-5">
            <div class="profile-username p-2">使用者名稱:<?=$get_user['username']?></div>
            <img src="./assets/img/profile/<?=$get_user['img']?>" alt="" class="profile-avatar p-2" width="90" height="90">
            <div class="profile-bio p-2">使用者簡介:<?=$get_user['bio']?></div>
        </div>

        <?php $get_articles = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '$s_username'")->fetchAll();
        if(count($get_articles) < 1){
            echo "尚未發布任何文章";
        }else{
        ?>
            <div class="profile-content">
                <section class="articles">
                    <?php foreach($get_articles as $get_at){ ?>
                    <div class="article-item border p-2 m-4">
                        <div class="article-title">文章標題:<?=$get_at['title']?></div>
                        <div class="article-date">發佈日期:<?=$get_at['date']?></div>
                        <div class="article-excerpt">文章摘要:<?=mb_substr($get_at['content'],0,30)?></div>
                        <a href="./article.php?id=<?=$get_at['id']?>" class="article-readmore">閱讀更多</a>
                    </div>
                    <?php } ?>
                </section>
            </div>
            <?php } ?>
        </div>
        
        <?php 
        $status = $_GET['status'] ?? '';
        if($status == "accepted"){
        ?>
            <button class="btn btn-danger m-4" onclick="location.href='api/not_friend.php?status=friend&y_user=<?=$s_username?>'">移除好友</button>
        <?php 
        }else{
            $snot = $pdo->query("SELECT * FROM `friends` WHERE 
                (`sender_user` = '{$_SESSION['user']}' AND `receiver_user` = '$s_username') 
                OR 
                (`sender_user` = '$s_username' AND `receiver_user` = '{$_SESSION['user']}')
            ")->fetchAll();
            
            if(count($snot) < 1){ 
        ?>
                <button class="btn btn-info m-4 bbbtn" onclick="location.href='api/add_friend.php?y_user=<?=$get_user['username']?>'">申請好友</button>
        <?php 
            } 
        } 
        ?>
</body>
</html>