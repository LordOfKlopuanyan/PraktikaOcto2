<?php 

    session_start();

    if ($_SESSION['administrator'] == 'f') {
        header('Location: ../main.php');
        exit;
    }

    if (empty($_SESSION['nick'])) {
        header('Location: ../index.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_ores ORDER BY id';

    $result = pg_query($connection, $query);

    $ores = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
        <title>Руды</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <a class="" href="main.php"><-</a>
            <h1 class="mb-3">Список руд</h1>

            <a href="actions/create_ore.php" class="btn btn-primary">Создать руду</a>

            <table class="table">
                <tr>
                    <th class="bg-transparent text-light">Название</th>
                    <th class="bg-transparent text-light">Усталость от добычи</th>
                    <th class="bg-transparent text-light">Стоимость</th>
                    <th class="bg-transparent text-light">Управление</th>
                </tr>

                <?php if (!empty($ores)): ?>
                    <?php foreach ($ores as $ore): ?>
                        <tr>
                            <td class="bg-transparent text-light"><?= $ore['name']; ?></td>
                            <td class="bg-transparent text-light"><?= $ore['endurance_cost']; ?></td>
                            <td class="bg-transparent text-light"><?= $ore['coin_cost']; ?></td>
                            <td class="bg-transparent text-light">
                                <a href="actions/redact_ore.php?id=<?= $ore['id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                                <a href="actions/delete_ore.php?id=<?= $ore['id']; ?>" class="btn btn-sm btn-danger">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>