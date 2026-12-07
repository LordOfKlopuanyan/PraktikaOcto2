<?php

    session_start();

    if (empty($_SESSION['nick'])) {
        header('Location: index.php');
        exit;
    }

    $id = $_GET['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false) {
        header('Location: page404.php');
        exit;
    }

    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $query = 'SELECT * FROM game_inventory WHERE player = $1';
    $params = [
        'player' => $_SESSION['nick']
    ];
    $result = pg_query_params($connection, $query, $params);

    $profile = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_equipment WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $product = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_item_inventory WHERE player = $1';
    $params = [
        'player' => $_SESSION['nick']
    ];
    $result = pg_query_params($connection, $query, $params);

    $inventory = pg_fetch_assoc($result);

    if ($profile['coins'] >= $product['cost'] && $profile['on_location'] == $product['on_location']) {
        $new_balance = $profile['coins'] - $product['cost'];

        $query = 'UPDATE game_inventory SET coins = $2 WHERE player = $1';

        $parametrs = [
            'player' => $_SESSION['nick'],
            'coins' => $new_balance
        ];

        $result = pg_query_params($connection, $query, $parametrs);

        $res1 = pg_fetch_assoc($result);

        if ($product['weapon'] == 't' && $product['armor'] != 't') {
            $query = 'UPDATE game_item_inventory SET weapon_id = $2 WHERE player = $1';

            $parametrs = [
                'player' => $_SESSION['nick'],
                'weapon_id' => $id
            ];

            $result = pg_query_params($connection, $query, $parametrs);

            $res1 = pg_fetch_assoc($result);

        }
        if ($product['armor'] == 't' && $product['weapon'] != 't') {
            $query = 'UPDATE game_item_inventory SET armor_id = $2 WHERE player = $1';

            $parametrs = [
                'player' => $_SESSION['nick'],
                'armor_id' => $id
            ];

            $result = pg_query_params($connection, $query, $parametrs);

            $res1 = pg_fetch_assoc($result);

        }

    }

    header('Location:gameshop.php');
    exit;
