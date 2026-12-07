<?php

    session_start();

    if ($_SESSION['administrator'] == 'f') {
        header('Location: ../main.php');
        exit;
    }

    if (empty($_SESSION['nick'])) {
        header('Location: ../index.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Админ</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Добро пожаловать в админ-панель</h1>

            <h3 class="mt-5">Основное модерирование:</h3>
            <a class="btn btn-primary m-3" href="users.php" style="display: flex;
  justify-content: center;">Пользователи</a>
            <a class="btn btn-primary m-3" href="game.php" style="display: flex;
  justify-content: center;">Игра</a>
            <a class="btn btn-primary m-3" href="changelog.php" style="display: flex;
  justify-content: center;">Ченджлог</a>
            <a class="btn btn-secondary m-3" href="fights.php" style="display: flex;
  justify-content: center;">Битвы</a>

            <h3 class="mt-5">Новый контент:</h3>
            <a class="btn btn-primary m-3" href="products.php" style="display: flex;
  justify-content: center;">Товары</a>
            <a class="btn btn-primary m-3" href="categories.php" style="display: flex;
  justify-content: center;">Категории</a>
            <a class="btn btn-secondary m-3" href="locations.php" style="display: flex;
  justify-content: center;">Локации</a>
            <a class="btn btn-secondary m-3" href="ores.php" style="display: flex;
  justify-content: center;">Руды</a>
            <a class="btn btn-secondary m-3" href="monsters.php" style="display: flex;
  justify-content: center;">Монстры</a>
            <a class="btn btn-secondary m-3" href="equip.php" style="display: flex;
  justify-content: center;">Экипировка</a>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>