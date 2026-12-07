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

    if (empty($stats['coins'])) {
        $stats['coins'];
    }

    if ($stats['on_fight'] == 't') {
        header('Location: fightscreen.php');
        exit;
    }

    if (!empty($_POST) && $stats['on_fight'] == 'f' && $stats['health'] < 1) {
        $newstats = $stats['health'] + 10;
        $newcoins = $stats['coins'] - $stats['coins'];

        if ($newstats > 100) {
            $newstats = 100;
        }
        
        $query = 'UPDATE game_inventory SET health = $2, coins = $3, on_location = $4 WHERE player = $1';
            
        $params = [
            'player' => $_SESSION['nick'],
            'health' => $newstats,
            'coins' => $newcoins,
            'on_location' => '1'
        ];

        $result = pg_query_params($connection, $query, $params);

        $info = pg_fetch_assoc($result);

        $stats['health'] = $newstats;
        $stats['coins'] = $newcoins;
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Восстановление</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Восстановление</h1>
            <p class="text-center">Текущее здоровье: <b><?= $stats['health'] ?>/100</b></p>
            <p class="text-center">Баланс: <b><?= $stats['coins'] ?></b></p>

            <?php if($stats['health'] == 100): ?>
                <div class="alert alert-danger text-center">Вы здоровы, не получится лечиться</div>
            <?php endif; ?>

            <form method="post" action="reviving.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label" for="heal">Восстановление</label>
                    <select name="heal" class="form-select" area-lable="Выберите восстановление">
                        <option selected value="0">Восстановление (-<?= $stats['coins'] ?> монет)</option>
                    </select>
                </div>

                <button class="btn btn-primary m-3" type="submit" style="display: flex;
  justify-content: center;">Восстановиться</button>
            </form>

            <a class="btn btn-light rounded border" href="game.php" style="position: absolute; left:80px; top:110px;"><img width="50px" src="siteimgs/back-button.png"></a>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>