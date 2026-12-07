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

    $query = 'SELECT * FROM game_users WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $users = pg_fetch_assoc($result);

    if ($users === false) {
        header('Location: ../../page404.php');
        exit;
    }

    if (!empty($_POST)) {
        if ($users['administrator'] == 'f') {
            $query = 'DELETE FROM game_inventory WHERE player = $1';
            $params = [
                'player' => $users['nick']
            ];
            $result = pg_query_params($connection, $query, $params);

            $query = 'DELETE FROM game_item_inventory WHERE player = $1';
            $params = [
                'player' => $users['nick']
            ];
            $result = pg_query_params($connection, $query, $params);

            $query = 'DELETE FROM game_users WHERE id = $1';
            $params = [
                'id' => $id
            ];
            $result = pg_query_params($connection, $query, $params);
            
            if ($result !== false && pg_affected_rows($result) == 1) {
                header('Location: ../users.php');
                exit;
            }            
        }
        else
        {
            if ($_SESSION['creator'] == 't') {
                $query = 'DELETE FROM game_inventory WHERE player = $1';
                $params = [
                    'player' => $users['nick']
                ];
                $result = pg_query_params($connection, $query, $params);

                $query = 'DELETE FROM game_item_inventory WHERE player = $1';
                $params = [
                    'player' => $users['nick']
                ];
                $result = pg_query_params($connection, $query, $params);

                $query = 'DELETE FROM game_users WHERE id = $1';
                $params = [
                    'id' => $id
                ];
                $result = pg_query_params($connection, $query, $params);
                
                if ($result !== false && pg_affected_rows($result) == 1) {
                    header('Location: ../users.php');
                    exit;
                }  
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
        <title>Удаление</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container mt-5">
            <h1>Удаление пользователя</h1>

            <p>
                Вы уверены, что хотите удалить пользователя "<?= $users['nick']?>"?
            </p>

            <?php if (!empty($_POST)): ?>
                <div class="alert alert-danger">
                    Что-то пошло не так. Удалить пользователя не удалось.
                </div>
            <?php endif; ?>

            <form method="post" class="form mb-4" action="delete_user.php?id=<?= $users['id'] ?>">
                <button type="submit" class="btn btn-danger" name="delete">Удалить</button>
                <a href="../users.php" class="btn btn-secondary">Отменить</a>
            </form>
        </div>

        <?php include '../footer.php'; ?>
    </body>
</html>