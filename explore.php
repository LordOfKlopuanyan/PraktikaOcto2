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

    $query = 'SELECT * FROM game_locations WHERE id = $1';
    
    $params = [
        'id' => $stats['on_location']
    ];

    $result = pg_query_params($connection, $query, $params);

    $location = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_locations ORDER BY id';

    $result = pg_query($connection, $query);

    $locations = pg_fetch_all($result);

    if ($location === false || $locations === false) {
        header('Location: page404.php');
        exit;
    }

    if (!empty($_POST) && $stats['on_fight'] == 'f' && $stats['health'] > 0) {
        if ($_POST['location'] != 0) {
            $query = 'SELECT * FROM game_locations WHERE id = $1';
    
            $params = [
                'id' => $_POST['location']
            ];

            $result = pg_query_params($connection, $query, $params);

            $move = pg_fetch_assoc($result);

            if ($stats['endurance'] >= $move['location_endurance'] && $stats['coins'] >= $move['location_cost']) {
                $new_location = $_POST['location'];
                $lost_endurance = $stats['endurance'] - $move['location_endurance'];
                $lost_coins = $stats['coins'] - $move['location_cost'];

                $query = 'UPDATE game_inventory SET on_location = $2, endurance = $3, coins = $4 WHERE player = $1';
                    
                $params = [
                    'player' => $_SESSION['nick'],
                    'on_location' => $new_location,
                    'endurance' => $lost_endurance,
                    'coins' => $lost_coins
                ];

                $result = pg_query_params($connection, $query, $params);

                $info = pg_fetch_assoc($result);

                header('Location: game.php');
                exit;
            }
        }
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Карта</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Карта</h1>
            <p class="text-center">Текущая локация: <?= $location['location_name'] ?></p>

            <form method="post" action="explore.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label" for="location">Перейти на локацию:</label>
                    <select name="location" class="form-select" area-lable="Выберите категорию">
                        <option selected value="0">Локация не выбрана</option>
                        <?php foreach ($locations as $loc): ?>
                            <?php if($stats['on_location'] != $loc['id']): ?>
                                <?php if($stats['endurance'] >= $loc['location_endurance'] && $stats['coins'] >= $loc['location_cost']): ?>
                                    <option value=<?= $loc['id'] ?>><?= $loc['location_name'] ?></option>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn-primary m-3" type="submit" style="display: flex;
  justify-content: center;">Перейти</button>
            </form>

            <a class="btn btn-light rounded border" href="game.php" style="position: absolute; left:80px; top:110px;"><img width="50px" src="siteimgs/back-button.png"></a>

            <h3 class="mt-5">Локации:</h3>

            <table class="table m-3">
                <tr>
                    <th class="bg-transparent text-light">Локация</th>
                    <th class="bg-transparent text-light">Статус</th>
                    <th class="bg-transparent text-light">Стоимость перемещения</th>
                    <th class="bg-transparent text-light">Усталость от перемещения</th>
                </tr>
                <?php foreach ($locations as $loc): ?>
                    <tr>
                        <td class="bg-transparent text-light">
                            <?php if($loc['location_trade'] == 't'): ?>
                                <div class="text-warning"><?= $loc['location_name']; ?> ⛀</div>
                            <?php else: ?>
                                <?= $loc['location_name']; ?>
                            <?php endif; ?>
                        </td>
                        <td class="bg-transparent text-light">
                            <?php if($stats['on_location'] == $loc['id']): ?>
                                <p class="text-success">В локации</p>
                            <?php endif; ?>
                            <?php if($loc['location_cost'] <= $stats['coins'] && $loc['location_endurance'] <= $stats['endurance']): ?>
                                <?php if($stats['on_location'] != $loc['id']): ?>
                                    <p class="text-warning">Не в локации</p>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if($loc['location_cost'] > $stats['coins'] || $loc['location_endurance'] > $stats['endurance']): ?>
                                <?php if($stats['on_location'] != $loc['id']): ?>
                                    <p class="text-danger">Не доступна</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="bg-transparent text-light"><?= $loc['location_cost']; ?></td>
                        <td class="bg-transparent text-light"><?= $loc['location_endurance']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>