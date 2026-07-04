<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="home">
        <?php include_once 'inc/header.php'; ?>
        <section class="articles m-5">
            <h1 class="h2 d-flex justify-content-center">文章區塊</h1>
            <article class="article-item border m-3 p-2">
                <div class="article-title p-1">文章標題:1</div>
                <time class="article-date p-1">發布日期:</time>
                <div class="article-excerpt p-1">文章摘要:</div>
                <a href="./article.php?id=1" class="article-readmore d-flex justify-content-center btn btn-primary m-2">閱讀更多</a>
            </article>
            <article class="article-item border m-3 p-2">
                <div class="article-title p-1">文章標題:2</div>
                <time class="article-date p-1">發布日期:</time>
                <div class="article-excerpt p-1">文章摘要:</div>
                <a href="./article.php?id=2" class="article-readmore d-flex justify-content-center btn btn-primary m-2">閱讀更多</a>
            </article>
        </section>
        <hr>
        <aside class="notifications m-5">
            <h1 class="h2 d-flex justify-content-center m-2 p-2">公告通知區塊</h1>
            <?php for ($i=0; $i < 5; $i++) { ?>
            <div class="notification-item border p-2 m-3">
                <div class="notification-title p-1">通知標題: test</div>
                <time class="notification-date p-1">發布日期: 2026/07/04</time>
            </div>
            <?php } ?>
        </aside>
    </div>
</body>
</html>