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

    $users = pg_fetch_assoc($result);

    $query = 'SELECT game_inventory.id FROM game_users LEFT JOIN game_inventory ON game_inventory.player = game_users.nick WHERE game_users.nick = $1 ';
    $params = [
        'nick' => $_SESSION['nick']
    ];
    $result = pg_query_params($connection, $query, $params);

    $usersInv = pg_fetch_assoc($result);

    if ($users === false) {
        header('Location: page404.php');
        exit;
    }

    $nick = $users['nick'];
    $password = $users['password'];
    $about = $users['about'];

    if (!empty($_POST))
    {
        $nick = $_POST['nick'];
        $password = $_POST['password'];
        $about = $_POST['about'];

        $errors = [];
        if (empty($nick)) {
            $errors['nick'] = 'Отсутствует никнейм';
        }
        if (empty($password)) {
            $errors['password'] = 'Отсутствует пароль';
        }

        if (empty($errors))
        {  
            $parametrs = [
                'id' => $usersInv['id'],
                'player' => $nick
            ];

            $set = 'player = $2';
            
            $result1 = pg_query_params($connection, 'UPDATE game_inventory SET '. $set . ' WHERE id = $1', $parametrs);

            if (!empty($_FILES['image']['name'])) {
                $tmpFile = $_FILES['image']['tmp_name'];
                $fileName = $_FILES['image']['name'];

                move_uploaded_file($tmpFile, 'imgs/'.$fileName);

                $parametrs = [
                    'id' => $users['id'],
                    'nick' => $nick,
                    'password' => $password,
                    'about' => $about,
                    'image' => $fileName
                ];

                $set = 'nick = $2, password = $3, about = $4, image = $5';

                $result = pg_query_params($connection, 'UPDATE game_users SET '. $set . ' WHERE id = $1', $parametrs);
                
                if ($result !== false && pg_affected_rows($result) == 1) {
                    header('Location: profile.php');
                    exit;
                }    

            } else {
                $parametrs = [
                    'id' => $users['id'],
                    'nick' => $nick,
                    'password' => $password,
                    'about' => $about
                ];

                $set = 'nick = $2, password = $3, about = $4';

                $result = pg_query_params($connection, 'UPDATE game_users SET '. $set . ' WHERE id = $1', $parametrs);
                
                if ($result !== false && pg_affected_rows($result) == 1) {
                    header('Location: profile.php');
                    exit;
                }   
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

            <form method="post" action="change_profile.php" enctype="multipart/form-data">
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
                    <label class="form-label" for="image">Фото профиля</label>
                    <input name="image" type="file" class="text-light bg-dark form-control" id="image">
                </div>

                <button type="submit" class="btn btn-success">Сохранить</button>
                <a href="profile.php" class="btn btn-secondary">Отменить</a>

            </form>
        </div>
        <?php include 'footer.php'; ?>

    </body>
</html>