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
        $about = $_POST['about'];

        $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

        $query = 'SELECT * FROM game_users WHERE nick = $1';
        $params = [
            'nick' => $nick
        ];
        $result = pg_query_params($connection, $query, $params);

        $doublenick = pg_fetch_assoc($result);

        $errors = [];
        if (empty($nick)) {
            $errors['nick'] = 'Отсутствует имя пользователя';
        }
        if (empty($password)) {
            $errors['password'] = 'Отсутствует пароль';
        }
        if (!empty($doublenick)) {
            $errors['doubleusername'] = 'Повторяющееся имя пользователя';
        }

        if (empty($errors)) {
            $createdAt = new DateTime();
            $createdAtString = $createdAt -> format("Y-m-d");
            
            if (!empty($_FILES['image']))
            {
                $tmpFile = $_FILES['image']['tmp_name'];
                $fileName = $_FILES['image']['name'];

                move_uploaded_file($tmpFile, 'imgs/'.$fileName);

                $query = 'INSERT INTO game_users (nick, password, about, date_of_creation, image) VALUES ($1, $2, $3, $4, $5)';

                $parametrs = [
                    'nick' => $nick,
                    'password' => $password,
                    'about' => $about,
                    'date_of_creation' => $createdAtString,
                    'image' => $fileName
                ];
            }
            else
            {
                $query = 'INSERT INTO game_users (nick, password, about, date_of_creation) VALUES ($1, $2, $3, $4)';

                $parametrs = [
                    'nick' => $nick,
                    'password' => $password,
                    'about' => $about,
                    'date_of_creation' => $createdAtString
                ];
            }

            $result = pg_query_params($connection, $query, $parametrs);

            $query = 'INSERT INTO game_inventory (player) VALUES ($1)';

            $parametrs = [
                'player' => $nick
            ];

            $result1 = pg_query_params($connection, $query, $parametrs);

            $query = 'INSERT INTO game_item_inventory (player) VALUES ($1)';

            $parametrs = [
                'player' => $nick
            ];

            $result2 = pg_query_params($connection, $query, $parametrs);

            if ($result !== false && $result1 !== false && $result2 !== false) {
                Header('Location: login.php');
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
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
        <title>Регистрация</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header_index.php'; ?>

        <div class="container">
            <h3>Регистрация</h3>

            <div class="mb-3"> 
                    <?php if (!empty($errors['doubleusername'])): ?>
                        <div class="alert alert-danger">
                            <?=$errors['doubleusername'] ?>
                        </div>
                    <?php endif; ?>
                </div>

            <form method="post" action="register.php" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="nick">Логин</label>
                    <input value="<?=$nick ?? ''?>" name="nick" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['nick'])): ?>is-invalid<?php endif; ?>" id="nick">
                    <?php if (!empty($errors['nick'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['nick'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="password">Пароль</label>
                    <input value="<?=$password ?? ''?>" name="password" type="password" class="text-light bg-dark form-control <?php if (!empty($errors['password'])): ?>is-invalid<?php endif; ?>" id="password">
                    <?php if (!empty($errors['password'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['password'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="about">О себе</label>
                    <textarea value="<?=$about ?? ''?>" name="about" class="text-light bg-dark form-control" id="about"></textarea>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="image">Фото профиля</label>
                    <input name="image" type="file" class="text-light bg-dark form-control" id="image">
                </div>

                <button type="submit" class="btn btn-outline-success">Создать</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
            </form>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>