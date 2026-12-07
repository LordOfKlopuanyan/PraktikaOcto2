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
        header('Location: ../../page404.php');
        exit;
    }
    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_ores WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $ore = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_ores';

    $result = pg_query($connection, $query);

    $ores = pg_fetch_all($result);

    if ($ore === false) {
        header('Location: ../../page404.php');
        exit;
    }

    $name = $ore['name'];
    $workname = $ore['work_name'];
    $cost = $ore['endurance_cost'];
    $cost2 = $ore['coin_cost'];

    if (!empty($_POST))
    {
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
        if (empty($cost)) {
            $errors['cost'] = 'Отсутствует цена в выносливости';
        }
        if (empty($cost2)) {
            $errors['cost2'] = 'Отсутствует цена';
        }
        foreach ($ores as $ore1) {
            if ($ore1['work_name'] == $workname) {
                if ($ore1['work_name'] != $ore['work_name']) {
                    $errors['workname2'] = 'Повторяющееся рабочее название';
                }
            }
        }

        if (empty($errors))
        {
            if ($workname != $ore['work_name']) {
                $query = "ALTER TABLE game_inventory RENAME COLUMN ".$ore['work_name']." TO ".$workname."";
            }

            $result = pg_query($connection, $query); 

            if ($result !== false) {
                if (!empty($_FILES['sound']['name']) && !empty($_FILES['image']['name'])) {
                    $tmpFile = $_FILES['image']['tmp_name'];
                    $fileName = $_FILES['image']['name'];

                    move_uploaded_file($tmpFile, '../../siteores/'.$fileName);

                    $tmpFile1 = $_FILES['sound']['tmp_name'];
                    $fileName1 = $_FILES['sound']['name'];

                    move_uploaded_file($tmpFile1, '../../sitesounds/'.$fileName1);

                    $parametrs = [
                        'id' => $id,
                        'name' => $name,
                        'work_name' => $workname,
                        'endurance_cost' => $cost,
                        'image' => $fileName,
                        'sound' => $fileName1,
                        'coin_cost' => $cost2
                    ];

                    $set = 'name = $2, work_name = $3, endurance_cost = $4, image = $5, sound = $6, coin_cost = $7';

                    $result = pg_query_params($connection, 'UPDATE game_ores SET '. $set . ' WHERE id = $1', $parametrs);

                    if ($result !== false) {
                        Header('Location: ../ores.php');
                        exit;
                    }
                } else {
                    if (!empty($_FILES['sound']['name'])) {
                        $tmpFile1 = $_FILES['sound']['tmp_name'];
                        $fileName1 = $_FILES['sound']['name'];

                        move_uploaded_file($tmpFile1, '../../sitesounds/'.$fileName1);

                        $parametrs = [
                            'id' => $id,
                            'name' => $name,
                            'work_name' => $workname,
                            'endurance_cost' => $cost,
                            'sound' => $fileName1,
                            'coin_cost' => $cost2
                        ];

                        $set = 'name = $2, work_name = $3, endurance_cost = $4, sound = $5, coin_cost = $6';

                        $result = pg_query_params($connection, 'UPDATE game_ores SET '. $set . ' WHERE id = $1', $parametrs);

                        if ($result !== false) {
                            Header('Location: ../ores.php');
                            exit;
                        }
                    }
                    if (!empty($_FILES['image']['name'])) {
                        $tmpFile1 = $_FILES['image']['tmp_name'];
                        $fileName1 = $_FILES['image']['name'];

                        move_uploaded_file($tmpFile1, '../../siteores/'.$fileName1);

                        $parametrs = [
                            'id' => $id,
                            'name' => $name,
                            'work_name' => $workname,
                            'endurance_cost' => $cost,
                            'image' => $fileName1,
                            'coin_cost' => $cost2
                        ];

                        $set = 'name = $2, work_name = $3, endurance_cost = $4, image = $5, coin_cost = $6';

                        $result = pg_query_params($connection, 'UPDATE game_ores SET '. $set . ' WHERE id = $1', $parametrs);

                        if ($result !== false) {
                            Header('Location: ../ores.php');
                            exit;
                        }
                    }
                    if (empty($_FILES['image']['name']) && empty($_FILES['sound']['name'])) {
                        $parametrs = [
                            'id' => $id,
                            'name' => $name,
                            'work_name' => $workname,
                            'endurance_cost' => $cost,
                            'coin_cost' => $cost2
                        ];

                        $set = 'name = $2, work_name = $3, endurance_cost = $4, coin_cost = $5';

                        $result = pg_query_params($connection, 'UPDATE game_ores SET '. $set . ' WHERE id = $1', $parametrs);

                        if ($result !== false) {
                            Header('Location: ../ores.php');
                            exit;
                        }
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
        <title>Редактирование</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
    <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="mb-5">Редактирование товара</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    Продукт содержит ошибки
                </div>
            <?php endif; ?>

            <form method="post" action="redact_ore.php?id=<?= $id ?>" enctype="multipart/form-data">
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

                <button type="submit" class="btn btn-outline-success">Сохранить</button>
                <a href="../ores.php" class="btn btn-outline-light">Отменить</a>

            </form>
        </div>
        <?php include '../footer.php'; ?>

    </body>
</html>