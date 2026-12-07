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

    if ($userBan['banned'] == 't') {
        header('Location: game.php');
        exit;
    }

    $query = 'SELECT * FROM game_inventory WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $stats = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_locations WHERE id = $1';
    $params = [
        'id' => $stats['on_location']
    ];
    $result = pg_query_params($connection, $query, $params);

    $loc = pg_fetch_assoc($result);

    if ($loc['location_trade'] == 't') {
        if (!empty($_POST) && $stats['on_fight'] == 'f' && $stats['health'] < 100) {
                $newstats = $stats['health'];
                $newcoins = $stats['coins'];
            if ($_POST['heal'] == 0 && $stats['coins'] > 2) {
                $newstats = $stats['health'] + 10;
                $newcoins = $stats['coins'] - 3;
            }
            if ($_POST['heal'] == 1 && $stats['coins'] > 7) {
                $newstats = $stats['health'] + 25;
                $newcoins = $stats['coins'] - 8;
            }
            if ($_POST['heal'] == 2 && $stats['coins'] > 14) {
                $newstats = $stats['health'] + 50;
                $newcoins = $stats['coins'] - 15;
            }
            if ($_POST['heal'] == 3 && $stats['coins'] > 21) {
                $newstats = $stats['health'] + 75;
                $newcoins = $stats['coins'] - 22;
            }
            if ($_POST['heal'] == 4 && $stats['coins'] > 27) {
                $newstats = $stats['health'] + 100;
                $newcoins = $stats['coins'] - 28;
            }

            if ($newstats > 100) {
                $newstats = 100;
            }
            
            $query = 'UPDATE game_inventory SET health = $2, coins = $3 WHERE player = $1';
                
            $params = [
                'player' => $_SESSION['nick'],
                'health' => $newstats,
                'coins' => $newcoins
            ];

            $result = pg_query_params($connection, $query, $params);

            $info = pg_fetch_assoc($result);

            $stats['health'] = $newstats;
            $stats['coins'] = $newcoins;
        }
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Лечение</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Лечение</h1>
            <p class="text-center">Текущее здоровье: <b><?= $stats['health'] ?>/100</b></p>
            <p class="text-center">Баланс: <b><?= $stats['coins'] ?></b></p>

            <?php if($stats['health'] == 100): ?>
                <div class="alert alert-danger text-center">Вы здоровы, не получится лечиться</div>
            <?php endif; ?>

            <form method="post" action="healing.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label" for="heal">Лечение</label>
                    <select name="heal" class="form-select" area-lable="Выберите лечение">
                        <option selected value="0">10% лечение (-3 монеты)</option>
                        <option value="1">25% лечение (-8 монет)</option>
                        <option value="2">50% лечение (-15 монет)</option>
                        <option value="3">75% лечение (-22 монеты)</option>
                        <option value="4">100% лечение (-28 монет)</option>
                    </select>
                </div>

                <button class="btn btn-primary m-3" type="submit" style="display: flex;
  justify-content: center;">Отдохнуть</button>
            </form>

            <a class="btn btn-light rounded border" href="game.php" style="position: absolute; left:80px; top:110px;"><img width="50px" src="siteimgs/back-button.png"></a>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>