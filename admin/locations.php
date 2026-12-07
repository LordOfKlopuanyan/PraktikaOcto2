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

    $query = 'SELECT game_locations.id AS loc_id, * FROM game_locations LEFT JOIN game_ores ON game_locations.location_ore = game_ores.id ORDER BY loc_id';

    $result = pg_query($connection, $query);

    $locations = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
        <title>Локации</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <a class="" href="main.php"><-</a>
            <h1 class="mb-3">Список локаций</h1>

            <a href="actions/create_location.php" class="btn btn-primary">Создать локацию</a>

            <table class="table">
                <tr>
                    <th class="bg-transparent text-light">Название</th>
                    <th class="bg-transparent text-light">Руда</th>
                    <th class="bg-transparent text-light">Торговая</th>
                    <th class="bg-transparent text-light">Стоимость (монеты)</th>
                    <th class="bg-transparent text-light">Стоимость (выносливость)</th>
                    <th class="bg-transparent text-light">Управление</th>
                </tr>

                <?php if (!empty($locations)): ?>
                    <?php foreach ($locations as $location): ?>
                        <tr>
                            <td class="bg-transparent text-light"><?= $location['location_name']; ?></td>
                            <td class="bg-transparent text-light"><?= $location['name']; ?></td>
                            <td class="bg-transparent text-light"><?= $location['location_trade']; ?></td>
                            <td class="bg-transparent text-light"><?= $location['location_cost']; ?></td>
                            <td class="bg-transparent text-light"><?= $location['location_endurance']; ?></td>
                            <td class="bg-transparent text-light">
                                <a href="actions/redact_location.php?id=<?= $location['loc_id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                                <a href="actions/delete_location.php?id=<?= $location['loc_id']; ?>" class="btn btn-sm btn-danger">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>