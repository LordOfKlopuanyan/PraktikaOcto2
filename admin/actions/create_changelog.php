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

    if (!empty($_POST)){
        $update_info = $_POST['info'];
        $update_version = $_POST['version'];

        $errors = [];
        if (empty($update_info)) {
            $errors['update_info'] = 'Отсутствует информация';
        }
        if (empty($update_version)) {
            $errors['update_version'] = 'Отсутствует версия';
        }

        if (empty($errors)) {

            $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

            $query = 'INSERT INTO game_changelog (update_info, update_version) VALUES ($1, $2)';

            $parametrs = [
                'update_info' => $update_info,
                'update_version' => $update_version
            ];

            $result = pg_query_params($connection, $query, $parametrs);

            if ($result !== false) {
                Header('Location: ../changelog.php');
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
        <title>Создание</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h3>Создание ченджлога</h3>

            <form method="post" action="create_changelog.php" enctype="multipart/form-data">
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

                <button type="submit" class="btn btn-outline-success">Создать</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
                <a href="../changelog.php" class="btn btn-outline-light">Отменить</a>
            </form>
        </div>

        <?php include '../footer.php'; ?>
    </body>
</html>