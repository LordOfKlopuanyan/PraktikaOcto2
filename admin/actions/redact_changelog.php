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

    $query = 'SELECT * FROM game_changelog WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $changelog = pg_fetch_assoc($result);

    if ($changelog === false) {
        header('Location: ../../page404.php');
        exit;
    }

    $update_info = $changelog['update_info'];
    $update_version = $changelog['update_version'];

    if (!empty($_POST))
    {
        $update_info = $_POST['info'];
        $update_version = $_POST['version'];

        $errors = [];
        if (empty($update_info)) {
            $errors['update_info'] = 'Отсутствует информация';
        }
        if (empty($update_version)) {
            $errors['update_version'] = 'Отсутствует версия';
        }

        if (empty($errors))
        {  
            $parametrs = [
                'id' => $id,
                'update_info' => $update_info,
                'update_version' => $update_version
            ];

            $set = 'update_info = $2, update_version = $3';

            $result = pg_query_params($connection, 'UPDATE game_changelog SET '. $set . ' WHERE id = $1', $parametrs);

            if ($result !== false && pg_affected_rows($result) == 1) {
                header('Location: ../changelog.php');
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
            <h1 class="mb-5">Редактирование ченджлога</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    Ченджлог содержит ошибки
                </div>
            <?php endif; ?>

            <form method="post" action="redact_changelog.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="info">Информация</label>
                    <textarea name="info" class="text-light bg-dark form-control <?php if (!empty($errors['update_info'])): ?>is-invalid<?php endif; ?>" id="info"><?=$update_info ?? ''?></textarea>
                    <?php if (!empty($errors['update_info'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['update_info'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="version">Версия</label>
                    <input value="<?=$update_version ?? ''?>" name="version" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['update_version'])): ?>is-invalid<?php endif; ?>" id="version">
                    <?php if (!empty($errors['update_version'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['update_version'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-outline-success">Сохранить</button>
                <a href="../changelog.php" class="btn btn-outline-light">Отменить</a>

            </form>
        </div>
        <?php include '../footer.php'; ?>

    </body>
</html>