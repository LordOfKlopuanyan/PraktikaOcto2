<?php
    session_start();

    unset($_SESSION['selled']);
    
    header('Location: shop.php');
    exit;