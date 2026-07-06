<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="article">
        <?php include_once 'inc/header.php';
                $id = $_GET['id'];
                $result = $pdo->query("SELECT * FROM `articles` WHERE `id` = '$id'")->fetch();
                // $title = $_GET['title'];
        ?>
        <header class="article-header m-5">
            <h1 class="article-title d-flex justify-content-center">文章標題:<?=$result['title']?></h1>
            <time class="article-date d-flex justify-content-end">文章發布日期:<?=$result['date']?></time>
            <section class="article-body m-5 p-3 border">
            <?=$result['content']?>
            </section>
        </header>
    </div>
</body>
</html>