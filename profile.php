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
            if(!isset($_SESSION['user']))exit(header("location:login.php"));
            $u=$_SESSION['user'];
            $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '$u'")->fetch();
            if($_SERVER['REQUEST_METHOD']){
                if($_FILES['header']['tmp_name']){
                    $ext = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/gif'=>'.gif']
                    [(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['header']['tmp_name'])];
                    $filename = ($user['img']) . '_1' . $ext;
                    $ok = move_uploaded_file($_FILES['header']['tmp_name'],"./assets/img/profile/$filename");
                    $ok = $pdo->exec("UPDATE `users` SET `img` = '$filename' WHERE `username`= '{$_SESSION['user']}'");
                    echo "<script>location='profile.php'</script>";
                }else{
                    echo "<script>alert('頭像上傳失敗');</script>";
                }
            }
            // print_r($_SERVER);
            // $user_img = $pdo->query("SELECT * FROM `users` WHERE `img` = ''")->fetch();
            $avatar = "./assets/img/profile/{$user['img']}";
        ?>
        <section class="profile-header m-5">
        <form method="post" enctype="multipart/form-data">
            <div>
                    <label for="file">
                        <img src="<?= $avatar ?>" class="profile-avatar">
                        <input type="file" name="header" id="file" class="d-none" onchange="this.form.submit()">
                    </label>
                </div>
        </form>    
        <div class="profile-username">使用者名稱:<?=$_SESSION['user']?></div>
        <form method="post" enctype="multipart/form-data">
            <div class="profile-bio">
                <label for="bio">簡介:</label>
                <textarea name="header" id="bio" cols="30" rows="1" class="profile-bio-input form-control w-25 m-2" readonly><?= $user['bio'] ?></textarea>
            </div>
        </form>
        </section>

        <a href="./add-article.php" class="new-post-link">發布文章</a>

    </div>
    <script>
        const $bio = $('#bio');
        $bio.on('click',()=>this.prop('readonly',false));
        $bio.on('keydown',e=>[
            if(e.key === 'Enter') e.preventDefault();
            e.key === 'Enter' ? $bio.closest(e.submit('form')) : null;
        ]);
    </script>
</body>
</html>