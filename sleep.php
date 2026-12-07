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

    if ($stats['on_fight'] == 't') {
        header('Location: fightscreen.php');
        exit;
    }

    if (!empty($_POST) && $stats['on_fight'] == 'f' && $stats['health'] > 0 && $stats['endurance'] < 100) {
        $newstats = $stats['endurance'];
        $newcoins = $stats['coins'];
        if ($_POST['sleep'] == 0) {
            $newstats = $stats['endurance'] + 1;
            $newcoins = $stats['coins'];
        }
        if ($_POST['sleep'] == 1 && $stats['coins'] > 1) {
            $newstats = $stats['endurance'] + 10;
            $newcoins = $stats['coins'] - 2;
        }
        if ($_POST['sleep'] == 2 && $stats['coins'] > 4) {
            $newstats = $stats['endurance'] + 25;
            $newcoins = $stats['coins'] - 5;
        }
        if ($_POST['sleep'] == 3 && $stats['coins'] > 7) {
            $newstats = $stats['endurance'] + 50;
            $newcoins = $stats['coins'] - 8;
        }
        if ($_POST['sleep'] == 4 && $stats['coins'] > 9) {
            $newstats = $stats['endurance'] + 75;
            $newcoins = $stats['coins'] - 10;
        }
        if ($_POST['sleep'] == 5 && $stats['coins'] > 12) {
            $newstats = $stats['endurance'] + 100;
            $newcoins = $stats['coins'] - 13;
        }
        if ($newstats > 100) {
            $newstats = 100;
        }

        $query = 'UPDATE game_inventory SET endurance = $2, coins = $3 WHERE player = $1';
            
        $params = [
            'player' => $_SESSION['nick'],
            'endurance' => $newstats,
            'coins' => $newcoins
        ];

        $result = pg_query_params($connection, $query, $params);

        $info = pg_fetch_assoc($result);

        $stats['endurance'] = $newstats;
        $stats['coins'] = $newcoins;
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Отдых</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Отдых</h1>
            <p class="text-center">Текущая выносливость: <b><?= $stats['endurance'] ?>/100</b></p>
            <p class="text-center">Баланс: <b><?= $stats['coins'] ?></b></p>

            <?php if($stats['endurance'] == 100): ?>
                <div class="alert alert-danger text-center">Вы полны энергией, не получится отдохнуть</div>
            <?php endif; ?>

            <form method="post" action="sleep.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label" for="sleep">Отдых</label>
                    <select name="sleep" class="form-select" area-lable="Выберите отдых">
                        <option selected value="0">1% отдых</option>
                        <option value="1">10% отдых (-2 монеты)</option>
                        <option value="2">25% отдых (-5 монет)</option>
                        <option value="3">50% отдых (-8 монет)</option>
                        <option value="4">75% отдых (-10 монет)</option>
                        <option value="5">100% отдых (-13 монет)</option>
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