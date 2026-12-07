<?php

    session_start();
    
    if (!empty($_SESSION['logintries']))
    {
        if ($_SESSION['logintries'] >= 5) {
            header('Location: robot.php');
            exit;
        }
    }

    if (!empty($_SESSION['nick']))
    {
        header('Location: main.php');
        exit;
    }

    if (!empty($_POST)){

        $nick = $_POST['nick'];
        $password = $_POST['password'];

        $errors = [];

        $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

        $query = 'SELECT * FROM game_users WHERE nick = $1 AND password = $2';

        $parametrs = [
            'nick' => $nick,
            'password' => $password
        ];

        $result = pg_query_params($connection, $query, $parametrs);

        $user = pg_fetch_assoc($result);

        if (!empty($user)) {
            $_SESSION['nick'] = $nick;

            $query = 'SELECT * FROM game_users WHERE nick = $1';
            $params = [
                'nick' => $nick
            ];
            $result = pg_query_params($connection, $query, $params);

            $info = pg_fetch_assoc($result);

            $administrator = $info['administrator'];
            $creator = $info['creator'];
            
            $_SESSION['administrator'] = $administrator;
            $_SESSION['creator'] = $creator;

            header('Location: main.php');
            exit;
        }
        else
        {
            $errors['user'] = 'Пользователь не найден';
            if (empty($_SESSION['logintries']))
            {   
                $_SESSION['logintries'] = 0;
            }
            if ($_SESSION['logintries'] >= 5) {
                header('Location: robot.php');
                exit;
            }
            $_SESSION['logintries']++;
        }
    } else {
        $nick = NULL;
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Вход</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header_index.php'; ?>

        <div class="container">
            <h3>Вход</h3>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-dark">
                    Неудачная попытка входа.
                </div>
            <?php endif; ?>

            <form method="post" action="login.php" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="nick">Логин</label>
                    <input placeholder="Логин" id="nick" name="nick" type="text" class="text-light bg-dark form-control">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="password">Пароль</label>
                    <input placeholder="Пароль" id="password" name="password" type="password" class="text-light bg-dark form-control">
                </div>

                <button type="submit" class="btn btn-outline-success">Войти</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
            </form>

            <h3 class="mt-3 mb-3">Нет аккаунта?</h3>
            <a href="register.php" class="btn btn-outline-primary">Зарегистрироваться</a>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>