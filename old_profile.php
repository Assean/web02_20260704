<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="profile-page">
        <?php
    include_once 'inc/header.php';
    if(!isset($_SESSION['user'])) exit(header("location:login.php"));
    $u = $_SESSION['user'];
    $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '$u'")->fetch();
    
    // 檢查是否為 POST 請求
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        // 判斷 1：如果是送出「簡介」表單
        if(isset($_POST['bio'])){
            $newBio = $_POST['bio']; // 實務上建議進行 htmlspecialchars 等防護
            $pdo->exec("UPDATE `users` SET `bio` = '$newBio' WHERE `username`= '{$_SESSION['user']}'");
            echo "<script>location='profile.php'</script>";
            exit();
        }
        
        // 判斷 2：如果是送出「頭像上傳」表單
        if(isset($_FILES['header']['tmp_name']) && $_FILES['header']['tmp_name']){
            $ext = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/gif'=>'.gif']
            [(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['header']['tmp_name'])];
            $filename = ($user['img']) . '_1' . $ext;
            $ok = move_uploaded_file($_FILES['header']['tmp_name'],"./assets/img/profile/$filename");
            $ok = $pdo->exec("UPDATE `users` SET `img` = '$filename' WHERE `username`= '{$_SESSION['user']}'");
            echo "<script>location='profile.php'</script>";
            exit();
        } else {
            // 只有在明確是上傳表單且失敗時才跳出警告
            echo "<script>alert('頭像上傳失敗');</script>";
        }
    }
    
    $avatar = "./assets/img/profile/{$user['img']}";
?>
        <section class="profile-header m-5">
        <form method="post" enctype="multipart/form-data">
            <div>
                    <label for="file">
                        <img src="<?= $avatar ?>" class="profile-avatar" width="90" height="90">
                        <input type="file" name="header" id="file" class="d-none" onchange="this.form.submit()">
                    </label>
                </div>
        </form>    
        <div class="profile-username">使用者名稱:<?=$_SESSION['user']?></div>
        <form method="post" enctype="multipart/form-data">
            <div class="profile-bio">
                <label for="bio">簡介:</label>
                <textarea name="bio" id="bio" cols="30" rows="1" class="profile-bio-input form-control w-25 m-2" readonly><?= $user['bio'] ?></textarea>
            </div>
        </form>
        </section>

        <a href="./add-article.php" class="new-post-link">發布文章</a>
        <section class="profile-articles">
            <?php 
            $profile_articles = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '{$_SESSION['user']}'")->fetchAll();
            foreach($profile_articles as $profile_article){ 
            ?>
            <div class="article-item border m-3 p-2">
                <div class="article-title p-1"><?=$profile_article['title']?></div>
                <div class="article-date p-1"><?=$profile_article['date']?></div>
                <a href="./article.php?id=<?=$profile_article['id']?>" class="article-readmore p-1 d-flex justify-content-center w-auto btn btn-info">閱讀更多</a>
            </div>
            <?php } ?>
        </section>
    </div>
    <!-- <script src="./assets/js/jqueryv3.7.1.js"></script> -->
    <script src="./assets/js/jqueryv3.7.1.js"></script>
    <script>
        const $bio = $('#bio');
        
        // 點擊解鎖唯讀狀態
        $bio.on('click', function() {
            $(this).prop('readonly', false);
        });
        
        // 監聽鍵盤 Enter 送出表單
        $bio.on('keydown', function(e) {
            if(e.key === 'Enter') {
                e.preventDefault(); 
                $(this).closest('form').submit();
            }
        });
    </script>
</body>
</html>
</body>
</html>