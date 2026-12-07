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
        header('Location: main.php');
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

    $location = pg_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Игра</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
        <style>
            #health[value]::-webkit-progress-value {
                background-color:red;

                border-radius: 2px; 
                background-size: 35px 20px, 100% 100%, 100% 100%;
            }
            #endurance[value]::-webkit-progress-value {
                background-color:yellow;

                border-radius: 2px; 
                background-size: 35px 20px, 100% 100%, 100% 100%;
            }
        </style>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <div style="display: flex;
  justify-content: right;">
                <p><b>Здоровье</b></p>
                <progress class="m-1 bg-secondary" id="health" value="<?=$stats['health']?>" max="100">Здоровье</progress>
            </div>
            <div style="display: flex;
  justify-content: right;">
                <p><b>Выносливость</b></p>
                <progress class="m-1 bg-secondary" id="endurance" value="<?=$stats['endurance']?>" max="100">Выносливость</progress>
            </div>
            <div style="display: flex;
  justify-content: right;">
                <p><b>Монеты: </b></p>
                <p> <?=$stats['coins']?></p>
            </div>
            <h5 style="position: absolute; right:40%; left:45%; top:110px;">В <?= $location['location_name'] ?></h5>
            <div style="display: flex;
  justify-content: left; margin: 3px; margin-top:-125px;">
                <a class="btn btn-light rounded border" href="mine.php"><img width="50px" src="siteimgs/mining.png"></a>
            </div>
            <div style="display: flex;
  justify-content: left; margin: 3px;">
                <a class="btn btn-light rounded border"  href="explore.php"><img width="50px" src="siteimgs/map.png"></a>
            </div>
            <div style="display: flex;
  justify-content: left; margin: 3px;">
                <a class="btn btn-light rounded border"  href="fight.php"><img width="50px" src="siteimgs/sword.png"></a>
            </div>
            <div style="display: flex;
  justify-content: left; margin: 3px;">
                <a class="btn btn-light rounded border"  href="sleep.php"><img width="50px" src="siteimgs/sleeping.png"></a>
            </div>
            <div style="display: flex;
  justify-content: left; margin: 3px;">
                <a class="btn btn-light rounded border"  href="inventory.php"><img width="50px" src="siteimgs/backpack.png"></a>
            </div>

            <?php if ($location['location_trade'] == 't'): ?>
                <div style="display: flex;
    justify-content: left; margin: 3px;">
                    <a class="btn btn-light rounded border"  href="gameshop.php"><img width="50px" src="siteimgs/shopping-cart.png"></a>
                </div>
                <div style="display: flex;
    justify-content: left; margin: 3px;">
                    <a class="btn btn-light rounded border"  href="healing.php"><img width="50px" src="siteimgs/healing.png"></a>
                </div>
            <?php endif; ?>
            <?php if ($stats['health'] < 1): ?>
                <div style="display: flex;
    justify-content: left; margin: 3px;">
                    <a class="btn btn-light rounded border"  href="reviving.php"><img width="50px" src="siteimgs/recovery.png"></a>
                </div>
            <?php endif; ?>

            <?php if ($stats['on_fight'] == 't'): ?>
                <div class="alert alert-danger text-center mt-5">Вы/На вас напали, на данный момент вы не можете проводить какие-либо действия</div>
            <?php endif; ?>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>