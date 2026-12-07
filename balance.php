<?php

    session_start();

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    if (!empty($_POST)){

        $balance = $_POST['balance'];

        $errors = [];

        $errors['fatalerror'] = 'Оплата не доступна';

        $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

        $query = 'SELECT * FROM game_users WHERE nick = $1';

        $parametrs = [
            'nick' => $_SESSION['nick']
        ];

        $result = pg_query_params($connection, $query, $parametrs);

        $user = pg_fetch_assoc($result);

        if (!empty($user) && empty($errors)) {
            $stnbalance = $user['balance'];
            $newbalance = $stnbalance + $balance;

            $query = 'UPDATE game_users SET balance = $2 WHERE nick = $1';
            
            $params = [
                'nick' => $_SESSION['nick'],
                'balance' => $newbalance
            ];

            $result = pg_query_params($connection, $query, $params);

            $info = pg_fetch_assoc($result);

            header('Location: profile.php');
            exit;
        }
        else
        {
            $errors['user'] = 'Пользователь не найден';
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Пополнение</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h3>Пополнение</h3>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-dark">
                    На данный момент мы не поддерживаем пополнения картой
                </div>
            <?php endif; ?>

            <form method="post" action="balance.php" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="name">Имя</label>
                    <input id="name" name="name" type="text" class="text-light bg-dark form-control">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="surname">Фамилия</label>
                    <input id="surname" name="surname" type="text" class="text-light bg-dark form-control">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="cardnumber">Номер карты</label>
                    <input placeholder="0000000000000000" id="cardnumber" name="cardnumber" type="number" class="text-light bg-dark form-control">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="carddate">Срок действия</label>
                    <input id="carddate" name="carddate" type="date" class="text-light bg-dark form-control">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="CVV">CVV код</label>
                    <input placeholder="111" id="CVV" name="CVV" type="password" maxlength="3" class="text-light bg-dark form-control">
                </div>
            
                <div class="mb-3"> 
                    <label class="form-label" for="balance">Выберите сумму для пополнения</label>
                    <input id="balance" name="balance" type="number" min="1" max="1000" class="text-light bg-dark form-control">
                </div>

                <button type="submit" class="btn btn-outline-success">Пополнить</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
            </form>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>