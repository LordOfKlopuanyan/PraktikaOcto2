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

    $query = 'SELECT game_equipment.id AS eq_id, * FROM game_equipment LEFT JOIN game_locations ON game_equipment.on_location = game_locations.id ORDER BY on_location, cost, name';

    $result = pg_query($connection, $query);

    $equips = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
        <title>Экипировка</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <a class="" href="main.php"><-</a>
            <h1 class="mb-3">Список экипировки</h1>

            <a href="actions/create_equip.php" class="btn btn-primary">Создать экипировку</a>

            <table class="table">
                <tr>
                    <th class="bg-transparent text-light">Название</th>
                    <th class="bg-transparent text-light">Хар-ки</th>
                    <th class="bg-transparent text-light">Цена</th>
                    <th class="bg-transparent text-light">Нахождение</th>
                    <th class="bg-transparent text-light">Управление</th>
                </tr>

                <?php if (!empty($equips)): ?>
                    <?php foreach ($equips as $equip): ?>
                        <tr>
                            <td class="bg-transparent text-light"><?= $equip['name']; ?></td>
                            <td class="bg-transparent text-light">
                                <?php if($equip['weapon'] == 't'): ?>
                                    Урон <?= $equip['attack'] ?>-<?= $equip['at_range'] ?>
                                <?php endif; ?>
                                <?php if($equip['armor'] == 't'): ?>
                                    Защита <?= $equip['defence'] ?>%
                                <?php endif; ?>
                            </td>
                            <td class="bg-transparent text-light"><?= $equip['cost']; ?></td>
                            <td class="bg-transparent text-light"><?= $equip['location_name']; ?></td>
                            <td class="bg-transparent text-light">
                                <a href="actions/redact_equip.php?id=<?= $equip['eq_id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                                <a href="actions/delete_equip.php?id=<?= $equip['eq_id']; ?>" class="btn btn-sm btn-danger">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>