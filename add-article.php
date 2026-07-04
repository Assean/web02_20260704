<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="add-article">
        <?php include_once 'inc/header.php'; ?>
        <form action="api/add-article.php" method="post" class="article-create-form">
            <label for="">文章標題:</label>
            <input type="text" name="title" class="article-title-input form-control w-25 m-2">
            <label for="">文章內容:</label>
            <textarea name="content" id="" cols="30" rows="10" class="article-content-input form-control w-25 m-2"></textarea>
            <button class="article-submit-button btn btn-info">發布文章</button>
        </form>
    </div>
</body>
</html>