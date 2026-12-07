<?php

    session_start();

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_users WHERE nick = $1';

    $params = [
        'nick' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $userBan = pg_fetch_assoc($result);

    if ($userBan['banned'] == 't') {
        header('Location: game.php');
        exit;
    }

    $query = 'SELECT * FROM game_fights WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $fight = pg_fetch_assoc($result);

    if ($fight == false) {
        header('Location: game.php');
        exit;
    }

    $query = 'SELECT * FROM game_inventory WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $stats = pg_fetch_assoc($result);


    $query = 'SELECT * FROM game_item_inventory LEFT JOIN game_equipment ON game_item_inventory.weapon_id = game_equipment.id WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $weapon = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_item_inventory LEFT JOIN game_equipment ON game_item_inventory.armor_id = game_equipment.id WHERE player = $1';

    $params = [
        'player' => $_SESSION['nick']
    ];

    $result = pg_query_params($connection, $query, $params);

    $armor = pg_fetch_assoc($result);

    $weaponEn = NULL;
    $armorEn = NULL;

    if ($fight['vsplayer'] == 't') {

        $query = 'SELECT * FROM game_inventory WHERE player = $1';

        $params = [
            'player' => $fight['enemy']
        ];

        $result = pg_query_params($connection, $query, $params);

        $enemystats = pg_fetch_assoc($result);

        $query = 'SELECT * FROM game_item_inventory LEFT JOIN game_equipment ON game_item_inventory.weapon_id = game_equipment.id WHERE player = $1';

        $params = [
            'player' => $_SESSION['nick']
        ];

        $result = pg_query_params($connection, $query, $params);

        $weaponEn = pg_fetch_assoc($result);

        $query = 'SELECT * FROM game_item_inventory LEFT JOIN game_equipment ON game_item_inventory.armor_id = game_equipment.id WHERE player = $1';

        $params = [
            'player' => $_SESSION['nick']
        ];

        $result = pg_query_params($connection, $query, $params);

        $armorEn = pg_fetch_assoc($result);

    } else {
        $query = 'SELECT * FROM game_monsters WHERE id = $1';

        $params = [
            'id' => $fight['enemy_id']
        ];

        $result = pg_query_params($connection, $query, $params);

        $enemystats = pg_fetch_assoc($result);

        if ($enemystats['mon_effect_id'] != NULL) {
            $query = 'SELECT * FROM game_effects WHERE id = $1';

            $params = [
                'id' => $enemystats['mon_effect_id']
            ];

            $result = pg_query_params($connection, $query, $params);

            $effect = pg_fetch_assoc($result);
        }
        
    }

    $log = [];

    if (!empty($_SESSION['dmgdealt'])) {
        $log['dmgdealt'] = $_SESSION['dmgdealt'];
    } else {
        $log['dmgdealt'] = 0;
    }

    $effectcount = $fight['effect_count'];
    $adddamage = 0;
    if ($weapon != NULL) {
        $pldamage = rand($weapon['attack'], $weapon['at_range']);
    } else {
        $pldamage = 0;
    }
    if ($armor != NULL) {
        $pldef = $armor['defence'];
    } else {
        $pldef = 0;
    }
    if ($weaponEn != NULL) {
        $endamage = rand($weaponEn['attack'], $weaponEn['at_range']);
    } else {
        $endamage = 0;
    }
    if ($armorEn != NULL) {
        $endef = $armorEn['defence'];
    } else {
        $endef = 0;
    }
    $losedamage = 0;

    if (!empty($_POST)) {
        $yourwork = [];
        $effectcount = $fight['effect_count'];
        if ($effectcount != 0) {
            if ($enemystats['mon_effect_id'] == 1) {
                $Php = $stats['health'] - $fight['effect_count'];

                if ($Php < 0) {
                    $Php = 0;
                }

                $query = 'UPDATE game_inventory SET health = $2 WHERE player = $1';

                $params = [
                    'player' => $_SESSION['nick'],
                    'health' => $Php
                ];

                $result = pg_query_params($connection, $query, $params);

                $atck = pg_fetch_assoc($result);
                
                $effectcount = $fight['effect_count'] - 1;

                if ($effectcount == 0) {
                    $efid = NULL;
                } else {
                    $efid = $enemystats['mon_effect_id'];
                }

                $query = 'UPDATE game_fights SET effect_count = $2, effect_id = $3 WHERE player = $1';

                $params = [
                    'player' => $_SESSION['nick'],
                    'effect_count' => $effectcount,
                    'effect_id' => $efid
                ];

                $result = pg_query_params($connection, $query, $params);

                $atck = pg_fetch_assoc($result);

                $stats['health'] = $Php;
            }
            if ($enemystats['mon_effect_id'] == 3) {
                $Php = $stats['health'] - $fight['effect_count'];

                if ($Php < 0) {
                    $Php = 0;
                }

                $query = 'UPDATE game_inventory SET health = $2 WHERE player = $1';

                $params = [
                    'player' => $_SESSION['nick'],
                    'health' => $Php
                ];

                $result = pg_query_params($connection, $query, $params);

                $atck = pg_fetch_assoc($result);
                if ($effectcount > 1) {
                    $effectcount = round($fight['effect_count'] / 2);
                } else {
                    $effectcount = $effectcount - 1;
                }

                if ($effectcount == 0) {
                    $efid = NULL;
                } else {
                    $efid = $enemystats['mon_effect_id'];
                }

                $query = 'UPDATE game_fights SET effect_count = $2, effect_id = $3 WHERE player = $1';

                $params = [
                    'player' => $_SESSION['nick'],
                    'effect_count' => $effectcount,
                    'effect_id' => $efid
                ];

                $result = pg_query_params($connection, $query, $params);

                $atck = pg_fetch_assoc($result);

                $stats['health'] = $Php;
            }
            if ($enemystats['mon_effect_id'] == 4) {
                $adddamage = $fight['effect_count'];
            }
            if ($enemystats['mon_effect_id'] == 5) {
                $adddamage = $fight['effect_count'];
                
                $effectcount = $fight['effect_count'] - 1;

                if ($effectcount == 0) {
                    $efid = NULL;
                } else {
                    $efid = $enemystats['mon_effect_id'];
                }

                $query = 'UPDATE game_fights SET effect_count = $2, effect_id = $3 WHERE player = $1';

                $params = [
                    'player' => $_SESSION['nick'],
                    'effect_count' => $effectcount,
                    'effect_id' => $efid
                ];

                $result = pg_query_params($connection, $query, $params);

                $atck = pg_fetch_assoc($result);
            }
            if ($enemystats['mon_effect_id'] == 6) {
                $losedamage = $fight['effect_count'];
                
                $effectcount = $fight['effect_count'] - 1;

                if ($effectcount == 0) {
                    $efid = NULL;
                } else {
                    $efid = $enemystats['mon_effect_id'];
                }

                $query = 'UPDATE game_fights SET effect_count = $2, effect_id = $3 WHERE player = $1';

                $params = [
                    'player' => $_SESSION['nick'],
                    'effect_count' => $effectcount,
                    'effect_id' => $efid
                ];

                $result = pg_query_params($connection, $query, $params);

                $atck = pg_fetch_assoc($result);
            }
        } else {
            $efid = NULL;
        }
        $enemywork = rand(1,2);
        if ($_POST['drone'] == 'attack') {
            if ($enemywork == 1) {
                $query = 'UPDATE game_fights SET enemy_hp = $2, effect_count = $3, effect_id = $4 WHERE player = $1';

                $Ehp = $fight['enemy_hp'];
                $effectcount = $fight['effect_count'];
                if ($effectcount != 0) {
                    $effectcount = $fight['effect_count'];
                    $efid = $enemystats['mon_effect_id'];
                } else {
                    $efid = NULL;
                }

                if ($fight['vsplayer'] == 't') {
                    $playerDamage = (rand(1,3) + $pldamage) % (100 - $endef);
                    if ($playerDamage == 0) {
                        $playerDamage = 1;
                    }
                    $enemyDamage = (rand(1,3) + $endamage) % (100 - $pldef);
                    if ($enemyDamage == 0) {
                        $enemyDamage = 1;
                    }
                    $Ehp = $fight['enemy_hp'] - $playerDamage;
                    $fight['enemy_hp'] = $Ehp;
                    $Php = $stats['health'] - $enemyDamage;
                    $stats['health'] = $Php;
                } else {
                    $playerDamage = rand(1,3) - $losedamage + $pldamage;
                    if ($playerDamage < 1) {
                        $playerDamage = 1;
                    }
                    $enemyDamage = (rand($enemystats['damage'], $enemystats['damage'] + $enemystats['range_damage']) + $adddamage)  % (100 - $pldef);
                    if ($enemystats['damage'] > 0 && $enemyDamage < 1) {
                        $enemyDamage = 1;
                    }
                    $Ehp = $fight['enemy_hp'] - $playerDamage;
                    $fight['enemy_hp'] = $Ehp;
                    $Php = $stats['health'] - $enemyDamage;
                    $stats['health'] = $Php;
                    if ($enemystats['mon_effect_id'] == 1) {
                        $effectcount = $fight['effect_count'] + rand(1, 3);
                        $efid = $enemystats['mon_effect_id'];
                    }
                    if ($enemystats['mon_effect_id'] == 2) {
                        if ($Ehp != 0) {
                            $Ehp = $Ehp + round($enemyDamage / 2);
                        }
                        if ($Ehp > $enemystats['hp']) {
                            $Ehp = $enemystats['hp'];
                        }
                        $fight['enemy_hp'] = $Ehp;
                    }
                    if ($enemystats['mon_effect_id'] == 3) {
                        $effectcount = $fight['effect_count'] + rand(0, 5);
                        $efid = $enemystats['mon_effect_id'];
                    }
                    if ($enemystats['mon_effect_id'] == 4) {
                        $effectcount = $fight['effect_count'] + 1;
                        $efid = $enemystats['mon_effect_id'];
                    }
                    if ($enemystats['mon_effect_id'] == 5) {
                        $effectcount = $fight['effect_count'] + 2;
                        $efid = $enemystats['mon_effect_id'];
                    }
                    if ($enemystats['mon_effect_id'] == 6) {
                        $effectcount = $fight['effect_count'] + 2;
                        $efid = $enemystats['mon_effect_id'];
                    }
                }

                if ($Ehp < 0) {
                    $Ehp = 0;
                }

                if ($Php < 0) {
                    $Php = 0;
                }

                $log['lastaction'] = 'Нанесено '.$playerDamage.' урона. Получено '.$enemyDamage.' урона.';
                $log['dmgdealt'] = $log['dmgdealt'] + $enemyDamage;
                 
                $params = [
                    'player' => $_SESSION['nick'],
                    'enemy_hp' => $Ehp,
                    'effect_count' => $effectcount,
                    'effect_id' => $efid
                ];

                $result = pg_query_params($connection, $query, $params);

                $attack = pg_fetch_assoc($result);

                $query = 'UPDATE game_inventory SET health = $2 WHERE player = $1';

                $params = [
                    'player' => $_SESSION['nick'],
                    'health' => $Php
                ];

                $result = pg_query_params($connection, $query, $params);

                $attack2 = pg_fetch_assoc($result);
            }
            if ($enemywork == 2) {
                if (rand(1,2) == 1) {
                    $query = 'UPDATE game_fights SET enemy_hp = $2 WHERE player = $1';

                    if ($fight['vsplayer'] == 't') {
                        $playerDamage = (rand(1,2) + $pldamage) % (100 - $endef);
                        if ($playerDamage == 0) {
                            $playerDamage = 1;
                        };
                        $Ehp = $fight['enemy_hp'] - $playerDamage;
                        $fight['enemy_hp'] = $Ehp;
                    } else {
                        $playerDamage = rand(1,2) - $losedamage + $pldamage;
                        if ($playerDamage < 1) {
                            $playerDamage = 1;
                        }
                        $Ehp = $fight['enemy_hp'] - $playerDamage;
                        $fight['enemy_hp'] = $Ehp;
                    }

                    if ($Ehp < 0) {
                        $Ehp = 0;
                    }

                    $log['lastaction'] = 'Нанесено '.$playerDamage.' урона.';
                 
                    $params = [
                        'player' => $_SESSION['nick'],
                        'enemy_hp' => $Ehp
                    ];

                    $result = pg_query_params($connection, $query, $params);

                    $attack = pg_fetch_assoc($result);


                } else {
                    $log['lastaction'] = 'Промах.';
                }
            }
        }
        if ($_POST['drone'] == 'dodge') {
            if ($enemywork == 1) {
                if (rand(1,2) == 1) {
                    $query = 'UPDATE game_inventory SET health = $2 WHERE player = $1';

                    $Ehp = $fight['enemy_hp'];
                    $effectcount = $fight['effect_count'];
                    if ($effectcount != 0) {
                        $effectcount = $fight['effect_count'];
                        $efid = $enemystats['mon_effect_id'];
                    } else {
                        $efid = NULL;
                    }

                    if ($fight['vsplayer'] == 't') {
                        $enemyDamage = (rand(1,2) + $endamage) % (100 - $pldef);
                        if ($enemyDamage == 0) {
                            $enemyDamage = 1;
                        }
                        $Php = $stats['health'] - $enemyDamage;
                        $stats['health'] = $Php;
                    } else {
                        $enemyDamage = (rand($enemystats['damage'], $enemystats['damage']) + $enemystats['range_damage'] - 1 + $adddamage)  % (100 - $pldef);
                        if ($enemystats['damage'] > 0 && $enemyDamage < 1) {
                            $enemyDamage = 1;
                        }
                        $Php = $stats['health'] - $enemyDamage;
                        $stats['health'] = $Php;
                        if ($enemystats['mon_effect_id'] == 1) {
                            $effectcount = $fight['effect_count'] + rand(1, 3);
                            $efid = $enemystats['mon_effect_id'];
                        }
                        if ($enemystats['mon_effect_id'] == 2) {
                            if ($Ehp != 0) {
                                $Ehp = $Ehp + round($enemyDamage / 2);
                            }
                            if ($Ehp > $enemystats['hp']) {
                                $Ehp = $enemystats['hp'];
                            }
                            $fight['enemy_hp'] = $Ehp;
                        }
                        if ($enemystats['mon_effect_id'] == 3) {
                            $effectcount = $fight['effect_count'] + rand(0, 5);
                            $efid = $enemystats['mon_effect_id'];
                        }
                        if ($enemystats['mon_effect_id'] == 4) {
                            $effectcount = $fight['effect_count'] + 1;
                            $efid = $enemystats['mon_effect_id'];
                        }
                        if ($enemystats['mon_effect_id'] == 5) {
                            $effectcount = $fight['effect_count'] + 2;
                            $efid = $enemystats['mon_effect_id'];
                        }
                        if ($enemystats['mon_effect_id'] == 6) {
                            $effectcount = $fight['effect_count'] + 2;
                            $efid = $enemystats['mon_effect_id'];
                        }
                    }

                    if ($Php < 0) {
                        $Php = 0;
                    }

                    $log['lastaction'] = 'Получено '.$enemyDamage.' урона.';
                    $log['dmgdealt'] = $log['dmgdealt'] + $enemyDamage;
                    
                    $params = [
                        'player' => $_SESSION['nick'],
                        'health' => $Php
                    ];

                    $result = pg_query_params($connection, $query, $params);

                    $attack2 = pg_fetch_assoc($result);

                    $query = 'UPDATE game_fights SET enemy_hp = $2, effect_count = $3, effect_id = $4 WHERE player = $1';

                    $params = [
                        'player' => $_SESSION['nick'],
                        'enemy_health' => $Ehp,
                        'effect_count' => $effectcount,
                        'effect_id' => $efid
                    ];

                    $result = pg_query_params($connection, $query, $params);

                    $attack = pg_fetch_assoc($result);
                    
                } else {
                    $log['lastaction'] = 'Успешный уворот.';
                }
            }
            if ($enemywork == 2) {
                $log['lastaction'] = 'Успешный уворот.';
            }
        }
        if ($_POST['drone'] == 'escape') {
            if ($enemywork == 1) {
                $query = 'UPDATE game_inventory SET health = $2 WHERE player = $1';

                if ($fight['vsplayer'] == 't') {
                    $enemyDamage = (rand(1,3) + $endamage) % (100 - $pldef);
                    if ($enemyDamage == 0) {
                        $enemyDamage = 1;
                    }
                    $Php = $stats['health'] - $enemyDamage;
                    $stats['health'] = $Php;
                } else {
                    $enemyDamage = (rand($enemystats['damage'], $enemystats['damage'] + $enemystats['range_damage']) + $adddamage)  % (100 - $pldef);
                    $Php = $stats['health'] - $enemyDamage;
                    $stats['health'] = $Php;
                }

                $log['dmgdealt'] = $log['dmgdealt'] + $enemyDamage;

                if ($Php < 0) {
                    $Php = 0;
                }
                    
                $params = [
                    'player' => $_SESSION['nick'],
                    'health' => $Php
                ];

                $result = pg_query_params($connection, $query, $params);

                $attack2 = pg_fetch_assoc($result);    
            }
            if ($enemywork == 2) {

            }
        }

        if (!empty($log['dmgdealt'])) {
            $_SESSION['dmgdealt'] = $log['dmgdealt'];
        }
    }

    if ($fight['enemy_hp'] < 0) {
        $fight['enemy_hp'] = 0;
    }
    if ($stats['health'] < 0) {
        $stats['health'] = 0;
    }


    if ($stats['health'] < 1) {
        $stats['health'] = 0;

        $query = 'DELETE FROM game_fights WHERE player = $1;';

        $params = [
            'player' => $_SESSION['nick']        
        ];

        $result = pg_query_params($connection, $query, $params);

        $end = pg_fetch_assoc($result);    

        if ($stats['coins'] > 0) {
            $loosedcoins = round($stats['coins'] / 2);
            $loosedcoins1 = round($stats['coins'] - $stats['coins'] / 2);
        } else {
            $loosedcoins = 0;
            $loosedcoins1 = 0;
        }
        
        $query = 'UPDATE game_inventory SET coins = $2 WHERE player = $1';

        $params = [
            'player' => $_SESSION['nick'],
            'coins' => $loosedcoins1
        ];

        $result = pg_query_params($connection, $query, $params);

        $coins1 = pg_fetch_assoc($result); 

        if ($fight['vsplayer'] == 't') {
            $query = 'UPDATE game_inventory SET coins = $2, health = $3 WHERE player = $1';

            $getcoins = $enemystats['coins'] + $loosedcoins;

            $params = [
                'player' => $fight['enemy'],
                'coins' => $getcoins,
                'health' => $fight['enemy_hp']
            ];

            $result = pg_query_params($connection, $query, $params);

            $coins2 = pg_fetch_assoc($result); 

            $query = 'UPDATE game_inventory SET on_fight = $2 WHERE player = $1';

            $parametrs = [
                'player' => $fight['enemy'],
                'on_fight' => 'f'
            ];

            $result1 = pg_query_params($connection, $query, $parametrs);
        }

        $_SESSION['rewards'] = 'Поражение от битвы с '.$fight['enemy'].'. Потеряно '.$loosedcoins.' монет';

        $query = 'UPDATE game_inventory SET on_fight = $2 WHERE player = $1';

        $parametrs = [
            'player' => $_SESSION['nick'],
            'on_fight' => 'f'
        ];

        $result1 = pg_query_params($connection, $query, $parametrs);
        
        unset($_SESSION['dmgdealt']);

        header('Location: fight.php');
        exit;
    }

    if($fight['enemy_hp'] == 0) {
        $query = 'DELETE FROM game_fights WHERE player = $1;';

        $params = [
            'player' => $_SESSION['nick']        
        ];

        $result = pg_query_params($connection, $query, $params);

        $end = pg_fetch_assoc($result);  

        if ($fight['vsplayer'] == 't') {
            $query = 'UPDATE game_inventory SET coins = $2, health = $3, on_fight = $4 WHERE player = $1';

            if ($enemystats['coins'] > 0) {
                $loosedcoins = $enemystats['coins'] / 2;
            } else {
                $loosedcoins = 0;
            }

            $params = [
                'player' => $fight['enemy'],
                'coins' => $loosedcoins,
                'health' => $fight['enemy_hp'],
                'on_fight' => 'f'
            ];

            $result = pg_query_params($connection, $query, $params);

            $coins1 = pg_fetch_assoc($result); 

            $query = 'UPDATE game_inventory SET coins = $2 WHERE player = $1';

            $getcoins = $stats['coins'] + $loosedcoins;
            $getcoins1 = $loosedcoins;


            $params = [
                'player' => $_SESSION['nick'],
                'coins' => $getcoins
            ];

            $result = pg_query_params($connection, $query, $params);

            $coins1 = pg_fetch_assoc($result);
        } else {
            $query = 'UPDATE game_inventory SET coins = $2 WHERE player = $1';

            $enemrew = rand($enemystats['reward'], $enemystats['reward'] + $enemystats['range_reward']);
            $getcoins = $stats['coins'] + $enemrew;
            $getcoins1 = $enemrew;


            $params = [
                'player' => $_SESSION['nick'],
                'coins' => $getcoins
            ];

            $result = pg_query_params($connection, $query, $params);

            $coins1 = pg_fetch_assoc($result);
        }

        $_SESSION['rewards'] = 'Победа над '.$fight['enemy'].'. Получено '.$getcoins1.' монет. <br> Получено '.$log['dmgdealt'].' урона';

        $query = 'UPDATE game_inventory SET on_fight = $2 WHERE player = $1';

        $parametrs = [
            'player' => $_SESSION['nick'],
            'on_fight' => 'f'
        ];

        $result1 = pg_query_params($connection, $query, $parametrs);

        $res = pg_fetch_assoc($result);

        unset($_SESSION['dmgdealt']);

        header('Location: fight.php');
        exit;
    }
    if (!empty($_POST)) {
        if ($_POST['drone'] == 'escape') {
            $query = 'DELETE FROM game_fights WHERE player = $1;';

            $params = [
                'player' => $_SESSION['nick']        
            ];

            $result = pg_query_params($connection, $query, $params);

            $end = pg_fetch_assoc($result); 
            
            $_SESSION['rewards'] = 'Побег от '.$fight['enemy'].'. <br> Получено '.$log['dmgdealt'].' урона';

            if ($fight['vsplayer'] == 't') {
                $query = 'UPDATE game_inventory SET on_fight = $3, health = $2 WHERE player = $1';
    
                $parametrs = [
                    'player' => $fight['enemy'],
                    'health' => $fight['enemy_hp'],
                    'on_fight' => 'f'
                ];
    
                $result2 = pg_query_params($connection, $query, $parametrs);
            }

            $query = 'UPDATE game_inventory SET on_fight = $2 WHERE player = $1';

            $parametrs = [
                'player' => $_SESSION['nick'],
                'on_fight' => 'f'
            ];

            $result1 = pg_query_params($connection, $query, $parametrs);

            unset($_SESSION['dmgdealt']);

            header('Location: fight.php');
            exit;
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Битва</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="siteimgs/MTG.png" type="image/x-icon">
        <style>
            #health[value]::-webkit-progress-value {
                background-color:red;

                border-radius: 2px; 
                background-size: 35px 20px, 100% 100%, 100% 100%;
            }
        </style>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h1 class="text-center">Битва!</h1>
            <p class="text-center">Противник: 
                <?php if($fight['vsplayer'] == 't'): ?>
                    <b class="text-center"><?= $fight['enemy'] ?></b>
                <?php else: ?>
                    <?php if($enemystats['boss_monster'] == 't'): ?>
                        <b style="color:red;" class="text-center"><?= $fight['enemy'] ?></b>
                    <?php else: ?>
                        <b class="text-center"><?= $fight['enemy'] ?></b>
                    <?php endif; ?>
                <?php endif; ?>
            </p>

            <div class="row">
                <div class="col-4">
                    <h3 class="text-center">Вы</h3>
                    <?php if($effectcount != 0 && $enemystats['mon_effect_id'] != NULL): ?>
                        <p class="text-center">
                            <?= $effect['effect_name'] ?> - 
                            <?php if($enemystats['mon_effect_id'] == 1): ?>
                                <b style="text-stroke: 0.2px #FFFFFF;  -webkit-text-stroke: 0.2px #FFFFFF;" class="text-success"><?= $effectcount ?></b>
                            <?php else: ?>
                                <?php if($enemystats['mon_effect_id'] == 3): ?>
                                    <b style="text-stroke: 0.2px #FFFFFF;  -webkit-text-stroke: 0.2px #FFFFFF;"  style="color:orange;"><?= $effectcount ?></b>
                                <?php else: ?>
                                    <?php if($enemystats['mon_effect_id'] == 4): ?>
                                        <b style="text-stroke: 0.2px #FFFFFF;  -webkit-text-stroke: 0.2px #FFFFFF;" class="text-danger"><?= $effectcount ?></b>
                                    <?php else: ?>
                                        <?php if($enemystats['mon_effect_id'] == 5): ?>
                                            <b style="text-stroke: 0.2px #FFFFFF;  -webkit-text-stroke: 0.2px #FFFFFF;" class="text-danger"><?= $effectcount ?></b>
                                        <?php else: ?>
                                            <?php if($enemystats['mon_effect_id'] == 6): ?>
                                                <b style="text-stroke: 0.2px #FFFFFF;  -webkit-text-stroke: 0.2px #FFFFFF;" class="text-danger"><?= $effectcount ?></b>
                                            <?php else: ?>
                                                <b><?= $effectcount ?></b>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>

                    <div style="display: flex;
  justify-content: center;">
                        <p style="position:absolute;"><b><?=$stats['health']?>/100</b></p>
                        <progress class="m-1 bg-secondary" id="health" value="<?=$stats['health']?>" max="100">Здоровье</progress>
                        <br>
                    </div>
                </div>

                <div class="col-4">
                    <br>
                    <h5 class="text-center">Выберите действие</h5>
                    <form method="post" action="fightscreen.php" enctype="multipart/form-data">
                        <div style="display: flex;
  justify-content: center;">
                            <input type="radio" id="attack" name="drone" value="attack" checked />
                            <label for="attack">Атаковать</label>
                        </div>

                        <div style="display: flex;
  justify-content: center;">
                            <input type="radio" id="dodge" name="drone" value="dodge" />
                            <label for="dodge">Уворачиваться</label>
                        </div>

                        <div style="display: flex;
  justify-content: center;">
                            <input type="radio" id="escape" name="drone" value="escape" />
                            <label for="escape">Сбежать</label>
                        </div>

                        <div style="display: flex;
  justify-content: center;">
                            <button class="btn btn-primary m-3" href="game.php" style="display: flex;
    justify-content: center;">Действовать</button>
                        </div>
                    </form>

                    <?php if(!empty($log['lastaction'])): ?>
                        <div class="alert alert-warning">  
                            <?= $log['lastaction'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-4">
                    <?php if($fight['vsplayer'] == 't'): ?>
                        <h3 class="text-center"><?= $fight['enemy'] ?></h3>
                    <?php else: ?>
                        <?php if($enemystats['boss_monster'] == 't'): ?>
                            <h3 style="color:red;" class="text-center"><?= $fight['enemy'] ?></h3>
                        <?php else: ?>
                            <h3 class="text-center"><?= $fight['enemy'] ?></h3>
                        <?php endif; ?>

                        <?php if ($enemystats['mon_effect_id'] != NULL): ?>
                            <h5 class="text-center">Особый навык: <b><?= $effect['effect_name'] ?></b></h5>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if($fight['vsplayer'] == 't'): ?>
                        <div style="display: flex;
    justify-content: center;">
                            <p style="position:absolute;"><b><?=$fight['enemy_hp']?>/100</b></p>
                            <progress class="m-1 bg-secondary" id="health" value="<?=$fight['enemy_hp']?>" max="100">Здоровье</progress>
                        </div>
                    <?php else: ?>
                        <div style="display: flex;
    justify-content: center;">
                            <p style="position:absolute;"><b><?=$fight['enemy_hp']?>/<?= $enemystats['hp'] ?></b></p>
                            <progress class="m-1 bg-secondary" id="health" value="<?=$fight['enemy_hp']?>" max="<?=$enemystats['hp']?>">Здоровье</progress>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <a class="btn btn-light rounded border" href="game.php" style="position: absolute; left:80px; top:110px;"><img width="50px" src="siteimgs/back-button.png"></a>     
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>