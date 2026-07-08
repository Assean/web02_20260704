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
            $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_SESSION['user']}'")->fetch();
            // 新增file
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                if(isset($_POST['bio'])){
                    $newBio = $_POST['bio']; // 實務上建議進行 htmlspecialchars 等防護
                    $pdo->exec("UPDATE `users` SET `bio` = '$newBio' WHERE `username`= '{$_SESSION['user']}'");
                    echo "<script>location='profile.php'</script>";
                    exit();
                }
                if(isset($_FILES['header']['tmp_name'])&& $_FILES['header']['tmp_name']){
                    $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif']
                    [(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['header']['tmp_name'])];
                    $filename = $user['username'] . '_1' . $ext;
                    $ok = move_uploaded_file($_FILES['header']['tmp_name'],"./assets/img/profile/$filename");
                    $ok = $pdo->exec("UPDATE `users` SET `img` = '$filename' WHERE `username`= '{$_SESSION['user']}'");
                    echo "<script>location='profile.php'</script>";
                    exit();
                }else{
                    echo "<script>alert('頭像上傳失敗');</script>";
                }
            }
            // print_r($_SERVER);
            // alert
            $avatar = "./assets/img/profile/{$user['img']}";
        ?>
        <section class="profile-header m-5">
        <!-- 頭像 -->
        <form enctype="multipart/form-data" method="post">
        <label for="file">
            <img src="<?=$avatar?>" width="90" height="90" >
            <input type="file" name="header" id="file" class="d-none" onchange="this.form.submit()">
        </label>
        </form>
        <!-- E -->

        <!-- 簡介 -->
          <form enctype="multipart/form-data" method="post">
              <textarea name="bio" id="bio" readonly></textarea>
          </form>
        <!-- E -->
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
        $bio.on('click',function(){
            $(this).prop('readonly',false);
        });
        $bio.on('keydown',function(e){
            if(e.key === 'Enter'){
                e.preventDefault();
                $(this).closest('form').submit();
            }
        })
    </script>
</body>
</html>