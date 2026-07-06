<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="game-play">
        <?php include_once 'inc/header.php'; ?>
        <?php $id=$_GET['id'];$game = $pdo->query("SELECT * FROM `games` WHERE `id` = '$id'")->fetch();?>
                <div class="current-game-title"><?= $game['title'];  ?></div>
                <section class="game-area"></section>
                <iframe src="<?=$game['url']?>" width="550" height="550" frameborder="0" class="game-frame"></iframe>
    </div>
</body>
</html>