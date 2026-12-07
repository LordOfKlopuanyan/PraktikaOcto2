<?php

    session_start();

    if (!empty($_SESSION['logintries']))
    {
        if ($_SESSION['logintries'] >= 5) {
            header('Location: index.php');
            exit;
        }
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
        <title>Страница не найдена!</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>
        <div class="container mt-5">
            <h1>Страница не найдена!</h1>
            <div class="alert alert-secondary mt-4">
                Возможно эта страница была удалена или перенесена. Вернитесь на <a href="main.php">главную страницу</a>
            </div>
        </div>
        <?php include 'footer.php'; ?>
    </body>
</html>