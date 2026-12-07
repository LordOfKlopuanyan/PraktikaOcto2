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

    $queryGetLocations = 'SELECT * FROM game_locations WHERE location_trade = $1 ORDER BY id';

    $parametrs = [
        'location_trade' => 't'
    ];

    $result = pg_query_params($connection, $queryGetLocations, $parametrs);

    $locations = pg_fetch_all($result);

    if (!empty($_POST)){
        $name = $_POST['name'];
        if (!empty($_POST['defence'])) {
            $defence = $_POST['defence'];
        } else {
            $defence = NULL;
        }
        if (!empty($_POST['attack'])) {
            $attack = $_POST['attack'];
        } else {
            $attack = NULL;
        }
        if (!empty($_POST['at_range'])) {
            $at_range = $_POST['at_range'];
        } else {
            $at_range = NULL;
        }
        $cost = $_POST['cost'];
        $on_location = $_POST['on_location'];

        if (!empty($_POST['weapon'])) {
            $weapon = 1;
        }
        else
        {
            $weapon = 0;
        }

        if (!empty($_POST['armor'])) {
            $armor = 1;
        }
        else
        {
            $armor = 0;
        }

        if ($on_location == "0") {
            $on_location = NULL;
        }

        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Отсутствует название';
        }
        if (empty($cost)) {
            $errors['cost'] = 'Отсутствует цена';
        }

        if (empty($errors)) {
            if ($weapon == 1) {
                $weapon = 't';
            }
            else
            {
                $weapon = 'f';
            }

            if ($armor == 1) {
                $armor = 't';
            }
            else
            {
                $armor = 'f';
            }

            $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

            $query = 'INSERT INTO game_equipment (on_location, name, attack, defence, at_range, weapon, armor, cost) VALUES ($1, $2, $3, $4, $5, $6, $7, $8)';

            $parametrs = [
                'on_location' => $on_location,
                'name' => $name,
                'attack' => $attack,
                'defence' => $defence,
                'at_range' => $at_range,
                'weapon' => $weapon,
                'armor' => $armor,
                'cost' => $cost
            ];

            $result = pg_query_params($connection, $query, $parametrs);

            if ($result !== false) {
                Header('Location: ../equip.php');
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
            <h3>Создание экипировки</h3>

            <form method="post" action="create_equip.php" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="name">Название</label>
                    <input value="<?=$name ?? ''?>" name="name" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['name'])): ?>is-invalid<?php endif; ?>" id="name">
                    <?php if (!empty($errors['name'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['name'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="on_location">Локация</label>
                    <select name="on_location" class="text-light bg-dark form-select" area-lable="Выберите локацию">
                        <option value="0">Нет</option>
                        <?php foreach ($locations as $location): ?>
                            <option value=<?= $location['id'] ?>><?= $location['location_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group mb-3"> 
                    <div class="text-light bg-dark input-group-text">
                        <input value="1"<?php if (!empty($_POST['weapon'])): ?>checked<?php endif; ?> name="weapon" type="checkbox" class="text-light bg-dark form-check-input mt-0" id="weapon">
                    </div>
                    <div class="text-light bg-dark input-group-text">
                        <label class="text-light bg-dark form-check-label" for="weapon">Оружие (НЕ указывать с броней)</label>
                    </div>
                </div>

                <div class="input-group mb-3"> 
                    <div class="text-light bg-dark input-group-text">
                        <input value="1"<?php if (!empty($_POST['armor'])): ?>checked<?php endif; ?> name="armor" type="checkbox" class="text-light bg-dark form-check-input mt-0" id="armor">
                    </div>
                    <div class="text-light bg-dark input-group-text">
                        <label class="text-light bg-dark form-check-label" for="armor">Броня (НЕ указывать с оружием)</label>
                    </div>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="attack">Мин. урон (НЕ указывать с броней)</label>
                    <input value="<?=$attack ?? ''?>" name="attack" type="number" class="text-light bg-dark form-control" min="0" id="attack">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="at_range">Макс. урон (НЕ указывать с броней)</label>
                    <input value="<?=$at_range ?? ''?>" name="at_range" type="number" class="text-light bg-dark form-control" min="0" id="at_range">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="defence">Защита в % (НЕ указывать с оружием)</label>
                    <input value="<?=$defence ?? ''?>" name="defence" type="number" class="text-light bg-dark form-control" min="0" max="99" id="defence">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="cost">Стоимость</label>
                    <input value="<?=$cost ?? ''?>" name="cost" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['cost'])): ?>is-invalid<?php endif; ?>" min="1" id="cost">
                    <?php if (!empty($errors['cost'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['cost'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-outline-success">Создать</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
                <a href="../equip.php" class="btn btn-outline-light">Отменить</a>
            </form>
        </div>

        <?php include '../footer.php'; ?>
    </body>
</html>