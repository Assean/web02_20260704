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
        <?php $id=$_GET['id']?>
            <?php if($id == 1){?>
                <div class="current-game-title"></div>
                <section class="game-area"></section>
                <iframe src="./games/1/index.html" frameborder="0" class="game-frame"></iframe>
            <?php}elseif($id == 2){?>
                <div class="current-game-title"></div>
                <section class="game-area"></section>
                <iframe src="./games/2/index.html" frameborder="0" class="game-frame"></iframe>
            <?php }elseif($id == 3){ ?>
                <div class="current-game-title"></div>
                <section class="game-area"></section>
                <iframe src="./games/3/index.html" frameborder="0" class="game-frame"></iframe>
            <?php }elseif($id == 4){ ?>
                <div class="current-game-title"></div>
                <section class="game-area"></section>
                <iframe src="./games/4/index.html" frameborder="0" class="game-frame"></iframe>
            <?php }else{ ?>
                <div class="current-game-title"></div>
                <section class="game-area"></section>
                <iframe src="./games/5/index.html" frameborder="0" class="game-frame"></iframe>
            <?php } ?>
    </div>
</body>
</html>