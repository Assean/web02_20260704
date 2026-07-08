<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="priends-page">
        <?php include_once 'inc/header.php';if(!isset($_SESSION['user']))exit(header("location:login.php")); ?>
        <div class="friend-search-section">
            
        <form action="api/friend-search.php" class="friend-search-form">
            <input type="text" name="friend_search" class="search-input">
            <button class="search-submit-button">搜尋</button>
        </form>

        <div class="search-result-list w-75 p-2">
            <?php $sk = $_SESSION['search_key'] ?? [];foreach($sk as $skk){ ?>
                <div class="search-result-item border m-2 p-2">
                    <div class="result-username"><?=$skk['username']?></div>
                    <a href="./friends-page.php?username=<?=$skk['username']?>" class="view-profile-link">前往個人檔案頁面</a>
                </div>
            <?php } ?>
        </div>
        </div>


        <div class="friend-list-section">
        <div class="section-title h1 m-5">好友列表</div>
        <?php  $friends = $pdo->query("SELECT * FROM `friends` WHERE (`sender_user` = '{$_SESSION['user']}' OR `receiver_user` = '{$_SESSION['user']}') AND `status` = 'accepted'")->fetchAll(); ?> 
        <?php foreach($friends as $friend){ ?>
            <?php
                // 動態判斷：如果發送者是自己，好友就是接收者；反之，好友就是發送者
                // $friendId = ($friend['sender_user'] == $_SESSION['user']) ? $friend['receiver_user'] : $friend['sender_user'];
                if($friend['sender_user'] == $_SESSION['user']){
                    $friendId = $friend['receiver_user'];
                }else{
                    $friendId = $friend['sender_user'];
                }
                // 使用動態判斷出的 $friendId 來查詢使用者資料
                $userQuery = "SELECT * FROM `users` WHERE `username` = '{$friendId}'";
                $userData = $pdo->query($userQuery)->fetch();
            ?>
            <div class="friend-item m-5">
                <img src="assets/img/profile/<?= $userData['img'] ?>" width="90" height="90" class="friend-avatar">
                <div class="friend-name">
                    <a href="./friends-page.php?username=<?=$friendId?>&sender=<?=$friend['sender_user'] ?? ''?>&receiver=<?=$friend['receiver_user'] ?? ''?>&status=<?=$friend['status'] ?? ''?>">
                        <?=$friendId?>
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
    
    
    <div class="incoming-requests-section">
    <div class="section-title h1 m-5">收到的好友申請</div>
        <?php  $requests = $pdo->query("SELECT * FROM `friends` WHERE `receiver_user` LIKE '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll(); ?> 
        <?php foreach($requests as $request){ ?>
            <?php
                $userQuery2 = "SELECT * FROM `users` WHERE `username` = '{$request['sender_user']}'";
                $userData2 = $pdo->query($userQuery2)->fetch();
            ?> 
            <div class="request-item m-5">
                <img src="assets/img/profile/<?= $userData2['img'] ?>" width="90" height="90" class="request-avatar">
                <div class="request-username">
                    <a href="./friends-page.php?username=<?=$request['sender_user']?>&sender=<?=$request['sender_user']?>&receiver=<?=$request['receiver_user']?>&status=<?=$request['status']?>"><?=$request['sender_user']?></a>
                </div>
                <button class="accept-request-button btn btn-success" onclick="location.href='api/yes_friend.php?y_user=<?=$request['sender_user']?>'">接受</button>
                <button class="reject-request-button btn btn-danger" onclick="location.href='api/no_friend.php?y_user=<?=$request['sender_user']?>'">拒絕</button>
            </div>
        <?php } ?>
    </div>
        </div>
        
        <div class="sent-requests-section">
    <?php  $requests2 = $pdo->query("SELECT * FROM `friends` WHERE `sender_user` LIKE '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll(); ?> 
    <div class="section-title h1 m-5">發送的好友申請</div>
        <?php foreach($requests2 as $request2){?> 
            <?php
                $userQuery3 = "SELECT * FROM `users` WHERE `username` = '{$request2['receiver_user']}'";
                $userData3 = $pdo->query($userQuery3)->fetch();
            ?>
            <div class="request-item m-5">
                <img src="assets/img/profile/<?= $userData3['img'] ?>" width="90" height="90" class="request-avatar">
                <div class="request-username">
                    <a href="./friends-page.php?username=<?=$request2['receiver_user']?>&sender=<?=$request2['sender_user']?>&receiver=<?=$request2['receiver_user']?>&status=<?=$request2['status']?>"><?=$request2['receiver_user']?></a>
                </div>
                <button class="cancel-request-button btn btn-danger" onclick="location.href='api/del_friend.php?sender=<?=$request2['sender_user']?>&receiver=<?=$request2['receiver_user']?>'">取消</button>
            </div>
        <?php } ?>
    </div>
        </div>
    
</body>
</html>