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

    $query = 'SELECT * FROM game_fights ORDER BY id DESC';

    $result = pg_query($connection, $query);

    $fights = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
        <title>Битвы</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <a class="" href="main.php"><-</a>
            <h1 class="mb-3">Список битв</h1>

            <table class="table">
                <tr>
                    <th class="bg-transparent text-light">Игрок</th>
                    <th class="bg-transparent text-light">Противник</th>
                    <th class="bg-transparent text-light">Против игрока</th>
                    <th class="bg-transparent text-light">ХП Врага</th>
                    <th class="bg-transparent text-light">Управление</th>
                </tr>

                <?php if (!empty($fights)): ?>
                    <?php foreach ($fights as $fight): ?>
                        <tr>
                            <td class="bg-transparent text-light"><?= $fight['player']; ?></td>
                            <td class="bg-transparent text-light"><?= $fight['enemy']; ?></td>
                            <td class="bg-transparent text-light"><?= $fight['vsplayer']; ?></td>
                            <td class="bg-transparent text-light"><?= $fight['enemy_hp']; ?></td>
                            <td class="bg-transparent text-light">
                                <a href="actions/delete_fight.php?id=<?= $fight['id']; ?>" class="btn btn-sm btn-danger">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>