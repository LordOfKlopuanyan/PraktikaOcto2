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

    $query = 'SELECT * FROM game_users ORDER BY nick ASC';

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
        <title>Пользователи</title>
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
                    <th class="bg-transparent text-light">Логин</th>
                    <th class="bg-transparent text-light">Пароль</th>
                    <th class="bg-transparent text-light">Админ</th>
                    <th class="bg-transparent text-light">Баланс</th>
                    <th class="bg-transparent text-light">Управление</th>
                </tr>

                <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="bg-transparent text-light"><?= $user['nick']; ?></td>
                        <td class="bg-transparent text-light">
                            <?php if($user['administrator'] == 'f'): ?>
                                <details><?= $user['password']; ?></details>
                            <?php else: ?>        
                                <?php if($_SESSION['creator'] == 't'): ?>
                                    <details><?= $user['password']; ?></details>
                                <?php else: ?>
                                    Данные недоступны
                                <?php endif; ?> 
                            <?php endif; ?>
                        </td>
                        <td class="bg-transparent text-light"><?= $user['administrator']; ?></td>
                        <td class="bg-transparent text-light"><?= $user['balance']; ?></td>
                        <td class="bg-transparent text-light">
                            <?php if($_SESSION['nick'] !== $user['nick']): ?>
                                <?php if($_SESSION['creator'] == 't'): ?>
                                    <?php if($user['administrator'] == 'f'): ?>
                                        <a href="actions/upgrade_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-primary">Повысить</a>
                                    <?php else: ?>
                                        <a href="actions/downgrade_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-secondary">Понизить</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if($user['administrator'] == 'f'): ?>
                                    <?php if($user['banned'] == 'f'): ?>
                                        <a href="actions/ban_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-danger">Заблокировать</a>
                                    <?php else: ?>
                                        <a href="actions/unban_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-success">Разблокировать</a>
                                    <?php endif; ?>
                                    <a href="actions/redact_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                                    <a href="actions/delete_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-danger">Удалить</a>
                                <?php else: ?>
                                    <?php if($_SESSION['creator'] == 't'): ?>
                                        <?php if($user['banned'] == 'f'): ?>
                                            <a href="actions/ban_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-danger">Заблокировать</a>
                                        <?php else: ?>
                                            <a href="actions/unban_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-success">Разблокировать</a>
                                        <?php endif; ?>
                                        <a href="actions/redact_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-warning">Изменить</a>
                                        <a href="actions/delete_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-danger">Удалить</a>
                                    <?php else: ?>
                                        Управление недоступно
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php else: ?>
                                Это вы
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>