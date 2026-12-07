<?php


    session_start();

    if (empty($_SESSION['logintries']))
    {
        header('Location: login.php');
        exit;
    } else {
        if ($_SESSION['logintries'] < 5) {
            header('Location: login.php');
            exit;
        }
    }

    if (!empty($_SESSION['nick']))
    {
        header('Location: main.php');
        exit;
    }

    if (!empty($_POST)){

        $notrobot = $_POST['notrobot'];

        if (!empty($notrobot)){
            $_SESSION['logintries'] = 0;
            header('Location: login.php');
            exit;
        }
        
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Я не робот</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <div class="container text-center mt-3">
            <h3 class="m-3">Было совершено слишком много попыток входа</h3>

            <form class="m-3" method="post" action="robot.php" enctype="multipart/form-data">
                <div class="input-group mt-3" style="display: flex;
  justify-content: center;"> 
                    <div class="input-group-text">
                        <input name="notrobot" type="checkbox" class="text-light bg-dark form-check-input mt-0">
                    </div>
                    <div class="input-group-text">
                        <label class="form-check-label" for="notrobot">Подтвердите, что вы не робот</label>
                    </div>
                </div>
                <br>
                <button type="submit" class="btn btn-outline-warning">Я не робот</button>
            </form>
        </div>
    </body>
</html>