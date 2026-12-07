<?php

    session_start();

    if ($_SESSION['administrator'] == 'f') {
        header('Location: ../../main.php');
        exit;
    }

    if (empty($_SESSION['nick'])) {
        header('Location: ../../index.php');
        exit;
    }

    $id = $_GET['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false) {
        header('Location: ../page404.php');
        exit;
    }
    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT game_inventory.id AS primary_id, * FROM game_users LEFT JOIN game_inventory ON game_inventory.player = game_users.nick WHERE game_users.id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $users = pg_fetch_assoc($result);

    if ($users === false) {
        header('Location: ../page404.php');
        exit;
    }
    if ($users['administrator'] == 't') {
        if ($_SESSION['creator'] !== 't') {
            header('Location: ../game.php');
            exit;
        }
    }
    $health = $users['health'];
    $endurance = $users['endurance'];
    $coins = $users['coins'];

    if (!empty($_POST))
    {
        $health = $_POST['health'];
        $endurance = $_POST['endurance'];
        $coins = $_POST['coins'];

        $errors = [];
        if (empty($health)) {
            $health = 0;
        }
        if (empty($endurance)) {
            $endurance = 0;
        }
        if (empty($coins)) {
            $coins = 0;
        }

        if (empty($errors))
        {  
            $parametrs = [
                'id' => $users['primary_id'],
                'health' => $health,
                'endurance' => $endurance,
                'coins' => $coins
            ];

            $set = 'health = $2, endurance = $3, coins = $4';

            $result = pg_query_params($connection, 'UPDATE game_inventory SET '. $set . ' WHERE id = $1', $parametrs);

            if ($result !== false && pg_affected_rows($result) == 1) {
                header('Location: ../game.php');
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
        <title>Редактирование</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
    <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="mb-5">Редактирование пользователя</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    Изменения содержат ошибки
                </div>
            <?php endif; ?>

            <form method="post" action="redact_inventory.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="health">Здоровье</label>
                    <input value="<?=$health ?? ''?>" name="health" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['health'])): ?>is-invalid<?php endif; ?>" min="0" id="health">
                    <?php if (!empty($errors['health'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['health'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="endurance">Выносливость</label>
                    <input value="<?=$endurance ?? ''?>" name="endurance" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['endurance'])): ?>is-invalid<?php endif; ?>" min="0" id="endurance">
                    <?php if (!empty($errors['endurance'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['endurance'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="coins">Монеты</label>
                    <input value="<?=$coins ?? ''?>" name="coins" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['coins'])): ?>is-invalid<?php endif; ?>" min="0" id="coins">
                    <?php if (!empty($errors['coins'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['coins'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-success">Сохранить</button>
                <a href="../game.php" class="btn btn-secondary">Отменить</a>

            </form>
        </div>
        <?php include '../footer.php'; ?>

    </body>
</html>