<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="games">
        <?php include_once 'inc/header.php'; ?>
        <section class="game-list">
            <?php
                $games = $pdo->query("SELECT * FROM `games`");
                foreach($games as $game){ ?>
            <div class="game-item border w-75 h-75 m-4">
                <div class="game-covev d-flex justify-content-center">
                    <img src="<?=$game['img']?>" alt="" class="game-cover">
                </div>
                <div class="game-title d-flex justify-content-center">遊戲名稱:<?=$game['title']?></div>
                <!-- <div class="game-title"></div> -->
                <div class="game-description d-flex justify-content-center">遊戲簡短介紹:<?=$game['description']?></div>
                <a href="game-play.php?id=<?=$game['id']?>" class="play-game-link d-flex justify-content-center btn btn-info m-3">開始遊戲</a>
            </div>
            <?php } ?>
        </section>
    </div>
</body>
</html>