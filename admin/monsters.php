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

    $query = 'SELECT game_monsters.id AS mon_id, * FROM game_monsters LEFT JOIN game_locations ON game_monsters.on_location = game_locations.id ORDER BY  on_location, danger_level, name';

    $result = pg_query($connection, $query);

    $monsters = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
        <title>Монстры</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <a class="" href="main.php"><-</a>
            <h1 class="mb-3">Список монстров</h1>

            <a href="actions/create_monster.php" class="btn btn-primary">Создать монстра</a>

            <table class="table">
                <tr>
                    <th class="bg-transparent text-light">Название</th>
                    <th class="bg-transparent text-light">Ур. опасности</th>
                    <th class="bg-transparent text-light">Здоровье</th>
                    <th class="bg-transparent text-light">Урон</th>
                    <th class="bg-transparent text-light">Награда</th>
                    <th class="bg-transparent text-light">Нахождение</th>
                    <th class="bg-transparent text-light">Управление</th>
                </tr>

                <?php if (!empty($monsters)): ?>
                    <?php foreach ($monsters as $monster): ?>
                        <tr>
                            <?php if ($monster['boss_monster'] == 'f'): ?>
                                <td class="bg-transparent text-light"><?= $monster['name']; ?></td>
                            <?php else: ?>
                                <td style="color:red;" class="bg-transparent"><?= $monster['name']; ?></td>
                            <?php endif; ?>
                            <td class="bg-transparent text-light"><?= $monster['danger_level']; ?></td>
                            <td style="color:lightgreen;" class="bg-transparent"><?= $monster['hp']; ?></td>
                            <td class="bg-transparent text-danger"><?= $monster['damage']; ?>-<?= $monster['damage'] + $monster['range_damage']; ?></td>
                            <td class="bg-transparent text-warning"><?= $monster['reward']; ?>-<?= $monster['reward'] + $monster['range_reward']; ?></td>
                            <td class="bg-transparent text-light"><?= $monster['location_name']; ?></td>
                            <td class="bg-transparent text-light">
                                <a href="actions/redact_monster.php?id=<?= $monster['mon_id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                                <a href="actions/delete_monster.php?id=<?= $monster['mon_id']; ?>" class="btn btn-sm btn-danger">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>