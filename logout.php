<?php

    session_start();

    unset($_SESSION['nick']);
    unset($_SESSION['selled']);
    unset($_SESSION['rewards']);
    $_SESSION['admin'] = 'f';
    $_SESSION['creator'] = 'f';
    header('Location:index.php');
    exit;