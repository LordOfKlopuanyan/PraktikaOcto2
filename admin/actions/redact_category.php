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

    $query = 'SELECT * FROM game_categories WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $category = pg_fetch_assoc($result);

    if ($category === false) {
        header('Location: ../../page404.php');
        exit;
    }

    $name = $category['category_name'];

    if (!empty($_POST))
    {
        $name = $_POST['name'];

        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Отсутствует название';
        }

        if (empty($errors))
        {  
            $parametrs = [
                'id' => $id,
                'category_name' => $name
            ];

            $set = 'category_name = $2';

            $result = pg_query_params($connection, 'UPDATE game_categories SET '. $set . ' WHERE id = $1', $parametrs);

            if ($result !== false && pg_affected_rows($result) == 1) {
                header('Location: ../categories.php');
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
            <h1 class="mb-5">Редактирование категории</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    Категория содержит ошибки
                </div>
            <?php endif; ?>

            <form method="post" action="redact_category.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="name">Название</label>
                    <input value="<?=$name ?? ''?>" name="name" type="text" class="form-control <?php if (!empty($errors['name'])): ?>is-invalid<?php endif; ?>" id="name">
                    <?php if (!empty($errors['name'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['name'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-outline-success">Сохранить</button>
                <a href="../categories.php" class="btn btn-outline-light">Отменить</a>

            </form>
        </div>
        <?php include '../footer.php'; ?>

    </body>
</html>