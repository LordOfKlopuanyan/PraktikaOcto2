<?php

    session_start();

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    $name = $_GET['name'];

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

    $query = 'SELECT * FROM game_ores WHERE work_name = $1';
    $params = [
        'work_name' => $name
    ];
    $result = pg_query_params($connection, $query, $params);

    $ore = pg_fetch_assoc($result);

    if ($result === false) {
        header('Location: page404.php');
        exit;
    }

    $query = 'SELECT * FROM game_inventory WHERE player = $1';
    $params = [
        'player' => $_SESSION['nick']
    ];
    $result = pg_query_params($connection, $query, $params);

    $user = pg_fetch_assoc($result);

    if ($user === false) {
        header('Location: page404.php');
        exit;
    }

    $query = 'SELECT * FROM game_locations WHERE id = $1';
    $params = [
        'id' => $user['on_location']
    ];
    $result = pg_query_params($connection, $query, $params);

    $loc = pg_fetch_assoc($result);
    
    if (!empty($_POST))
    {
        $amount = $_POST['amount'];

        $errors = [];
        if (empty($amount)) {
            $errors['amount'] = 'Отсутствует кол-во';
        }
        
        if ($loc['location_trade'] == 'f') {
            $errors['incorrectlocation'] = 'Неподходящая локация';
        }

        if (empty($errors))
        {  
            $coinamount = $user['coins'] + ($ore['coin_cost'] * $amount);
            $oreamount = $user[$ore['work_name']] - $amount;
            $parametrs = [
                'id' => $user['id'],
                "".$name."" => $oreamount,
                'coins' => $coinamount
            ];

            $set = "".$name." = $2, coins = $3";
            
            $result1 = pg_query_params($connection, 'UPDATE game_inventory SET '. $set . ' WHERE id = $1', $parametrs);
            
            if ($result !== false && pg_affected_rows($result) == 1) {
                header('Location: gameshop.php');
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
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../../siteimgs/MTG.png" type="image/x-icon">
        <title>Продажа</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
    <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="mb-5">Продажа "<?= $ore['name'] ?>" - текущее кол-во <?= $user[$ore['work_name']] ?></h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    Ошибка продажи
                </div>
            <?php endif; ?>

            <form method="post" action="sell_ore.php?name=<?= $ore['work_name']; ?>" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="amount">Кол-во для продажи</label>
                    <input value="<?=$amount ?? ''?>" name="amount" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['amount'])): ?>is-invalid<?php endif; ?>" id="amount" min="0" max="<?= $user[$ore['work_name']] ?>">
                    <?php if (!empty($errors['amount'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['amount'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-success">Продать</button>
                <a href="gameshop.php" class="btn btn-secondary">Отменить</a>

            </form>
        </div>
        <?php include 'footer.php'; ?>

    </body>
</html>