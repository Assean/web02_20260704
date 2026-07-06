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

        <div class="search-result-list">
            <?php $sk = $_SESSION['search_key'] ?? [];foreach($sk as $skk){ ?>
                <div class="search-result-item">
                    <div class="result-username"><?=$skk['username']?></div>
                    <a href="./friends-page.php?username=<?=$skk['username']?>" class="view-profile-link">前往個人檔案頁面</a>
                </div>
            <?php } ?>
        </div>
        </div>


        <div class="friend-list-section">
        <div class="section-title h1">好友列表</div>
             <div class="friend-item">
                 <img src="assets/img/profile/default.jpg" alt="" class="friend-avatar">
                 <div class="friend-name">1</div>
             </div>
             <div class="friend-item">
                 <img src="assets/img/profile/default.jpg" alt="" class="friend-avatar">
                 <div class="friend-name">12</div>
             </div>
        </div>
        </div>


        <div class="incoming-requests-section">
            <!-- 我收到的好友邀請 -->
            <div class="section-title h1">收到的好友申請</div>
             <div class="request-item">
                 <img src="assets/img/profile/default.jpg" alt="" class="request-avatar">
                 <div class="request-username">16</div>
                 <button class="accept-request-button">接受</button>
                 <button class="reject-request-button">拒絕</button>
             </div>
             <div class="request-item">
                 <img src="assets/img/profile/default.jpg" alt="" class="request-username">
                 <div class="request-username">17</div>
                 <button class="accept-request-button">接受</button>
                 <button class="reject-request-button">拒絕</button>
             </div>
        </div>
        </div>


        <div class="sent-requests-section">
            <!-- 送出好友申請 -->
            <div class="section-title h1">發送的好友申請</div>
             <div class="request-item">
                 <img src="assets/img/profile/default.jpg" alt="" class="request-avatar">
                 <div class="request-username">18</div>
                 <button class="cancel-request-button">取消</button>
             </div>
             <div class="request-item">
                 <img src="assets/img/profile/default.jpg" alt="" class="request-username">
                 <div class="request-username">19</div>
                 <button class="cancel-request-button">取消</button>
             </div>
        </div>
        </div>
    
</body>
</html>