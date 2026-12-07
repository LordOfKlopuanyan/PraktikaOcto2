<?php

    session_start();

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_users WHERE nick = $1';

    $params = [
        'nick' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $userBan = pg_fetch_assoc($result);

    if ($userBan['banned'] == 't') {
        header('Location: game.php');
        exit;
    }

    $query = 'SELECT * FROM game_inventory WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $stats = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_item_inventory WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $statsI = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_ores';

    $result = pg_query($connection, $query);

    $ores = pg_fetch_all($result);

    $query = 'SELECT * FROM game_equipment WHERE on_location = $1 ORDER BY cost';

    $params = [
        'on_location' => $stats['on_location']
    ];

    $result = pg_query_params($connection, $query, $params);

    $equips = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Магазин</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Магазин</h1>
            <p class="text-center">Баланс: <b><?= $stats['coins'] ?></b></p>

            <a class="btn btn-light rounded border" href="game.php" style="position: absolute; left:80px; top:110px;"><img width="50px" src="siteimgs/back-button.png"></a>
            
            <div class="mb-3">
                <h3 class="mt-5">Купить:</h3>

                <table class="table m-3">
                    <tr>
                        <th class="bg-transparent text-light">Название</th>
                        <th class="bg-transparent text-light">Стоимость</th>
                        <th class="bg-transparent text-light">Хар-ки</th>
                        <th class="bg-transparent text-light">Управление</th>
                    </tr>
                    <?php if(!empty($equips)): ?>
                        <?php foreach ($equips as $equip): ?>
                            <tr>
                                <td class="bg-transparent text-light"><?= $equip['name'] ?></td>
                                <td class="bg-transparent text-light"><?= $equip['cost'] ?></td>
                                <td class="bg-transparent text-light">
                                    <?php if($equip['weapon'] == 't'): ?>
                                        Урон <?= $equip['attack'] ?>-<?= $equip['at_range'] ?>
                                    <?php endif; ?>
                                    <?php if($equip['armor'] == 't'): ?>
                                        Защита <?= $equip['defence'] ?>%
                                    <?php endif; ?>
                                </td>
                                <td class="bg-transparent text-light">
                                    <?php if($equip['id'] != $statsI['armor_id'] && $equip['id'] != $statsI['weapon_id']): ?>
                                        <?php if($stats['coins'] >= $equip['cost']): ?>
                                            <a href="buy_equip.php?id=<?= $equip['id']; ?>" class="btn btn-sm btn-warning">Купить/Заменить</a>
                                        <?php else: ?>
                                            <a href="#" class="btn btn-sm btn-danger">Недостаточно средств</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="#" class="btn btn-sm btn-success">Экипировано</a>
                                    <?php endif; ?>
                                </td>                
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>

            <div class="mb-3">
                <h3 class="mt-5">Продать добычу:</h3>

                <table class="table m-3">
                    <tr>
                        <th class="bg-transparent text-light">Название</th>
                        <th class="bg-transparent text-light">Кол-во</th>
                        <th class="bg-transparent text-light">Управление</th>
                    </tr>
                    <?php foreach ($ores as $ore): ?>
                        <?php if($stats[$ore['work_name']] > 0): ?>
                            <tr>
                                <td class="bg-transparent text-light"><?= $ore['name'] ?></td>
                                <td class="bg-transparent text-light"><?= $stats[$ore['work_name']] ?></td>
                                <td class="bg-transparent text-light">
                                    <a href="sell_ore.php?name=<?= $ore['work_name']; ?>" class="btn btn-sm btn-warning">Продать</a>
                                </td>                
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </table>
            </div>

            
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>