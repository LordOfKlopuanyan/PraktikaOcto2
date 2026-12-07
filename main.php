<?php

    session_start();

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_users WHERE nick = $1';

    $params = [
        'nick' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $userBan = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_inventory WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $stats = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_changelog ORDER BY id DESC LIMIT 8';

    $result = pg_query($connection, $query);

    $changelog = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Игра</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Начать игру?</h1>
            <p class="text-center">Не забывайте возвращаться,  мы ждем вас!</p>

            <?php if ($userBan['banned'] == 'f'): ?>
                <a class="btn btn-primary m-3" href="game.php" style="display: flex;
    justify-content: center;">Начать</a>
            <?php else: ?>
                <a class="btn btn-danger m-3" href="#" style="display: flex;
    justify-content: center;">Игра не доступна для вас</a>
            <?php endif; ?>

            <h3 class="mt-5">Ваши текущие статистики:</h3>

            <table class="table m-3">
                <tr>
                    <th class="bg-transparent text-light">Здоровье</th>
                    <th class="bg-transparent text-light">Выносливость</th>
                    <th class="bg-transparent text-light">Монеты</th>
                </tr>
                <tr>
                    <td class="bg-transparent text-light"><?= $stats['health']; ?></td>
                    <td class="bg-transparent text-light"><?= $stats['endurance']; ?></td>
                    <td class="bg-transparent text-light"><?= $stats['coins']; ?></td>
                </tr>
            </table>

            <h3 class="mt-5">Последние изменения:</h3>
            <table class="table">
                <tr>
                    <th class="bg-transparent text-light">Версия</th>
                    <th class="bg-transparent text-light">Информация</th>
                </tr>
                <?php if (!empty($changelog)): ?>
                    <?php foreach ($changelog as $change): ?>
                        <tr>
                            <td class="bg-transparent text-light"><?= $change['update_version']; ?></td>
                            <td class="bg-transparent text-light"><?= $change['update_info']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>