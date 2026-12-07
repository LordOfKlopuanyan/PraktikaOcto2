<?php

    session_start();

    if ($_SESSION['administrator'] == 'f') {
        header('Location: main.php');
        exit;
    }

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_site_settings';

    $result = pg_query($connection, $query);

    $settings = pg_fetch_assoc($result);

    if (!empty($_POST)) {

        if (!empty($_POST['fr_value'])) {
            $free_value = $_POST['fr_value'];
        }
        else
        {
            $free_value = 0;
        }

        $query = 'UPDATE game_site_settings SET free_value = $1';

        $parametrs = [
            'free_value' => $free_value
        ];

        $result1 = pg_query_params($connection, $query, $parametrs);

        $settings['free_value'] = $free_value;
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Админ</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <a class="" href="main.php"><-</a>
            <h1 class="text-center">Добро пожаловать в настройки сайта</h1>

            <h3 class="mt-5">Настройки:</h3>
            <form method="post" action="site.php" enctype="multipart/form-data">
                <div class="input-group mt-3 mb-3" style="display: flex;
  justify-content: center;"> 
                    <div class="text-light bg-dark input-group-text">
                        <input value="1" <?php if ($settings['free_value'] == '1'): ?>checked<?php endif; ?> name="fr_value" type="checkbox" class="text-light bg-dark form-check-input mt-0">
                    </div>
                    <div class="text-light bg-dark input-group-text">
                        <label class="form-check-label" for="fr_value">Бесплатное пополнение</label>
                    </div>
                </div>

                <button class="btn btn-warning w-100" name="1" type="submit">Применить настройки</button>
            </form>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>