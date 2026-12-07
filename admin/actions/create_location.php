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


    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $queryGetLocations = 'SELECT * FROM game_locations';

    $result = pg_query($connection, $queryGetLocations);

    $locations = pg_fetch_all($result);

    $queryGetOres = 'SELECT * FROM game_ores';

    $result = pg_query($connection, $queryGetOres);

    $ores = pg_fetch_all($result);

    if (!empty($_POST)){
        $location_name = $_POST['location_name'];
        $location_ore = $_POST['location_ore'];
        $location_cost = $_POST['location_cost'];
        $location_endurance = $_POST['location_endurance'];
        
        if (!empty($_POST['trade'])) {
            $trade = 1;
        }
        else
        {
            $trade = 0;
        }

        if ($location_ore == "0") {
            $location_ore = NULL;
        }

        $errors = [];
        if (empty($location_name)) {
            $errors['location_name'] = 'Отсутствует название';
        }
        if (empty($location_cost)) {
            $errors['location_cost'] = 'Отсутствует цена';
        }
        if (empty($location_endurance)) {
            $errors['location_endurance'] = 'Отсутствует трата выносливости';
        }

        if (empty($errors)) {

            if ($trade == 1) {
                $trade = 't';
            }
            else
            {
                $trade = 'f';
            }

            $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

            $query = 'INSERT INTO game_locations (location_name, location_ore, location_cost, location_endurance, location_trade) VALUES ($1, $2, $3, $4, $5)';

            $parametrs = [
                'location_name' => $location_name,
                'location_ore' => $location_ore,
                'location_cost' => $location_cost,
                'location_endurance' => $location_endurance,
                'location_trade' => $trade
            ];

            $result = pg_query_params($connection, $query, $parametrs);

            if ($result !== false) {
                Header('Location: ../locations.php');
                exit;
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
        <title>Создание</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h3>Создание локации</h3>

            <form method="post" action="create_location.php" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="location_name">Название</label>
                    <input value="<?=$location_name ?? ''?>" name="location_name" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['location_name'])): ?>is-invalid<?php endif; ?>" id="location_name">
                    <?php if (!empty($errors['location_name'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['location_name'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="location_ore">Руда</label>
                    <select name="location_ore" class="text-light bg-dark form-select" area-lable="Выберите категорию">
                        <option value="0">Нет</option>
                        <?php foreach ($ores as $ore): ?>
                            <option value=<?= $ore['id'] ?>><?= $ore['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group mb-3"> 
                    <div class="text-light bg-dark input-group-text">
                        <input value="1"<?php if (!empty($_POST['trade'])): ?>checked<?php endif; ?> name="trade" type="checkbox" class="text-light bg-dark form-check-input mt-0" id="trade">
                    </div>
                    <div class="text-light bg-dark input-group-text">
                        <label class="text-light bg-dark form-check-label" for="trade">Торговая локация</label>
                    </div>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="location_cost">Цена (монеты)</label>
                    <input value="<?=$location_cost ?? ''?>" name="location_cost" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['location_cost'])): ?>is-invalid<?php endif; ?>" id="location_cost">
                    <?php if (!empty($errors['location_cost'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['location_cost'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="location_endurance">Цена (Выносливость)</label>
                    <input value="<?=$location_endurance ?? ''?>" name="location_endurance" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['location_endurance'])): ?>is-invalid<?php endif; ?>" id="location_endurance">
                    <?php if (!empty($errors['location_endurance'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['location_endurance'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-outline-success">Создать</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
                <a href="../locations.php" class="btn btn-outline-light">Отменить</a>
            </form>
        </div>

        <?php include '../footer.php'; ?>
    </body>
</html>