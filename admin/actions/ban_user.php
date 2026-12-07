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

    $query = 'SELECT * FROM game_users WHERE nick = $1';
    $params = [
        'nick' => $_SESSION['nick']
    ];
    $result = pg_query_params($connection, $query, $params);

    $editor = pg_fetch_assoc($result);

    $query = 'SELECT * FROM game_users WHERE id = $1';
    $params = [
        'id' => $id
    ];
    $result = pg_query_params($connection, $query, $params);

    $user = pg_fetch_assoc($result);

    if ($user === false || $user['creator'] == 't') {
        header('Location: ../../page404.php');
        exit;
    }
    if ($user['administrator'] == 't' && $editor['creator'] == 'f') {
        header('Location: ../../page404.php');
        exit;
    }

    $banned = 't'; 

    $parametrs = [
        'id' => $id,
        'banned' => $banned
    ];

    $set = 'banned = $2';

    $result = pg_query_params($connection, 'UPDATE game_users SET '. $set . ' WHERE id = $1', $parametrs);  
    
    header('Location:../users.php');
    exit;