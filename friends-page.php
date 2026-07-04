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
            <div class="profile-content">
                <section class="articles">
                    <div class="article-item">
                        <div class="article-title">文章標題</div>
                        <div class="article-date">發佈日期</div>
                        <div class="article-excerpt">文章摘要</div>
                        <a href="" class="article-readmore">閱讀更多</a>
                    </div>
                </section>
            </div>
        </div>
    
</body>
</html>