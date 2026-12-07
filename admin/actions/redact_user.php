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

    $query = 'SELECT * FROM game_users WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $users = pg_fetch_assoc($result);

    $query = 'SELECT game_inventory.id FROM game_users LEFT JOIN game_inventory ON game_inventory.player = game_users.nick WHERE game_users.id = $1 ';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $usersInv = pg_fetch_assoc($result);

    $query = 'SELECT game_item_inventory.id FROM game_users LEFT JOIN game_item_inventory ON game_item_inventory.player = game_users.nick WHERE game_users.id = $1 ';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $usersItemInv = pg_fetch_assoc($result);

    if ($users === false) {
        header('Location: ../page404.php');
        exit;
    }
    if ($users['administrator'] == 't') {
        if ($_SESSION['creator'] !== 't') {
            header('Location: ../users.php');
            exit;
        }
    }
    $nick = $users['nick'];
    $password = $users['password'];
    $about = $users['about'];
    $balance = $users['balance'];

    if (!empty($_POST))
    {
        $nick = $_POST['nick'];
        $password = $_POST['password'];
        $about = $_POST['about'];
        $balance = $_POST['balance'];

        $errors = [];
        if (empty($nick)) {
            $errors['nick'] = 'Отсутствует никнейм';
        }
        if (empty($password)) {
            $errors['password'] = 'Отсутствует пароль';
        }
        if (empty($balance)) {
            $balance = 0;
        }

        if (empty($errors))
        {  
            $parametrs = [
                'id' => $usersInv['id'],
                'player' => $nick
            ];

            $set = 'player = $2';
            
            $result1 = pg_query_params($connection, 'UPDATE game_inventory SET '. $set . ' WHERE id = $1', $parametrs);

            $parametrs = [
                'id' => $usersItemInv['id'],
                'player' => $nick
            ];

            $set = 'player = $2';
            
            $result1 = pg_query_params($connection, 'UPDATE game_item_inventory SET '. $set . ' WHERE id = $1', $parametrs);

            $parametrs = [
                'id' => $id,
                'nick' => $nick,
                'password' => $password,
                'about' => $about,
                'balance' => $balance
            ];

            $set = 'nick = $2, password = $3, about = $4, balance = $5';

            $result = pg_query_params($connection, 'UPDATE game_users SET '. $set . ' WHERE id = $1', $parametrs);
            
            if ($result !== false && pg_affected_rows($result) == 1) {
                header('Location: ../users.php');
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

            <form method="post" action="redact_user.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="nick">Имя пользователя</label>
                    <input value="<?=$nick ?? ''?>" name="nick" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['nick'])): ?>is-invalid<?php endif; ?>" id="nick">
                    <?php if (!empty($errors['nick'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['nick'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="password">Пароль</label>
                    <input value="<?=$password ?? ''?>" name="password" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['password'])): ?>is-invalid<?php endif; ?>" id="password">
                    <?php if (!empty($errors['password'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['password'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="about">О себе</label>
                    <textarea value="<?=$about ?? ''?>" name="about" class="text-light bg-dark form-control" id="about"><?= $about ?></textarea>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="balance">Баланс</label>
                    <input value="<?=$balance ?? ''?>" name="balance" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['balance'])): ?>is-invalid<?php endif; ?>" id="balance">
                    <?php if (!empty($errors['balance'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['balance'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-success">Сохранить</button>
                <a href="../users.php" class="btn btn-secondary">Отменить</a>

            </form>
        </div>
        <?php include '../footer.php'; ?>

    </body>
</html>