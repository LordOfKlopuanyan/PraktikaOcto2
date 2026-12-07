<?php

    session_start();

    if (!empty($_SESSION['logintries']))
    {
        if ($_SESSION['logintries'] >= 5) {
            header('Location: robot.php');
            exit;
        }
    }

    if (!empty($_SESSION['nick']))
    {
        header('Location: main.php');
        exit;
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Главная</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
        <style>
            .card:hover{
                transform: scale(1.05);
                box-shadow: 0 10px 20px rgba(0,0,0,.12), 0 4px 8px rgba(0,0,0,.06);
                transition: 0.3s;
            }
        </style>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header_index.php'; ?>

        <div class="container">
            <h3 class="mb-3">MTG - играйте с нами</h3>

            <p class="mb-5"><a class="font-weight-bold" href="login.php">Опробуйте</a> новую пошаговую игру в жанре текстового ММО прямо на сайте</p>
        
            <div class="row" style="display:flex; justify-content:center;">
                <div class="col-3 card bg-dark m-3">
                    <img src="siteimgs/mining.png" class="img-fluid rounded mt-3" style="margin-left: auto;
                margin-right: auto;
                max-width:150px; 
                max-height:150px;">
                    <div class="card-body text-light">
                        <h4 class="text-center card-title">Добывайте</h4>
                    </div>
                </div>

                <div class="col-3 card bg-dark m-3">
                    <img src="siteimgs/sword.png" class="img-fluid rounded mt-3" style="margin-left: auto;
                margin-right: auto;
                max-width:140px; 
                max-height:150px;">
                    <div class="card-body text-light">
                        <h4 class="text-center card-title">Сражайтесь</h4>
                    </div>
                </div>
               
                <div class="col-3 card bg-dark m-3">
                    <img src="siteimgs/map.png" class="img-fluid rounded mt-3" style="margin-left: auto;
                margin-right: auto;
                max-width:150px; 
                max-height:150px;">
                    <div class="card-body text-light">
                        <h4 class="text-center card-title">Исследуйте</h4>
                    </div>
                </div>
            </div>

            <p class="mt-5">Вы можете опробовать эту игру прямо сейчас, на данный момент она в ранней версии, поэтому мы будем рады любому вашему отклику. Наше текстовое ММО готово принять каждого и подарить интересные ощущения при игре. Проверьте прямо сейчас!</p>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>