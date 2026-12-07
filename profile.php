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

    $profile = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_site_settings';

    $result = pg_query($connection, $query);

    $settings = pg_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Профиль</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <div class="row">
                <div class="col-6">
                    <?php if(!is_null($profile['image']) && $profile['image'] !== ''): ?>
                        <img src="imgs/<?= $profile['image'] ?>" style="max-width: 155px; max-height: 155px;">
                    <?php endif; ?>
                    <?php if(is_null($profile['image']) || $profile['image'] == ''): ?>
                        <img src="siteimgs/empty_profile.png" style="max-width: 155px; max-height: 155px;">
                    <?php endif; ?>
                </div>

                <div class="col-6">
                    <h3 class="text-center"><?=$profile['nick']?></h3>
                    <p><b>Баланс: <?=$profile['balance']?></b> ⛀</p>
                    <p>Обо мне: <?=$profile['about']?></p>
                    <p>На сайте с: <b><?=$profile['date_of_creation']?></b></p>
                
                    <?php if($profile['muted'] == 0 && is_null($profile['mute_date']) && $profile['banned'] == 'f'): ?>
                        <div class="div bg-success p-3 rounded bordered">
                            Состояние аккаунта: в порядке
                        </div>
                    <?php endif; ?>

                    <?php if($profile['banned'] == 'f'): ?>
                        <?php if($profile['muted'] !== '0' || !is_null($profile['mute_date'])): ?>
                            <div class="div bg-warning p-3 rounded bordered">
                                Состояние аккаунта: в муте
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if($profile['banned'] == 't'): ?>
                        <div class="div bg-danger p-3 rounded bordered">
                            Состояние аккаунта: в блокировке
                        </div>
                    <?php endif; ?>

                    <div class="m-3" style="display: flex;
  justify-content: center;">
                        <a href="change_profile.php" class="btn btn-warning">Изменить профиль</a>
                    </div>

                    <hr class="m-3">

                    <h4 class="text-center">Пополнение баланса:</h4>
                    
                    <?php if($settings['free_value'] == '1'): ?>  
                        <div class="alert alert-danger m-1">
                            В текущее время вы можете пополнять баланс бесплатно
                        </div>
                    <?php endif; ?>
                    <div style="display: flex;
  justify-content: center;">
                        <p class="m-3 card-text d-inline-flex"><a href="balance.php" role="button" class="a btn btn-primary">Пополнить баланс</a></p>
                        <?php if($settings['free_value'] == '1'): ?>
                            <p class="m-3 card-text d-inline-flex"><a href="freebalance.php" role="button" class="a btn btn-secondary">Бесплатное пополнение</a></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>