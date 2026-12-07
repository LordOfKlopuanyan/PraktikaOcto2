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

    $query = 'SELECT * FROM game_users WHERE nick = $1';
    $params = [
        'nick' => $_SESSION['nick']
    ];
    $result = pg_query_params($connection, $query, $params);

    $profile = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_products WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $product = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_inventory WHERE player = $1';
    $params = [
        'player' => $_SESSION['nick']
    ];
    $result = pg_query_params($connection, $query, $params);

    $inventory = pg_fetch_assoc($result);

    if ($profile['balance'] >= $product['price']) {
        $new_balance = $profile['balance'] - $product['price'];

        $query = 'UPDATE game_users SET balance = $2 WHERE nick = $1';

        $parametrs = [
            'nick' => $_SESSION['nick'],
            'balance' => $new_balance
        ];

        $result = pg_query_params($connection, $query, $parametrs);

        if ($product['given_item'] == 1) {
            $item = 'coins';
        }
        if ($product['given_item'] == 2) {
            $item = 'health';
        }
        if ($product['given_item'] == 3) {
            $item = 'endurance';
        }
        if ($product['given_item'] == 4) {
            $item = 'endurance';
        }

        $amount = $inventory[''.$item.''] + $product['given_amount'];

        if ($product['given_item'] == 2 || $product['given_item'] == 3) {
            if ($amount > 100) {
                $amount = 100;
            }
        }

        $query = 'UPDATE game_inventory SET '.$item.' = $2 WHERE player = $1';

        $parametrs = [
            'player' => $_SESSION['nick'],
            ''.$item.'' => $amount
        ];

        $result = pg_query_params($connection, $query, $parametrs);

        $_SESSION['selled'] = 't';
    } else {
        $_SESSION['selled'] = 'f';
    }

    header('Location:shop.php');
    exit;
