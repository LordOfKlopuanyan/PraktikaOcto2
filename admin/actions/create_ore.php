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

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_ores';

    $result = pg_query($connection, $query);

    $ores = pg_fetch_all($result);

    if (!empty($_POST)){
        $name = $_POST['name'];
        $workname = $_POST['workname'];
        $cost = $_POST['cost'];
        $cost2 = $_POST['cost2'];

        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Отсутствует название';
        }
        if (empty($workname)) {
            $errors['workname'] = 'Отсутствует рабочее название';
        }
        if (empty($_FILES['image']['name'])) {
            $errors['image'] = 'Картинка отсутствует';
        }
        if (empty($cost)) {
            $errors['cost'] = 'Отсутствует цена в выносливости';
        }
        if (empty($cost2)) {
            $errors['cost2'] = 'Отсутствует цена';
        }
        foreach ($ores as $ore) {
            if ($ore['work_name'] == $_POST['workname']) {
                $errors['workname2'] = 'Повторяющееся рабочее название';
            }
        }
        
        if (empty($errors)) {

            $query = "ALTER TABLE game_inventory ADD ".$workname." INTEGER NOT NULL DEFAULT 0";

            $result = pg_query($connection, $query); 

            if ($result !== false) {
                if (!empty($_FILES['sound']['name'])) {
                    $tmpFile = $_FILES['image']['tmp_name'];
                    $fileName = $_FILES['image']['name'];

                    move_uploaded_file($tmpFile, '../../siteores/'.$fileName);

                    $tmpFile1 = $_FILES['sound']['tmp_name'];
                    $fileName1 = $_FILES['sound']['name'];

                    move_uploaded_file($tmpFile1, '../../sitesounds/'.$fileName1);

                    $query = 'INSERT INTO game_ores (name, work_name, endurance_cost, image, sound, coin_cost) VALUES ($1, $2, $3, $4, $5, $6)';

                    $parametrs = [
                        'name' => $name,
                        'work_name' => $workname,
                        'endurance_cost' => $cost,
                        'image' => $fileName,
                        'sound' => $fileName1,
                        'coin_cost' => $cost2
                    ];

                    $result = pg_query_params($connection, $query, $parametrs);

                    if ($result !== false) {
                        Header('Location: ../ores.php');
                        exit;
                    }
                } else {
                    $tmpFile = $_FILES['image']['tmp_name'];
                    $fileName = $_FILES['image']['name'];

                    move_uploaded_file($tmpFile, '../../siteores/'.$fileName);

                    $query = 'INSERT INTO game_ores (name, work_name, endurance_cost, image, coin_cost) VALUES ($1, $2, $3, $4, $5)';

                    $parametrs = [
                        'name' => $name,
                        'work_name' => $workname,
                        'endurance_cost' => $cost,
                        'image' => $fileName,
                        'coin_cost' => $cost2
                    ];

                    $result = pg_query_params($connection, $query, $parametrs);

                    if ($result !== false) {
                        Header('Location: ../ores.php');
                        exit;
                    }
                }   
            } else {
                $errors['worknamedeffect'] = 'Ошибка создания с помощью рабочего названия';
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
        <title>Создание</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h3>Создание руды</h3>

            <form method="post" action="create_ore.php" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="name">Название</label>
                    <input value="<?=$name ?? ''?>" name="name" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['name'])): ?>is-invalid<?php endif; ?>" id="name">
                    <?php if (!empty($errors['name'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['name'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="workname">Рабочее название (не вставлять любые знаки препинания и т.п., только краткое название английскими буквами)</label>
                    <input value="<?=$workname ?? ''?>" name="workname" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['workname']) && !empty($errors['workname2'])): ?>is-invalid<?php endif; ?>" id="workname">
                    <?php if (!empty($errors['workname'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['workname'] ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($errors['workname2'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['workname2'] ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($errors['worknamedeffect'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['worknamedeffect'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="cost">Усталость от добычи</label>
                    <input value="<?=$cost ?? ''?>" name="cost" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['cost'])): ?>is-invalid<?php endif; ?>" id="cost">
                    <?php if (!empty($errors['cost'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['cost'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="cost2">Стоимость</label>
                    <input value="<?=$cost2 ?? ''?>" name="cost2" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['cost2'])): ?>is-invalid<?php endif; ?>" id="cost2">
                    <?php if (!empty($errors['cost2'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['cost2'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="image">Изображение</label>
                    <input name="image" type="file" class="text-light bg-dark form-control <?php if (!empty($errors['image'])): ?>is-invalid<?php endif; ?>" id="image">
                    <?php if (!empty($errors['image'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['image'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="sound">Звук (Только MP3)</label>
                    <input name="sound" type="file" class="text-light bg-dark form-control <?php if (!empty($errors['sound'])): ?>is-invalid<?php endif; ?>" id="sound">
                    <?php if (!empty($errors['sound'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['sound'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-outline-success">Создать</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
                <a href="../ores.php" class="btn btn-outline-light">Отменить</a>
            </form>
        </div>

        <?php include '../footer.php'; ?>
    </body>
</html>