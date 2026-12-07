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

    $query = 'SELECT * FROM game_fights WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $fights = pg_fetch_assoc($result);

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

    $query = 'SELECT * FROM game_monsters WHERE on_location = $1';

    $params = [
        'on_location' => $stats['on_location']
    ];

    $result = pg_query_params($connection, $query, $params);

    $monsters = pg_fetch_all($result);

    $query = 'SELECT * FROM game_inventory WHERE on_location = $1 AND on_fight = $3 AND NOT player = $2 AND NOT health = $4';

    $params = [
        'on_location' => $stats['on_location'],
        'player' => $_SESSION['nick'],
        'on_fight' => 'false',
        'health' => '0'
    ];

    $result = pg_query_params($connection, $query, $params);

    $players = pg_fetch_all($result);

    $notfound = false;

    if (!empty($_POST) && $stats['health'] > 0 && $stats['on_fight'] == 'f') {
        $i = 0;
        $p = 0;
        
        if ($_POST['fight'] == 0) {
            if ($monsters != false) {
                foreach ($monsters as $monster) {
                    $i++;
                }
                $fighting = rand(1, $i);

                $i = 0;
                $selectedmonster = '';

                foreach ($monsters as $monster) {
                    $i++;

                    if ($i == $fighting) {
                        $selectedmonster = $monster['name'];
                        $enemy_id = $monster['id'];

                        $query = 'INSERT INTO game_fights (player, enemy, vsplayer, enemy_hp, enemy_id) VALUES ($1, $2, $3, $4, $5)';

                        $parametrs = [
                            'player' => $_SESSION['nick'],
                            'enemy' => $selectedmonster,
                            'vsplayer' => 'false',
                            'enemy_hp' => $monster['hp'],
                            'enemy_id' => $enemy_id
                        ];

                        $result1 = pg_query_params($connection, $query, $parametrs);

                        $query = 'UPDATE game_inventory SET on_fight = $2 WHERE player = $1';

                        $parametrs = [
                            'player' => $_SESSION['nick'],
                            'on_fight' => 't'
                        ];

                        $result1 = pg_query_params($connection, $query, $parametrs);

                        unset($_SESSION['dmgdealt']);

                        header('Location: fightscreen.php');
                        exit;

                        break;
                    }
                }
            } else {
                $notfound = true;
            }
        }
        if ($_POST['fight'] == 1) {
            if ($players != false) {
                foreach ($players as $player) {
                    $p++;
                }
                $fighting = rand(1, $p);

                $p1 = 0;
                $selectedplayer = '';
                
                foreach ($players as $player) {
                    $p1++;

                    if ($p1 == $fighting && $player['player'] != $_SESSION['nick']) {
                        $selectedplayer = $player['player'];

                        $query = 'INSERT INTO game_fights (player, enemy, vsplayer, enemy_hp) VALUES ($1, $2, $3, $4)';

                        $parametrs = [
                            'player' => $_SESSION['nick'],
                            'enemy' => $selectedplayer,
                            'vsplayer' => 'true',
                            'enemy_hp' => $player['health']
                        ];

                        $result1 = pg_query_params($connection, $query, $parametrs);

                        $query = 'UPDATE game_inventory SET on_fight = $2 WHERE player = $1';

                        $parametrs = [
                            'player' => $_SESSION['nick'],
                            'on_fight' => 't'
                        ];

                        $result1 = pg_query_params($connection, $query, $parametrs);

                        $query = 'UPDATE game_inventory SET on_fight = $2 WHERE player = $1';

                        $parametrs = [
                            'player' => $selectedplayer,
                            'on_fight' => 't'
                        ];

                        $result1 = pg_query_params($connection, $query, $parametrs);

                        unset($_SESSION['dmgdealt']);

                        header('Location: fightscreen.php');
                        exit;

                        break;
                    }
                }
            } else {
                $notfound = true;
            }
        }

    }

    if (!empty($monsters)) {
        $i = 0;
        $summaryRating = 0;

        foreach ($monsters as $monstr) {
            $summaryRating += $monstr['danger_level'];

            $i++;
        }

        if ($i != 0)
        {
            $summaryRating = $summaryRating/$i;
            $summaryRating = round($summaryRating, 2);
        }
    } else {
        $summaryRating = 0;
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Битва</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Битва</h1>
            <p class="text-center">Текущее здоровье: <b><?= $stats['health'] ?>/100</b></p>
            <p class="text-center">Текущая выносливость: <b><?= $stats['endurance'] ?>/100</b></p>
            <?php if ($summaryRating == 0): ?>
                <p class="text-center">Средняя опасность: <b class="text-muted"><?= $summaryRating ?></b></p>
            <?php endif; ?>
            <?php if ($summaryRating > 0 && $summaryRating < 2): ?>
                <p class="text-center">Средняя опасность: <b class="text-success"><?= $summaryRating ?></b></p>
            <?php endif; ?>
            <?php if ($summaryRating > 1.99 && $summaryRating < 4.99): ?>
                <p class="text-center">Средняя опасность: <b class="text-warning"><?= $summaryRating ?></b></p>
            <?php endif; ?>
            <?php if ($summaryRating > 4.98): ?>
                <p class="text-center">Средняя опасность: <b class="text-danger"><?= $summaryRating ?></b></p>
            <?php endif; ?>

            <form method="post" action="fight.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label" for="fight">Выберите цель</label>
                    <select name="fight" class="form-select" area-lable="Выберите категорию">
                        <option selected value="0">Монстры</option>
                        <option value="1">Игроки</option>
                    </select>
                </div>

                <button class="btn btn-primary m-3" type="submit" style="display: flex;
  justify-content: center;">В битву</button>
            </form>

            <?php if ($notfound == true): ?>
                <div class="bg-danger p-3 rounded bordered m-3 text-center text-light">
                    <h3>Противник не найден</h3>
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['rewards'])): ?>
                <div class="bg-warning p-3 rounded bordered m-3 text-center">
                    <h3>Последний результат:</h3>
                    <?= $_SESSION['rewards'] ?>
                </div>
            <?php endif; ?>

            <a class="btn btn-light rounded border" href="game.php" style="position: absolute; left:80px; top:110px;"><img width="50px" src="siteimgs/back-button.png"></a>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>