<?php

    session_start();

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $result = pg_query($connection, 'SELECT * FROM game_categories ORDER BY category_name ASC');
    $categories = pg_fetch_all($result);

    $selectedCategoryId = $_GET['category'] ?? null;
    $selectedCategory = null;

    if ($selectedCategoryId != null) {
        foreach ($categories as $category)
        {
            if ($selectedCategoryId === $category['id']){
                $selectedCategory = $category['category_name'];
            }
        }
        
    }

    $sqlWhere = '';
    $params = [];

    if ($selectedCategoryId != null) {
        $sqlWhere = 'WHERE category_id = $1';
        $params[] = $selectedCategoryId;
    }

    $selectedSort = $_GET['sort'] ?? null;
    $sqlSort = 'ORDER BY sell_date DESC';

    if ($selectedSort != null) {
        if ($selectedSort == 'new') {
            $sqlSort = 'ORDER BY sell_date DESC';
        }
        if ($selectedSort == 'old') {
            $sqlSort = 'ORDER BY sell_date ASC';
        }
        if ($selectedSort == 'name') {
            $sqlSort = 'ORDER BY name ASC';
        }
        if ($selectedSort == 'name2') {
            $sqlSort = 'ORDER BY name DESC';
        }
        if ($selectedSort == 'costlow') {
            $sqlSort = 'ORDER BY price ASC';
        }
        if ($selectedSort == 'costhigh') {
            $sqlSort = 'ORDER BY price DESC';
        }
        if ($selectedSort == 'discount') {
            $sqlSort = 'ORDER BY discount DESC';
        }
    }

    $result = pg_query_params($connection, '
    SELECT category.id AS category_primary_id, product.id AS product_id, * FROM game_products AS product
    JOIN game_categories AS category ON product.category_id = category.id
    '.$sqlWhere.'
    '.$sqlSort.'', $params);

    $products = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Магазин</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">

            <?php if (!empty($_SESSION['selled'])): ?>
                <?php if ($_SESSION['selled'] == 't'): ?>
                    <div class="bg-success p-3 rounded bordered m-3 text-center">
                        Покупка прошла успешна
                        <br>
                        <small class="text-right bagde ps-2 pe-2"><a class="text-white" href="clearselled.php">Скрыть уведомление</a></small>
                    </div>
                <?php endif; ?>
                <?php if ($_SESSION['selled'] == 'f'): ?>
                    <div class="bg-danger p-3 rounded bordered m-3 text-center">
                        Ошибка покупки
                        <br>
                        <small class="text-right bagde ps-2 pe-2"><a class="text-white" href="clearselled.php">Скрыть уведомление</a></small>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($selectedCategory == null): ?>
                <h3 class="mb-3">Все товары</h3>
            <?php else: ?>
                <h3><?= $selectedCategory ?></h3>
            <?php endif; ?>

            <div class="mt-4 mb-4">
                <h5>Категории товаров</h3>
                <a class="text-decoration-none bg-danger rounded text-white p-1" href="shop.php<?php if(!empty($_GET['sort'])): ?>?sort=<?=$selectedSort ?> <?php endif; ?>"><b>Все товары</b></a>
                <?php foreach ($categories as $category): ?>
                    <a class="text-decoration-none bg-secondary rounded text-white p-1" href="shop.php?category=<?= $category['id'] ?><?php if(!empty($_GET['sort'])): ?>&sort=<?=$selectedSort ?> <?php endif; ?>"><b><?= $category['category_name'] ?></b></a>
                <?php endforeach; ?>
            </div>

            <div class="mt-4 mb-4">
                <h5>Сортировка товаров</h3>
                <a class="text-decoration-none bg-primary rounded text-white p-1" href="shop.php?sort=new<?php if(!empty($_GET['category'])): ?>&category=<?=$selectedCategoryId ?> <?php endif; ?>"><b>Новые</b></a>
                <a class="text-decoration-none bg-primary rounded text-white p-1" href="shop.php?sort=old<?php if(!empty($_GET['category'])): ?>&category=<?=$selectedCategoryId ?> <?php endif; ?>"><b>Старые</b></a>
                <a class="text-decoration-none bg-primary rounded text-white p-1" href="shop.php?sort=name<?php if(!empty($_GET['category'])): ?>&category=<?=$selectedCategoryId ?> <?php endif; ?>"><b>По названию А-Я</b></a>
                <a class="text-decoration-none bg-primary rounded text-white p-1" href="shop.php?sort=name2<?php if(!empty($_GET['category'])): ?>&category=<?=$selectedCategoryId ?> <?php endif; ?>"><b>По названию Я-А</b></a>
                <a class="text-decoration-none bg-primary rounded text-white p-1" href="shop.php?sort=costhigh<?php if(!empty($_GET['category'])): ?>&category=<?=$selectedCategoryId ?> <?php endif; ?>"><b>Сначала дорогие</b></a>
                <a class="text-decoration-none bg-primary rounded text-white p-1" href="shop.php?sort=costlow<?php if(!empty($_GET['category'])): ?>&category=<?=$selectedCategoryId ?> <?php endif; ?>"><b>Сначала дешевые</b></a>
                <a class="text-decoration-none bg-primary rounded text-white p-1" href="shop.php?sort=discount<?php if(!empty($_GET['category'])): ?>&category=<?=$selectedCategoryId ?> <?php endif; ?>"><b>Скидка</b></a>
            </div>

            <?php
                if (!empty($products)) {

                    echo '<div class="row flex">';

                    foreach ($products as $product) {
                        
                            include 'product_card.php';
                                 
                    }

                    echo '</div>';

                }
                else
                {
                    echo '<div class="m-3">';
                    echo '<p><i>Товаров еще нет</i><p>';
                    echo '</div>';
                }
            ?>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>