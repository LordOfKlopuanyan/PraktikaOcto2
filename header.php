<div class="bg-dark text-light text-center p-3 mb-5 border">
    <div class="row align-items-center flex">
        <div class="col-4 lead">
            <img src="siteimgs/MTGold.png" width="15%" class="mb-1">
        </div>
        <div class="col-4">
            <?php if ($_SESSION['administrator'] == 't'): ?>
                <a href="admin/main.php" class="small text-light m-3">Админ</a>
            <?php endif; ?>
            <a href="shop.php" class="small text-light m-3">Магазин</a>
            <a href="main.php" class="small text-light m-3">Игра</a>
            <a href="profile.php" class="small text-light m-3">Профиль</a>
            <a href="logout.php" class="small text-light m-3">Выйти</a>
        </div>
        <div class="col-4">
            <?php if (!empty($_SESSION['nick'])): ?>
                <?= '<b class="text-light">'. $_SESSION['nick'] .'</b>';?>
            <?php endif; ?>
        </div>
    </div>
</div>  


