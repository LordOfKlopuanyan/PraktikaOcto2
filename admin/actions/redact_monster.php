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

    $query = 'SELECT * FROM game_monsters WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $monster = pg_fetch_assoc($result);

    if ($monster === false) {
        header('Location: ../../page404.php');
        exit;
    }

    $queryGetLocations = 'SELECT * FROM game_locations';
    $result = pg_query($connection, $queryGetLocations);
    $locations = pg_fetch_all($result);

    $queryGetEffects = 'SELECT * FROM game_effects';
    $result = pg_query($connection, $queryGetEffects);
    $effects = pg_fetch_all($result);

    $name = $monster['name'];
    $on_location = $monster['on_location'];
    $effect = $monster['mon_effect_id'];
    $danger_level = $monster['danger_level'];
    $hp = $monster['hp'];
    $damage = $monster['damage'];
    $damageR = $monster['range_damage'];
    $reward = $monster['reward'];
    $rewardR = $monster['range_reward'];

    if ($effect == "0") {
        $effect = NULL;
    }

    if ($on_location == "0") {
        $on_location = NULL;
    }

    if ($monster['boss_monster'] == 't') {
        $bossmonster = 1;
    }
    else
    {
        $bossmonster = 0;
    }

    if (!empty($_POST))
    {
        $name = $_POST['name'];
        $on_location = $_POST['on_location'];
        $danger_level = $_POST['danger_level'];
        $hp = $_POST['hp'];
        $damage = $_POST['damage'];
        $effect = $_POST['effect'];
        $damageR = $_POST['damageR'];
        $reward = $_POST['reward'];
        $rewardR = $_POST['rewardR'];

        if ($on_location == "0") {
            $on_location = NULL;
        }

        if ($effect == "0") {
            $effect = NULL;
        }

        if (!empty($_POST['bossmonster'])) {
            $bossmonster = 1;
        }
        else
        {
            $bossmonster = 0;
        }

        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Отсутствует название';
        }
        if (empty($danger_level)) {
            $errors['danger_level'] = 'Отсутствует опасность';
        }
        if (empty($hp)) {
            $errors['hp'] = 'Отсутствует здоровье';
        }
        if (empty($damage)) {
            $errors['damage'] = 'Отсутствует урон';
        }
        if (empty($reward)) {
            $errors['reward'] = 'Отсутствует награда';
        }

        if (empty($errors))
        {  
            if ($bossmonster == 1) {
                $bossmonster = 't';
            }
            else
            {
                $bossmonster = 'f';
            }

            $parametrs = [
                'id' => $id,
                'on_location' => $on_location,
                'name' => $name,
                'danger_level' => $danger_level,
                'hp' => $hp,
                'damage' => $damage,
                'reward' => $reward,
                'range_damage' => $damageR,
                'range_reward' => $rewardR,
                'boss_monster' => $bossmonster,
                'mon_effect_id' => $effect
            ];

            $set = 'on_location = $2, name = $3, danger_level = $4, hp = $5, damage = $6, reward = $7, range_damage = $8, range_reward = $9, boss_monster = $10, mon_effect_id = $11';

            $result = pg_query_params($connection, 'UPDATE game_monsters SET '. $set . ' WHERE id = $1', $parametrs);
            

            if ($result !== false && pg_affected_rows($result) == 1) {
                header('Location: ../monsters.php');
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
        <title>Редактирование</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
    <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="mb-5">Редактирование монстра</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    Монстр содержит ошибки
                </div>
            <?php endif; ?>

            <form method="post" action="redact_monster.php?id=<?= $id ?>" enctype="multipart/form-data">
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
                            <?php if ($location['id'] == $monster['on_location']): ?>
                                <option selected checked value=<?= $location['id'] ?>><?= $location['location_name'] ?></option>
                            <?php else: ?>
                                <option value=<?= $location['id'] ?>><?= $location['location_name'] ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="danger_level">Уровень опасности</label>
                    <input value="<?=$danger_level ?? ''?>" name="danger_level" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['danger_level'])): ?>is-invalid<?php endif; ?>" min="0" id="danger_level">
                    <?php if (!empty($errors['danger_level'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['danger_level'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="input-group mb-3"> 
                    <div class="text-light bg-dark input-group-text">
                        <input value="1"<?php if ($bossmonster == 1): ?>checked<?php endif; ?> name="bossmonster" type="checkbox" class="text-light bg-dark form-check-input mt-0" id="bossmonster">
                    </div>
                    <div class="text-light bg-dark input-group-text">
                        <label class="text-light bg-dark form-check-label" for="bossmonster">Монстр-босс</label>
                    </div>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="hp">Здоровье</label>
                    <input value="<?=$hp ?? ''?>" name="hp" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['hp'])): ?>is-invalid<?php endif; ?>" min="1" id="hp">
                    <?php if (!empty($errors['hp'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['hp'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="damage">Урон</label>
                    <input value="<?=$damage ?? ''?>" name="damage" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['damage'])): ?>is-invalid<?php endif; ?>" min="1" id="damage">
                    <?php if (!empty($errors['damage'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['damage'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="effect">Эффект</label>
                    <select name="effect" class="text-light bg-dark form-select" area-lable="Выберите эффект">
                        <option value="0">Нет</option>
                        <?php foreach ($effects as $effect): ?>
                            <?php if ($effect['id'] == $monster['mon_effect_id']): ?>
                                <option selected checked value=<?= $effect['id'] ?>><?= $effect['effect_name'] ?></option>
                            <?php else: ?>
                                <option value=<?= $effect['id'] ?>><?= $effect['effect_name'] ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="damageR">Возможный разброс урона (+разброс к основному урону)</label>
                    <input value="<?=$damageR ?? ''?>" name="damageR" type="number" class="text-light bg-dark form-control" min="0" id="damageR">
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="reward">Награда (монеты)</label>
                    <input value="<?=$reward ?? ''?>" name="reward" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['reward'])): ?>is-invalid<?php endif; ?>" min="1" id="reward">
                    <?php if (!empty($errors['reward'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['reward'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="rewardR">Возможный разброс награды (+разброс к основной награде)</label>
                    <input value="<?=$rewardR ?? ''?>" name="rewardR" type="number" class="text-light bg-dark form-control" min="0" id="rewardR">
                </div>

                <button type="submit" class="btn btn-outline-success">Сохранить</button>
                <a href="../monsters.php" class="btn btn-outline-light">Отменить</a>

            </form>
        </div>
        <?php include '../footer.php'; ?>

    </body>
</html>