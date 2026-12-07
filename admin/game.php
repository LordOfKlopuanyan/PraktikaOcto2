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

    $query = 'SELECT * FROM game_inventory LEFT JOIN game_users ON game_inventory.player = game_users.nick ORDER BY player ASC';

    $result = pg_query($connection, $query);

    $users = pg_fetch_all($result);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
        <title>Игра</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <a class="" href="main.php"><-</a>
            <h1 class="mb-3">Список пользователей</h1>

            <table class="table">
                <tr>
                    <th class="bg-transparent text-light">Имя пользователя</th>
                    <th class="bg-transparent text-light">Здоровье</th>
                    <th class="bg-transparent text-light">Выносливость</th>
                    <th class="bg-transparent text-light">Монеты</th>
                    <th class="bg-transparent text-light">Управление</th>
                </tr>

                <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="bg-transparent text-light"><?= $user['player']; ?></td>
                        <td class="bg-transparent text-light"><?= $user['health']; ?></td>
                        <td class="bg-transparent text-light"><?= $user['endurance']; ?></td>
                        <td class="bg-transparent text-light"><?= $user['coins']; ?></td>
                        <td class="bg-transparent text-light">
                            <?php if($user['administrator'] == 'f'): ?>
                                <a href="actions/redact_inventory.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                            <?php else: ?>
                                <?php if($_SESSION['creator'] == 't' || $_SESSION['nick'] == $user['player']): ?>
                                    <a href="actions/redact_inventory.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                                <?php else: ?>
                                    Управление недоступно
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>