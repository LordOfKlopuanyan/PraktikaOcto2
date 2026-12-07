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

    if ($location === false) {
        header('Location: page404.php');
        exit;
    }

    $query = 'SELECT * FROM game_ores WHERE id = $1';
    
    $params = [
        'id' => $location['location_ore']
    ];

    $result = pg_query_params($connection, $query, $params);

    $ore = pg_fetch_assoc($result);

    if ($ore == NULL) {

    } else {
        if (!empty($_POST) && $stats['endurance'] >= $ore['endurance_cost'] && $stats['on_fight'] == 'f' && $stats['health'] > 0){
            if ($ore['sound'] != NULL) {
                $myAudioFile = "sitesounds/".$ore['sound']."";
                echo '<audio autoplay="true" style="display:none;">
                    <source src="'.$myAudioFile.'" type="audio/mp3">
                </audio>';
            }

            $mined = $stats[$ore['work_name']] + 1;

            if (rand(1, 2) == 2) {
                $lost = $stats['endurance'] - $ore['endurance_cost'];
            } else {
                $lost = $stats['endurance'];
            }

            $query = 'UPDATE game_inventory SET endurance = $2, '. $ore['work_name'] .' = $3 WHERE player = $1';
                
            $params = [
                'player' => $_SESSION['nick'],
                'endurance' => $lost,
                ''.$ore['work_name'].'' => $mined
            ];

            $result = pg_query_params($connection, $query, $params);

            $info = pg_fetch_assoc($result);

            $stats[$ore['work_name']] = $mined;
            $stats['endurance'] = $lost;
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Добыча</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
        <style>
            .ore:hover {
                cursor: pointer;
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
            <a class="btn btn-light rounded border" href="game.php"><img width="50px" src="siteimgs/back-button.png"></a>

            <div style="position: absolute; right:30px; top:90px;">
                <div style="display: flex;
    justify-content: right;">
                    <p><b>Выносливость</b></p>
                    <progress class="m-1 bg-secondary" id="endurance" value="<?=$stats['endurance']?>" max="100">Выносливость</progress>
                </div>
                <?php if ($ore != NULL): ?>
                    <p><b><?=$ore['name']?>: </b><?=$stats[$ore['work_name']]?></p>
                <?php endif; ?>
            </div>
            
            <?php if ($ore != NULL): ?>
                <form method="post" action="mine.php" enctype="multipart/form-data">
                    <button type="submit" name="click" class="btn-transparent btn ore" style="margin: 0 auto; display:block;"><img width="350px" src="siteores/<?=$ore['image']?>"></button>
                </form>
            <?php else: ?>
                <h3 style="text-align:center; display:block;"><i>К сожалению нечего добывать</i></h3>
            <?php endif; ?>

            <?php if ($ore != NULL): ?>
                <?php if($stats['endurance'] < $ore['endurance_cost']): ?>
                    <div class="alert alert-danger text-center m-3">Не достаточно выносливости для добычи</div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>